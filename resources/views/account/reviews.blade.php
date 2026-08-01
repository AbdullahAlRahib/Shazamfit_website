@extends('layouts.account')
@section('title', 'Reviews & Rating')

@section('account-content')
<h6 style="font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:1px;margin:0" class="mb-3">
    <i class="bi bi-star me-2" style="color:var(--primary)"></i>Reviews &amp; Rating
</h6>

{{-- Pending Reviews --}}
@if($pending->count())
<div class="card-dark p-4 mb-4">
    <h6 class="mb-3" style="font-size:.95rem"><i class="bi bi-hourglass-split me-2" style="color:var(--gold)"></i>Pending Reviews ({{ $pending->count() }})</h6>
    <div class="d-flex flex-column gap-2">
        @foreach($pending as $item)
        <div class="d-flex align-items-center gap-3 p-3 rounded" style="background:var(--surface2)">
            <div style="width:44px;height:44px;background:var(--surface);border-radius:6px;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center">
                @if($item->product->image && file_exists(public_path($item->product->image)))
                    <img src="{{ asset($item->product->image) }}" style="width:100%;height:100%;object-fit:cover">
                @else
                    <i class="bi bi-box text-muted"></i>
                @endif
            </div>
            <div class="flex-grow-1">
                <div class="small fw-bold">{{ $item->product->name }}</div>
                <div class="text-muted" style="font-size:.75rem">Order {{ $item->order->order_number }} · Delivered</div>
            </div>
            <a href="{{ route('account.reviews.create', ['order_id' => $item->order_id, 'product_id' => $item->product_id]) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-star me-1"></i>Rate &amp; Review
            </a>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- My Reviews --}}
<div class="card-dark p-4">
    <h6 class="mb-3" style="font-size:.95rem"><i class="bi bi-chat-square-text me-2" style="color:var(--primary)"></i>My Reviews ({{ $myReviews->count() }})</h6>

    @forelse($myReviews as $review)
    <div class="p-3 rounded mb-3" style="background:var(--surface2);border:1px solid #2a2a2a">
        <div class="d-flex justify-content-between align-items-start mb-1">
            <div>
                <div class="fw-bold small">{{ $review->product->name ?? 'Product' }}</div>
                <div class="mb-1">
                    @for($i=1;$i<=5;$i++)
                        <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}" style="color:var(--gold);font-size:.8rem"></i>
                    @endfor
                </div>
            </div>
            <span class="text-muted" style="font-size:.75rem">{{ $review->created_at->format('d M Y') }}</span>
        </div>
        @if($review->comment)
        <p class="small mb-2">{{ $review->comment }}</p>
        @endif
        @if($review->images)
        <div class="d-flex gap-2 mb-2 flex-wrap">
            @foreach($review->images as $img)
            <img src="{{ asset('storage/' . $img) }}" style="width:56px;height:56px;object-fit:cover;border-radius:6px">
            @endforeach
        </div>
        @endif

        @if($review->hasReply())
        <div class="mt-2 p-2 rounded" style="background:rgba(232,0,13,.06);border-left:3px solid var(--primary)">
            <div class="small fw-bold" style="color:var(--primary)"><i class="bi bi-shop me-1"></i>Shazam Fit replied</div>
            <p class="small mb-0 text-muted">{{ $review->admin_reply }}</p>
        </div>
        @else
        <span class="text-muted" style="font-size:.75rem"><i class="bi bi-clock-history me-1"></i>Waiting for a reply from us</span>
        @endif
    </div>
    @empty
    <div class="text-center py-4">
        <i class="bi bi-star" style="font-size:2.5rem;color:#333"></i>
        <p class="text-muted small mt-2 mb-0">You haven't reviewed anything yet.</p>
    </div>
    @endforelse
</div>
@endsection
