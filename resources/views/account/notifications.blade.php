@extends('layouts.account')
@section('title', 'Notifications')

@section('account-content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 style="font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:1px;margin:0">
        <i class="bi bi-bell me-2" style="color:var(--primary)"></i>Notifications
    </h6>
    @if($notifications->total() > 0)
    <form method="POST" action="{{ route('account.notifications.mark-all-read') }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-check-all me-1"></i>Mark all as read
        </button>
    </form>
    @endif
</div>

<div class="card-dark">
    @forelse($notifications as $notification)
    @php $data = $notification->data; @endphp
    <a href="{{ route('account.notifications.read', $notification->id) }}"
       class="d-flex gap-3 align-items-start p-3 text-decoration-none {{ !$loop->last ? 'border-bottom border-secondary' : '' }}"
       style="background:{{ $notification->read_at ? 'transparent' : 'rgba(232,0,13,.05)' }}">
        <div style="width:38px;height:38px;border-radius:8px;background:rgba(255,255,255,.05);display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="bi {{ $data['icon'] ?? 'bi-bell' }}" style="color:var(--primary)"></i>
        </div>
        <div class="flex-grow-1">
            <div class="d-flex align-items-center gap-2">
                <span class="fw-bold small text-white">{{ $data['title'] ?? 'Notification' }}</span>
                @if(!$notification->read_at)
                <span class="badge bg-danger" style="font-size:.6rem">NEW</span>
                @endif
            </div>
            <p class="text-muted small mb-1">{{ $data['message'] ?? '' }}</p>
            <span class="text-muted" style="font-size:.75rem">{{ $notification->created_at->diffForHumans() }}</span>
        </div>
    </a>
    @empty
    <div class="text-center py-5">
        <i class="bi bi-bell-slash" style="font-size:3rem;color:#333"></i>
        <p class="text-muted mt-2 mb-0">No notifications yet.</p>
    </div>
    @endforelse
</div>

@if($notifications->hasPages())
<div class="mt-3 d-flex justify-content-center">{{ $notifications->links() }}</div>
@endif
@endsection
