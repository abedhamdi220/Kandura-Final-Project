<?php

namespace App\Listeners\Admin;

use App\Events\UserRegistered;
use App\Models\Admin;
use App\Notifications\Admin\NewUserRegisteredNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendAdminNewUserNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(UserRegistered $event): void
    {
        $admins = Admin::all();

        if ($admins->count() > 0) {
            Notification::send($admins, new NewUserRegisteredNotification($event->customer));
        }
    }
}