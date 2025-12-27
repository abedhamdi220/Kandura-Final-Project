<?php

namespace App\Listeners;

use App\Events\DesignCreated;
use App\Http\Service\FirebaseNotificationService;
use App\Models\Customer;
use App\Notifications\NewDesignNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendNewDesignNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(protected FirebaseNotificationService $firebaseService)
    {
    }

    /**
     * Handle the event.
     */
    public function handle(DesignCreated $event): void
    {
        $design = $event->design;
        $title = "new design";
        $body = "new design has been relised,check it now";
        
        Customer::whereHas('deviceTokens')->with('deviceTokens')->chunk(500, function ($customers) use ($design, $title, $body) {
            foreach ($customers as $customer) {
                $tokens = $customer->deviceTokens->pluck('token')->toArray();

                if (!empty($tokens)) {
                    $this->firebaseService->sendToTokens(
                        $tokens,
                        $title,
                        $body,
                        ['type' => 'new_design', 'design_id' => (string)$design->id]
                    );
                }
                $customer->notify(new NewDesignNotification($design));
            }
        });
    }
}