<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['user', 'product'])->latest();

        if ($request->filter === 'unreplied') {
            $query->whereNull('admin_reply');
        }

        $reviews = $query->paginate(15)->withQueryString();
        $unrepliedCount = Review::whereNull('admin_reply')->count();

        return view('admin.reviews.index', compact('reviews', 'unrepliedCount'));
    }

    public function reply(Request $request, Review $review)
    {
        $request->validate(['admin_reply' => 'required|string|max:2000']);

        $review->update([
            'admin_reply'      => $request->admin_reply,
            'admin_replied_at' => now(),
        ]);

        return back()->with('success', 'Reply posted.');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Review deleted.');
    }
}
