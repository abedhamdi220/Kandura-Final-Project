<?php

namespace App\Listeners\Admin;

use App\Enums\PermissionsEnum;
use App\Events\OrderCreated;
use App\Models\Admin;
use App\Notifications\Admin\NewOrderAdminNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendAdminNewOrderNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(OrderCreated $event): void
    {
        // جلب المسؤولين الذين يمتلكون صلاحية الطلبات + الإشعارات
        $admins = Admin::all()->filter(function ($admin) {
            return $admin->can(PermissionsEnum::ORDERS_VIEW) &&
                   $admin->can(PermissionsEnum::NOTIFICATIONS_VIEW);
        });

        if ($admins->isNotEmpty()) {
            Notification::send($admins, new NewOrderAdminNotification($event->order));
        }
    }
}
