<?php

namespace App\Notifications;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewReviewNotification extends Notification
{
    use Queueable;

    public function __construct(public Review $review)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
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
            // هنا نترجم نوع الشيء الذي تم تقييمه (طلب أو تصميم)
            'message'         => __('messages.New review received for your :item', ['item' => __($modelName)]),
        ];
    }
}