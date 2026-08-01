@extends('layouts.admin')
@section('title', 'Edit Sale')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Bebas Neue';font-size:1.8rem;letter-spacing:1px">
        <i class="bi bi-pencil me-2" style="color:var(--primary)"></i>Edit Sale
    </h4>
    <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<form method="POST" action="{{ route('admin.sales.update', $sale) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-dark p-4 mb-4">
                <h6 class="mb-3" style="color:var(--primary)">Sale Info</h6>
                <div class="mb-3">
                    <label class="form-label">Sale Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $sale->name) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $sale->description) }}</textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Badge Label *</label>
                        <input type="text" name="badge_label" class="form-control"
                            value="{{ old('badge_label', $sale->badge_label) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Badge Color *</label>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="color" name="badge_color" class="form-control form-control-color"
                                value="{{ old('badge_color', $sale->badge_color) }}" style="width:50px;height:38px;padding:2px">
                            <input type="text" id="colorText" class="form-control"
                                value="{{ old('badge_color', $sale->badge_color) }}"
                                oninput="document.querySelector('[name=badge_color]').value=this.value">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Banner Image</label>
                        @if($sale->banner_image)
                            <img src="{{ asset('storage/'.$sale->banner_image) }}" class="img-thumbnail mb-2" style="max-height:60px">
                        @endif
                        <input type="file" name="banner_image" class="form-control" accept="image/*">
                    </div>
                </div>
            </div>

            <div class="card-dark p-4 mb-4">
                <h6 class="mb-3" style="color:var(--primary)">Discount Settings</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Discount Type *</label>
                        <select name="discount_type" class="form-select" required>
                            <option value="percentage" {{ old('discount_type', $sale->discount_type) === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                            <option value="fixed" {{ old('discount_type', $sale->discount_type) === 'fixed' ? 'selected' : '' }}>Fixed Amount (৳)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Discount Value *</label>
                        <input type="number" name="discount_value" class="form-control"
                            value="{{ old('discount_value', $sale->discount_value) }}" step="0.01" min="0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Minimum Order (৳)</label>
                        <input type="number" name="min_order" class="form-control"
                            value="{{ old('min_order', $sale->min_order) }}" min="0">
                    </div>
                </div>
            </div>

            <div class="card-dark p-4 mb-4">
                <h6 class="mb-3" style="color:var(--primary)">Sale Duration</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Start Date & Time *</label>
                        <input type="datetime-local" name="start_date" class="form-control"
                            value="{{ old('start_date', $sale->start_date->format('Y-m-d\TH:i')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">End Date & Time *</label>
                        <input type="datetime-local" name="end_date" class="form-control"
                            value="{{ old('end_date', $sale->end_date->format('Y-m-d\TH:i')) }}" required>
                    </div>
                </div>
            </div>

            <div class="card-dark p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0" style="color:var(--primary)">Products in this Sale</h6>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleAll(true)">Select All</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleAll(false)">Deselect All</button>
                    </div>
                </div>
                <input type="text" id="productSearch" class="form-control mb-3" placeholder="Search products...">
                <div class="row g-2" id="productList" style="max-height:400px;overflow-y:auto">
                    @foreach($products as $product)
                    <div class="col-md-6 product-item" data-name="{{ strtolower($product->name) }}">
                        <label class="d-flex align-items-center gap-2 p-2 rounded" style="background:#222;cursor:pointer">
                            <input type="checkbox" name="product_ids[]" value="{{ $product->id }}"
                                {{ in_array($product->id, old('product_ids', $selectedProducts)) ? 'checked' : '' }}>
                            <div>
                                <div class="small fw-bold">{{ $product->name }}</div>
                                <div class="text-muted" style="font-size:.75rem">৳{{ number_format($product->effective_price) }}</div>
                            </div>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-dark p-4 mb-4">
                <h6 class="mb-3" style="color:var(--primary)">Settings</h6>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="show_countdown" id="showCountdown"
                        value="1" {{ old('show_countdown', $sale->show_countdown) ? 'checked' : '' }}>
                    <label class="form-check-label" for="showCountdown">Show Countdown Timer</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive"
                        value="1" {{ old('is_active', $sale->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="isActive">Active</label>
                </div>
            </div>

            <div class="card-dark p-4 mb-4">
                <h6 class="mb-3" style="color:var(--primary)">Badge Preview</h6>
                <div class="text-center">
                    <span id="badgePreview" class="badge px-3 py-2"
                        style="background:{{ $sale->badge_color }};font-size:1rem">{{ $sale->badge_label }}</span>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-check-circle me-2"></i>Update Sale
                </button>
                <form method="POST" action="{{ route('admin.sales.toggle', $sale) }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-warning w-100">
                        <i class="bi bi-{{ $sale->is_active ? 'pause' : 'play' }}-fill me-2"></i>
                        {{ $sale->is_active ? 'Deactivate' : 'Activate' }} Sale
                    </button>
                </form>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.querySelector('[name=badge_label]').addEventListener('input', function() {
    document.getElementById('badgePreview').textContent = this.value || 'SALE';
});
document.querySelector('[name=badge_color]').addEventListener('input', function() {
    document.getElementById('badgePreview').style.background = this.value;
    document.getElementById('colorText').value = this.value;
});
document.getElementById('productSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.product-item').forEach(item => {
        item.style.display = item.dataset.name.includes(q) ? '' : 'none';
    });
});
function toggleAll(state) {
    document.querySelectorAll('[name="product_ids[]"]').forEach(cb => cb.checked = state);
}
</script>
@endpush
