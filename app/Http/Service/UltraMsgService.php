<?php

namespace App\Http\Service;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class UltraMsgService
{
    protected  $instanceId;
    protected  $token;
    public function __construct()
    {
        $this->instanceId = env('ULTRAMSG_INSTANCE_ID');
        $this->token = env('ULTRAMSG_TOKEN');
    }
    public function sendWhatsAppMessage($to, $body)
    {
        if (!$this->instanceId || !$this->token) {
            Log::error('UltraMsg credentials are missing in .env');
            return false;
        }
        $url = "https://api.ultramsg.com/{$this->instanceId}/messages/chat";
        try {
            $response = Http::post($url, [
                'token' => $this->token,
                'to' => $this->formatPhoneNumber($to),
                'body' => $body,
                'priority' => 10
            ]);
            if ($response->successful()) {
                Log::info("WhatsApp message sent successfully to {$to}");
                return true;
            } else {
                Log::error("UltraMsg API Error: " . $response->body());
                return false;
            }
        } catch (\Exception $e) {
            Log::error("UltraMsg Exception: " . $e->getMessage());
            return false;
        }
    }
    protected function formatPhoneNumber($phone)
    {
        return preg_replace('/[^0-9]/', '', $phone);
    }
}
