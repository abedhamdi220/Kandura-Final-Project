<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class NotificationService
{
    /**
     * جلب إشعارات المستخدم الحالي (Admin) مع التصفح
     */
    public function getAdminNotifications($perPage = 10)
    {
        return Auth::guard('admin')->user()
            ->notifications()
            ->paginate($perPage);
    }

    /**
     * جلب الإشعارات غير المقروءة فقط للناف بار مع حد أقصى للأداء
     * (تم التعديل لإضافة $limit)
     */
    public function getUnreadNotifications($limit = 10)
    {
        // نستخدم take لجلب عدد محدد فقط لتخفيف الحمل على الذاكرة
        return Auth::guard('admin')->user()
            ->unreadNotifications()
            ->latest()
            ->take($limit)
            ->get();
    }

    /**
     * الحصول على عدد الإشعارات غير المقروءة
     */
    public function getUnreadCount()
    {
        return Auth::guard('admin')->user()->unreadNotifications()->count();
    }

    /**
     * تحديد إشعار واحد كمقروء
     */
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

    /**
     * تحديد الكل كمقروء
     */
    public function markAllAsRead()
    {
        Auth::guard('admin')->user()->unreadNotifications->markAsRead();
    }

    /**
     * حذف إشعار
     */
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