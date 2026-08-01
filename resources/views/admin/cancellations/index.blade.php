@extends('layouts.admin')
@section('title', 'Order Cancellations')

@section('content')
<div class="mb-4">
    <h5 style="font-family:'Bebas Neue';font-size:1.4rem;letter-spacing:1px;margin:0">Order Cancellations</h5>
    <p class="small mb-0" style="color:#999">{{ $pending->count() }} request(s) awaiting your review</p>
</div>

{{-- Pending requests --}}
@forelse($pending as $order)
<div class="card-dark p-4 mb-3">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <div class="fw-bold">{{ $order->order_number }}</div>
            <div class="small" style="color:#999">{{ $order->user->name ?? 'Customer' }} · {{ $order->user->email ?? '' }} · Requested {{ $order->cancel_requested_at?->diffForHumans() }}</div>
        </div>
        <span class="badge" style="background:rgba(255,193,7,.15);color:#ffc107">Pending Review</span>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="p-3 rounded h-100" style="background:var(--surface2)">
                <div class="small fw-bold mb-2" style="color:#ccc"><i class="bi bi-chat-square-text me-1"></i>Customer's Reason</div>
                <p class="small mb-0" style="color:#bbb">{{ $order->cancel_reason }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-3 rounded h-100" style="background:var(--surface2)">
                <div class="small fw-bold mb-2" style="color:#ccc"><i class="bi bi-credit-card me-1"></i>Payment Details</div>
                <div class="small" style="color:#bbb">
                    <div>Method: <strong class="text-uppercase">{{ $order->payment_method }}</strong></div>
                    <div>Status: <strong>{{ ucfirst($order->payment_status) }}</strong></div>
                    @if($order->transaction_id)
                    <div>Transaction ID: <strong>{{ $order->transaction_id }}</strong></div>
                    @endif
                    <div>Order Total: <strong style="color:var(--primary)">৳{{ number_format($order->total_amount) }}</strong></div>
                    <div>Contact: <strong>{{ $order->shipping_phone }}</strong></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-2">
        <div class="col-md-8">
            <form method="POST" action="{{ route('admin.cancellations.approve', $order) }}" class="d-flex gap-2">
                @csrf
                <input type="text" name="refund_notes" class="form-control form-control-sm" placeholder="Refund note (e.g. bKash TXN12345, refunded ৳500)">
                <div class="form-check d-flex align-items-center gap-1" style="white-space:nowrap">
                    <input class="form-check-input" type="checkbox" name="mark_refunded" value="1" id="refunded{{ $order->id }}">
                    <label class="form-check-label small" for="refunded{{ $order->id }}">Mark refunded</label>
                </div>
                <button type="submit" class="btn btn-success btn-sm" style="white-space:nowrap">
                    <i class="bi bi-check-lg me-1"></i>Approve &amp; Cancel
                </button>
            </form>
        </div>
        <div class="col-md-4">
            <form method="POST" action="{{ route('admin.cancellations.reject', $order) }}" class="d-flex gap-2" onsubmit="return prepReject(this)">
                @csrf
                <input type="hidden" name="refund_notes" class="reject-reason-input">
                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                    <i class="bi bi-x-lg me-1"></i>Reject Request
                </button>
            </form>
        </div>
    </div>
</div>
@empty
<div class="card-dark p-5 text-center mb-4">
    <i class="bi bi-check-circle" style="font-size:2.5rem;color:#333"></i>
    <p class="mt-2 mb-0" style="color:#999">No pending cancellation requests.</p>
</div>
@endforelse

{{-- Processed history --}}
@if($processed->count())
<h6 class="mb-3" style="font-size:.95rem;color:#ccc">Processed Requests</h6>
<div class="card-dark">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead><tr><th>Order</th><th>Customer</th><th>Decision</th><th>Note</th><th>Date</th></tr></thead>
            <tbody>
                @foreach($processed as $order)
                <tr>
                    <td class="small">{{ $order->order_number }}</td>
                    <td class="small">{{ $order->user->name ?? '—' }}</td>
                    <td>
                        @if($order->cancel_status === 'approved')
                        <span class="badge bg-success">Approved</span>
                        @else
                        <span class="badge bg-danger">Rejected</span>
                        @endif
                    </td>
                    <td class="small" style="color:#999">{{ $order->refund_notes ?: '—' }}</td>
                    <td class="small" style="color:#999">{{ $order->cancel_processed_at?->format('d M Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $processed->links() }}</div>
@endif
@endsection

@push('scripts')
<script>
function prepReject(form) {
    const reason = prompt('Optional: add a short note for the customer about why this was rejected.');
    form.querySelector('.reject-reason-input').value = reason || '';
    return true;
}
</script>
@endpush
