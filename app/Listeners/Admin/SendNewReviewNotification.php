<?php
namespace App\Listeners\Admin;

use App\Enums\PermissionsEnum;
use App\Events\ReviewCreated;
use App\Models\Admin;
use App\Notifications\Admin\NewReviewNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendNewReviewNotification implements ShouldQueue
{
    public function handle(ReviewCreated $event): void
    {
        // جلب المسؤولين الذين يمتلكون صلاحية التقييمات + الإشعارات
        $admins = Admin::all()->filter(function ($admin) {
            return $admin->can(PermissionsEnum::REVIEWS_VIEW) &&
                   $admin->can(PermissionsEnum::NOTIFICATIONS_VIEW);
        });

        if ($admins->isNotEmpty()) {
            Notification::send($admins, new NewReviewNotification($event->review));
        }
    }
}
