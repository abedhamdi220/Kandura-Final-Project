<?php

namespace App\Listeners\Customer;

use App\Events\DesignCreated;
use App\Models\Customer;
use App\Notifications\Customer\NewDesignNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class SendNewDesignNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(DesignCreated $event): void
    {
        $design = $event->design;

        Customer::whereHas('deviceTokens')
            ->chunk(500, function ($customers) use ($design) {
                try {
                    Notification::send($customers, new NewDesignNotification($design));
                } catch (\Exception $e) {
                    Log::error("Failed to send design notifications batch: " . $e->getMessage());
                }
            });
    }
}