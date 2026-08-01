@extends('layouts.admin')
@section('title', 'Promo Codes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 style="font-family:'Bebas Neue';font-size:1.4rem;letter-spacing:1px;margin:0">Promo Codes</h5>
        <p class="text-muted small mb-0">Create and manage discount codes for customers</p>
    </div>
    <a href="{{ route('admin.promo-codes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Promo Code
    </a>
</div>

<div id="toastZone" style="position:fixed;top:20px;right:20px;z-index:2000"></div>

<div class="card-dark">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Discount</th>
                    <th>Min Order</th>
                    <th>Usage</th>
                    <th>Expires</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($promoCodes as $promo)
                <tr id="promo-row-{{ $promo->id }}">
                    <td><code style="color:#ffc107;font-weight:700;font-size:.9rem">{{ $promo->code }}</code></td>
                    <td>
                        @if($promo->discount_type === 'percentage')
                            <span class="fw-600">{{ rtrim(rtrim(number_format($promo->discount_value, 2), '0'), '.') }}%</span>
                        @else
                            <span class="fw-600">৳{{ number_format($promo->discount_value) }}</span>
                        @endif
                    </td>
                    <td class="text-muted small">৳{{ number_format($promo->min_order) }}</td>
                    <td class="small">
                        {{ $promo->used_count }} / {{ $promo->max_uses ?? '∞' }}
                        @if($promo->isMaxedOut())
                            <span class="badge bg-secondary ms-1">Maxed</span>
                        @endif
                    </td>
                    <td class="small">
                        @if($promo->expires_at)
                            <span class="{{ $promo->isExpired() ? 'text-danger' : 'text-muted' }}">{{ $promo->expires_at->format('d M, Y') }}</span>
                        @else
                            <span class="text-muted">Never</span>
                        @endif
                    </td>
                    <td>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input promo-toggle" type="checkbox" role="switch"
                                   style="cursor:pointer;width:2.6rem;height:1.4rem"
                                   data-id="{{ $promo->id }}"
                                   data-url="{{ route('admin.promo-codes.toggle', $promo) }}"
                                   {{ $promo->is_active ? 'checked' : '' }}>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.promo-codes.edit', $promo) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.promo-codes.destroy', $promo) }}"
                                  onsubmit="return confirm('Delete this promo code?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        <i class="bi bi-ticket-perforated fs-2 d-block mb-2"></i>No promo codes yet.
                        <a href="{{ route('admin.promo-codes.create') }}" class="text-danger">Create your first promo code</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $promoCodes->links() }}
</div>
@endsection

@push('scripts')
<script>
function showToast(message, isError = false) {
    const zone = document.getElementById('toastZone');
    const el = document.createElement('div');
    el.className = 'alert ' + (isError ? 'alert-danger' : 'alert-success');
    el.style.cssText = 'min-width:260px;box-shadow:0 4px 16px rgba(0,0,0,.4)';
    el.textContent = message;
    zone.appendChild(el);
    setTimeout(() => el.remove(), 2800);
}

document.querySelectorAll('.promo-toggle').forEach(toggle => {
    toggle.addEventListener('change', function () {
        const url = this.dataset.url;
        const checkbox = this;
        checkbox.disabled = true;

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
        })
        .then(r => r.json())
        .then(data => {
            checkbox.checked = data.is_active;
            showToast(data.message, false);
        })
        .catch(() => {
            checkbox.checked = !checkbox.checked; // revert on failure
            showToast('Something went wrong. Please try again.', true);
        })
        .finally(() => { checkbox.disabled = false; });
    });
});
</script>
@endpush
