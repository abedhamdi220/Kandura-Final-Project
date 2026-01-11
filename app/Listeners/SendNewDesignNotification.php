<?php

namespace App\Listeners;

use App\Events\DesignCreated;
use App\Http\Service\FirebaseNotificationService;
use App\Models\Customer;
use App\Notifications\NewDesignNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendNewDesignNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(protected FirebaseNotificationService $firebaseService)
    {
    }

    public function handle(DesignCreated $event): void
    {
        $design = $event->design;
        
        // Localization
        $title = __('notifications.design.new_title');
        $body = __('notifications.design.new_body');
        
        Customer::whereHas('deviceTokens')
            ->with('deviceTokens')
            ->chunk(500, function ($customers) use ($design, $title, $body) {
                foreach ($customers as $customer) {
                    try {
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
                        
                    } catch (\Exception $e) {
                         Log::error("Failed to notify customer {$customer->id} for design: " . $e->getMessage());
                    }
                }
            });
    }
}