<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // Display Notifications

    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        $totalNotifications = Notification::where('user_id', Auth::id())
            ->count();

        $unreadNotifications = Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();

        $readNotifications = Notification::where('user_id', Auth::id())
            ->where('is_read', true)
            ->count();

        return view('visitor.notifications.index', compact(
            'notifications',
            'totalNotifications',
            'unreadNotifications',
            'readNotifications'
        ));
    }

    // Mark One Notification As Read

    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->findOrFail($id);

        $notification->is_read = true;
        $notification->save();

        return back()->with('success', 'Notification marked as read.');
    }

    // Mark All Notifications As Read

    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true
            ]);

        return back()->with('success', 'All notifications marked as read.');
    }
}