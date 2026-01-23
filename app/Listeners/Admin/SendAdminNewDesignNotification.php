<?php

namespace App\Listeners\Admin;

use App\Events\DesignCreated;
use App\Models\Admin;

use App\Notifications\Admin\NewDesignAdminNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;


class SendAdminNewDesignNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(DesignCreated $event): void
    {
        $admins = Admin::all();

        if ($admins->count() > 0) {
            Notification::send($admins, new NewDesignAdminNotification($event->design));
        }
    }
}