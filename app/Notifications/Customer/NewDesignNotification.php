<?php

namespace App\Notifications\Customer;

use App\Models\Design;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewDesignNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Design $design)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'design_id'  => $this->design->id,
            'title'      => __('notifications.design.new_title'),
            'message'    => __('notifications.design.new_body', ['name' => $this->design->name ?? __('notifications.new design')]),
            'url'        => url('/designs/' . $this->design->id),
            'created_at' => now(),
        ];
    }
}
