<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomNotification;

class NotificationController extends Controller
{
    /**
     * Display a list of all user notifications.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        $unreadCount = $user->customNotifications()->where('is_read', false)->count();

        if ($request->expectsJson() || $request->ajax()) {
            $notifications = $user->customNotifications()
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();
                
            return response()->json([
                'notifications' => $notifications,
                'unread_count' => $unreadCount
            ]);
        }
        
        $notifications = $user->customNotifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    /**
     * Mark a specific notification as read.
     */
    public function markRead(Request $request, $id)
    {
        $notification = CustomNotification::where('user_id', $request->user()->id)->findOrFail($id);
        $notification->update(['is_read' => true]);

        if ($request->expectsJson()) {
            return response()->json(['success' => 'Notification marked as read.']);
        }

        return redirect()->back()->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllRead(Request $request)
    {
        $request->user()->customNotifications()
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if ($request->expectsJson()) {
            return response()->json(['success' => 'All notifications marked as read.']);
        }

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }
}
