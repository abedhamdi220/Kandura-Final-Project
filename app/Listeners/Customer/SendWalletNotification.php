<?php

namespace App\Listeners\Customer;

use App\Events\WalletTransactionProcessed;
use App\Notifications\Customer\WalletUpdateNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendWalletNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(WalletTransactionProcessed $event): void
    {
        if ($event->customer) {
            $event->customer->notify(new WalletUpdateNotification($event->type, $event->amount));
        }
    }
}