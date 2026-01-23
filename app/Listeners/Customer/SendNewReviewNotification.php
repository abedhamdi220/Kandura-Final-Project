<?php

namespace App\Listeners\Customer;

use App\Events\ReviewCreated;
use App\Models\Design;
use App\Models\Order;
use App\Notifications\Customer\NewReviewNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendNewReviewNotification implements ShouldQueue
{
 
    public function handle(ReviewCreated $event): void
    {
        $review = $event->review;
        if ($review->reviewable_type === Design::class) {
            $design = $review->reviewable;
            $owner = $design->customer; 
            
            if ($owner) {
                $owner->notify(new NewReviewNotification($review));
            }
        } 

        elseif ($review->reviewable_type === Order::class) {
            $order = $review->reviewable;
            $designOwners = $order->items
                ->map(fn($item) => $item->design->customer ?? null)
                ->filter()      
                ->unique('id');

            if ($designOwners->count() > 0) {
                Notification::send($designOwners, new NewReviewNotification($review));
            }
        }
    }
}