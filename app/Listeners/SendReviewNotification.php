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
use Illuminate\Support\Facades\Log;

class SendReviewNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(protected FirebaseNotificationService $firebaseService) 
    {
    }

    public function handle(ReviewCreated $event): void
    {
        try {
            $review = $event->review;
            
            // Localization
            $title = __('notifications.review.new_title');
            $truncatedComment = mb_substr($review->comment, 0, 50) . "..."; // mb_substr for Arabic support
            $body = __('notifications.review.new_body', ['comment' => $truncatedComment]);
            
            $data = [
                'type' => 'new_review',
                'review_id' => (string)$review->id,
                'rating' => (string)$review->rating
            ];

            if ($review->reviewable_type === Design::class) {
                $this->handleDesignReview($review, $title, $body, $data);
            } elseif ($review->reviewable_type === Order::class) {
                $this->handleOrderReview($review, $title, $body, $data);
            }
        } catch (\Exception $e) {
            Log::error("Error in SendReviewNotification: " . $e->getMessage());
        }
    }

    protected function handleDesignReview($review, $title, $body, $data)
    {
        $design = $review->reviewable;
        $owner = $design->customer;
        
        if ($owner) {
            $owner->notify(new NewReviewNotification($review));
            
            $tokens = $owner->deviceTokens()->pluck('token')->toArray();
            if (!empty($tokens)) {
                $this->firebaseService->sendToTokens($tokens, $title, $body, $data);
            }
        }
    }

    protected function handleOrderReview($review, $title, $body, $data)
    {
        $order = $review->reviewable;

        // Notify Admins
        $admins = Admin::all();
        Notification::send($admins, new NewReviewNotification($review));
        
        $adminTokens = Admin::whereHas('deviceTokens')
            ->with('deviceTokens')
            ->get()
            ->pluck('deviceTokens.*.token')
            ->flatten()
            ->toArray();
            
        $this->firebaseService->sendToTokens($adminTokens, $title, $body, $data);

        // Notify Design Owners involved in the order
        $designOwners = $order->items
            ->map(fn($item) => $item->design->customer ?? null)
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