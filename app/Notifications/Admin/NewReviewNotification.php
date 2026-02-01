<?php

namespace App\Notifications\Admin;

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
        $modelName = class_basename($this->review->reviewable_type);

        return [
            'type' => 'admin_review',
            'title' => __('notifications.admin.New Review Submitted'),
            'message' => __('notifications.admin.A new :rating-star review was placed on :type #:id', [
                'rating' => $this->review->rating,
                'type' => $modelName,
                'id' => $this->review->reviewable_id
            ]),
            'review_id' => $this->review->id,
            'rating' => $this->review->rating,
            'reviewer_name' => $this->review->customer->name ?? 'Guest',
        ];
    }

    public function toFcm($notifiable)
    {
        return [
            'title' => __('notifications.admin.New Review Alert'),
            'body' => __('notifications.admin.New :rating stars review on ID #:id. Check Dashboard.', [
                'rating' => $this->review->rating,
                'id' => $this->review->reviewable_id
            ]),
            'data' => [
                'type' => 'admin_review',
                'review_id' => (string) $this->review->id,
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
            ]
        ];
    }
}
