<?php

namespace App\Listeners;

use App\Events\SendInvoiceEvent;
use App\Http\Service\UltraMsgService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class ProcessInvoiceSending implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;

    public function __construct(protected UltraMsgService $ultraMsgService)
    {
    }

    public function handle(SendInvoiceEvent $event): void
    {
        try {
            $order = $event->order;
            $order->load(['customer.profile']);
            
            $phone = $order->customer->phone ?? null;

            if ($phone) {
                $this->sendInvoiceWithFile($order, $phone);
            }
        } catch (\Exception $e) {
            Log::error("Error processing invoice sending for Order #{$event->order->id}: " . $e->getMessage());
        }
    }

    protected function sendInvoiceWithFile($order, $phone)
    {
        // توليد الرابط العام للفاتورة
        $hash = md5($order->created_at . $order->id); 
        $downloadLink = route('invoice.download.public', ['order' => $order->id, 'hash' => $hash]); 
    
        $customerName = $order->customer->profile->name ?? 'User';
        $filename = "invoice-{$order->order_number}.pdf";
        
        // نص الرسالة المرفق مع الملف
        $caption = __('notifications.invoice.whatsapp_message', [
            'name' => $customerName,
            'order_number' => $order->order_number,
            'total' => $order->grand_total,
            'link' => '' // لا حاجة للرابط هنا لأن الملف مرفق، أو يمكنك تركه
        ]);

        // محاولة إرسال الملف (تتطلب أن يكون الرابط public accessible)
        $sent = $this->ultraMsgService->sendDocument($phone, $downloadLink, $filename, $caption);
        
        // إذا فشل إرسال الملف (ربما الرابط محلي local)، نرسل رسالة نصية فقط كاحتياط
        if (!$sent) {
            $fallbackMessage = $caption . "\n" . $downloadLink;
            $this->ultraMsgService->sendWhatsAppMessage($phone, $fallbackMessage);
        }
    }
}