@extends('layouts.admin')
@section('title', 'Customer Analytics')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
    <div>
        <h5 style="font-family:'Bebas Neue';font-size:1.4rem;letter-spacing:1px;margin:0">👥 CUSTOMER ANALYTICS</h5>
        <p class="text-muted small mb-0">Your top 50 highest-spending customers</p>
    </div>
    <div class="stat-card" style="--accent:#f59e0b;min-width:220px">
        <div class="stat-label">VIP REVENUE (TOP 50)</div>
        <div class="stat-value">৳{{ number_format($vipTotalRevenue) }}</div>
    </div>
</div>

<div class="card-dark">
    <div class="p-3 border-bottom" style="border-color:#1a1a1a!important">
        <h6 class="mb-0" style="font-family:'Bebas Neue';letter-spacing:1px">VIP CUSTOMER DASHBOARD</h6>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Contact</th>
                    <th>Orders</th>
                    <th>Total Spent</th>
                    <th>Avg Order Value</th>
                    <th>Last Order</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vipCustomers as $i => $customer)
                <tr>
                    <td>
                        @if($i < 3)
                            <span class="badge bg-warning text-dark">#{{ $i + 1 }}</span>
                        @else
                            <span class="text-muted">#{{ $i + 1 }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.customers.show', $customer) }}" class="text-white text-decoration-none fw-600">{{ $customer->name }}</a>
                    </td>
                    <td>
                        <div class="small">{{ $customer->email }}</div>
                        <div class="text-muted" style="font-size:.75rem">{{ $customer->phone ?: '—' }}</div>
                    </td>
                    <td><span class="badge bg-primary">{{ $customer->order_count }}</span></td>
                    <td><span class="fw-bold" style="color:var(--gold)">৳{{ number_format($customer->total_spent) }}</span></td>
                    <td class="text small">৳{{ number_format($customer->order_count > 0 ? $customer->total_spent / $customer->order_count : 0) }}</td>
                    <td class="text small">{{ $customer->last_order_at ? \Carbon\Carbon::parse($customer->last_order_at)->format('d M Y') : '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No purchase data yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .stat-card { background: var(--surface); border: 1px solid #1a1a1a; border-radius: 10px; padding: 1.25rem; position: relative; overflow: hidden; }
    .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--accent); }
    .stat-label { font-size: .72rem; letter-spacing: .5px; color: #777; font-weight: 700; margin-bottom: .5rem; }
    .stat-value { font-size: 1.5rem; font-weight: 800; color: #fff; }
</style>
@endsection
