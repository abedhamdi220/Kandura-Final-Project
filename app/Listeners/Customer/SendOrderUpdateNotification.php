<?php

namespace App\Listeners\Customer;

use App\Events\OrderStatusUpdated;
use App\Notifications\Customer\OrderUpdateNotification;
use App\Enums\PermissionsEnum;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendOrderUpdateNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(OrderStatusUpdated $event): void
    {
        $order = $event->order;
        $customer = $order->customer;

        // يجب أن يمتلك العميل صلاحية تتبع الطلب AND صلاحية استلام الإشعارات
        if ($customer &&
            $customer->can(PermissionsEnum::CUST_ORDERS_TRACK_OWN) &&
            $customer->can(PermissionsEnum::CUST_NOTIFICATIONS_VIEW_OWN)
        ) {
            $customer->notify(new OrderUpdateNotification($order));
            Log::info("Order update notification sent to Customer #{$customer->id} for Order #{$order->order_number}");
        }
    }
}
