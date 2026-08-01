<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Services\RewardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Products from delivered orders that don't have a review yet
        $deliveredItems = OrderItem::whereHas('order', fn($q) => $q->where('user_id', $userId)->where('status', 'delivered'))
            ->with(['product', 'order'])
            ->get()
            ->unique(fn($item) => $item->order_id . '-' . $item->product_id);

        $reviewedPairs = Review::where('user_id', $userId)->get(['order_id', 'product_id'])
            ->map(fn($r) => $r->order_id . '-' . $r->product_id)->flip();

        $pending = $deliveredItems->reject(fn($item) => isset($reviewedPairs[$item->order_id . '-' . $item->product_id]) || !$item->product);

        $myReviews = Review::where('user_id', $userId)->with('product')->latest()->get();

        return view('account.reviews', compact('pending', 'myReviews'));
    }

    public function create(Request $request)
    {
        $order = Order::where('id', $request->order_id)->where('user_id', Auth::id())->where('status', 'delivered')->firstOrFail();
        $product = Product::findOrFail($request->product_id);

        $alreadyReviewed = Review::where('order_id', $order->id)->where('product_id', $product->id)->exists();
        if ($alreadyReviewed) {
            return redirect()->route('account.reviews')->with('error', "You've already reviewed this product for this order.");
        }

        return view('account.review-create', compact('order', 'product'));
    }

    public function store(Request $request, RewardService $rewards)
    {
        $data = $request->validate([
            'order_id'   => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:2000',
            'images.*'   => 'nullable|image|max:3072',
        ]);

        $order = Order::where('id', $data['order_id'])->where('user_id', Auth::id())->where('status', 'delivered')->firstOrFail();

        $alreadyReviewed = Review::where('order_id', $order->id)->where('product_id', $data['product_id'])->exists();
        if ($alreadyReviewed) {
            return redirect()->route('account.reviews')->with('error', "You've already reviewed this product for this order.");
        }

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('reviews', 'public');
            }
        }

        $review = Review::create([
            'user_id'    => Auth::id(),
            'product_id' => $data['product_id'],
            'order_id'   => $order->id,
            'rating'     => $data['rating'],
            'comment'    => $data['comment'] ?? null,
            'images'     => $imagePaths ?: null,
        ]);

        $rewards->awardForReview($review);

        return redirect()->route('account.reviews')->with('success', 'Thanks for your review! You earned ' . RewardService::POINTS_PER_REVIEW . ' reward points.');
    }
}
