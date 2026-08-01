@extends('layouts.admin')
@section('title', 'Reviews')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 style="font-family:'Bebas Neue';font-size:1.4rem;letter-spacing:1px;margin:0">Customer Reviews</h5>
        <p class="small mb-0" style="color:#999">{{ $unrepliedCount }} awaiting a reply</p>
    </div>
    <div class="btn-group btn-group-sm">
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary {{ !request('filter') ? 'active' : '' }}">All</a>
        <a href="{{ route('admin.reviews.index', ['filter' => 'unreplied']) }}" class="btn btn-outline-secondary {{ request('filter') === 'unreplied' ? 'active' : '' }}">Unreplied</a>
    </div>
</div>

@forelse($reviews as $review)
<div class="card-dark p-4 mb-3">
    <div class="d-flex justify-content-between align-items-start mb-3 gap-3">
        <div class="d-flex align-items-center gap-3" style="min-width:0;flex:1">
            {{-- Product thumbnail --}}
            <div style="width:48px;height:48px;background:var(--surface2);border-radius:8px;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center">
                @if($review->product && $review->product->image && file_exists(public_path($review->product->image)))
                    <img src="{{ asset($review->product->image) }}" style="width:100%;height:100%;object-fit:cover">
                @else
                    <i class="bi bi-box" style="color:#666"></i>
                @endif
            </div>
            <div style="min-width:0">
                @if($review->product)
                <a href="{{ route('admin.products.edit', $review->product) }}" class="fw-bold text-truncate d-block text-decoration-none" style="font-size:.95rem;color:#fff" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='#fff'">
                    {{ $review->product->name }}
                </a>
                @else
                <div class="fw-bold text-truncate" style="font-size:.95rem;color:#999">Product no longer available</div>
                @endif
                <div class="text-truncate" style="font-size:.78rem;color:#999">
                    <i class="bi bi-person me-1"></i>{{ $review->user->name ?? 'Customer' }}
                    &nbsp;·&nbsp;{{ $review->created_at->format('d M Y') }}
                </div>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review?')" class="flex-shrink-0">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-sm text-danger"><i class="bi bi-trash"></i></button>
        </form>
    </div>

    <div class="mb-2">
        @for($i=1;$i<=5;$i++)
            <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}" style="color:var(--gold);font-size:.85rem"></i>
        @endfor
    </div>

    @if($review->comment)
    <p class="small mb-2">{{ $review->comment }}</p>
    @endif

    @if($review->images)
    <div class="d-flex gap-2 mb-2 flex-wrap">
        @foreach($review->images as $img)
        <a href="{{ asset('storage/' . $img) }}" target="_blank"><img src="{{ asset('storage/' . $img) }}" style="width:64px;height:64px;object-fit:cover;border-radius:6px"></a>
        @endforeach
    </div>
    @endif

    @if($review->hasReply())
    <div class="p-2 rounded mb-2" style="background:rgba(232,0,13,.06);border-left:3px solid var(--primary)">
        <div class="small fw-bold" style="color:var(--primary)">Your reply · {{ $review->admin_replied_at->diffForHumans() }}</div>
        <p class="small mb-0" style="color:#bbb">{{ $review->admin_reply }}</p>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.reviews.reply', $review) }}" class="d-flex gap-2 mt-2">
        @csrf
        <input type="text" name="admin_reply" class="form-control form-control-sm" placeholder="{{ $review->hasReply() ? 'Update your reply...' : 'Write a reply or solution...' }}" value="{{ $review->admin_reply }}" required>
        <button type="submit" class="btn btn-primary btn-sm">Reply</button>
    </form>
</div>
@empty
<div class="text-center py-5 card-dark">
    <i class="bi bi-star" style="font-size:3rem;color:#333"></i>
    <p class="mt-2 mb-0" style="color:#999">No reviews yet.</p>
</div>
@endforelse

<div class="mt-3 d-flex justify-content-center">{{ $reviews->links() }}</div>
@endsection
