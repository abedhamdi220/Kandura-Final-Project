<?php

namespace App\Listeners;

use App\Events\WalletTransactionProcessed;
use App\Http\Service\FirebaseNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendWalletNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(protected FirebaseNotificationService $firebaseService)
    {
    }

    public function handle(WalletTransactionProcessed $event): void
    {
        try {
            $customer = $event->customer;

            if (!$customer) {
                return;
            }

            $tokens = $customer->deviceTokens()->pluck('token')->toArray();

            if (!empty($tokens)) {
                $isDeposit = $event->type === 'deposit';
                
                // Use Localization
                $title = $isDeposit 
                    ? __('notifications.wallet.deposit_title') 
                    : __('notifications.wallet.withdraw_title');
                
                $bodyKey = $isDeposit 
                    ? 'notifications.wallet.deposit_body' 
                    : 'notifications.wallet.withdraw_body';
                    
                $body = __($bodyKey, ['amount' => $event->amount]);

                $data = [
                    'type' => 'wallet_update',
                    'transaction_type' => $event->type,
                    'amount' => (string) $event->amount
                ];

                $this->firebaseService->sendToTokens($tokens, $title, $body, $data);
            }
        } catch (\Exception $e) {
            Log::error("Error in SendWalletNotification: " . $e->getMessage());
        }
    }
}