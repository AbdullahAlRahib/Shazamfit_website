@extends('layouts.account')
@section('title', 'Write a Review')

@section('account-content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('account.reviews') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h6 style="font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:1px;margin:0">Write a Review</h6>
</div>

<div class="card-dark p-4" style="max-width:560px">
    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom border-secondary">
        <div style="width:50px;height:50px;background:var(--surface2);border-radius:6px;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center">
            @if($product->image && file_exists(public_path($product->image)))
                <img src="{{ asset($product->image) }}" style="width:100%;height:100%;object-fit:cover">
            @else
                <i class="bi bi-box text-muted"></i>
            @endif
        </div>
        <div>
            <div class="fw-bold small">{{ $product->name }}</div>
            <div class="text-muted small">Order {{ $order->order_number }}</div>
        </div>
    </div>

    <form method="POST" action="{{ route('account.reviews.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="order_id" value="{{ $order->id }}">
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="hidden" name="rating" id="ratingInput" value="{{ old('rating', 5) }}">

        <div class="mb-4 text-center">
            <label class="form-label d-block">Your Rating *</label>
            <div id="starPicker" style="font-size:2rem;letter-spacing:.2rem">
                @for($i=1;$i<=5;$i++)
                <i class="bi bi-star-fill star-pick" data-value="{{ $i }}" style="cursor:pointer;color:#333;transition:color .15s"></i>
                @endfor
            </div>
            @error('rating')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tell us about the product</label>
            <textarea name="comment" rows="4" class="form-control @error('comment') is-invalid @enderror"
                      placeholder="What did you like? Any issues? Your feedback helps other customers.">{{ old('comment') }}</textarea>
            @error('comment')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Add Photos <span class="text-muted">(optional)</span></label>
            <input type="file" name="images[]" multiple accept="image/*" class="form-control @error('images.*') is-invalid @enderror">
            @error('images.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Up to a few photos, 3MB each.</div>
        </div>

        <div class="p-2 rounded mb-3 small text-center" style="background:rgba(196,123,232,.08);color:#c47be8">
            <i class="bi bi-gem me-1"></i>Earn 100 reward points for this review!
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-send me-2"></i>Submit Review
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const stars = document.querySelectorAll('.star-pick');
    const input = document.getElementById('ratingInput');

    function paint(value) {
        stars.forEach(s => s.style.color = s.dataset.value <= value ? '#e8c47b' : '#333');
    }
    stars.forEach(star => {
        star.addEventListener('click', () => { input.value = star.dataset.value; paint(star.dataset.value); });
        star.addEventListener('mouseenter', () => paint(star.dataset.value));
    });
    document.getElementById('starPicker').addEventListener('mouseleave', () => paint(input.value));
    paint(input.value);
})();
</script>
@endpush
