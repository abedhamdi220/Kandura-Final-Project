<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class NotificationService
{
    protected function getUser()
    {
        return Auth::guard('admin')->user();
    }

    public function getAdminNotifications($perPage = 15, $search = null)
    {
        $query = $this->getUser()->notifications();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('data->title', 'LIKE', "%{$search}%")
                  ->orWhere('data->message', 'LIKE', "%{$search}%");
            });
        }

        // استخدام withQueryString للحفاظ على فلاتر البحث عند التنقل بين الصفحات
        return $query->paginate($perPage)->withQueryString();
    }

    public function getUnreadNotifications($limit = 10)
    {
        return $this->getUser()
            ->unreadNotifications()
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getUnreadCount()
    {
        // استعلام Count مباشر لتوفير الذاكرة
        return $this->getUser()->unreadNotifications()->count();
    }

    public function markAsRead($notificationId)
    {
        // تحديث مباشر في قاعدة البيانات (أسرع من جلب النموذج ثم حفظه)
        $updated = $this->getUser()
            ->notifications()
            ->where('id', $notificationId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return $updated > 0;
    }

    public function markAllAsRead()
    {
        // تحديث جماعي (Mass Update) بضربة واحدة لقاعدة البيانات
        $this->getUser()->unreadNotifications()->update(['read_at' => now()]);
    }

    public function deleteNotification($notificationId)
    {
        return $this->getUser()
            ->notifications()
            ->where('id', $notificationId)
            ->delete();
    }
}
