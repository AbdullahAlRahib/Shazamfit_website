@extends('layouts.app')
@section('title', 'Products')

@section('content')
<div class="container py-4" style="max-width:1200px">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="section-title mb-1">
                @if(request('category'))
                    @php $activeCat = $categories->firstWhere('slug', request('category')); @endphp
                    {{ $activeCat ? $activeCat->name : 'Products' }} <span>Products</span>
                @elseif(request('search'))
                    Search <span>Results</span>
                @else
                    All <span>Products</span>
                @endif
            </h2>
            <p class="text-muted small mb-0">{{ $products->total() }} product{{ $products->total() != 1 ? 's' : '' }} found</p>
        </div>
        <div class="d-flex gap-2 align-items-center mt-2 mt-md-0">
            @if(request('brand') || request('min_price') || request('max_price'))
            <a href="{{ route('products.index', array_filter(['category'=>request('category'),'search'=>request('search'),'sort'=>request('sort')])) }}"
               class="btn btn-sm btn-outline-danger">
                <i class="bi bi-x-circle me-1"></i>Clear Filters
            </a>
            @endif
            <form method="GET" action="{{ route('products.index') }}">
                @foreach(request()->except('sort') as $key => $val)
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                @endforeach
                <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()" style="width:auto">
                    <option value="">Sort By</option>
                    <option value="newest"     {{ request('sort')=='newest'     ? 'selected' : '' }}>Newest</option>
                    <option value="price_asc"  {{ request('sort')=='price_asc'  ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_desc" {{ request('sort')=='price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                </select>
            </form>
        </div>
    </div>

    <div class="row g-4">
        {{-- Filter Sidebar --}}
        <div class="col-lg-3 col-md-4">
            <div class="card-dark p-3 sticky-top" style="top:80px">
                <h6 style="font-family:'Bebas Neue';font-size:1.15rem;letter-spacing:1px;color:var(--primary)" class="mb-3">
                    <i class="bi bi-funnel me-2"></i>Filters
                </h6>
                <form method="GET" action="{{ route('products.index') }}" id="filterForm">
                    @if(request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif
                    @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif

                    {{-- Category --}}
                    <div class="mb-4">
                        <div class="fw-bold small text-uppercase mb-2" style="color:#aaa;letter-spacing:.5px;font-size:.72rem">Category</div>
                        <div class="d-flex flex-column gap-1">
                            <label class="filter-opt d-flex align-items-center gap-2 px-2 py-1 rounded" style="cursor:pointer">
                                <input type="radio" name="category" value="" class="filter-radio" {{ !request('category') ? 'checked' : '' }}>
                                <span class="small {{ !request('category') ? 'text-white fw-bold' : 'text-muted' }}">All Categories</span>
                            </label>
                            @foreach($categories as $cat)
                            <label class="filter-opt d-flex align-items-center gap-2 px-2 py-1 rounded" style="cursor:pointer">
                                <input type="radio" name="category" value="{{ $cat->slug }}" class="filter-radio" {{ request('category') === $cat->slug ? 'checked' : '' }}>
                                <span class="small {{ request('category') === $cat->slug ? 'text-white fw-bold' : 'text-muted' }}">{{ $cat->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Brand --}}
                    @if($brands->count())
                    <div class="mb-4">
                        <div class="fw-bold small text-uppercase mb-2" style="color:#aaa;letter-spacing:.5px;font-size:.72rem">Brand</div>
                        <div class="d-flex flex-column gap-1" style="max-height:180px;overflow-y:auto">
                            <label class="filter-opt d-flex align-items-center gap-2 px-2 py-1 rounded" style="cursor:pointer">
                                <input type="radio" name="brand" value="" class="filter-radio" {{ !request('brand') ? 'checked' : '' }}>
                                <span class="small {{ !request('brand') ? 'text-white fw-bold' : 'text-muted' }}">All Brands</span>
                            </label>
                            @foreach($brands as $brand)
                            <label class="filter-opt d-flex align-items-center gap-2 px-2 py-1 rounded" style="cursor:pointer">
                                <input type="radio" name="brand" value="{{ $brand }}" class="filter-radio" {{ request('brand') === $brand ? 'checked' : '' }}>
                                <span class="small {{ request('brand') === $brand ? 'text-white fw-bold' : 'text-muted' }}">{{ $brand }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Price Range --}}
                    <div class="mb-4">
                        <div class="fw-bold small text-uppercase mb-2" style="color:#aaa;letter-spacing:.5px;font-size:.72rem">Price Range (৳)</div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control form-control-sm"
                                       placeholder="Min" value="{{ request('min_price') }}" min="0">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control form-control-sm"
                                       placeholder="Max" value="{{ request('max_price') }}" min="0">
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-1">
                            <button type="button" onclick="setRange('','1000')" class="btn btn-sm {{ !request('min_price') && request('max_price')=='1000' ? 'btn-primary' : 'btn-outline-secondary' }}" style="font-size:.7rem;padding:2px 7px">Under ৳1k</button>
                            <button type="button" onclick="setRange('1000','3000')" class="btn btn-sm {{ request('min_price')=='1000' && request('max_price')=='3000' ? 'btn-primary' : 'btn-outline-secondary' }}" style="font-size:.7rem;padding:2px 7px">৳1k–3k</button>
                            <button type="button" onclick="setRange('3000','6000')" class="btn btn-sm {{ request('min_price')=='3000' && request('max_price')=='6000' ? 'btn-primary' : 'btn-outline-secondary' }}" style="font-size:.7rem;padding:2px 7px">৳3k–6k</button>
                            <button type="button" onclick="setRange('6000','')" class="btn btn-sm {{ request('min_price')=='6000' && !request('max_price') ? 'btn-primary' : 'btn-outline-secondary' }}" style="font-size:.7rem;padding:2px 7px">৳6k+</button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-sm">
                        <i class="bi bi-funnel me-1"></i>Apply Filters
                    </button>
                </form>
            </div>
        </div>

        {{-- Products Grid --}}
        <div class="col-lg-9 col-md-8">
            {{-- Category Pills --}}
            <div class="mb-3 d-flex flex-wrap gap-1">
                <a href="{{ route('products.index', array_filter(['search'=>request('search'),'sort'=>request('sort'),'brand'=>request('brand'),'min_price'=>request('min_price'),'max_price'=>request('max_price')])) }}"
                   class="category-pill {{ !request('category') ? 'active' : '' }}">
                    <i class="bi bi-grid me-1"></i>All
                </a>
                @foreach($categories as $cat)
                <a href="{{ route('products.index', array_filter(['category'=>$cat->slug,'search'=>request('search'),'sort'=>request('sort'),'brand'=>request('brand'),'min_price'=>request('min_price'),'max_price'=>request('max_price')])) }}"
                   class="category-pill {{ request('category') === $cat->slug ? 'active' : '' }}">
                    {{ $cat->name }}
                </a>
                @endforeach
            </div>

            @if(request('search'))
            <div class="alert alert-warning mb-3">
                <i class="bi bi-search me-2"></i>Results for: <strong>{{ request('search') }}</strong>
                <a href="{{ route('products.index') }}" class="ms-3 btn btn-sm btn-outline-warning">Clear</a>
            </div>
            @endif

            @if($products->count())
            <div class="row g-3">
                @foreach($products as $product)
                <div class="col-6 col-md-4">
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
                                <span class="position-absolute top-0 end-0 m-2 badge-discount">
                                    -{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%
                                </span>
                                @endif
                                <span class="position-absolute top-0 start-0 m-2 badge-usa">🇺🇸 USA</span>
                                @if($product->stock == 0)
                                <div class="position-absolute bottom-0 start-0 end-0 text-center"
                                     style="background:rgba(0,0,0,.75);padding:4px;font-size:.75rem;font-weight:700;color:#ff6b6b">
                                    OUT OF STOCK
                                </div>
                                @endif
                            </div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="product-brand mb-1">{{ $product->brand }}@if($product->flavor) · {{ $product->flavor }}@endif</div>
                            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-white flex-grow-1">
                                <h6 class="mb-2" style="font-size:.88rem;line-height:1.3">{{ \Str::limit($product->name, 50) }}</h6>
                            </a>
                            <div class="d-flex align-items-baseline gap-2 mb-3">
                                <span class="price-tag">৳{{ number_format($product->effective_price) }}</span>
                                @if($product->discount_price)
                                <span class="price-original">৳{{ number_format($product->price) }}</span>
                                @endif
                            </div>
                            @if($product->stock > 0)
                            <div class="d-flex gap-2 mt-auto">
                                <form method="POST" action="{{ route('cart.add') }}" class="flex-grow-1 js-add-to-cart">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                                        <i class="bi bi-cart-plus me-1"></i>Add to Cart
                                    </button>
                                </form>
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                            @else
                                @auth
                                @php $isWishlisted = in_array($product->id, $wishlistedIds ?? []); @endphp
                                <button type="button" class="btn btn-outline-primary btn-sm w-100 mt-auto js-wishlist-toggle {{ $isWishlisted ? 'is-wishlisted' : '' }}" data-product-id="{{ $product->id }}">
                                    <i class="bi {{ $isWishlisted ? 'bi-heart-fill' : 'bi-heart' }} me-1"></i><span class="wishlist-label">{{ $isWishlisted ? 'Wishlisted' : 'Notify Me' }}</span>
                                </button>
                                @else
                                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm w-100 mt-auto">
                                    <i class="bi bi-heart me-1"></i>Notify Me
                                </a>
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-4 d-flex justify-content-center">{{ $products->links() }}</div>

            @else
            <div class="text-center py-5 card-dark">
                <i class="bi bi-search" style="font-size:4rem;color:#333"></i>
                <h4 class="mt-3" style="font-family:'Bebas Neue';font-size:1.8rem">No Products Found</h4>
                <p class="text-muted">Try different filters or browse all products</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Browse All</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function setRange(min, max) {
    document.querySelector('[name=min_price]').value = min;
    document.querySelector('[name=max_price]').value = max;
}
document.querySelectorAll('.filter-radio').forEach(radio => {
    radio.addEventListener('change', () => document.getElementById('filterForm').submit());
});
</script>
@endpush
