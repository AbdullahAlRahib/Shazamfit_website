<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Notifications\OrderCancellationDecided;
use Illuminate\Http\Request;

class AdminCancellationController extends Controller
{
    public function index()
    {
        $pending = Order::where('cancel_status', 'requested')
            ->with(['user', 'items'])
            ->latest('cancel_requested_at')
            ->get();

        $processed = Order::whereIn('cancel_status', ['approved', 'rejected'])
            ->with('user')
            ->latest('cancel_processed_at')
            ->paginate(15);

        return view('admin.cancellations.index', compact('pending', 'processed'));
    }

    public function approve(Request $request, Order $order)
    {
        $request->validate(['refund_notes' => 'nullable|string|max:1000']);

        if ($order->cancel_status !== 'requested') {
            return back()->with('error', 'This request has already been processed.');
        }

        $order->update([
            'status'               => 'cancelled',
            'cancel_status'        => 'approved',
            'cancel_processed_at'  => now(),
            'refund_notes'         => $request->refund_notes,
            'payment_status'       => $request->boolean('mark_refunded') ? 'refunded' : $order->payment_status,
        ]);

        $order->user->notify(new OrderCancellationDecided($order, true));

        return back()->with('success', 'Order cancellation approved.');
    }

    public function reject(Request $request, Order $order)
    {
        $request->validate(['refund_notes' => 'nullable|string|max:1000']);

        if ($order->cancel_status !== 'requested') {
            return back()->with('error', 'This request has already been processed.');
        }

        $order->update([
            'cancel_status'        => 'rejected',
            'cancel_processed_at'  => now(),
            'refund_notes'         => $request->refund_notes,
        ]);

        $order->user->notify(new OrderCancellationDecided($order, false));

        return back()->with('success', 'Cancellation request rejected.');
    }
}
