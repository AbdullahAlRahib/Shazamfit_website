<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Result - Shazam Fit</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #111; color: #fff; font-family: Arial, sans-serif; }
        .result-box { max-width: 550px; margin: 80px auto; background: #1a1a1a; border-radius: 12px; border: 1px solid #333; padding: 40px; text-align: center; }
        .icon-big { font-size: 4rem; margin-bottom: 16px; }
        .order-number { background: #222; border-radius: 8px; padding: 12px; margin: 16px 0; font-size: 1.1rem; }
        .btn-primary { background: #E8000D; border: none; padding: 12px 30px; border-radius: 8px; font-weight: bold; }
        .btn-primary:hover { background: #c0000b; }
        hr { border-color: #333; }
        .item-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: .9rem; color: #aaa; }
    </style>
</head>
<body>
<div class="result-box">
    @if($isPaid)
        <div class="icon-big">✅</div>
        <h2 style="color:#28a745">Payment Successful!</h2>
        <p class="text-muted">Your order has been confirmed.</p>
    @else
        <div class="icon-big">❌</div>
        <h2 style="color:#dc3545">Payment Failed</h2>
        <p class="text-muted">Your order was cancelled.</p>
    @endif

    <div class="order-number">
        Order: <strong>{{ $order->order_number }}</strong>
    </div>

    <hr>

    @foreach($order->items as $item)
    <div class="item-row">
        <span>{{ $item->product_name }} x{{ $item->quantity }}</span>
        <span>৳{{ number_format($item->price * $item->quantity) }}</span>
    </div>
    @endforeach

    <hr>

    <div class="d-flex justify-content-between mb-1">
        <span class="text-muted">Delivery</span>
        <span>৳{{ number_format($order->delivery_charge) }}</span>
    </div>
    <div class="d-flex justify-content-between mb-3">
        <strong>Total</strong>
        <strong style="color:#E8000D">৳{{ number_format($order->total_amount) }}</strong>
    </div>

    <a href="{{ url('/') }}" class="btn btn-primary w-100">
        <i class="bi bi-house me-2"></i>Back to Home
    </a>

    @auth
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary w-100 mt-2">
        <i class="bi bi-bag me-2"></i>My Orders
    </a>
    @endauth
</div>
</body>
</html>