@extends('layouts.admin')

@section('title', 'Chat Support')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0" style="font-family:'Bebas Neue';letter-spacing:1px">Chat Support</h4>
</div>

<ul class="nav nav-tabs mb-3" style="border-color:#1a1a1a">
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'live' ? 'active' : '' }}" href="{{ route('admin.chat.index', ['tab' => 'live']) }}"
           style="{{ $tab === 'live' ? 'background:var(--surface);color:var(--primary);border-color:#1a1a1a #1a1a1a var(--surface)' : 'color:#aaa' }}">
            🔴 Live Chats <span class="badge bg-danger ms-1">{{ $liveCount }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'bot' ? 'active' : '' }}" href="{{ route('admin.chat.index', ['tab' => 'bot']) }}"
           style="{{ $tab === 'bot' ? 'background:var(--surface);color:var(--primary);border-color:#1a1a1a #1a1a1a var(--surface)' : 'color:#aaa' }}">
            📋 Bot Conversations <span class="badge bg-secondary ms-1">{{ $botCount }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'resolved' ? 'active' : '' }}" href="{{ route('admin.chat.index', ['tab' => 'resolved']) }}"
           style="{{ $tab === 'resolved' ? 'background:var(--surface);color:var(--primary);border-color:#1a1a1a #1a1a1a var(--surface)' : 'color:#aaa' }}">
            ✅ Resolved <span class="badge bg-success ms-1">{{ $resolvedCount }}</span>
        </a>
    </li>
</ul>

<div class="card-dark p-0">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Last Message</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sessions as $session)
                <tr>
                    <td class="fw-600">
                        {{ $session->displayName() }}
                        @if($session->admin_unread_count > 0)
                            <span class="badge bg-danger ms-1">{{ $session->admin_unread_count }}</span>
                        @endif
                    </td>
                    <td class="text-muted small">
                        {{ \Illuminate\Support\Str::limit($session->messages->first()->message ?? '—', 60) }}
                    </td>
                    <td class="text-muted small">{{ optional($session->last_message_at)->diffForHumans() ?? $session->created_at->diffForHumans() }}</td>
                    <td>
                        @if($session->status === 'live')
                            <span class="badge bg-danger">Live</span>
                        @elseif($session->status === 'bot')
                            <span class="badge bg-secondary">Bot</span>
                        @else
                            <span class="badge bg-success">Resolved</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.chat.show', $session) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-chat-dots"></i> Open
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No conversations here.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $sessions->links() }}
</div>
@endsection
