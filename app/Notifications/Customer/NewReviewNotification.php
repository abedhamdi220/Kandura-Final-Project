<?php

namespace App\Notifications\Customer;

use App\Channels\FcmChannel;
use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewReviewNotification extends Notification
{
    use Queueable;

    public function __construct(public Review $review) {}

    public function via($notifiable)
    {
        return ['database', FcmChannel::class];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'customer_review',
            'title' => __('notifications.review.customer_title'),
            // تأكد من أن ملف الترجمة يحتوي على مفتاح customer_body يقبل متغير :rating
            'message' => __('notifications.review.customer_body', ['rating' => $this->review->rating]),
            'design_image' => $this->review->reviewable->image_url ?? null,
            'rating' => $this->review->rating,
            'review_id' => $this->review->id,
        ];
    }

    public function toFcm($notifiable)
    {
        return [
            'title' => __('notifications.review.customer_title'),
            'body' => __('notifications.review.customer_body', ['rating' => $this->review->rating]),
            'image' => $this->review->reviewable->image_url ?? null,
            'data' => [
                'type' => 'customer_review',
                'review_id' => (string) $this->review->id,
            ],
        ];
    }
}
