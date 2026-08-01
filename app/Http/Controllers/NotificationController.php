<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()->notifications()->paginate(20);
        return view('account.notifications', compact('notifications'));
    }

    public function unreadCount()
    {
        return response()->json(['count' => Auth::user()->unreadNotifications()->count()]);
    }

    // Returns the last few unread/recent notifications for a lightweight dropdown preview, if needed later.
    public function recent()
    {
        $notifications = Auth::user()->notifications()->latest()->take(5)->get()->map(function ($n) {
            return [
                'id'      => $n->id,
                'title'   => $n->data['title'] ?? 'Notification',
                'message' => $n->data['message'] ?? '',
                'url'     => $n->data['url'] ?? null,
                'icon'    => $n->data['icon'] ?? 'bi-bell',
                'read'    => $n->read_at !== null,
                'time'    => $n->created_at->diffForHumans(),
            ];
        });

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => Auth::user()->unreadNotifications()->count(),
        ]);
    }

    public function markRead(Request $request, string $id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect($notification->data['url'] ?? route('account.notifications'));
    }

    public function markAllRead(Request $request)
    {
        Auth::user()->unreadNotifications->markAsRead();

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'All notifications marked as read.');
    }
}
