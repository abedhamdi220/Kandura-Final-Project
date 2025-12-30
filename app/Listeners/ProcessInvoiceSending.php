<?php

namespace App\Listeners;

use App\Events\SendInvoiceEvent;
use App\Http\Service\UltraMsgService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ProcessInvoiceSending implements ShouldQueue
{

    /**
     * Create the event listener.
     */
    public $tries = 3;

    public function __construct(protected UltraMsgService $ultraMsgService)
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(SendInvoiceEvent $event): void
    {
        $order=$event->order;
        $order->load(['customer']);
        $phone=$order->customer->phone;
        if($phone){
            $this->sendWhatsApp($order,$phone);
        }
    }
     protected function sendWhatsApp($order, $phone)
    {
      $hash = md5($order->created_at . $order->id); // مثال بسيط للهاش
        $downloadLink = route('invoice.download.public', ['order' => $order->id, 'hash' => $hash]); 
        
        // 2. تجهيز نص الرسالة
        $customerName = $order->customer->profile->name ?? 'عميلنا العزيز';
        $message = "مرحباً *$customerName*،\n\n";
        $message .= "شكراً لتسوقك معنا! 🛍️\n";
        $message .= "تم إصدار فاتورة طلبك رقم: *#{$order->order_number}*\n";
        $message .= "قيمة الفاتورة: *{$order->grand_total}*\n\n";
        $message .= "يمكنك تحميل تفاصيل الفاتورة من الرابط التالي:\n";
        $message .= "$downloadLink\n\n";
        $message .= "نتمنى لك يوماً سعيداً!";

        // 3. الإرسال عبر UltraMsg
        $this->ultraMsgService->sendWhatsAppMessage($phone, $message);
    }

}
