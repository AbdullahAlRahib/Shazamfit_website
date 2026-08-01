@extends('layouts.app')
@section('title', 'Home')

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="mb-3">
                    <span class="badge-usa me-2">🇺🇸 AUTHENTIC USA</span>
                    <span class="badge bg-secondary">PRICED IN BDT</span>
                </div>
                <div class="hero-title mb-3">
                    POWER YOUR<br><span>FITNESS</span><br>JOURNEY
                </div>
                <p class="mb-4" style="color:#aaa;font-size:1.05rem;max-width:500px">
                    Bangladesh's most trusted source for 100% authentic USA-imported protein, creatine &amp; performance supplements — all priced in BDT.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-bag me-2"></i>Shop Now
                    </a>
                    @if($categories->isNotEmpty())
                    <a href="{{ route('products.index', ['category' => $categories->first()->slug]) }}"
                       class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-lightning me-2"></i>{{ $categories->first()->name }}
                    </a>
                    @endif
                </div>
                <div class="row mt-4 g-3" style="max-width:450px">
                    <div class="col-4">
                        <div style="border-left:2px solid var(--primary);padding-left:12px">
                            <div style="font-family:'Bebas Neue';font-size:1.5rem;color:var(--gold)">100%</div>
                            <div class="text-muted small">Authentic</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div style="border-left:2px solid var(--primary);padding-left:12px">
                            <div style="font-family:'Bebas Neue';font-size:1.5rem;color:var(--gold)">50+</div>
                            <div class="text-muted small">Products</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div style="border-left:2px solid var(--primary);padding-left:12px">
                            <div style="font-family:'Bebas Neue';font-size:1.5rem;color:var(--gold)">BDT</div>
                            <div class="text-muted small">Pricing</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <div style="font-size:12rem;line-height:1;opacity:.06;font-family:'Bebas Neue';color:var(--primary);user-select:none">FIT</div>
            </div>
        </div>
    </div>
</section>

{{-- RECOMMENDED FOR YOU --}}
@if($recommendedProducts->isNotEmpty())
<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Recommended <span>For You</span></h2>
            <div class="d-none d-md-flex gap-2">
                <button type="button" class="reco-nav-btn" id="recoPrevBtn" aria-label="Previous">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button type="button" class="reco-nav-btn" id="recoNextBtn" aria-label="Next">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>

        <div class="reco-carousel-wrap">
            <div class="reco-carousel-track" id="recoCarouselTrack">
                @foreach($recommendedProducts as $product)
                <div class="reco-carousel-item">
                    <div class="product-card h-100 d-flex flex-column">
                        <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                            <div class="product-img-wrap position-relative">
                                @if($product->image && file_exists(public_path($product->image)))
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-box" style="font-size:4rem;color:#333"></i>
                                    </div>
                                @endif
                                @if($product->discount_price)
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge-discount">-{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%</span>
                                </div>
                                @endif
                                <div class="position-absolute top-0 start-0 m-2"><span class="badge-usa">🇺🇸 USA</span></div>
                            </div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div style="color:#bbb;font-size:.82rem;font-weight:600;margin-bottom:.3rem">{{ $product->brand }}</div>
                            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-white flex-grow-1">
                                <h6 class="mb-1" style="font-size:.88rem;line-height:1.3">{{ \Str::limit($product->name, 45) }}</h6>
                            </a>
                            @if($product->reviews_count > 0)
                            <div class="mb-2" style="font-size:.78rem;color:var(--gold)">
                                <i class="bi bi-star-fill"></i> {{ number_format($product->reviews_avg_rating ?? $product->average_rating, 1) }}
                                <span class="text-muted">({{ $product->reviews_count }})</span>
                            </div>
                            @endif
                            <div class="d-flex align-items-baseline gap-2 mb-3">
                                <span class="price-tag">৳{{ number_format($product->effective_price) }}</span>
                                @if($product->discount_price)
                                <span class="price-original">৳{{ number_format($product->price) }}</span>
                                @endif
                            </div>
                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary btn-sm w-100 mt-auto">
                                <i class="bi bi-eye me-1"></i>View Product
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<style>
    .reco-carousel-wrap { position: relative; }
    .reco-carousel-track {
        display: flex;
        gap: 1rem;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        padding-bottom: .5rem;
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    .reco-carousel-track::-webkit-scrollbar { display: none; }
    .reco-carousel-item {
        flex: 0 0 calc(25% - .75rem);
        scroll-snap-align: start;
    }
    @media (max-width: 992px) {
        .reco-carousel-item { flex: 0 0 calc(50% - .5rem); }
    }
    @media (max-width: 576px) {
        .reco-carousel-item { flex: 0 0 82%; }
    }
    .reco-nav-btn {
        width: 38px; height: 38px; border-radius: 50%;
        background: var(--surface); border: 1px solid #2a2a2a; color: #fff;
        display: flex; align-items: center; justify-content: center;
        transition: all .15s;
    }
    .reco-nav-btn:hover { background: var(--primary); border-color: var(--primary); }
</style>

<script>
(function () {
    const track = document.getElementById('recoCarouselTrack');
    const prevBtn = document.getElementById('recoPrevBtn');
    const nextBtn = document.getElementById('recoNextBtn');
    if (!track || !prevBtn || !nextBtn) return;

    function cardStep() {
        const item = track.querySelector('.reco-carousel-item');
        if (!item) return track.clientWidth;
        const style = getComputedStyle(track);
        const gap = parseFloat(style.columnGap || style.gap || 16);
        return item.getBoundingClientRect().width + gap;
    }

    prevBtn.addEventListener('click', () => track.scrollBy({ left: -cardStep(), behavior: 'smooth' }));
    nextBtn.addEventListener('click', () => track.scrollBy({ left: cardStep(), behavior: 'smooth' }));
})();
</script>
@endif

{{-- CATEGORIES --}}
@if($categories->isNotEmpty())
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-4">Shop By <span>Category</span></h2>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            @foreach($categories as $cat)
            <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="category-pill">
                <i class="bi bi-tag me-1"></i>{{ $cat->name }}
                <span class="ms-1 text-muted small">({{ $cat->products()->where('is_active', true)->count() }})</span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- FEATURED PRODUCTS --}}
