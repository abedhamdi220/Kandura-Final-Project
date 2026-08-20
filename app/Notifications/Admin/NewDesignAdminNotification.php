<?php

namespace App\Notifications\Admin;

use App\Channels\FcmChannel;
use App\Models\Design;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewDesignAdminNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Design $design)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', FcmChannel::class];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'new_design',
            'design_id' => $this->design->id,
            'title' => __('notifications.admin.New Design Created'),
            'message' => __('notifications.admin.Design :name created by :user', [
                'name' => $this->design->name,
                'user' => $this->design->customer->profile->name ?? 'Unknown'
            ]),
            'created_at' => now(),
        ];
    }

    public function toFcm(object $notifiable): array
    {
        return [
            'title' => __('notifications.admin.New Design Created'),
            'body'  => __('notifications.admin.Design :name created by :user', [
                'name' => $this->design->name,
                'user' => $this->design->customer->profile->name ?? 'Unknown'
            ]),
            'data'  => [
                'type' => 'new_design',
                'id'   => (string) $this->design->id,
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
            ]
        ];
    }
}
