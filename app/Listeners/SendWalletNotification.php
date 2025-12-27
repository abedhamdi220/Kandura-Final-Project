<?php

namespace App\Listeners;

use App\Events\WalletTransactionProcessed;
use App\Http\Service\FirebaseNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendWalletNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct(protected FirebaseNotificationService $firebaseService)
    {
    }

    /**
     * Handle the event.
     */
    public function handle(WalletTransactionProcessed $event): void
    {
        $customer = $event->customer;

        if ($customer) {
            $tokens = $customer->deviceTokens()->pluck('token')->toArray();

            if (!empty($tokens)) {
                $isDeposit = $event->type === 'deposit';
                $title = $isDeposit ? 'إيداع رصيد' : 'سحب رصيد';
                $action = $isDeposit ? 'إضافة' : 'خصم';

                $body = "تم {$action} مبلغ {$event->amount} إلى محفظتك بنجاح.";

                $data = [
                    'type' => 'wallet_update',
                    'transaction_type' => $event->type,
                    'amount' => (string) $event->amount
                ];

                $this->firebaseService->sendToTokens($tokens, $title, $body, $data);
            }
        }
    }
}