<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\PromoCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CouponController extends Controller
{
    private function getIdentifier(Request $request): array
    {
        return Auth::check()
            ? ['user_id' => Auth::id()]
            : ['session_id' => $request->session()->getId()];
    }

    private function cartSubtotal(Request $request): float
    {
        return Cart::where($this->getIdentifier($request))
            ->with('product')
            ->get()
            ->sum(fn($i) => $i->product->effective_price * $i->quantity);
    }

    public function apply(Request $request)
    {
        $request->validate(['code' => 'required|string|max:50']);

        $subtotal = $this->cartSubtotal($request);
        if ($subtotal <= 0) {
            return response()->json(['success' => false, 'message' => 'Your cart is empty.'], 422);
        }

        $promo = PromoCode::whereRaw('UPPER(code) = ?', [strtoupper(trim($request->code))])->first();

        if (!$promo) {
            return response()->json(['success' => false, 'message' => 'Invalid promo code.'], 422);
        }

        $result = $promo->validateFor($subtotal);
        if (!$result['valid']) {
            return response()->json(['success' => false, 'message' => $result['message']], 422);
        }

        $discount = $promo->calculateDiscount($subtotal);

        $request->session()->put('coupon_code', $promo->code);

        return response()->json([
            'success'   => true,
            'message'   => $result['message'],
            'code'      => $promo->code,
            'discount'  => $discount,
            'subtotal'  => $subtotal,
            'new_total' => round($subtotal - $discount, 2),
        ]);
    }

    public function remove(Request $request)
    {
        $request->session()->forget('coupon_code');
        $subtotal = $this->cartSubtotal($request);

        return response()->json([
            'success'  => true,
            'message'  => 'Promo code removed.',
            'subtotal' => $subtotal,
        ]);
    }
}
