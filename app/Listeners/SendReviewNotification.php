<?php

namespace App\Listeners;

use App\Events\ReviewCreated;
use App\Models\Admin;
use App\Models\Design;
use App\Models\Order;
use App\Notifications\NewReviewNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendReviewNotification implements ShouldQueue
{
    use InteractsWithQueue;
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ReviewCreated $event): void
    {
        $review=$event->review;
        if($review->reviewable_type===Design::class){
           $design= $review->reviewable;
           $owner=$design->customer;
           $owner->notify(new NewReviewNotification($review));
        }
        elseif($review->reviewable_type===Order::class){
           $order= $review->reviewable;
           $admin=Admin::all();
           $admin->notify(new NewReviewNotification($review));
          $designOwners = $order->items
                ->map(fn($item) => $item->design->customer)
                ->filter() 
                ->unique('id');
            if ($designOwners->count() > 0) {
                $designOwners->notify( new NewReviewNotification($review));
            }
        }
}
}
