@extends('layouts.admin')
@section('title', 'Delivery & Operations')

@section('content')
<div class="mb-4">
    <h5 style="font-family:'Bebas Neue';font-size:1.4rem;letter-spacing:1px;margin:0">🚚 DELIVERY & OPERATIONS</h5>
    <p class="text-muted small mb-0">Fulfillment speed, delivery success, and payment method breakdown</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card" style="--accent:#3b82f6">
            <div class="stat-label">AVG ORDER FULFILLMENT TIME</div>
            <div class="stat-value">
                @if($avgFulfillmentHours !== null)
                    {{ $avgFulfillmentHours >= 24 ? round($avgFulfillmentHours / 24, 1) . ' days' : $avgFulfillmentHours . ' hrs' }}
                @else
                    —
                @endif
            </div>
            <div class="text-muted small mt-1">Order placed → marked delivered</div>
        </div>
    </div>
</div>

{{-- DELIVERY SUCCESS RATE BY CITY --}}
<div class="card-dark mb-4">
    <div class="p-3 border-bottom" style="border-color:#1a1a1a!important">
        <h6 class="mb-0" style="font-family:'Bebas Neue';letter-spacing:1px">DELIVERY SUCCESS RATE BY CITY</h6>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>City / District</th>
                    <th>Total Orders</th>
                    <th>Delivered</th>
                    <th>Cancelled</th>
                    <th>Success Rate</th>
                </tr>
            </thead>
            <tbody>
                @forelse($byDistrict as $row)
                <tr>
                    <td class="fw-600">{{ $row->shipping_district }}</td>
                    <td>{{ $row->total }}</td>
                    <td class="text-success">{{ $row->delivered }}</td>
                    <td class="text-danger">{{ $row->cancelled }}</td>
                    <td style="min-width:160px">
                        <div class="d-flex align-items-center gap-2">
                            <div class="flex-grow-1" style="background:#1a1a1a;border-radius:4px;height:8px;overflow:hidden">
                                <div style="width:{{ $row->success_rate }}%;background:{{ $row->success_rate >= 80 ? '#22c55e' : ($row->success_rate >= 50 ? '#f59e0b' : '#dc2626') }};height:100%"></div>
                            </div>
                            <span class="small fw-bold">{{ $row->success_rate }}%</span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No order data yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="row g-3">
    {{-- FULFILLMENT TIME BY DISTRICT --}}
    <div class="col-lg-6">
        <div class="card-dark h-100">
            <div class="p-3 border-bottom" style="border-color:#1a1a1a!important">
                <h6 class="mb-0" style="font-family:'Bebas Neue';letter-spacing:1px">FULFILLMENT TIME BY DISTRICT</h6>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>District</th><th>Avg Time</th><th>Delivered Orders</th></tr></thead>
                    <tbody>
                        @forelse($fulfillmentByDistrict as $row)
                        <tr>
                            <td>{{ $row['district'] }}</td>
                            <td class="text-muted small">{{ $row['avg_hours'] >= 24 ? round($row['avg_hours'] / 24, 1) . ' days' : $row['avg_hours'] . ' hrs' }}</td>
                            <td><span class="badge bg-secondary">{{ $row['count'] }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">No delivered orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- COD vs PREPAID --}}
    <div class="col-lg-6">
        <div class="card-dark h-100">
            <div class="p-3 border-bottom" style="border-color:#1a1a1a!important">
                <h6 class="mb-0" style="font-family:'Bebas Neue';letter-spacing:1px">COD vs PREPAID</h6>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Method</th><th>Orders</th><th>Revenue</th><th>Delivery Rate</th><th>Cancel Rate</th></tr></thead>
                    <tbody>
                        @forelse($paymentGroups as $row)
                        <tr>
                            <td class="fw-600">{{ $row->group_name }}</td>
                            <td>{{ $row->total }}</td>
                            <td style="color:var(--gold)">৳{{ number_format($row->revenue) }}</td>
                            <td class="text-success">{{ $row->delivery_rate }}%</td>
                            <td class="text-danger">{{ $row->cancellation_rate }}%</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No order data yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card { background: var(--surface); border: 1px solid #1a1a1a; border-radius: 10px; padding: 1.25rem; position: relative; overflow: hidden; height:100%; }
    .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--accent); }
    .stat-label { font-size: .72rem; letter-spacing: .5px; color: #777; font-weight: 700; margin-bottom: .5rem; }
    .stat-value { font-size: 1.6rem; font-weight: 800; color: #fff; }
</style>
@endsection
