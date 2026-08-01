@extends('layouts.app')
@section('title', 'Sales')

@section('content')
<div class="container py-4" style="max-width:1200px">

    {{-- Page Header --}}
    <div class="text-center mb-5">
        <h1 class="section-title" style="font-size:3rem">🔥 <span>SHAZAM FIT</span> SALES</h1>
        <p class="text-muted">Exclusive deals on authentic USA supplements</p>
    </div>

    {{-- Active Sales --}}
    @if($activeSales->isEmpty() && $upcomingSales->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-tags" style="font-size:4rem;color:#333"></i>
            <h4 class="mt-3 text-muted">No active sales right now</h4>
            <p class="text-muted">Check back soon for exclusive deals!</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">Browse All Products</a>
        </div>
    @endif

    @foreach($activeSales as $sale)
    <div class="mb-5">
        {{-- Sale Banner --}}
        <div class="sale-banner mb-4 p-4 rounded position-relative overflow-hidden"
             style="background:linear-gradient(135deg,#1a0000,#2a0808);border:1px solid {{ $sale->badge_color }};border-left:4px solid {{ $sale->badge_color }}">

            @if($sale->banner_image)
            <img src="{{ asset('storage/'.$sale->banner_image) }}"
                 style="position:absolute;right:0;top:0;height:100%;width:40%;object-fit:cover;opacity:.15">
            @endif

            <div class="position-relative">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <span class="badge mb-2 px-3 py-2" style="background:{{ $sale->badge_color }};font-size:.9rem">
                            {{ $sale->badge_label }}
                        </span>
                        <h2 style="font-family:'Bebas Neue';font-size:2.2rem;letter-spacing:1px;margin:0">
                            {{ $sale->name }}
                        </h2>
                        @if($sale->description)
                        <p class="text-muted mb-0 mt-1">{{ $sale->description }}</p>
                        @endif
                        <div class="mt-2">
                            @if($sale->discount_type === 'percentage')
                            <span class="badge" style="background:rgba(255,200,0,.15);color:#ffc107;font-size:1rem;padding:6px 14px">
                                Up to {{ $sale->discount_value }}% OFF
                            </span>
                            @else
                            <span class="badge" style="background:rgba(255,200,0,.15);color:#ffc107;font-size:1rem;padding:6px 14px">
                                ৳{{ number_format($sale->discount_value) }} OFF
                            </span>
                            @endif
                        </div>
                    </div>

                    {{-- Countdown Timer --}}
                    @if($sale->show_countdown)
                    <div class="text-center">
                        <div class="small text-muted mb-2">⏰ Sale ends in:</div>
                        <div class="d-flex gap-2" id="countdown-{{ $sale->id }}">
                            <div class="countdown-box">
                                <div class="countdown-num" id="cd-days-{{ $sale->id }}">00</div>
                                <div class="countdown-label">Days</div>
                            </div>
                            <div class="countdown-sep">:</div>
                            <div class="countdown-box">
                                <div class="countdown-num" id="cd-hrs-{{ $sale->id }}">00</div>
                                <div class="countdown-label">Hrs</div>
                            </div>
                            <div class="countdown-sep">:</div>
                            <div class="countdown-box">
                                <div class="countdown-num" id="cd-min-{{ $sale->id }}">00</div>
                                <div class="countdown-label">Min</div>
                            </div>
                            <div class="countdown-sep">:</div>
                            <div class="countdown-box">
                                <div class="countdown-num" id="cd-sec-{{ $sale->id }}">00</div>
                                <div class="countdown-label">Sec</div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sale Products --}}
        @php $saleProducts = $sale->products()->where('is_active', true)->get(); @endphp
        @if($saleProducts->isEmpty())
            <p class="text-muted text-center">No products in this sale yet.</p>
        @else
        <div class="row g-3">
            @foreach($saleProducts as $product)
            @php
                $salePrice   = $sale->getDiscountedPrice($product->effective_price);
                $origPrice   = $product->effective_price;
                $discLabel   = $sale->getDiscountLabel($origPrice);
            @endphp
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card h-100 position-relative">
                    {{-- Sale Badge --}}
                    <span class="position-absolute badge px-2 py-1"
                          style="top:8px;left:8px;background:{{ $sale->badge_color }};font-size:.7rem;z-index:2">
                        🔥 {{ $discLabel }}
                    </span>

                    <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                        <div class="product-img-wrap">
                            @if($product->image && file_exists(public_path($product->image)))
                                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                            @else
                                <i class="bi bi-box" style="font-size:3rem;color:#333"></i>
                            @endif
                        </div>
                        <div class="p-3">
                            <div class="small text-muted mb-1">{{ $product->brand }}</div>
                            <div class="fw-bold text-white mb-2" style="font-size:.9rem;line-height:1.3">
                                {{ Str::limit($product->name, 40) }}
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="price-tag" style="font-size:1.1rem">৳{{ number_format($salePrice) }}</span>
                                <span class="price-original small">৳{{ number_format($origPrice) }}</span>
                            </div>
                        </div>
                    </a>
                    <div class="px-3 pb-3">
                        @if($product->stock > 0)
                        <button class="btn btn-primary btn-sm w-100 ajax-add-cart"
                                data-product="{{ $product->id }}" data-qty="1">
                            <i class="bi bi-cart-plus me-1"></i>Add to Cart
                        </button>
                        @else
                        <button class="btn btn-secondary btn-sm w-100" disabled>Out of Stock</button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        @if(!$loop->last)<hr class="my-5" style="border-color:#222">@endif
    </div>
    @endforeach

    {{-- Upcoming Sales --}}
    @if($upcomingSales->isNotEmpty())
    <div class="mt-5">
        <h3 class="section-title mb-4">⏳ <span>Upcoming</span> Sales</h3>
        <div class="row g-3">
            @foreach($upcomingSales as $sale)
            <div class="col-md-4">
                <div class="card-dark p-4 text-center" style="border:1px solid {{ $sale->badge_color }}33">
                    <span class="badge mb-2 px-3 py-2" style="background:{{ $sale->badge_color }}">{{ $sale->badge_label }}</span>
                    <h5 style="font-family:'Bebas Neue';font-size:1.4rem">{{ $sale->name }}</h5>
                    <p class="text-muted small">{{ $sale->description }}</p>
                    <div class="mt-2 p-2 rounded" style="background:#222">
                        <div class="small text-muted">Starts</div>
                        <div class="fw-bold" style="color:{{ $sale->badge_color }}">
                            {{ $sale->start_date->format('d M Y, h:i A') }}
                        </div>
                    </div>
                    @if($sale->discount_type === 'percentage')
                    <div class="mt-2 small text-warning">Up to {{ $sale->discount_value }}% OFF</div>
                    @else
                    <div class="mt-2 small text-warning">৳{{ number_format($sale->discount_value) }} OFF</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection

