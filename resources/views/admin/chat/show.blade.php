@extends('layouts.admin')

@section('title', 'Chat with ' . $session->displayName())

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <a href="{{ route('admin.chat.index') }}" class="text-muted small text-decoration-none">
            <i class="bi bi-arrow-left"></i> Back to Chat Support
        </a>
        <h4 class="mb-0 mt-1" style="font-family:'Bebas Neue';letter-spacing:1px">{{ $session->displayName() }}</h4>
        <span class="text-muted small">
            @if($session->user) {{ $session->user->email }} @else Guest visitor @endif
        </span>
    </div>
    <div class="d-flex gap-2">
        @if($session->status !== 'resolved')
            <form method="POST" action="{{ route('admin.chat.resolve', $session) }}">
                @csrf
                <button class="btn btn-outline-success btn-sm"><i class="bi bi-check-circle"></i> Mark Resolved</button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.chat.reopen', $session) }}">
                @csrf
                <button class="btn btn-outline-warning btn-sm"><i class="bi bi-arrow-counterclockwise"></i> Reopen</button>
            </form>
        @endif
    </div>
</div>

<div class="card-dark p-0" style="max-width:720px">
    <div id="szfAdminChatBody" style="height:460px;overflow-y:auto;padding:16px;display:flex;flex-direction:column;gap:10px;background:#0d0d0d">
        @foreach($messages as $m)
            <div class="szf-admin-msg {{ $m->sender_type }}" data-id="{{ $m->id }}">
                <div class="szf-admin-msg-bubble">{{ $m->message }}</div>
                <div class="szf-admin-msg-time">{{ $m->created_at->format('h:i A, M d') }} · {{ ucfirst($m->sender_type) }}</div>
            </div>
        @endforeach
    </div>

    @if($session->status !== 'resolved')
    <form id="szfAdminReplyForm" class="d-flex border-top" style="border-color:#1a1a1a!important">
        <input type="text" id="szfAdminReplyInput" class="form-control border-0" placeholder="Type your reply..." style="border-radius:0">
        <button type="submit" class="btn btn-primary" style="border-radius:0"><i class="bi bi-send-fill"></i></button>
    </form>
    @else
    <div class="p-3 text-center text-muted small border-top" style="border-color:#1a1a1a!important">This conversation has been resolved.</div>
    @endif
</div>

<style>
.szf-admin-msg { max-width: 78%; }
.szf-admin-msg.customer { align-self: flex-start; }
.szf-admin-msg.bot { align-self: flex-start; }
.szf-admin-msg.admin { align-self: flex-end; margin-left: auto; text-align: right; }
.szf-admin-msg-bubble { display:inline-block; padding:9px 13px; border-radius:12px; font-size:.88rem; white-space:pre-line; text-align:left; }
.szf-admin-msg.customer .szf-admin-msg-bubble { background:#1e1e1e; color:#eee; }
.szf-admin-msg.bot .szf-admin-msg-bubble { background:#20304a; color:#cfe0ff; }
.szf-admin-msg.admin .szf-admin-msg-bubble { background:var(--primary); color:#fff; }
.szf-admin-msg-time { font-size:.68rem; color:#666; margin-top:2px; }
</style>

<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const body = document.getElementById('szfAdminChatBody');
    let lastId = 0;
    document.querySelectorAll('.szf-admin-msg').forEach(el => { lastId = Math.max(lastId, parseInt(el.dataset.id)); });
    body.scrollTop = body.scrollHeight;

    function renderMessage(m) {
        const div = document.createElement('div');
        div.className = 'szf-admin-msg ' + m.sender_type;
        div.dataset.id = m.id;
        const bubble = document.createElement('div');
        bubble.className = 'szf-admin-msg-bubble';
        bubble.textContent = m.message;
        const time = document.createElement('div');
        time.className = 'szf-admin-msg-time';
        time.textContent = m.time + ' · ' + m.sender_type.charAt(0).toUpperCase() + m.sender_type.slice(1);
        div.appendChild(bubble);
        div.appendChild(time);
        body.appendChild(div);
        lastId = Math.max(lastId, m.id);
        body.scrollTop = body.scrollHeight;
    }

    async function poll() {
        try {
            const res = await fetch(`{{ route('admin.chat.poll', $session) }}?after_id=${lastId}`, {
                headers: { 'Accept': 'application/json' },
            });
            const data = await res.json();
            data.messages.forEach(renderMessage);
        } catch (e) { /* ignore */ }
    }
    setInterval(poll, 3000);

    const form = document.getElementById('szfAdminReplyForm');
    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const input = document.getElementById('szfAdminReplyInput');
            const text = input.value.trim();
            if (!text) return;
            input.value = '';
            input.disabled = true;

            const res = await fetch('{{ route("admin.chat.reply", $session) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({ message: text }),
            });
            await res.json();
            renderMessage({ id: lastId + 1, sender_type: 'admin', message: text, time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) });
            input.disabled = false;
            input.focus();
        });
    }
})();
</script>
@endsection
