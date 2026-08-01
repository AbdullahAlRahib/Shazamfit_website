<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Shazam Fit') | USA Authentic Supplements</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <style>
        :root{--primary:#E8000D;--dark:#0a0a0a;--gold:#FFD700;--surface:#111111;--surface2:#1a1a1a;--text:#f0f0f0;--muted:#aaa;}
        *{box-sizing:border-box;}
        body{background:var(--dark);color:var(--text);font-family:'Barlow',sans-serif;margin:0;}
        h1,h2,h3,.display-font{font-family:'Bebas Neue',sans-serif;letter-spacing:1px;}

        /* Global text visibility fixes */
        .text-muted { color: #aaa !important; }
        .small { font-size: .875rem; }
        p { color: #ccc; }

        /* Navbar */
        .navbar-shazam{background:#000;border-bottom:2px solid var(--primary);}
        .navbar-brand-text{font-family:'Bebas Neue',sans-serif;font-size:1.8rem;color:var(--primary)!important;letter-spacing:2px;text-decoration:none;}
        .navbar-brand-text span{color:#fff;}
        .nav-link{color:#ccc!important;font-weight:600;text-transform:uppercase;font-size:.85rem;letter-spacing:.5px;transition:color .2s;}
        .nav-link:hover,.nav-link:focus{color:var(--primary)!important;}

        /* Categories dropdown */
        .dropdown-menu-dark-custom{background:#0d0d0d!important;border:1px solid #2a2a2a!important;border-top:2px solid var(--primary)!important;min-width:200px;padding:.5rem 0;}
        .dropdown-menu-dark-custom .dropdown-item{color:#ccc;font-size:.85rem;font-weight:600;padding:.45rem 1.2rem;text-transform:uppercase;letter-spacing:.4px;}
        .dropdown-menu-dark-custom .dropdown-item:hover{background:rgba(232,0,13,.15)!important;color:var(--primary)!important;}
        .dropdown-menu-dark-custom .dropdown-divider{border-color:#222;}

        /* Search */
        .search-input{background:#111!important;border:1px solid #333!important;color:#fff!important;border-radius:4px 0 0 4px!important;min-width:200px;}
        .search-input:focus{border-color:var(--primary)!important;box-shadow:none!important;}
        .search-input::placeholder{color:#666!important;}
        .search-btn{background:var(--primary)!important;border:none!important;border-radius:0 4px 4px 0!important;color:#fff!important;}

        /* Buttons */
        .btn-primary{background:var(--primary);border-color:var(--primary);font-weight:700;text-transform:uppercase;letter-spacing:.5px;}
        .btn-primary:hover{background:#c0000b;border-color:#c0000b;}
        .btn-outline-primary{border-color:var(--primary);color:var(--primary);font-weight:600;}
        .btn-outline-primary:hover{background:var(--primary);color:#fff;}

        /* Product cards */
        .product-card{background:var(--surface);border:1px solid #222;border-radius:8px;overflow:hidden;transition:transform .2s,border-color .2s;height:100%;}
        .product-card:hover{transform:translateY(-4px);border-color:var(--primary);}
        .product-img-wrap{height:220px;background:linear-gradient(135deg,#1a1a1a,#2a2a2a);display:flex;align-items:center;justify-content:center;overflow:hidden;}
        .product-img-wrap img{width:100%;height:100%;object-fit:cover;}
        .price-tag{font-size:1.25rem;font-weight:800;color:var(--primary);}
        .price-original{text-decoration:line-through;color:#aaa;font-size:.9rem;}
        .badge-usa{background:#003087;color:#fff;font-size:.65rem;padding:2px 7px;border-radius:3px;font-weight:700;}
        .badge-discount{background:var(--primary);color:#fff;font-size:.7rem;padding:2px 7px;border-radius:3px;font-weight:700;}
        /* Product brand name visibility */
        .product-brand { color: #bbb !important; font-size: .82rem; font-weight: 600; }

        /* Hero */
        .hero{background:linear-gradient(135deg,#0a0a0a 0%,#1a0000 50%,#0a0a0a 100%);min-height:520px;position:relative;overflow:hidden;display:flex;align-items:center;}
        .hero::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(90deg,transparent,transparent 50px,rgba(232,0,13,.03) 50px,rgba(232,0,13,.03) 51px);}
        .hero-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(3rem,8vw,6rem);line-height:1;color:#fff;}
        .hero-title span{color:var(--primary);}

        /* Category pills */
        .category-pill{background:var(--surface);border:1px solid #333;color:#ccc;border-radius:20px;padding:6px 16px;font-size:.85rem;font-weight:600;text-decoration:none;transition:all .2s;display:inline-block;margin:3px;}
        .category-pill:hover,.category-pill.active{background:var(--primary);border-color:var(--primary);color:#fff;}

        /* Misc */
        .section-title{font-family:'Bebas Neue',sans-serif;font-size:2.2rem;letter-spacing:1px;}
        .section-title span{color:var(--primary);}
        .card-dark{background:var(--surface);border:1px solid #222;border-radius:8px;}
        .alert{border-radius:6px;border:none;font-weight:500;}
        .alert-success{background:rgba(25,135,84,.15);color:#75b798;border-left:3px solid #198754;}
        .alert-danger{background:rgba(220,53,69,.15);color:#ea868f;border-left:3px solid var(--primary);}
        .alert-warning{background:rgba(255,193,7,.1);color:#ffc107;border-left:3px solid #ffc107;}
        .form-control,.form-select{background:var(--surface2);border:1px solid #333;color:var(--text);border-radius:6px;}
        .form-control:focus,.form-select:focus{background:var(--surface2);color:var(--text);border-color:var(--primary);box-shadow:0 0 0 .2rem rgba(232,0,13,.15);}
        .form-control::placeholder{color:#555;}
        .form-label{font-weight:600;font-size:.9rem;color:#ccc;}
        .pagination .page-link{background:var(--surface);border-color:#333;color:var(--text);}
        .pagination .page-link:hover{background:var(--primary);border-color:var(--primary);}
        .pagination .active .page-link{background:var(--primary);border-color:var(--primary);}
        ::-webkit-scrollbar{width:6px;}::-webkit-scrollbar-track{background:#111;}::-webkit-scrollbar-thumb{background:var(--primary);border-radius:3px;}
        footer{background:#000;border-top:2px solid #1a1a1a;}

        /* Global AJAX toast */
        #szfToastZone{position:fixed;top:80px;right:16px;z-index:2000;display:flex;flex-direction:column;gap:8px;max-width:340px;}
        .szf-toast{background:var(--surface2);border-left:3px solid var(--primary);border-radius:6px;padding:10px 14px;font-size:.86rem;color:#eee;box-shadow:0 6px 20px rgba(0,0,0,.5);opacity:0;transform:translateX(20px);transition:opacity .2s,transform .2s;}
        .szf-toast.show{opacity:1;transform:translateX(0);}
        .szf-toast.success{border-left-color:#28a745;}
        .szf-toast.error{border-left-color:var(--primary);}
        .btn-loading{position:relative;pointer-events:none;opacity:.75;}
    </style>
    @stack('styles')
</head>
<body>

<div id="szfToastZone"></div>

<nav class="navbar navbar-expand-lg navbar-shazam sticky-top">
    <div class="container">
        <a class="navbar-brand navbar-brand-text" href="{{ route('home') }}">SHAZAM <span>FIT</span></a>

        <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-white fs-4"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto ms-3 align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'text-white' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.index') }}">All Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sales.*') ? 'text-danger fw-bold' : '' }}" href="{{ route('sales.index') }}">
                        🔥 Sales
                    </a>
                </li>

                {{-- Categories Dropdown --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request('category') ? 'text-danger' : '' }}"
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Categories
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark-custom">
                        <li>
                            <a class="dropdown-item {{ !request('category') && request()->routeIs('products.index') ? 'text-danger' : '' }}"
                               href="{{ route('products.index') }}">
                                <i class="bi bi-grid me-2"></i>All Products
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        @php $navCategories = \App\Models\Category::all(); @endphp
                        @foreach($navCategories as $navCat)
                        <li>
                            <a class="dropdown-item {{ request('category') == $navCat->slug ? 'text-danger' : '' }}"
                               href="{{ route('products.index', ['category' => $navCat->slug]) }}">
                                <i class="bi bi-tag me-2"></i>{{ $navCat->name }}
                            </a>
                        </li>
                        @endforeach
                        @if($navCategories->isEmpty())
                        <li><span class="dropdown-item text-muted small">No categories yet</span></li>
                        @endif
                    </ul>
                </li>
            </ul>

            {{-- Search Bar --}}
            <form class="d-flex me-3 my-2 my-lg-0" action="{{ route('products.index') }}" method="GET">
                <div class="input-group">
                    <input class="form-control form-control-sm search-input"
                           type="search" name="search"
                           placeholder="Search supplements..."
                           value="{{ request('search') }}"
                           style="min-width:190px">
                    <button class="btn btn-sm search-btn" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            {{-- Auth --}}
            <ul class="navbar-nav align-items-center gap-2">
                {{-- Cart Icon --}}
                <li class="nav-item">
                    <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                        <i class="bi bi-cart3 fs-5"></i>
                        @php
                            $navCartCount = \App\Models\Cart::where(auth()->check() ? ['user_id' => auth()->id()] : ['session_id' => session()->getId()])->sum('quantity');
                        @endphp
                        <span id="cartBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem;display:{{ $navCartCount > 0 ? 'block' : 'none' }}">{{ $navCartCount }}</span>
                    </a>
                </li>

                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                        @if(Auth::user()->image && file_exists(storage_path('app/public/' . Auth::user()->image)))
                            <img src="{{ asset('storage/' . Auth::user()->image) }}" style="width:28px;height:28px;border-radius:50%;object-fit:cover;border:1.5px solid var(--primary)">
                        @else
                            <i class="bi bi-person-circle"></i>
                        @endif
                        <span>{{ Auth::user()->name }}</span>
                        <span id="navNotifDot" class="rounded-circle" style="width:7px;height:7px;background:var(--primary);display:none"></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark-custom dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('account.index') }}"><i class="bi bi-person-gear me-2"></i>My Account</a></li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('account.notifications') }}">
                                <i class="bi bi-bell me-2"></i>Notifications
                                <span id="navNotifBadge" class="badge rounded-pill bg-danger ms-auto" style="font-size:.65rem;display:none">0</span>
                            </a>
                        </li>
                        @if(Auth::user()->is_admin)
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" style="color:var(--gold)" href="{{ route('admin.products.index') }}"><i class="bi bi-speedometer2 me-2"></i>Admin Panel</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                <li class="nav-item"><a class="btn btn-primary btn-sm px-3" href="{{ route('register') }}">Sign Up</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="container" style="max-width:1200px">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mt-3">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
    @endif
</div>

@yield('content')

<footer class="mt-5 py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <a class="navbar-brand-text fs-2" href="{{ route('home') }}">SHAZAM <span style="color:#fff">FIT</span></a>
                <p style="color:#bbb;margin-top:.75rem;font-size:.9rem;line-height:1.7">Bangladesh's most trusted source for authentic USA-imported food supplements. 100% genuine products, priced in BDT.</p>
                <div class="d-flex gap-2 mt-3">
                    <a href="#" class="btn btn-outline-secondary btn-sm"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-secondary btn-sm"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-outline-secondary btn-sm"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-md-2">
                <h6 class="text-uppercase fw-bold mb-3" style="color:var(--primary);font-size:.8rem;letter-spacing:1px">Shop</h6>
                @foreach(\App\Models\Category::all() as $footerCat)
                <a href="{{ route('products.index', ['category' => $footerCat->slug]) }}"
                   style="color:#bbb;font-size:.9rem;font-weight:500;display:block;margin-bottom:.4rem;text-decoration:none;transition:color .2s"
                   onmouseover="this.style.color='#E8000D'" onmouseout="this.style.color='#bbb'">
                   {{ $footerCat->name }}
                </a>
                @endforeach
            </div>
            <div class="col-md-3">
                <h6 class="text-uppercase fw-bold mb-3" style="color:var(--primary);font-size:.8rem;letter-spacing:1px">Contact Us</h6>
                <p style="color:#bbb;font-size:.9rem;margin-bottom:.4rem"><i class="bi bi-geo-alt me-2" style="color:var(--primary)"></i>Dhaka, Bangladesh</p>
                <p style="color:#bbb;font-size:.9rem;margin-bottom:.4rem"><i class="bi bi-telephone me-2" style="color:var(--primary)"></i>+880 1700-000000</p>
                <p style="color:#bbb;font-size:.9rem;margin-bottom:.4rem"><i class="bi bi-envelope me-2" style="color:var(--primary)"></i>info@shazamfit.com</p>
                <p style="color:#bbb;font-size:.9rem;margin-bottom:0"><i class="bi bi-clock me-2" style="color:var(--primary)"></i>Sat–Thu: 10AM–8PM</p>
            </div>
            <div class="col-md-3">
                <h6 class="text-uppercase fw-bold mb-3" style="color:var(--primary);font-size:.8rem;letter-spacing:1px">Why Shazam Fit?</h6>
                <p style="color:#bbb;font-size:.9rem;margin-bottom:.4rem"><i class="bi bi-shield-check me-2 text-success"></i>100% USA Authentic</p>
                <p style="color:#bbb;font-size:.9rem;margin-bottom:.4rem"><i class="bi bi-truck me-2 text-info"></i>Fast Delivery Nationwide</p>
                <p style="color:#bbb;font-size:.9rem;margin-bottom:.4rem"><i class="bi bi-cash me-2" style="color:var(--gold)"></i>Priced in BDT</p>
                <p style="color:#bbb;font-size:.9rem;margin-bottom:.4rem"><i class="bi bi-headset me-2" style="color:var(--primary)"></i>Expert Support</p>
                <p style="color:#bbb;font-size:.9rem;margin-bottom:0"><i class="bi bi-arrow-repeat me-2 text-warning"></i>Easy Returns</p>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center mb-0" style="color:#888;font-size:.85rem">&copy; {{ date('Y') }} Shazam Fit. All rights reserved.</p>
    </div>
</footer>

@include('components.chat-widget')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ─────────────────────────────────────────────────────────────
// Global AJAX helpers used across cart, product, and checkout pages
// ─────────────────────────────────────────────────────────────
const SZF_CSRF = document.querySelector('meta[name="csrf-token"]').content;

function szfToast(message, type = 'success') {
    const zone = document.getElementById('szfToastZone');
    const el = document.createElement('div');
    el.className = 'szf-toast ' + type;
    el.textContent = message;
    zone.appendChild(el);
    requestAnimationFrame(() => el.classList.add('show'));
    setTimeout(() => {
        el.classList.remove('show');
        setTimeout(() => el.remove(), 200);
    }, 2600);
}

async function szfFetch(url, options = {}) {
    const res = await fetch(url, {
        ...options,
        headers: {
            'X-CSRF-TOKEN': SZF_CSRF,
            'Accept': 'application/json',
            ...(options.headers || {}),
        },
    });
    let data = {};
    try { data = await res.json(); } catch (e) { /* no body */ }
    return { ok: res.ok, status: res.status, data };
}

function updateCartBadge(count) {
    const badge = document.getElementById('cartBadge');
    if (typeof count === 'number') {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'block' : 'none';
        return;
    }
    fetch('{{ route("cart.count") }}')
        .then(r => r.json())
        .then(data => updateCartBadge(data.count))
        .catch(() => {});
}
updateCartBadge();

// Turns any "Add to Cart" <form action="cart.add"> into a fetch-based AJAX submit.
// Just call szfEnableAjaxCart() after page-specific markup is in the DOM.
function szfEnableAjaxCart(root = document) {
    root.querySelectorAll('form.js-add-to-cart').forEach(form => {
        if (form.dataset.ajaxBound) return;
        form.dataset.ajaxBound = '1';
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const originalHtml = btn ? btn.innerHTML : null;
            if (btn) {
                btn.classList.add('btn-loading');
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
                btn.disabled = true;
            }

            const { ok, data } = await szfFetch(form.action, {
                method: 'POST',
                body: new FormData(form),
            });

            if (ok && data.success !== false) {
                szfToast(data.message || 'Added to cart!', 'success');
                updateCartBadge(data.cart_count);
            } else {
                szfToast(data.message || 'Something went wrong.', 'error');
            }

            if (btn) {
                btn.classList.remove('btn-loading');
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            }
        });
    });
}
document.addEventListener('DOMContentLoaded', () => szfEnableAjaxCart());

// Generic wishlist heart-toggle buttons — used on out-of-stock product cards
function szfEnableWishlistButtons(root = document) {
    root.querySelectorAll('.js-wishlist-toggle').forEach(btn => {
        if (btn.dataset.wishlistBound) return;
        btn.dataset.wishlistBound = '1';
        btn.addEventListener('click', async function () {
            const productId = this.dataset.productId;
            const isWishlisted = this.classList.contains('is-wishlisted');
            this.disabled = true;

            const { ok, data } = isWishlisted
                ? await szfFetch(`{{ url('/wishlist') }}/${productId}`, { method: 'DELETE' })
                : await szfFetch('{{ route("wishlist.store") }}', {
                    method: 'POST',
                    body: new URLSearchParams({ product_id: productId }),
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                });

            this.disabled = false;
            if (ok) {
                this.classList.toggle('is-wishlisted', data.wishlisted);
                const icon = this.querySelector('i');
                if (icon) icon.className = data.wishlisted ? 'bi bi-heart-fill me-1' : 'bi bi-heart me-1';
                const label = this.querySelector('.wishlist-label');
                if (label) label.textContent = data.wishlisted ? 'Wishlisted' : 'Notify Me';
                szfToast(data.message, 'success');
            } else {
                szfToast('Something went wrong.', 'error');
            }
        });
    });
}
document.addEventListener('DOMContentLoaded', () => szfEnableWishlistButtons());

@auth
function updateNotifBadge() {
    fetch('{{ route("account.notifications.unread-count") }}')
        .then(r => r.json())
        .then(data => {
            const badge = document.getElementById('navNotifBadge');
            const dot = document.getElementById('navNotifDot');
            if (badge) { badge.textContent = data.count; badge.style.display = data.count > 0 ? 'inline-block' : 'none'; }
            if (dot) { dot.style.display = data.count > 0 ? 'inline-block' : 'none'; }
        }).catch(() => {});
}
updateNotifBadge();
@endauth
</script>
@stack('scripts')
</body>
</html>
