<?php

namespace App\Notifications;

use App\Models\Review;
use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class NewReviewNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Review $review)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', FcmChannel::class];
    }

    public function toDatabase(object $notifiable): array
    {
        $modelName = class_basename($this->review->reviewable_type);
        return [
            'review_id'       => $this->review->id,
            'comment'         => $this->review->comment,
            'rating'          => $this->review->rating,
            'reviewable_type' => $modelName,
            'reviewable_id'   => $this->review->reviewable_id,
            'message'         => __('notifications.New review received for your :item', ['item' => __($modelName)]),
        ];
    }

    public function toFcm(object $notifiable): array
    {
        $truncatedComment = mb_substr($this->review->comment, 0, 50) . "...";
        
        return [
            'title' => __('notifications.review.new_title'),
            'body'  => __('notifications.review.new_body', ['comment' => $truncatedComment]),
            'data'  => [
                'type' => 'new_review',
                'review_id' => (string)$this->review->id,
                'rating' => (string)$this->review->rating
            ]
        ];
    }
}