<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Featured <span>Products</span></h2>
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm">
                View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if($featuredProducts->isNotEmpty())
        <div class="row g-3">
            @foreach($featuredProducts as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card h-100 d-flex flex-column">
                    <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                        <div class="product-img-wrap position-relative">
                            @if($product->image && file_exists(public_path($product->image)))
                                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-box" style="font-size:4rem;color:#333"></i>
                                </div>
                            @endif
                            @if($product->discount_price)
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge-discount">-{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%</span>
                            </div>
                            @endif
                            <div class="position-absolute top-0 start-0 m-2"><span class="badge-usa">🇺🇸 USA</span></div>
                            @if($product->stock == 0)
                            <div class="position-absolute bottom-0 start-0 end-0 text-center"
                                 style="background:rgba(0,0,0,.75);padding:4px;font-size:.75rem;font-weight:700;color:#ff6b6b">
                                OUT OF STOCK
                            </div>
                            @endif
                        </div>
                    </a>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div style="color:#bbb;font-size:.82rem;font-weight:600;margin-bottom:.3rem">{{ $product->brand }}</div>
                        <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-white flex-grow-1">
                            <h6 class="mb-2" style="font-size:.88rem;line-height:1.3">{{ \Str::limit($product->name, 45) }}</h6>
                        </a>
                        <div class="d-flex align-items-baseline gap-2 mb-3">
                            <span class="price-tag">৳{{ number_format($product->effective_price) }}</span>
                            @if($product->discount_price)
                            <span class="price-original">৳{{ number_format($product->price) }}</span>
                            @endif
                        </div>
                        @if($product->stock > 0)
                        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary btn-sm w-100 mt-auto">
                            <i class="bi bi-eye me-1"></i>View Product
                        </a>
                        @else
                        <button class="btn btn-secondary btn-sm w-100 mt-auto" disabled>Out of Stock</button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-bag" style="font-size:4rem;color:#333"></i>
            <h4 class="mt-3" style="font-family:'Bebas Neue';font-size:1.8rem">No Products Yet</h4>
            <p class="text-muted">Check back soon — products are being added.</p>
        </div>
        @endif
    </div>
</section>

{{-- WHY US --}}
<section class="py-5 mt-3" style="background:var(--surface);border-top:1px solid #2a2a2a;border-bottom:1px solid #2a2a2a">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3">
                <i class="bi bi-shield-check-fill" style="font-size:2.5rem;color:var(--primary)"></i>
                <h6 class="mt-2 mb-1" style="font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:1px;color:#fff">100% AUTHENTIC</h6>
                <p style="color:#bbb;font-size:.88rem;margin:0">Genuine USA imports only</p>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-truck-front-fill" style="font-size:2.5rem;color:var(--primary)"></i>
                <h6 class="mt-2 mb-1" style="font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:1px;color:#fff">FAST DELIVERY</h6>
                <p style="color:#bbb;font-size:.88rem;margin:0">Nationwide Bangladesh</p>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-currency-exchange" style="font-size:2.5rem;color:var(--primary)"></i>
                <h6 class="mt-2 mb-1" style="font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:1px;color:#fff">BDT PRICING</h6>
                <p style="color:#bbb;font-size:.88rem;margin:0">Best rates in Bangladesh</p>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-headset" style="font-size:2.5rem;color:var(--primary)"></i>
                <h6 class="mt-2 mb-1" style="font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:1px;color:#fff">EXPERT SUPPORT</h6>
                <p style="color:#bbb;font-size:.88rem;margin:0">Supplement guidance</p>
            </div>
        </div>
    </div>
</section>

@endsection
