<?php

namespace App\Http\Controllers;

use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(DatabaseNotification $notification)
    {
        $userNotification = auth()->user()
            ->notifications()
            ->where('id', $notification->id)
            ->firstOrFail();

        $userNotification->markAsRead();

        $url = $userNotification->data['url'] ?? route('notifications.index');

        return redirect($url);
    }

    public function markAllAsRead()
    {
        auth()->user()
            ->unreadNotifications
            ->markAsRead();

        return redirect()
            ->route('notifications.index')
            ->with('success', 'All notifications marked as read.');
    }
}