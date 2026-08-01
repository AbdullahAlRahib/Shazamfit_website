@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h5 style="font-family:'Bebas Neue';font-size:1.4rem;letter-spacing:1px;margin:0">DASHBOARD <span class="text-muted" style="font-size:1rem;font-family:'Barlow'">/ Overview</span></h5>
</div>

{{-- FILTER BAR --}}
<form method="GET" id="dashFilterForm" class="d-flex flex-wrap align-items-center gap-2 mb-4">
    @php
        $periods = ['today' => 'Today', '7days' => '7 Days', 'month' => 'This Month', '3months' => '3 Months', 'year' => 'This Year', 'custom' => 'Custom'];
    @endphp
    @foreach($periods as $key => $lbl)
        <button type="submit" name="period" value="{{ $key }}" class="dash-filter-btn {{ $period === $key ? 'active' : '' }}">{{ strtoupper($lbl) }}</button>
    @endforeach

    @if($period === 'custom')
    <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm" style="width:auto">
    <span class="text-muted">to</span>
    <input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm" style="width:auto">
    <button type="submit" class="btn btn-sm btn-outline-primary">Apply</button>
    @endif

    <div class="vr mx-2 d-none d-md-block" style="opacity:.2"></div>

    <div class="form-check form-switch d-flex align-items-center gap-2 ms-1">
        <input class="form-check-input" type="checkbox" role="switch" id="compareToggle" name="compare" value="1" {{ $compare ? 'checked' : '' }} onchange="document.getElementById('dashFilterForm').submit()">
        <label class="form-check-label text-muted small mb-0" for="compareToggle">Compare to last period</label>
    </div>
</form>

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card" style="--accent:#E8000D">
            <div class="stat-label">TOTAL SALES</div>
            <div class="stat-value">৳{{ number_format($stats['revenue']['value']) }}</div>
            @if($stats['revenue']['change'] !== null)
                <div class="stat-delta {{ $stats['revenue']['change'] >= 0 ? 'up' : 'down' }}">
                    <i class="bi bi-arrow-{{ $stats['revenue']['change'] >= 0 ? 'up' : 'down' }}"></i>
                    {{ abs($stats['revenue']['change']) }}% vs last period
                </div>
            @endif
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card" style="--accent:#22c55e">
            <div class="stat-label">TOTAL ORDERS</div>
            <div class="stat-value">{{ number_format($stats['orders']['value']) }}</div>
            @if($stats['orders']['change'] !== null)
                <div class="stat-delta {{ $stats['orders']['change'] >= 0 ? 'up' : 'down' }}">
                    <i class="bi bi-arrow-{{ $stats['orders']['change'] >= 0 ? 'up' : 'down' }}"></i>
                    {{ abs($stats['orders']['change']) }}% vs last period
                </div>
            @endif
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card" style="--accent:#3b82f6">
            <div class="stat-label">CUSTOMERS</div>
            <div class="stat-value">{{ number_format($stats['customers']['value']) }}</div>
            <div class="stat-delta up"><i class="bi bi-arrow-up"></i> +{{ $stats['customers']['new_in_range'] }} new ({{ $label }})</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card" style="--accent:#f59e0b">
            <div class="stat-label">PRODUCTS</div>
            <div class="stat-value">{{ number_format($stats['products']['value']) }}</div>
            @if($stats['products']['low_stock'] > 0)
                <div class="stat-delta down"><i class="bi bi-arrow-down"></i> {{ $stats['products']['low_stock'] }} low stock</div>
            @else
                <div class="stat-delta text-muted"><i class="bi bi-check-circle"></i> Stock healthy</div>
            @endif
        </div>
    </div>
</div>

{{-- TOP PRODUCTS + RECENT ACTIVITY --}}
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card-dark p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0" style="font-family:'Bebas Neue';letter-spacing:1px;font-size:1.1rem">TOP PRODUCTS</h6>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>ADD</a>
            </div>

            @forelse($topProducts as $product)
            <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:#1a1a1a!important">
                <div class="d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:var(--surface2);border-radius:8px;overflow:hidden">
                    @if($product->image && file_exists(public_path($product->image)))
                        <img src="{{ asset($product->image) }}" alt="" style="width:100%;height:100%;object-fit:cover">
                    @else
                        <i class="bi bi-box" style="color:#555"></i>
                    @endif
                </div>
                <div class="flex-grow-1" style="min-width:0">
                    <div class="fw-600 small text-truncate">{{ $product->name }}</div>
                    <div class="text-muted" style="font-size:.75rem">{{ $product->brand }} · {{ $product->sold_qty ?? 0 }} sold</div>
                </div>
                <div class="text-end flex-shrink-0">
                    <div class="fw-bold" style="color:var(--primary);font-size:.88rem">৳{{ number_format($product->effective_price) }}</div>
                    @if($product->stock <= 0)
                        <div class="small" style="color:#dc2626">Out of stock</div>
                    @elseif($product->stock <= \App\Http\Controllers\Admin\AdminDashboardController::LOW_STOCK_THRESHOLD)
                        <div class="small" style="color:#f59e0b">⚠ {{ $product->stock }} left</div>
                    @else
                        <div class="small" style="color:#22c55e">{{ $product->stock }} in stock</div>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-muted text-center py-4 mb-0">No sales data for this period yet.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-dark p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0" style="font-family:'Bebas Neue';letter-spacing:1px;font-size:1.1rem">RECENT ACTIVITY</h6>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">VIEW ALL</a>
            </div>

            @forelse($activity as $item)
            <div class="d-flex align-items-start gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:#1a1a1a!important">
                <div class="d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;border-radius:50%;background:{{ $item['color'] }}22">
                    <i class="bi {{ $item['icon'] }}" style="color:{{ $item['color'] }};font-size:.9rem"></i>
                </div>
                <div class="flex-grow-1" style="min-width:0">
                    <div class="small" style="line-height:1.4">{{ $item['title'] }}</div>
                    @if($item['subtitle'])
                        <div class="text-muted" style="font-size:.78rem">{{ $item['subtitle'] }}</div>
                    @endif
                    <div class="text-muted" style="font-size:.72rem"><i class="bi bi-clock me-1"></i>{{ $item['time']->diffForHumans() }}</div>
                </div>
            </div>
            @empty
            <p class="text-muted text-center py-4 mb-0">No recent activity.</p>
            @endforelse
        </div>
    </div>
</div>

<style>
    .dash-filter-btn {
        background: var(--surface); border: 1px solid #2a2a2a; color: #aaa;
        padding: .5rem 1rem; border-radius: 6px; font-size: .78rem; font-weight: 700;
        letter-spacing: .5px; transition: all .15s;
    }
    .dash-filter-btn:hover { border-color: var(--primary); color: #fff; }
    .dash-filter-btn.active { background: var(--primary); border-color: var(--primary); color: #fff; }

    .stat-card {
        background: var(--surface); border: 1px solid #1a1a1a; border-radius: 10px;
        padding: 1.25rem; position: relative; overflow: hidden; height: 100%;
    }
    .stat-card::before {
        content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
        background: var(--accent);
    }
    .stat-label { font-size: .72rem; letter-spacing: .5px; color: #777; font-weight: 700; margin-bottom: .5rem; }
    .stat-value { font-size: 1.7rem; font-weight: 800; color: #fff; font-family: 'Barlow', sans-serif; }
    .stat-delta { font-size: .78rem; margin-top: .4rem; font-weight: 600; }
    .stat-delta.up { color: #22c55e; }
    .stat-delta.down { color: #dc2626; }
</style>
@endsection
