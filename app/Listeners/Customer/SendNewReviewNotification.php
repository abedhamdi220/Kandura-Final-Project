<?php

namespace App\Listeners\Customer;

use App\Events\ReviewCreated;
use App\Models\Design;
use App\Models\Order;
use App\Notifications\Customer\NewReviewNotification;
use App\Enums\PermissionsEnum;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendNewReviewNotification implements ShouldQueue
{

    public function handle(ReviewCreated $event): void
    {
        $review = $event->review;

        // 1. إذا كان التقييم على تصميم مباشرة
        if ($review->reviewable_type === Design::class) {
            $design = $review->reviewable;
            $owner = $design->customer;

            // التحقق: يملك التصميم + يرى التقييمات + يستقبل الإشعارات
            if ($owner &&
                $owner->can(PermissionsEnum::CUST_REVIEWS_VIEW_OWN) &&
                $owner->can(PermissionsEnum::CUST_NOTIFICATIONS_VIEW_OWN)
            ) {
                $owner->notify(new NewReviewNotification($review));
            }
        }

        // 2. إذا كان التقييم على طلب (يحتوي تصاميم)
        elseif ($review->reviewable_type === Order::class) {
            $order = $review->reviewable;

            // جلب أصحاب التصاميم وفلترتهم بناءً على الصلاحيات المزدوجة
            $designOwners = $order->items
                ->map(fn($item) => $item->design->customer ?? null)
                ->filter(function ($owner) {
                    return $owner &&
                           $owner->can(PermissionsEnum::CUST_REVIEWS_VIEW_OWN) &&
                           $owner->can(PermissionsEnum::CUST_NOTIFICATIONS_VIEW_OWN);
                })
                ->unique('id');

            if ($designOwners->count() > 0) {
                Notification::send($designOwners, new NewReviewNotification($review));
            }
        }
    }
}
