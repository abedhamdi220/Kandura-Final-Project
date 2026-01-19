<?php

namespace App\Notifications;

use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class WalletUpdateNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $type, public $amount) {}

    public function via(object $notifiable): array
    {
        // تم إضافة 'database' للقنوات
        return ['database', FcmChannel::class];
    }

    // الدالة الجديدة لتخزين الإشعار في قاعدة البيانات
    public function toDatabase(object $notifiable): array
    {
        $isDeposit = $this->type === 'deposit';
        $titleKey = $isDeposit ? 'notifications.wallet.deposit_title' : 'notifications.wallet.withdraw_title';
        $bodyKey = $isDeposit ? 'notifications.wallet.deposit_body' : 'notifications.wallet.withdraw_body';

        return [
            'type'   => 'wallet_update',
            'amount' => $this->amount,
            'transaction_type' => $this->type,
            'title'  => __($titleKey),
            'message'=> __($bodyKey, ['amount' => $this->amount]),
            'icon'   => $isDeposit ? 'fas fa-arrow-down' : 'fas fa-arrow-up', // مثال لأيقونة
            'url'    => url('/wallet'), // رابط المحفظة
            'created_at' => now(),
        ];
    }

    public function toFcm(object $notifiable): array
    {
        // ... (يبقى الكود القديم كما هو) ...
        $isDeposit = $this->type === 'deposit';

        $title = $isDeposit
            ? __('notifications.wallet.deposit_title')
            : __('notifications.wallet.withdraw_title');

        $bodyKey = $isDeposit
            ? 'notifications.wallet.deposit_body'
            : 'notifications.wallet.withdraw_body';

        return [
            'title' => $title,
            'body'  => __($bodyKey, ['amount' => $this->amount]),
            'data'  => [
                'type' => 'wallet_update',
                'transaction_type' => $this->type,
                'amount' => (string) $this->amount
            ]
        ];
    }
}