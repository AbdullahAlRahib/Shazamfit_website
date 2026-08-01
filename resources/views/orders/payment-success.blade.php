<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Successful</title>
    <meta http-equiv="refresh" content="3;url={{ route('orders.show', $order) }}">
    <style>
        body { font-family: Arial; text-align: center; padding: 50px; background: #111; color: #fff; }
        .success { color: #28a745; font-size: 3rem; }
        h1 { color: #28a745; }
        p { color: #ccc; }
    </style>
</head>
<body>
    <div class="success">✅</div>
    <h1>Payment Successful!</h1>
    <p>Order <strong>{{ $order->order_number }}</strong> confirmed.</p>
    <p>Redirecting to your order... <a href="{{ route('orders.show', $order) }}" style="color:#E8000D">Click here</a> if not redirected.</p>
</body>
</html>