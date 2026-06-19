<?php

namespace App\Listeners\Customer;

use App\Events\DesignCreated;
use App\Models\Customer;
use App\Notifications\Customer\NewDesignNotification;
use App\Enums\PermissionsEnum;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class SendNewDesignNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(DesignCreated $event): void
    {
        $design = $event->design;

        Customer::whereHas('deviceTokens')
            ->chunk(500, function ($customers) use ($design) {
                try {
                    // نرسل إشعار التصميم فقط لمن يملك:
                    // 1. صلاحية رؤية التصاميم
                    // 2. صلاحية استلام الإشعارات
                    $eligibleCustomers = $customers->filter(function ($customer) {
                        return $customer->can(PermissionsEnum::CUST_DESIGNS_VIEW) &&
                               $customer->can(PermissionsEnum::CUST_NOTIFICATIONS_VIEW_OWN);
                    });

                    if ($eligibleCustomers->isNotEmpty()) {
                        Notification::send($eligibleCustomers, new NewDesignNotification($design));
                    }
                } catch (\Exception $e) {
                    Log::error("Failed to send design notifications batch: " . $e->getMessage());
                }
            });
    }
}
