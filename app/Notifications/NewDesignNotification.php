<?php

namespace App\Notifications;

use App\Models\Design;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewDesignNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Design $design)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'design_id' => $this->design->id,
            'title' => 'تصميم جديد متاح!',
            'message' => 'تفقد أحدث التصاميم المضافة: ' . $this->design->name ?? 'تصميم جديد',
            'url' => url('/designs/' . $this->design->id),
            'created_at' => now(),
        ];
    }
}