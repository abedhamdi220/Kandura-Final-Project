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
            'title'      => __('notifications.New Design Available!'),
            'message'    => __('notifications.Check out our latest design: :name', ['name' => $this->design->name ?? __('New Design')]),
            'url'        => url('/designs/' . $this->design->id),
            'created_at' => now(),
        ];
    }
}