@push('styles')
<style>
.countdown-box{background:#111;border:1px solid #333;border-radius:6px;padding:6px 10px;min-width:52px;text-align:center}
.countdown-num{font-family:'Bebas Neue';font-size:1.6rem;line-height:1;color:#fff}
.countdown-label{font-size:.6rem;color:#666;text-transform:uppercase;letter-spacing:1px}
.countdown-sep{font-size:1.6rem;font-family:'Bebas Neue';color:#555;display:flex;align-items:center;padding-bottom:12px}
</style>
@endpush

@push('scripts')
<script>
// Countdown timers
const sales = @json($activeSales->map(fn($s) => ['id' => $s->id, 'end' => $s->end_date->timestamp * 1000, 'show' => $s->show_countdown]));

sales.forEach(sale => {
    if (!sale.show) return;
    const tick = () => {
        const diff = sale.end - Date.now();
        if (diff <= 0) {
            document.getElementById('countdown-' + sale.id)?.closest('.sale-banner')?.remove();
            return;
        }
        const d = Math.floor(diff / 86400000);
        const h = Math.floor((diff % 86400000) / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        const pad = n => String(n).padStart(2,'0');
        document.getElementById('cd-days-' + sale.id).textContent = pad(d);
        document.getElementById('cd-hrs-'  + sale.id).textContent = pad(h);
        document.getElementById('cd-min-'  + sale.id).textContent = pad(m);
        document.getElementById('cd-sec-'  + sale.id).textContent = pad(s);
    };
    tick();
    setInterval(tick, 1000);
});

// AJAX Add to Cart
document.querySelectorAll('.ajax-add-cart').forEach(btn => {
    btn.addEventListener('click', function() {
        const pid = this.dataset.product;
        const qty = this.dataset.qty;
        const b   = this;
        b.disabled = true;
        b.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            },
            body: JSON.stringify({ product_id: pid, quantity: qty })
        })
        .then(r => r.json())
        .then(data => {
            b.disabled = false;
            b.innerHTML = '<i class="bi bi-check-circle me-1"></i>Added!';
            setTimeout(() => b.innerHTML = '<i class="bi bi-cart-plus me-1"></i>Add to Cart', 2000);
            if (data.cart_count !== undefined) {
                const badge = document.getElementById('cartBadge');
                if (badge) {
                    badge.textContent = data.cart_count;
                    badge.style.display = data.cart_count > 0 ? 'inline' : 'none';
                }
            }
        })
        .catch(() => {
            b.disabled = false;
            b.innerHTML = '<i class="bi bi-cart-plus me-1"></i>Add to Cart';
        });
    });
});
</script>
@endpush
