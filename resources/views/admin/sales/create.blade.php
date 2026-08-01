@extends('layouts.admin')
@section('title', 'Create Sale')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Bebas Neue';font-size:1.8rem;letter-spacing:1px">
        <i class="bi bi-plus-circle me-2" style="color:var(--primary)"></i>Create New Sale
    </h4>
    <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<form method="POST" action="{{ route('admin.sales.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        {{-- Left --}}
        <div class="col-lg-8">
            <div class="card-dark p-4 mb-4">
                <h6 class="mb-3" style="color:var(--primary)">Sale Info</h6>
                <div class="mb-3">
                    <label class="form-label">Sale Name *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" placeholder="e.g. Eid Mega Sale 2026" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2"
                        placeholder="Short description shown to customers">{{ old('description') }}</textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Badge Label *</label>
                        <input type="text" name="badge_label" class="form-control"
                            value="{{ old('badge_label', 'SALE') }}" placeholder="EID, 11.11, FLASH" required>
                        <div class="form-text text-muted">Shown on product cards</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Badge Color *</label>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="color" name="badge_color" class="form-control form-control-color"
                                value="{{ old('badge_color', '#E8000D') }}" style="width:50px;height:38px;padding:2px">
                            <input type="text" id="colorText" class="form-control" value="{{ old('badge_color', '#E8000D') }}"
                                oninput="document.querySelector('[name=badge_color]').value=this.value">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Banner Image</label>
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
                            <option value="percentage" {{ old('discount_type') === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                            <option value="fixed" {{ old('discount_type') === 'fixed' ? 'selected' : '' }}>Fixed Amount (৳)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Discount Value *</label>
                        <input type="number" name="discount_value" class="form-control @error('discount_value') is-invalid @enderror"
                            value="{{ old('discount_value') }}" placeholder="20" step="0.01" min="0" required>
                        @error('discount_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Minimum Order (৳)</label>
                        <input type="number" name="min_order" class="form-control"
                            value="{{ old('min_order', 0) }}" placeholder="0 = no minimum" min="0">
                    </div>
                </div>
            </div>

            <div class="card-dark p-4 mb-4">
                <h6 class="mb-3" style="color:var(--primary)">Sale Duration</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Start Date & Time *</label>
                        <input type="datetime-local" name="start_date" class="form-control @error('start_date') is-invalid @enderror"
                            value="{{ old('start_date') }}" required>
                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">End Date & Time *</label>
                        <input type="datetime-local" name="end_date" class="form-control @error('end_date') is-invalid @enderror"
                            value="{{ old('end_date') }}" required>
                        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- Select Products --}}
            <div class="card-dark p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0" style="color:var(--primary)">Select Products for this Sale</h6>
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
                                {{ in_array($product->id, old('product_ids', [])) ? 'checked' : '' }}>
                            <div>
                                <div class="small fw-bold">{{ $product->name }}</div>
                                <div class="text-muted" style="font-size:.75rem">৳{{ number_format($product->effective_price) }} | Stock: {{ $product->stock }}</div>
                            </div>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right sidebar --}}
        <div class="col-lg-4">
            <div class="card-dark p-4 mb-4">
                <h6 class="mb-3" style="color:var(--primary)">Settings</h6>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="show_countdown" id="showCountdown"
                        value="1" {{ old('show_countdown', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="showCountdown">Show Countdown Timer</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive"
                        value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="isActive">Active</label>
                </div>
            </div>

            {{-- Live Preview --}}
            <div class="card-dark p-4 mb-4">
                <h6 class="mb-3" style="color:var(--primary)">Badge Preview</h6>
                <div class="text-center">
                    <span id="badgePreview" class="badge px-3 py-2" style="background:#E8000D;font-size:1rem">SALE</span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-lg">
                <i class="bi bi-check-circle me-2"></i>Create Sale
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
// Badge preview
document.querySelector('[name=badge_label]').addEventListener('input', function() {
    document.getElementById('badgePreview').textContent = this.value || 'SALE';
});
document.querySelector('[name=badge_color]').addEventListener('input', function() {
    document.getElementById('badgePreview').style.background = this.value;
    document.getElementById('colorText').value = this.value;
});
document.getElementById('colorText').addEventListener('input', function() {
    document.querySelector('[name=badge_color]').value = this.value;
    document.getElementById('badgePreview').style.background = this.value;
});

// Product search
document.getElementById('productSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.product-item').forEach(item => {
        item.style.display = item.dataset.name.includes(q) ? '' : 'none';
    });
});

// Toggle all
function toggleAll(state) {
    document.querySelectorAll('[name="product_ids[]"]').forEach(cb => cb.checked = state);
}
</script>
@endpush
