@extends('layouts.admin')
@section('title', 'Sales Analytics')

@section('content')
<div class="mb-4">
    <h5 style="font-family:'Bebas Neue';font-size:1.4rem;letter-spacing:1px;margin:0">📦 SALES ANALYTICS</h5>
    <p class="text-muted small mb-0">Promo code performance and cancellation trends</p>
</div>

{{-- PROMO CODE USAGE REPORT --}}
<div class="card-dark mb-4">
    <div class="p-3 border-bottom" style="border-color:#1a1a1a!important">
        <h6 class="mb-0" style="font-family:'Bebas Neue';letter-spacing:1px">PROMO CODE USAGE REPORT</h6>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Discount</th>
                    <th>Times Used</th>
                    <th>Total Discount Given</th>
                    <th>Usage Limit</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($promoStats as $promo)
                <tr>
                    <td><span style="color:var(--gold);font-weight:700">{{ $promo->code }}</span></td>
                    <td>{{ $promo->discount_type === 'percentage' ? $promo->discount_value . '%' : '৳' . number_format($promo->discount_value) }}</td>
                    <td><span class="badge bg-primary">{{ $promo->times_used }}</span></td>
                    <td><span class="fw-bold" style="color:var(--primary)">৳{{ number_format($promo->total_discount) }}</span></td>
                    <td class="text small">{{ $promo->max_uses ? $promo->times_used . ' / ' . $promo->max_uses : 'Unlimited' }}</td>
                    <td>
                        @if($promo->is_expired)
                            <span class="badge bg-secondary">Expired</span>
                        @elseif($promo->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Disabled</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No promo codes created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- CANCELLATION RATE --}}
<div class="card-dark p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0" style="font-family:'Bebas Neue';letter-spacing:1px">CANCELLATION RATE — LAST 6 MONTHS</h6>
        <span class="badge bg-danger fs-6">{{ $overallCancellationRate }}% overall</span>
    </div>
    <canvas id="cancellationChart" height="90"></canvas>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('cancellationChart'), {
    type: 'bar',
    data: {
        labels: @json($cancellationTrend->pluck('label')),
        datasets: [
            {
                label: 'Cancellation Rate (%)',
                data: @json($cancellationTrend->pluck('rate')),
                backgroundColor: '#E8000D',
                borderRadius: 4,
                yAxisID: 'y',
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { labels: { color: '#ccc' } } },
        scales: {
            x: { ticks: { color: '#999' }, grid: { color: '#1a1a1a' } },
            y: { ticks: { color: '#999' }, grid: { color: '#1a1a1a' }, beginAtZero: true, title: { display: true, text: '%', color: '#999' } }
        }
    }
});
</script>
@endsection
