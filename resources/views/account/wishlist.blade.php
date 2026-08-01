@extends('layouts.account')
@section('title', 'Wishlist')

@section('account-content')
<h6 style="font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:1px;margin:0" class="mb-3">
    <i class="bi bi-heart me-2" style="color:var(--primary)"></i>My Wishlist
</h6>

<div id="wishlistGrid" class="row g-3">
    @forelse($items as $item)
    @php $product = $item->product; @endphp
    @if($product)
    <div class="col-md-6" id="wishlist-item-{{ $product->id }}">
        <div class="card-dark p-3 d-flex flex-row gap-3 align-items-center h-100">
            <a href="{{ route('products.show', $product->slug) }}" style="width:64px;height:64px;background:var(--surface2);border-radius:8px;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center">
                @if($product->image && file_exists(public_path($product->image)))
                    <img src="{{ asset($product->image) }}" style="width:100%;height:100%;object-fit:cover">
                @else
                    <i class="bi bi-box" style="color:#666"></i>
                @endif
            </a>
            <div class="flex-grow-1" style="min-width:0">
                <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                    <div class="fw-bold text-white text-truncate" style="font-size:.9rem">{{ $product->name }}</div>
                </a>
                <div class="price-tag" style="font-size:.95rem">৳{{ number_format($product->effective_price) }}</div>
                @if($product->stock > 0)
                <span class="badge mt-1" style="background:rgba(25,135,84,.15);color:#7bc47b;font-size:.68rem">
                    <i class="bi bi-check-circle me-1"></i>Back in Stock!
                </span>
                @else
                <span class="badge mt-1" style="background:#2a2a2a;color:#999;font-size:.68rem">Out of Stock</span>
                @endif
            </div>
            <button type="button" class="btn btn-sm remove-wishlist-btn" data-product-id="{{ $product->id }}" style="color:#666;flex-shrink:0">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    </div>
    @endif
    @empty
    <div class="col-12">
        <div class="card-dark p-5 text-center">
            <i class="bi bi-heart" style="font-size:3rem;color:#333"></i>
            <p class="text-muted mt-2 mb-0">Your wishlist is empty.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm mt-3">
                <i class="bi bi-bag me-1"></i>Browse Products
            </a>
        </div>
    </div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.remove-wishlist-btn').forEach(btn => {
    btn.addEventListener('click', async function () {
        const id = this.dataset.productId;
        const { ok, data } = await szfFetch(`{{ url('/wishlist') }}/${id}`, { method: 'DELETE' });
        if (ok) {
            document.getElementById('wishlist-item-' + id)?.remove();
            szfToast(data.message || 'Removed from wishlist.', 'success');
        } else {
            szfToast('Could not remove item.', 'error');
        }
    });
});
</script>
@endpush
