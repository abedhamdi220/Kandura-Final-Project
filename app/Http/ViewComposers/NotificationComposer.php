<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Http\Services\NotificationService;

class NotificationComposer
{
    /**
     * Create a new profile composer.
     */
    public function __construct(protected NotificationService $notificationService) {}

    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $admin = Auth::guard('admin')->user();

        if ($admin) {
            // نستخدم السيرفس المحسنة
            $unreadNotifications = $this->notificationService->getUnreadNotifications(10);
            $unreadCount = $this->notificationService->getUnreadCount();
        } else {
            $unreadNotifications = collect();
            $unreadCount = 0;
        }

        $view->with('navbarNotifications', $unreadNotifications);
        $view->with('unreadCount', $unreadCount);
    }
}