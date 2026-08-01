@extends('layouts.account')
@section('title', 'My Address')

@section('account-content')
<div class="card-dark p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 style="font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:1px;margin:0">
            <i class="bi bi-geo-alt me-2" style="color:var(--primary)"></i>My Addresses
        </h6>
        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#addAddressForm">
            <i class="bi bi-plus me-1"></i>Add Address
        </button>
    </div>

    {{-- Add Address Form --}}
    <div class="collapse mb-3" id="addAddressForm">
        <div class="p-3 rounded" style="background:var(--surface2);border:1px solid #2a2a2a">
            <h6 class="mb-3" style="font-size:.9rem;font-weight:700;color:#ccc">New Address</h6>
            <form method="POST" action="{{ route('profile.addresses.store') }}">
                @csrf
                <div class="row g-2">
                    <div class="col-12">
                        <label class="form-label">Address Type *</label>
                        <div class="d-flex gap-2">
                            <label class="d-flex align-items-center gap-2 p-2 rounded flex-grow-1 addr-type-opt" style="cursor:pointer;border:1px solid #333;background:var(--surface)">
                                <input type="radio" name="type" value="home" class="addr-type-radio" checked>
                                <i class="bi bi-house fs-5" style="color:#7bc47b"></i>
                                <div>
                                    <div class="fw-bold small">Home</div>
                                    <div class="text-muted" style="font-size:.75rem">Personal address</div>
                                </div>
                            </label>
                            <label class="d-flex align-items-center gap-2 p-2 rounded flex-grow-1 addr-type-opt" style="cursor:pointer;border:1px solid #333;background:var(--surface)">
                                <input type="radio" name="type" value="office" class="addr-type-radio">
                                <i class="bi bi-building fs-5" style="color:#7bb3e8"></i>
                                <div>
                                    <div class="fw-bold small">Office</div>
                                    <div class="text-muted" style="font-size:.75rem">Work address</div>
                                </div>
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Label <span class="text-muted">(optional)</span></label>
                        <input type="text" name="label" class="form-control" placeholder="e.g. My Apartment, Company HQ">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Address Details *</label>
                        <textarea name="address_details" class="form-control @error('address_details') is-invalid @enderror"
                                  rows="2" required placeholder="House/Flat no, Road, Area, Thana">{{ old('address_details') }}</textarea>
                        @error('address_details')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">District *</label>
                        <select name="district" class="form-select @error('district') is-invalid @enderror" required>
                            <option value="">— Select District —</option>
                            @foreach($districts as $dist)
                            <option value="{{ $dist }}" {{ old('district') === $dist ? 'selected' : '' }}>{{ $dist }}</option>
                            @endforeach
                        </select>
                        @error('district')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_default" id="isDefault" value="1" {{ $addresses->isEmpty() ? 'checked' : '' }}>
                            <label class="form-check-label small text-muted" for="isDefault">Set as default address</label>
                        </div>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                            <i class="bi bi-plus me-1"></i>Save Address
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#addAddressForm">
                            Cancel
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Address List --}}
    @if($addresses->count())
    <div class="d-flex flex-column gap-3">
        @foreach($addresses as $address)
        <div class="p-3 rounded" style="background:var(--surface2);border:1px solid {{ $address->is_default ? 'var(--primary)' : '#2a2a2a' }}">
            <div class="d-flex justify-content-between align-items-start">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:36px;height:36px;border-radius:8px;background:{{ $address->type === 'home' ? 'rgba(123,196,123,.15)' : 'rgba(123,179,232,.15)' }};display:flex;align-items:center;justify-content:center">
                        <i class="bi bi-{{ $address->type === 'home' ? 'house' : 'building' }} fs-5" style="color:{{ $address->type === 'home' ? '#7bc47b' : '#7bb3e8' }}"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-1">
                            <span class="fw-bold small">{{ ucfirst($address->type) }}</span>
                            @if($address->label)
                            <span class="text-muted small">· {{ $address->label }}</span>
                            @endif
                            @if($address->is_default)
                            <span class="badge ms-1" style="background:rgba(232,0,13,.2);color:var(--primary);font-size:.65rem">Default</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-1">
                    @if(!$address->is_default)
                    <form method="POST" action="{{ route('profile.addresses.default', $address) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm" style="color:#aaa;font-size:.75rem" title="Set as default">
                            <i class="bi bi-star"></i>
                        </button>
                    </form>
                    @endif
                    <form method="POST" action="{{ route('profile.addresses.destroy', $address) }}"
                          onsubmit="return confirm('Remove this address?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm" style="color:#e55;font-size:.75rem">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div class="mt-2 small text-muted" style="padding-left:44px">
                {{ $address->address_details }}
            </div>
            <div class="small text-muted" style="padding-left:44px">
                <i class="bi bi-geo me-1"></i>{{ $address->district }}
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-4">
        <i class="bi bi-geo-alt" style="font-size:2.5rem;color:#333"></i>
        <p class="text-muted small mt-2">No addresses saved yet. Add one above!</p>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.addr-type-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.addr-type-opt').forEach(opt => {
            opt.style.borderColor = '#333';
        });
        this.closest('.addr-type-opt').style.borderColor = 'var(--primary)';
    });
});
document.querySelectorAll('.addr-type-radio:checked').forEach(r => {
    r.closest('.addr-type-opt').style.borderColor = 'var(--primary)';
});
</script>
@endpush
