@extends('layouts.admin')
@section('title', 'Sales Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0" style="font-family:'Bebas Neue';font-size:1.8rem;letter-spacing:1px">
        <i class="bi bi-tags-fill me-2" style="color:var(--primary)"></i>Sales Management
    </h4>
    <a href="{{ route('admin.sales.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Create New Sale
    </a>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

{{-- Active Sales --}}
<div class="card-dark p-4 mb-4">
    <h5 style="color:#28a745;font-family:'Bebas Neue';font-size:1.3rem">
        <i class="bi bi-lightning-fill me-2"></i>Active Sales ({{ $activeSales->count() }})
    </h5>
    @if($activeSales->isEmpty())
        <p class="text-muted small mb-0">No active sales right now.</p>
    @else
    <div class="table-responsive mt-3">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead><tr>
                <th>Sale Name</th>
                <th>Badge</th>
                <th>Discount</th>
                <th>Products</th>
                <th>Ends</th>
                <th>Actions</th>
            </tr></thead>
            <tbody>
            @foreach($activeSales as $sale)
            <tr>
                <td>
                    <div class="fw-bold">{{ $sale->name }}</div>
                    <div class="small text-muted">{{ $sale->description }}</div>
                </td>
                <td>
                    <span class="badge" style="background:{{ $sale->badge_color }};font-size:.8rem">{{ $sale->badge_label }}</span>
                </td>
                <td>
                    @if($sale->discount_type === 'percentage')
                        <span class="text-warning fw-bold">{{ $sale->discount_value }}% OFF</span>
                    @else
                        <span class="text-warning fw-bold">৳{{ number_format($sale->discount_value) }} OFF</span>
                    @endif
                </td>
                <td><span class="badge bg-secondary">{{ $sale->products_count }} products</span></td>
                <td class="small text-muted">{{ $sale->end_date->format('d M Y, h:i A') }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.sales.edit', $sale) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.sales.toggle', $sale) }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-secondary" title="Deactivate">
                                <i class="bi bi-pause-fill"></i>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.sales.destroy', $sale) }}" onsubmit="return confirm('Delete this sale?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- Upcoming Sales --}}
<div class="card-dark p-4 mb-4">
    <h5 style="color:#ffc107;font-family:'Bebas Neue';font-size:1.3rem">
        <i class="bi bi-clock me-2"></i>Upcoming Sales ({{ $upcomingSales->count() }})
    </h5>
    @if($upcomingSales->isEmpty())
        <p class="text-muted small mb-0">No upcoming sales scheduled.</p>
    @else
    <div class="table-responsive mt-3">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead><tr>
                <th>Sale Name</th>
                <th>Discount</th>
                <th>Starts</th>
                <th>Ends</th>
                <th>Actions</th>
            </tr></thead>
            <tbody>
            @foreach($upcomingSales as $sale)
            <tr>
                <td class="fw-bold">{{ $sale->name }}</td>
                <td>
                    @if($sale->discount_type === 'percentage')
                        <span class="text-warning">{{ $sale->discount_value }}% OFF</span>
                    @else
                        <span class="text-warning">৳{{ number_format($sale->discount_value) }} OFF</span>
                    @endif
                </td>
                <td class="small">{{ $sale->start_date->format('d M Y, h:i A') }}</td>
                <td class="small">{{ $sale->end_date->format('d M Y, h:i A') }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.sales.edit', $sale) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.sales.destroy', $sale) }}" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- Past Sales --}}
@if($expiredSales->isNotEmpty())
<div class="card-dark p-4">
    <h5 style="color:#666;font-family:'Bebas Neue';font-size:1.3rem">
        <i class="bi bi-archive me-2"></i>Past Sales
    </h5>
    <div class="table-responsive mt-3">
        <table class="table table-dark align-middle mb-0" style="opacity:.6">
            <thead><tr>
                <th>Sale Name</th>
                <th>Discount</th>
                <th>Ended</th>
                <th>Actions</th>
            </tr></thead>
            <tbody>
            @foreach($expiredSales as $sale)
            <tr>
                <td>{{ $sale->name }}</td>
                <td>
                    @if($sale->discount_type === 'percentage')
                        {{ $sale->discount_value }}% OFF
                    @else
                        ৳{{ number_format($sale->discount_value) }} OFF
                    @endif
                </td>
                <td class="small text-muted">{{ $sale->end_date->format('d M Y') }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.sales.destroy', $sale) }}" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
