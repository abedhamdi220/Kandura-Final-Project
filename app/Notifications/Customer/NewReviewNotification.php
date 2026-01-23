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
            'title' => '🌟 تقييم جديد لتصميمك!',
            'message' => 'لقد حصل أحد تصاميمك على تقييم جديد، تفقد التطبيق الآن.',
            'design_image' => $this->review->reviewable->image_url ?? null,
            'rating' => $this->review->rating,
            'review_id' => $this->review->id,
        ];
    }

    public function toFcm($notifiable)
    {
        return [
            'title' => '🌟 تقييم جديد لتصميمك!',
            'body' => "لقد حصلت على تقييم {$this->review->rating} نجوم ⭐️. اضغط للتفاصيل.",
            'image' => $this->review->reviewable->image_url ?? null, 
            'data' => [
                'type' => 'customer_review',
                'review_id' => (string) $this->review->id,
                'design_id' => (string) $this->review->reviewable_id,
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
            ]
        ];
    }
}