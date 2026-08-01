@extends('layouts.admin')
@section('title', 'Customers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 style="font-family:'Bebas Neue';font-size:1.4rem;letter-spacing:1px;margin:0">CUSTOMERS</h5>
        <p class="text-muted small mb-0">{{ number_format($totalCustomers) }} total · {{ $newThisMonth }} new this month</p>
    </div>
</div>

{{-- Filters --}}
<div class="card-dark p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small mb-1">Search</label>
            <input type="text" name="search" class="form-control" placeholder="Name, email or phone..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Order History</label>
            <select name="order_status" class="form-select">
                <option value="">All Customers</option>
                <option value="has_orders" {{ request('order_status') === 'has_orders' ? 'selected' : '' }}>Has Ordered</option>
                <option value="no_orders" {{ request('order_status') === 'no_orders' ? 'selected' : '' }}>Never Ordered</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Joined From</label>
            <input type="date" name="joined_from" class="form-control" value="{{ request('joined_from') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Joined To</label>
            <input type="date" name="joined_to" class="form-control" value="{{ request('joined_to') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Sort By</label>
            <select name="sort" class="form-select">
                <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Newest First</option>
                <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                <option value="most_orders" {{ request('sort') === 'most_orders' ? 'selected' : '' }}>Most Orders</option>
                <option value="top_spender" {{ request('sort') === 'top_spender' ? 'selected' : '' }}>Top Spender</option>
            </select>
        </div>
        <div class="col-auto d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Clear</a>
        </div>
    </form>
</div>

<div class="card-dark">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Contact</th>
                    <th>Orders</th>
                    <th>Total Spent</th>
                    <th>Joined</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td>
                        <div class="fw-600">{{ $customer->name }}</div>
                    </td>
                    <td>
                        <div class="small">{{ $customer->email }}</div>
                        <div class="text-muted" style="font-size:.75rem">{{ $customer->phone ?: '—' }}</div>
                    </td>
                    <td>
                        <span class="badge {{ $customer->orders_count > 0 ? 'bg-primary' : 'bg-secondary' }}">{{ $customer->orders_count }}</span>
                    </td>
                    <td><span class="fw-bold" style="color:var(--gold)">৳{{ number_format($customer->total_spent ?? 0) }}</span></td>
                    <td><span class="text-muted small">{{ $customer->created_at->format('d M Y') }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($customers->hasPages())
    <div class="p-3 border-top border-secondary">{{ $customers->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
