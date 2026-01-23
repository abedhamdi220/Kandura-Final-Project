<?php
namespace App\Listeners\Admin;

use App\Events\ReviewCreated;
use App\Models\Admin;
use App\Notifications\Admin\NewReviewNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendNewReviewNotification implements ShouldQueue
{
    public function handle(ReviewCreated $event): void
    {
        $admins = Admin::all();
        Notification::send($admins, new NewReviewNotification($event->review));
    }
}