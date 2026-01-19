<?php

namespace App\Listeners;

use App\Events\ReviewCreated;
use App\Models\Admin;
use App\Models\Design;
use App\Models\Order;
use App\Notifications\NewReviewNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendReviewNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(ReviewCreated $event): void
    {
        $review = $event->review;
        $notification = new NewReviewNotification($review);

        if ($review->reviewable_type === Design::class) {
            $design = $review->reviewable;
            $owner = $design->customer;
            if ($owner) {
                $owner->notify($notification);
            }
        } elseif ($review->reviewable_type === Order::class) {
            $order = $review->reviewable;

            $admins = Admin::all();
            Notification::send($admins, $notification);

            $designOwners = $order->items
                ->map(fn($item) => $item->design->customer ?? null)
                ->filter()
                ->unique('id');

            if ($designOwners->count() > 0) {
                Notification::send($designOwners, $notification);
            }
        }
    }
}
