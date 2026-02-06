<?php

namespace App\Listeners\Admin;

use App\Enums\PermissionsEnum;
use App\Events\UserRegistered;
use App\Models\Admin;
use App\Notifications\Admin\NewUserRegisteredNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendAdminNewUserNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(UserRegistered $event): void
    {
        // جلب المسؤولين الذين يمتلكون صلاحية العملاء + الإشعارات
        $admins = Admin::all()->filter(function ($admin) {
            return $admin->can(PermissionsEnum::CUSTOMERS_VIEW) &&
                   $admin->can(PermissionsEnum::NOTIFICATIONS_VIEW);
        });

        if ($admins->isNotEmpty()) {
            Notification::send($admins, new NewUserRegisteredNotification($event->customer));
        }
    }
}
