<?php

namespace App\Notifications\Admin;

use App\Channels\FcmChannel;
use App\Models\Customer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewUserRegisteredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Customer $customer)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', FcmChannel::class];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'new_user',
            'customer_id' => $this->customer->id,
            'title' => __('notifications.admin.New User Registered'),
            'message' => __('notifications.admin.User :name has joined.', ['name' => $this->customer->profile->name ?? 'Unknown']),
            'created_at' => now(),
        ];
    }


    public function toFcm(object $notifiable): array
    {
        return [
            'title' => __('notifications.admin.New User Registered'),
            'body'  => __('notifications.admin.User :name has joined.', ['name' => $this->customer->profile->name ?? 'Unknown']),
            'data'  => [
                'type' => 'new_user',
                'id'   => (string) $this->customer->id,
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
            ]
        ];
    }
}