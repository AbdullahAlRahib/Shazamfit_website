@extends('layouts.admin')
@section('title', 'Customer Details')

@section('content')
<a href="{{ route('admin.customers.index') }}" class="text-muted small text-decoration-none d-inline-block mb-3">
    <i class="bi bi-arrow-left"></i> Back to Customers
</a>

<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card-dark p-4">
            <h5 class="mb-1">{{ $customer->name }}</h5>
            <p class="text-muted small mb-3">Customer since {{ $customer->created_at->format('d M Y') }}</p>
            <div class="d-flex align-items-center gap-2 mb-2 small">
                <i class="bi bi-envelope text-muted"></i> {{ $customer->email }}
            </div>
            <div class="d-flex align-items-center gap-2 small">
                <i class="bi bi-telephone text-muted"></i> {{ $customer->phone ?: 'Not provided' }}
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-card" style="--accent:#E8000D">
            <div class="stat-label">TOTAL SPENT</div>
            <div class="stat-value">৳{{ number_format($totalSpent) }}</div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-card" style="--accent:#3b82f6">
            <div class="stat-label">TOTAL ORDERS</div>
            <div class="stat-value">{{ $customer->orders->count() }}</div>
        </div>
    </div>
</div>

<div class="card-dark">
    <div class="p-3 border-bottom" style="border-color:#1a1a1a!important">
        <h6 class="mb-0" style="font-family:'Bebas Neue';letter-spacing:1px">ORDER HISTORY</h6>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @php $statusColors = ['pending'=>'bg-warning','processing'=>'bg-info','shipped'=>'bg-primary','delivered'=>'bg-success','cancelled'=>'bg-danger']; @endphp
                @forelse($customer->orders as $order)
                <tr>
                    <td><span style="color:var(--gold);font-weight:700;font-size:.85rem">{{ $order->order_number }}</span></td>
                    <td><span class="badge bg-secondary">{{ $order->items->count() }}</span></td>
                    <td><span class="fw-bold" style="color:var(--primary)">৳{{ number_format($order->total_amount) }}</span></td>
                    <td><span class="badge {{ $statusColors[$order->status] ?? 'bg-secondary' }}">{{ ucfirst($order->status) }}</span></td>
                    <td><span class="text-muted small">{{ $order->created_at->format('d M Y') }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">This customer hasn't placed any orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .stat-card { background: var(--surface); border: 1px solid #1a1a1a; border-radius: 10px; padding: 1.25rem; position: relative; overflow: hidden; height: 100%; }
    .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--accent); }
    .stat-label { font-size: .72rem; letter-spacing: .5px; color: #777; font-weight: 700; margin-bottom: .5rem; }
    .stat-value { font-size: 1.7rem; font-weight: 800; color: #fff; }
</style>
@endsection
