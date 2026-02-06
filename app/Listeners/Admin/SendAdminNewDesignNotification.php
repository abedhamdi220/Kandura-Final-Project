<?php

namespace App\Listeners\Admin;

use App\Enums\PermissionsEnum;
use App\Events\DesignCreated;
use App\Models\Admin;
use App\Notifications\Admin\NewDesignAdminNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendAdminNewDesignNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(DesignCreated $event): void
    {
        // جلب المسؤولين الذين يمتلكون صلاحية التصاميم + الإشعارات
        $admins = Admin::all()->filter(function ($admin) {
            return $admin->can(PermissionsEnum::DESIGNS_VIEW) &&
                   $admin->can(PermissionsEnum::NOTIFICATIONS_VIEW);
        });

        if ($admins->isNotEmpty()) {
            Notification::send($admins, new NewDesignAdminNotification($event->design));
        }
    }
}
