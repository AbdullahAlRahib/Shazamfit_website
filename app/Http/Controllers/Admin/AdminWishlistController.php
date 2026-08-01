<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;

class AdminWishlistController extends Controller
{
    public function index()
    {
        $products = Product::withCount('wishlists')
            ->having('wishlists_count', '>', 0)
            ->with('category')
            ->orderByDesc('wishlists_count')
            ->paginate(15);

        return view('admin.wishlist.index', compact('products'));
    }
}
