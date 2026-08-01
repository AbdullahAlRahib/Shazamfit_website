@extends('layouts.account')
@section('title', 'My Account')

@section('account-content')
<div class="row g-3">
    @php
    $cards = [
        ['title' => 'My Profile', 'icon' => 'bi-person', 'desc' => 'Update your name, photo, email and phone.', 'route' => 'profile.edit', 'color' => '#7bb3e8'],
        ['title' => 'My Address', 'icon' => 'bi-geo-alt', 'desc' => 'Manage your saved delivery addresses.', 'route' => 'account.addresses', 'color' => '#7bc47b'],
        ['title' => 'My Orders', 'icon' => 'bi-bag', 'desc' => 'Track current orders and view order history.', 'route' => 'orders.index', 'color' => 'var(--gold)'],
        ['title' => 'Reviews & Rating', 'icon' => 'bi-star', 'desc' => 'Rate products and see admin replies.', 'route' => 'account.reviews', 'color' => '#e8c47b'],
        ['title' => 'Reward Points', 'icon' => 'bi-gem', 'desc' => 'Earn and redeem points on your orders.', 'route' => 'account.rewards', 'color' => '#c47be8'],
        ['title' => 'Wishlist', 'icon' => 'bi-heart', 'desc' => 'Products you want to buy when back in stock.', 'route' => 'account.wishlist', 'color' => 'var(--primary)'],
        ['title' => 'Cancel Order', 'icon' => 'bi-x-circle', 'desc' => 'Request a cancellation and track refunds.', 'route' => 'account.cancel-orders', 'color' => '#888'],
        ['title' => 'Notifications', 'icon' => 'bi-bell', 'desc' => 'Updates about your orders and account.', 'route' => 'account.notifications', 'color' => '#7bb3e8'],
    ];
    @endphp
    @foreach($cards as $card)
    <div class="col-md-6">
        <a href="{{ route($card['route']) }}" class="card-dark p-4 d-block text-decoration-none h-100" style="transition:border-color .2s" onmouseover="this.style.borderColor='{{ $card['color'] }}'" onmouseout="this.style.borderColor='#222'">
            <div class="d-flex align-items-start gap-3">
                <div style="width:44px;height:44px;border-radius:10px;background:rgba(255,255,255,.05);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="bi {{ $card['icon'] }}" style="font-size:1.3rem;color:{{ $card['color'] }}"></i>
                </div>
                <div>
                    <h6 class="mb-1 text-white" style="font-size:.95rem">{{ $card['title'] }}</h6>
                    <p class="text-muted small mb-0">{{ $card['desc'] }}</p>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>
@endsection
