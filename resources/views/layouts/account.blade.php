@extends('layouts.app')

@push('styles')
<style>
    .account-sidebar{background:var(--surface);border:1px solid #222;border-radius:8px;overflow:hidden;}
    .account-sidebar .nav-link{color:#ccc;font-size:.88rem;font-weight:600;padding:.75rem 1.1rem;border-left:3px solid transparent;display:flex;align-items:center;gap:.6rem;border-radius:0;}
    .account-sidebar .nav-link i{width:18px;text-align:center;font-size:1rem;color:#888;}
    .account-sidebar .nav-link:hover{background:rgba(232,0,13,.08);color:#fff;}
    .account-sidebar .nav-link.active{background:rgba(232,0,13,.12);color:var(--primary);border-left-color:var(--primary);}
    .account-sidebar .nav-link.active i{color:var(--primary);}
    .account-sidebar .soon-badge{margin-left:auto;font-size:.6rem;background:#2a2a2a;color:#888;padding:1px 6px;border-radius:10px;font-weight:700;letter-spacing:.3px;}
    .account-user-card{padding:1.1rem;border-bottom:1px solid #222;display:flex;align-items:center;gap:.7rem;}
</style>
@endpush

@section('content')
<div class="container py-4" style="max-width:1100px">
    <h2 class="section-title mb-4">My <span>Account</span></h2>

    <div class="row g-4">
        <div class="col-lg-3">
            <div class="account-sidebar sticky-top" style="top:80px">
                <div class="account-user-card">
                    @if(Auth::user()->image && file_exists(storage_path('app/public/' . Auth::user()->image)))
                        <img src="{{ asset('storage/' . Auth::user()->image) }}" style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid var(--primary)">
                    @else
                        <div style="width:42px;height:42px;border-radius:50%;background:var(--surface2);border:2px solid var(--primary);display:flex;align-items:center;justify-content:center;color:var(--primary)">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    @endif
                    <div class="overflow-hidden">
                        <div class="fw-bold small text-truncate">{{ Auth::user()->name }}</div>
                        <div class="text-muted text-truncate" style="font-size:.75rem">{{ Auth::user()->email }}</div>
                    </div>
                </div>
                <nav class="nav flex-column py-2">
                    <a class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                        <i class="bi bi-person"></i> My Profile
                    </a>
                    <a class="nav-link {{ request()->routeIs('account.addresses') ? 'active' : '' }}" href="{{ route('account.addresses') }}">
                        <i class="bi bi-geo-alt"></i> My Address
                    </a>
                    <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                        <i class="bi bi-bag"></i> My Orders
                    </a>
                    <a class="nav-link {{ request()->routeIs('account.reviews') ? 'active' : '' }}" href="{{ route('account.reviews') }}">
                        <i class="bi bi-star"></i> Reviews &amp; Rating
                    </a>
                    <a class="nav-link {{ request()->routeIs('account.rewards') ? 'active' : '' }}" href="{{ route('account.rewards') }}">
                        <i class="bi bi-gem"></i> Reward Points
                    </a>
                    <a class="nav-link {{ request()->routeIs('account.wishlist') ? 'active' : '' }}" href="{{ route('account.wishlist') }}">
                        <i class="bi bi-heart"></i> Wishlist
                    </a>
                    <a class="nav-link {{ request()->routeIs('account.cancel-orders') ? 'active' : '' }}" href="{{ route('account.cancel-orders') }}">
                        <i class="bi bi-x-circle"></i> Cancel Order
                    </a>
                    <hr class="border-secondary my-1 mx-3">
                    <a class="nav-link {{ request()->routeIs('account.notifications') ? 'active' : '' }}" href="{{ route('account.notifications') }}">
                        <i class="bi bi-bell"></i> Notifications
                        <span id="sidebarNotifBadge" class="badge rounded-pill bg-danger ms-auto" style="font-size:.65rem;display:none">0</span>
                    </a>
                </nav>
            </div>
        </div>

        <div class="col-lg-9">
            @yield('account-content')
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
fetch('{{ route("account.notifications.unread-count") }}')
    .then(r => r.json())
    .then(data => {
        const badge = document.getElementById('sidebarNotifBadge');
        if (data.count > 0) {
            badge.textContent = data.count;
            badge.style.display = 'inline-block';
        }
    }).catch(() => {});
</script>
@endpush
