<?php

namespace App\Listeners\Admin;

use App\Events\OrderCreated;
use App\Models\Admin;
use App\Notifications\Admin\NewOrderAdminNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendAdminNewOrderNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(OrderCreated $event): void
    {
        $admins = Admin::all();

        if ($admins->count() > 0) {
            Notification::send($admins, new NewOrderAdminNotification($event->order));
        }
    }
}