@php $promoCode = $promoCode ?? null; @endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Promo Code *</label>
        <input type="text" name="code" class="form-control text-uppercase @error('code') is-invalid @enderror"
               value="{{ old('code', $promoCode->code ?? '') }}" required maxlength="50"
               placeholder="e.g. SHAZAM20" style="letter-spacing:1px">
        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Customers will type this at checkout — case-insensitive.</div>
    </div>

    <div class="col-md-6">
        <label class="form-label">Discount Type *</label>
        <select name="discount_type" id="discountType" class="form-select @error('discount_type') is-invalid @enderror" required>
            <option value="percentage" {{ old('discount_type', $promoCode->discount_type ?? '') === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
            <option value="fixed" {{ old('discount_type', $promoCode->discount_type ?? '') === 'fixed' ? 'selected' : '' }}>Fixed Amount (৳)</option>
        </select>
        @error('discount_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" id="discountValueLabel">Discount Value *</label>
        <input type="number" step="0.01" min="0" name="discount_value" class="form-control @error('discount_value') is-invalid @enderror"
               value="{{ old('discount_value', $promoCode->discount_value ?? '') }}" required placeholder="e.g. 20">
        @error('discount_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Minimum Order Amount (৳)</label>
        <input type="number" min="0" name="min_order" class="form-control @error('min_order') is-invalid @enderror"
               value="{{ old('min_order', $promoCode->min_order ?? 0) }}" placeholder="e.g. 1000">
        @error('min_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Max Uses <span class="text-muted">(leave blank for unlimited)</span></label>
        <input type="number" min="1" name="max_uses" class="form-control @error('max_uses') is-invalid @enderror"
               value="{{ old('max_uses', $promoCode->max_uses ?? '') }}" placeholder="e.g. 100">
        @error('max_uses')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Expiry Date <span class="text-muted">(leave blank for never)</span></label>
        <input type="date" name="expires_at" class="form-control @error('expires_at') is-invalid @enderror"
               value="{{ old('expires_at', isset($promoCode->expires_at) ? $promoCode->expires_at->format('Y-m-d') : '') }}">
        @error('expires_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    @if($promoCode)
    <div class="col-md-6">
        <label class="form-label">Used So Far</label>
        <input type="text" class="form-control" value="{{ $promoCode->used_count }}" disabled>
    </div>
    @endif

    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActiveSwitch"
                   {{ old('is_active', $promoCode->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="isActiveSwitch">Active</label>
        </div>
    </div>
</div>

<script>
// Swap label + max attr based on discount type, purely a UX nicety
(function () {
    const typeSelect = document.getElementById('discountType');
    const valueLabel = document.getElementById('discountValueLabel');
    const valueInput = document.querySelector('input[name="discount_value"]');

    function sync() {
        if (typeSelect.value === 'percentage') {
            valueLabel.textContent = 'Discount Value (%) *';
            valueInput.max = 100;
            valueInput.placeholder = 'e.g. 20';
        } else {
            valueLabel.textContent = 'Discount Value (৳) *';
            valueInput.removeAttribute('max');
            valueInput.placeholder = 'e.g. 200';
        }
    }
    typeSelect.addEventListener('change', sync);
    sync();
})();
</script>
