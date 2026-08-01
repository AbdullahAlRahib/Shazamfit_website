<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $items = Wishlist::where('user_id', Auth::id())->with('product')->latest()->get();
        return view('account.wishlist', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $wishlist = Wishlist::firstOrCreate([
            'user_id'    => Auth::id(),
            'product_id' => $request->product_id,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Added to wishlist!', 'wishlisted' => true]);
        }

        return back()->with('success', 'Added to your wishlist!');
    }

    public function destroy(Request $request, Product $product)
    {
        Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Removed from wishlist.', 'wishlisted' => false]);
        }

        return back()->with('success', 'Removed from wishlist.');
    }
}
