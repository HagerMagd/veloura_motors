<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationsController extends Controller
{


    public function index()
    {
        $notifications = auth('admin')->user()
            ->notifications()
            ->where('type', '!=', \App\Notifications\NewContactMessageNotification::class)
            ->latest()
            ->paginate(10);

        $totalNotifications = auth('admin')->user()
            ->notifications()
            ->where('type', '!=', \App\Notifications\NewContactMessageNotification::class)
            ->count();

        $unreadCount = auth('admin')->user()
            ->unreadNotifications()
            ->where('type', '!=', \App\Notifications\NewContactMessageNotification::class)
            ->count();

        return view('admin_dasboard.notifications.notifications', compact(
            'notifications',
            'totalNotifications',
            'unreadCount'
        ));
    }

    public function markRead($id)
    {
        $notification = auth('admin')->user()->unreadNotifications()->findOrFail($id);
        $notification->markAsRead();
        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read'
        ]);
    }
}
