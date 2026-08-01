<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)->with('category');

        // Category filter
        if ($request->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        // Brand filter
        if ($request->brand) {
            $query->where('brand', $request->brand);
        }

        // Price range filter
        if ($request->min_price) {
            $query->where(function($q) use ($request) {
                $q->whereNotNull('discount_price')
                  ->where('discount_price', '>=', $request->min_price)
                  ->orWhere(function($q2) use ($request) {
                      $q2->whereNull('discount_price')
                         ->where('price', '>=', $request->min_price);
                  });
            });
        }
        if ($request->max_price) {
            $query->where(function($q) use ($request) {
                $q->whereNotNull('discount_price')
                  ->where('discount_price', '<=', $request->max_price)
                  ->orWhere(function($q2) use ($request) {
                      $q2->whereNull('discount_price')
                         ->where('price', '<=', $request->max_price);
                  });
            });
        }

        // Search
        if ($request->search) {
            $query->where(fn($q) =>
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('brand', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
            );
        }

        // Sort
        if ($request->sort === 'price_asc') $query->orderBy('price');
        elseif ($request->sort === 'price_desc') $query->orderByDesc('price');
        else $query->latest();

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        // Get all distinct brands for filter
        $brands = Product::where('is_active', true)
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        $wishlistedIds = auth()->check()
            ? auth()->user()->wishlists()->pluck('product_id')->all()
            : [];

        return view('products.index', compact('products', 'categories', 'brands', 'wishlistedIds'));
    }

    public function show(Product $product)
    {
        if (!$product->is_active) abort(404);

        if (auth()->check()) {
            \App\Models\ProductView::create([
                'user_id'     => auth()->id(),
                'product_id'  => $product->id,
                'category_id' => $product->category_id,
                'viewed_at'   => now(),
            ]);
        }

        $related = Product::where('category_id', $product->category_id)
                          ->where('id', '!=', $product->id)
                          ->where('is_active', true)
                          ->take(4)->get();
        $reviews = $product->reviews()->with('user')->latest()->take(10)->get();
        $isWishlisted = auth()->check() && $product->wishlists()->where('user_id', auth()->id())->exists();
        return view('products.show', compact('product', 'related', 'reviews', 'isWishlisted'));
    }
}
