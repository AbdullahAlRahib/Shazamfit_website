<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    private function getIdentifier(Request $request): array
    {
        return Auth::check()
            ? ['user_id' => Auth::id()]
            : ['session_id' => $request->session()->getId()];
    }

    private function cartItems(Request $request)
    {
        return Cart::where($this->getIdentifier($request))->with('product')->get();
    }

    // Get the best active sale price for a product
    private function getSalePrice(Product $product): float
    {
        $activeSales = Sale::active()
            ->whereHas('products', fn($q) => $q->where('products.id', $product->id))
            ->get();

        if ($activeSales->isEmpty()) {
            return $product->effective_price;
        }

        // Apply the best discount
        $bestPrice = $product->effective_price;
        foreach ($activeSales as $sale) {
            $discounted = $sale->getDiscountedPrice($product->effective_price);
            if ($discounted < $bestPrice) {
                $bestPrice = $discounted;
            }
        }

        return round($bestPrice, 2);
    }

    private function subtotalOf($items): float
    {
        return $items->sum(function ($i) {
            return $this->getSalePrice($i->product) * $i->quantity;
        });
    }

    private function totals(Request $request, $items): array
    {
        $subtotal   = $this->subtotalOf($items);
        $discount   = 0;
        $couponCode = $request->session()->get('coupon_code');

        if ($couponCode) {
            $promo = PromoCode::whereRaw('UPPER(code) = ?', [strtoupper($couponCode)])->first();
            if ($promo && $promo->validateFor($subtotal)['valid']) {
                $discount = $promo->calculateDiscount($subtotal);
            } else {
                $request->session()->forget('coupon_code');
                $couponCode = null;
            }
        }

        return [
            'subtotal'    => $subtotal,
            'discount'    => $discount,
            'total'       => round($subtotal - $discount, 2),
            'coupon_code' => $couponCode,
            'cart_count'  => $items->sum('quantity'),
        ];
    }

    public function index(Request $request)
    {
        $items = $this->cartItems($request);

        // Attach sale price to each item so blade can show it
        foreach ($items as $item) {
            $item->sale_price    = $this->getSalePrice($item->product);
            $item->original_price = $item->product->effective_price;
            $item->has_discount  = $item->sale_price < $item->original_price;
        }

        $totals = $this->totals($request, $items);
        return view('cart.index', array_merge(['items' => $items], $totals));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return $this->respond($request, false, 'Not enough stock!', 422);
        }

        $identifier = $this->getIdentifier($request);
        $cart = Cart::where($identifier)->where('product_id', $product->id)->first();

        if ($cart) {
            $newQty = $cart->quantity + $request->quantity;
            if ($product->stock < $newQty) {
                return $this->respond($request, false, 'Not enough stock!', 422);
            }
            $cart->update(['quantity' => $newQty]);
        } else {
            Cart::create(array_merge($identifier, [
                'product_id' => $product->id,
                'quantity'   => $request->quantity,
            ]));
        }

        $items      = $this->cartItems($request);
        $cartCount  = $items->sum('quantity');
        $salePrice  = $this->getSalePrice($product);

        return $this->respond($request, true, $product->name . ' added to cart!', 200, [
            'cart_count' => $cartCount,
            'sale_price' => $salePrice,
            'has_discount' => $salePrice < $product->effective_price,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $item = Cart::where($this->getIdentifier($request))->findOrFail($id);

        if ($item->product->stock < $request->quantity) {
            return $this->respond($request, false, 'Not enough stock available!', 422);
        }
        $item->update(['quantity' => $request->quantity]);

        $items  = $this->cartItems($request);
        $totals = $this->totals($request, $items);

        $salePrice = $this->getSalePrice($item->product);

        return $this->respond($request, true, 'Cart updated!', 200, array_merge($totals, [
            'item_id'        => $item->id,
            'item_subtotal'  => round($salePrice * $item->quantity, 2),
            'item_quantity'  => $item->quantity,
        ]));
    }

    public function remove(Request $request, $id)
    {
        $item = Cart::where($this->getIdentifier($request))->findOrFail($id);
        $item->delete();

        $items  = $this->cartItems($request);
        $totals = $this->totals($request, $items);

        return $this->respond($request, true, 'Item removed from cart.', 200, array_merge($totals, [
            'removed_id' => (int) $id,
            'is_empty'   => $items->isEmpty(),
        ]));
    }

    public function clear(Request $request)
    {
        Cart::where($this->getIdentifier($request))->delete();
        $request->session()->forget('coupon_code');
        return $this->respond($request, true, 'Cart cleared.', 200, ['cart_count' => 0]);
    }

    public function count(Request $request)
    {
        $count = Cart::where($this->getIdentifier($request))->sum('quantity');
        return response()->json(['count' => $count]);
    }

    private function respond(Request $request, bool $success, string $message, int $status = 200, array $extra = [])
    {
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(array_merge([
                'success' => $success,
                'message' => $message,
            ], $extra), $success ? 200 : $status);
        }

        return $success ? back()->with('success', $message) : back()->with('error', $message);
    }
}
