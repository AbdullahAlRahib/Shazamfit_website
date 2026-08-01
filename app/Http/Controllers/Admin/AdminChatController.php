<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use Illuminate\Http\Request;

class AdminChatController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'live');

        $liveCount     = ChatSession::where('status', 'live')->count();
        $botCount      = ChatSession::where('status', 'bot')->whereHas('messages')->count();
        $resolvedCount = ChatSession::where('status', 'resolved')->count();

        $status = match ($tab) {
            'bot'      => 'bot',
            'resolved' => 'resolved',
            default    => 'live',
        };

        $query = ChatSession::with(['user', 'messages' => fn ($q) => $q->latest('id')->limit(1)])
            ->where('status', $status);

        if ($status === 'bot') {
            $query->whereHas('messages');
        }

        $sessions = $query->orderByDesc('last_message_at')->paginate(20);

        return view('admin.chat.index', compact('sessions', 'tab', 'liveCount', 'botCount', 'resolvedCount'));
    }

    public function show(ChatSession $session)
    {
        $session->update(['admin_unread_count' => 0]);
        $messages = $session->messages()->get();

        return view('admin.chat.show', compact('session', 'messages'));
    }

    public function reply(Request $request, ChatSession $session)
    {
        $request->validate(['message' => 'required|string|max:2000']);

        ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender_type'     => 'admin',
            'message'         => trim($request->message),
        ]);

        $session->update([
            'status'                => 'live',
            'customer_unread_count' => $session->customer_unread_count + 1,
            'last_message_at'       => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Reply sent.');
    }

    public function resolve(ChatSession $session)
    {
        $session->update(['status' => 'resolved', 'bot_context' => null]);

        return redirect()->route('admin.chat.index')->with('success', 'Conversation marked as resolved.');
    }

    public function reopen(ChatSession $session)
    {
        $session->update(['status' => 'live']);

        return redirect()->route('admin.chat.show', $session)->with('success', 'Conversation reopened.');
    }

    /**
     * Lightweight polling endpoint: new messages for the currently open session (admin side)
     * plus the current unread live-chat count for the sidebar badge.
     */
    public function poll(Request $request, ChatSession $session)
    {
        $afterId = (int) $request->query('after_id', 0);
        $messages = $session->messages()->where('id', '>', $afterId)->orderBy('id')->get();

        if ($messages->isNotEmpty()) {
            $session->update(['admin_unread_count' => 0]);
        }

        return response()->json([
            'session' => [
                'id'     => $session->id,
                'status' => $session->fresh()->status,
            ],
            'messages' => $messages->map(fn ($m) => [
                'id'          => $m->id,
                'sender_type' => $m->sender_type,
                'message'     => $m->message,
                'time'        => $m->created_at->format('h:i A'),
            ]),
        ]);
    }

    public function unreadCount()
    {
        return response()->json([
            'count' => ChatSession::where('status', 'live')->where('admin_unread_count', '>', 0)->count(),
        ]);
    }
}
