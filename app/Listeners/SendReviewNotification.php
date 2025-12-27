<?php

namespace App\Listeners;

use App\Events\ReviewCreated;
use App\Http\Service\FirebaseNotificationService;
use App\Models\Admin;
use App\Models\Design;
use App\Models\Order;
use App\Notifications\NewReviewNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendReviewNotification implements ShouldQueue
{

    /**
     * Create the event listener.
     */
    use InteractsWithQueue;

    public function __construct(protected FirebaseNotificationService $firebaseService) {}

    /**
     * Handle the event.
     */
    public function handle(ReviewCreated $event): void
    {
        $review = $event->review;
        $title = "new reviwed ";
        $body = "   you got a new reviewd: " . substr($review->comment, 0, 50) . "...";
        $data = [
            'type' => 'new_review',
            'review_id' => (string)$review->id,
            'rating' => (string)$review->rating
        ];
        if ($review->reviewable_type === Design::class) {
            $design = $review->reviewable;
            $owner = $design->customer;
            if ($owner) {
                $owner->notify(new NewReviewNotification($review));
                
                $tokens = $owner->deviceTokens()->pluck('token')->toArray();
                if (!empty($tokens)) {
                    $this->firebaseService->sendToTokens(
                        $tokens,
                        $title,
                        $body,
                        $data
                    );
                }
            }
        } elseif ($review->reviewable_type === Order::class) {
            $order = $review->reviewable;

            $admins = Admin::all();
            Notification::send($admins, new NewReviewNotification($review));
            
            $adminTokens = Admin::whereHas('deviceTokens')->with('deviceTokens')->get()->pluck('deviceTokens.*.token')->flatten()->toArray();
            $this->firebaseService->sendToTokens($adminTokens, $title, $body, $data);

            $designOwners = $order->items
                ->map(fn($item) => $item->design->customer)
                ->filter()
                ->unique('id');

            if ($designOwners->count() > 0) {
                Notification::send($designOwners, new NewReviewNotification($review));

                foreach ($designOwners as $owner) {
                    $tokens = $owner->deviceTokens()->pluck('token')->toArray();
                    if (!empty($tokens)) {
                        $this->firebaseService->sendToTokens($tokens, $title, $body, $data);
                    }
                }
            }
        }
    }
}