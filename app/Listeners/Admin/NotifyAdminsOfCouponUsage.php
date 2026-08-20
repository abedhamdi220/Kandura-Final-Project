<?php

namespace App\Listeners\Admin;

use App\Enums\PermissionsEnum;
use App\Events\OrderCreated;
use App\Models\Admin;
use App\Models\Coupon;
use App\Notifications\Admin\CouponUsedAdminNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class NotifyAdminsOfCouponUsage implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(OrderCreated $event): void
    {
        $order = $event->order;

        if (!$order->coupon_id) {
            return;
        }

        $coupon = Coupon::find($order->coupon_id);

        if (!$coupon) {
            return;
        }

        // يجب أن يمتلك المسؤول:
        // 1. (صلاحية الكوبونات أو صلاحية الطلبات)
        // 2. AND صلاحية الإشعارات
        $admins = Admin::all()->filter(function ($admin) {
            $hasContentAccess = $admin->can(PermissionsEnum::COUPONS_VIEW) || $admin->can(PermissionsEnum::ORDERS_VIEW);
            $hasNotificationAccess = $admin->can(PermissionsEnum::NOTIFICATIONS_VIEW);

            return $hasContentAccess && $hasNotificationAccess;
        });

        if ($admins->isNotEmpty()) {
            Notification::send($admins, new CouponUsedAdminNotification($order, $coupon));
        }
    }
}
