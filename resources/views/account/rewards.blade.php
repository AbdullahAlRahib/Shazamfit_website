@extends('layouts.account')
@section('title', 'Reward Points')

@section('account-content')
<h6 style="font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:1px;margin:0" class="mb-3">
    <i class="bi bi-gem me-2" style="color:var(--primary)"></i>Reward Points
</h6>

{{-- Balance card --}}
<div class="card-dark p-4 mb-4 text-center" style="background:linear-gradient(135deg, rgba(196,123,232,.1), rgba(232,0,13,.06))">
    <div class="text-muted small mb-1">Your Balance</div>
    <div style="font-family:'Bebas Neue';font-size:3rem;letter-spacing:1px;color:#c47be8">{{ number_format($balance) }} <span style="font-size:1.2rem;color:#888">pts</span></div>
    <div class="text-muted small mt-1">
        @if($balance >= $redeemBlock)
            Worth ৳{{ number_format(floor($balance / $redeemBlock) * $redeemValue) }} — redeem it at checkout!
        @else
            You need {{ number_format($redeemBlock - $balance) }} more points to redeem your first discount.
        @endif
    </div>
</div>

{{-- How to earn --}}
<div class="card-dark p-4 mb-4">
    <h6 class="mb-3" style="font-size:.9rem;color:#ccc">How to earn points</h6>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="d-flex align-items-center gap-2 p-2 rounded" style="background:var(--surface2)">
                <i class="bi bi-bag-check" style="color:var(--gold);font-size:1.3rem"></i>
                <div class="small"><strong>+{{ $pointsPerOrder }} pts</strong><br><span class="text-muted">on every delivered order</span></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="d-flex align-items-center gap-2 p-2 rounded" style="background:var(--surface2)">
                <i class="bi bi-star" style="color:var(--gold);font-size:1.3rem"></i>
                <div class="small"><strong>+{{ $pointsPerReview }} pts</strong><br><span class="text-muted">for every review you write</span></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="d-flex align-items-center gap-2 p-2 rounded" style="background:var(--surface2)">
                <i class="bi bi-trophy" style="color:var(--gold);font-size:1.3rem"></i>
                <div class="small"><strong>+{{ $monthlyBonus }} pts</strong><br><span class="text-muted">bonus for {{ $monthlyThreshold }} delivered orders in a month</span></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="d-flex align-items-center gap-2 p-2 rounded" style="background:var(--surface2)">
                <i class="bi bi-cash-coin" style="color:var(--gold);font-size:1.3rem"></i>
                <div class="small"><strong>{{ number_format($redeemBlock) }} pts = ৳{{ $redeemValue }}</strong><br><span class="text-muted">redeemable at checkout</span></div>
            </div>
        </div>
    </div>
</div>

{{-- Transaction history --}}
<div class="card-dark p-4">
    <h6 class="mb-3" style="font-size:.9rem;color:#ccc">Points History</h6>
    @forelse($transactions as $tx)
    <div class="d-flex justify-content-between align-items-center py-2 {{ !$loop->last ? 'border-bottom border-secondary' : '' }}">
        <div>
            <div class="small">{{ $tx->description }}</div>
            <div class="text-muted" style="font-size:.72rem">{{ $tx->created_at->format('d M Y, h:i A') }}</div>
        </div>
        <span class="fw-bold {{ $tx->points >= 0 ? 'text-success' : 'text-danger' }}" style="font-size:.9rem">
            {{ $tx->points >= 0 ? '+' : '' }}{{ number_format($tx->points) }}
        </span>
    </div>
    @empty
    <div class="text-center py-4">
        <i class="bi bi-gem" style="font-size:2.5rem;color:#333"></i>
        <p class="text-muted small mt-2 mb-0">No points activity yet. Place an order or write a review to start earning!</p>
    </div>
    @endforelse
</div>
@if($transactions->hasPages())
<div class="mt-3 d-flex justify-content-center">{{ $transactions->links() }}</div>
@endif
@endsection
