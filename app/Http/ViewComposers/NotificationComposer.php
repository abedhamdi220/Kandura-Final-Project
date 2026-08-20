<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService;

class NotificationComposer
{

    public function __construct(protected NotificationService $notificationService) {}


    public function compose(View $view): void
    {
        $admin = Auth::guard('admin')->user();

        if ($admin) {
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