@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="container py-4" style="max-width:1200px">

    {{-- Breadcrumb --}}
    <nav class="mb-4">
        <ol class="breadcrumb" style="background:none;padding:0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-muted text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-muted text-decoration-none">Products</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('products.index', ['category' => $product->category->slug]) }}"
                   class="text-muted text-decoration-none">{{ $product->category->name }}</a>
            </li>
            <li class="breadcrumb-item active text-muted">{{ \Str::limit($product->name, 30) }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        {{-- Product Image --}}
        <div class="col-md-5">
            <div class="card-dark p-3">
                <div style="height:400px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#1a1a1a,#2a2a2a);border-radius:6px;overflow:hidden">
                    @if($product->image && file_exists(public_path($product->image)))
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                             style="max-height:100%;max-width:100%;object-fit:contain">
                    @else
                        <i class="bi bi-box" style="font-size:8rem;color:#333"></i>
                    @endif
                </div>
                <div class="d-flex gap-2 mt-2 flex-wrap">
                    <span class="badge-usa">🇺🇸 Imported from USA</span>
                    @if($product->discount_price)<span class="badge-discount">ON SALE</span>@endif
                </div>
            </div>
        </div>

        {{-- Product Details --}}
        <div class="col-md-7">
            <div style="color:#bbb;font-size:.9rem;font-weight:600;margin-bottom:.3rem">{{ $product->brand }} · {{ $product->category->name }}</div>
            <h1 style="font-family:'Bebas Neue';font-size:2rem;letter-spacing:1px;line-height:1.2">{{ $product->name }}</h1>

            @if($product->reviews_count > 0)
            <div class="d-flex align-items-center gap-2 mt-1">
                <span>
                    @for($i=1;$i<=5;$i++)
                        <i class="bi {{ $i <= round($product->average_rating) ? 'bi-star-fill' : 'bi-star' }}" style="color:var(--gold);font-size:.85rem"></i>
                    @endfor
                </span>
                <span class="text-muted small">{{ $product->average_rating }} ({{ $product->reviews_count }} review{{ $product->reviews_count > 1 ? 's' : '' }})</span>
            </div>
            @endif

            <div class="d-flex align-items-baseline gap-3 my-3">
                <span class="price-tag" style="font-size:2rem">৳{{ number_format($product->effective_price) }}</span>
                @if($product->discount_price)
                <span class="price-original" style="font-size:1.1rem">৳{{ number_format($product->price) }}</span>
                <span class="badge-discount">Save ৳{{ number_format($product->price - $product->discount_price) }}</span>
                @endif
            </div>

            <div class="d-flex flex-wrap gap-2 mb-4">
                @if($product->weight)
                <span class="badge bg-secondary"><i class="bi bi-box-seam me-1"></i>{{ $product->weight }}</span>
                @endif
                @if($product->flavor)
                <span class="badge bg-secondary"><i class="bi bi-droplet me-1"></i>{{ $product->flavor }}</span>
                @endif
                @if($product->stock > 10)
                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>In Stock ({{ $product->stock }} left)</span>
                @elseif($product->stock > 0)
                <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-circle me-1"></i>Low Stock ({{ $product->stock }} left)</span>
                @else
                <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Out of Stock</span>
                @endif
            </div>

            @if($product->description)
            <p class="mb-4" style="color:#bbb;line-height:1.7">{{ $product->description }}</p>
            @endif

            @if($product->stock > 0)
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <label class="form-label mb-0 text-muted small">Quantity:</label>
                    <div class="d-flex align-items-center gap-1">
                        <button type="button" onclick="adjustQty(-1)" class="btn btn-outline-secondary btn-sm px-2"><i class="bi bi-dash"></i></button>
                        <input type="number" id="qtyInput" value="1" min="1" max="{{ $product->stock }}" class="form-control form-control-sm text-center" style="width:60px">
                        <button type="button" onclick="adjustQty(1)" class="btn btn-outline-secondary btn-sm px-2"><i class="bi bi-plus"></i></button>
                    </div>
                    <span class="text-muted small">({{ $product->stock }} available)</span>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    @auth
                    <form method="POST" action="{{ route('cart.add') }}" id="cartForm" class="js-add-to-cart">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" id="cartQty" value="1">
                        <button type="submit" class="btn btn-outline-primary btn-lg px-4">
                            <i class="bi bi-cart-plus me-2"></i>Add to Cart
                        </button>
                    </form>
                    <a href="{{ route('orders.checkout') }}" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-bag-check me-2"></i>Buy Now
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-bag me-2"></i>Login to Order
                    </a>
                    @endauth
                </div>
            </div>
            @else
            <div class="mb-4">
                <button class="btn btn-secondary btn-lg px-4 mb-2" disabled>Out of Stock</button>
                <div>
                    @auth
                    <button type="button" id="wishlistBtn" data-product-id="{{ $product->id }}"
                            class="btn {{ $isWishlisted ? 'btn-primary' : 'btn-outline-primary' }} btn-sm px-3">
                        <i class="bi {{ $isWishlisted ? 'bi-heart-fill' : 'bi-heart' }} me-1"></i>
                        <span id="wishlistBtnText">{{ $isWishlisted ? 'Wishlisted' : 'Notify Me When Available' }}</span>
                    </button>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm px-3">
                        <i class="bi bi-heart me-1"></i>Login to Get Notified
                    </a>
                    @endauth
                </div>
            </div>
            @endif

            <div class="card-dark p-3">
                <div class="row g-3 text-center">
                    <div class="col-4">
                        <i class="bi bi-shield-check text-success fs-5"></i>
                        <div class="small text-muted mt-1">100% Authentic</div>
                    </div>
                    <div class="col-4">
                        <i class="bi bi-truck text-info fs-5"></i>
                        <div class="small text-muted mt-1">Fast Delivery</div>
                    </div>
                    <div class="col-4">
                        <i class="bi bi-arrow-repeat text-warning fs-5"></i>
                        <div class="small text-muted mt-1">Easy Returns</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if($related->count())
    <div class="mt-5">
        <h3 class="section-title mb-4">Related <span>Products</span></h3>
        <div class="row g-3">
            @foreach($related as $r)
            <div class="col-6 col-md-3">
                <div class="product-card h-100">
                    <a href="{{ route('products.show', $r->slug) }}" class="text-decoration-none">
                        <div class="product-img-wrap">
                            @if($r->image && file_exists(public_path($r->image)))
                                <img src="{{ asset($r->image) }}" alt="{{ $r->name }}">
                            @else
                                <i class="bi bi-box" style="font-size:3rem;color:#333"></i>
                            @endif
                        </div>
                    </a>
                    <div class="p-3">
                        <div class="text-muted small mb-1">{{ $r->brand }}</div>
                        <a href="{{ route('products.show', $r->slug) }}" class="text-decoration-none text-white">
                            <h6 class="mb-2" style="font-size:.85rem">{{ \Str::limit($r->name, 40) }}</h6>
                        </a>
                        <div class="price-tag">৳{{ number_format($r->effective_price) }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Customer Reviews --}}
    <div class="mt-5">
        <h4 class="section-title mb-4">Customer <span>Reviews</span></h4>
        @forelse($reviews as $review)
        <div class="card-dark p-3 mb-3">
            <div class="d-flex justify-content-between align-items-start mb-1">
                <div class="fw-bold small">{{ $review->user->name ?? 'Customer' }}</div>
                <span class="text-muted" style="font-size:.75rem">{{ $review->created_at->format('d M Y') }}</span>
            </div>
            <div class="mb-2">
                @for($i=1;$i<=5;$i++)
                    <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}" style="color:var(--gold);font-size:.8rem"></i>
                @endfor
            </div>
            @if($review->comment)
            <p class="small mb-2">{{ $review->comment }}</p>
            @endif
            @if($review->images)
            <div class="d-flex gap-2 mb-2 flex-wrap">
                @foreach($review->images as $img)
                <img src="{{ asset('storage/' . $img) }}" style="width:56px;height:56px;object-fit:cover;border-radius:6px">
                @endforeach
            </div>
            @endif
            @if($review->hasReply())
            <div class="p-2 rounded" style="background:rgba(232,0,13,.06);border-left:3px solid var(--primary)">
                <div class="small fw-bold" style="color:var(--primary)">Shazam Fit replied</div>
                <p class="small mb-0 text-muted">{{ $review->admin_reply }}</p>
            </div>
            @endif
        </div>
        @empty
        <p class="text-muted small">No reviews yet for this product. Be the first to review it after your order is delivered!</p>
        @endforelse
    </div>

</div>

@push('scripts')
<script>
function adjustQty(delta) {
    const input = document.getElementById('qtyInput');
    const max = parseInt(input.max);
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > max) val = max;
    input.value = val;
    const cartQty = document.getElementById('cartQty');
    if (cartQty) cartQty.value = val;
}
document.getElementById('qtyInput')?.addEventListener('change', function() {
    const cartQty = document.getElementById('cartQty');
    if (cartQty) cartQty.value = this.value;
});

document.getElementById('wishlistBtn')?.addEventListener('click', async function () {
    const productId = this.dataset.productId;
    const isWishlisted = this.classList.contains('btn-primary');
    const icon = this.querySelector('i');
    const text = document.getElementById('wishlistBtnText');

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
        this.classList.toggle('btn-primary', data.wishlisted);
        this.classList.toggle('btn-outline-primary', !data.wishlisted);
        icon.className = data.wishlisted ? 'bi bi-heart-fill me-1' : 'bi bi-heart me-1';
        text.textContent = data.wishlisted ? 'Wishlisted' : 'Notify Me When Available';
        szfToast(data.message, 'success');
    } else {
        szfToast('Something went wrong.', 'error');
    }
});
</script>
@endpush
@endsection
