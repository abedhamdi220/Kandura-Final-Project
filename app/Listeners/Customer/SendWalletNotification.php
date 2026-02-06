<?php

namespace App\Listeners\Customer;

use App\Events\WalletTransactionProcessed;
use App\Notifications\Customer\WalletUpdateNotification;
use App\Enums\PermissionsEnum;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendWalletNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(WalletTransactionProcessed $event): void
    {
        $customer = $event->customer;

        // التحقق المزدوج: يجب أن يكون قادراً على رؤية المعاملات + قادراً على استلام الإشعارات
        if ($customer &&
            $customer->can(PermissionsEnum::CUST_WALLET_VIEW_TRANSACTIONS) &&
            $customer->can(PermissionsEnum::CUST_NOTIFICATIONS_VIEW_OWN)
        ) {
            $customer->notify(new WalletUpdateNotification($event->type, $event->amount));
        }
    }
}
