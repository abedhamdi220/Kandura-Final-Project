<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class NotificationService
{
    public function getAdminNotifications($perPage = 10)
    {
        return Auth::guard('admin')->user()
            ->notifications()
            ->paginate($perPage);
    }

    public function getUnreadNotifications($limit = 10)
    {
        return Auth::guard('admin')->user()
            ->unreadNotifications()
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getUnreadCount()
    {
        return Auth::guard('admin')->user()->unreadNotifications()->count();
    }

    public function markAsRead($notificationId)
    {
        $notification = Auth::guard('admin')->user()
            ->notifications()
            ->where('id', $notificationId)
            ->first();

        if ($notification) {
            $notification->markAsRead();
            return true;
        }

        return false;
    }

    public function markAllAsRead()
    {
        Auth::guard('admin')->user()->unreadNotifications->markAsRead();
    }

    public function deleteNotification($notificationId)
    {
        $notification = Auth::guard('admin')->user()
            ->notifications()
            ->where('id', $notificationId)
            ->first();

        if ($notification) {
            $notification->delete();
            return true;
        }
        return false;
    }
}
