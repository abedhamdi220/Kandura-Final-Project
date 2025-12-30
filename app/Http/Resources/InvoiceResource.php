<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
       // نفترض أن الفاتورة مرتبطة بطلب (Order)
        // نستخدم بيانات الطلب لتوليد الهاش والرابط
        $order = $this->order;

        // 1. توليد الهاش (يجب أن يطابق المنطق في ProcessInvoiceSending و InvoiceController)
        // ملاحظة: تأكد أنك تستخدم نفس معادلة الهاش في جميع الملفات
        $hash = md5($order->created_at . $order->id);

        // 2. إنشاء رابط التحميل
        $downloadUrl = route('invoice.download.public', [
            'order' => $order->id,
            'hash' => $hash
        ]);

        return [
 'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'status' => $this->status,
            'total_amount' => (float) $this->total_amount,
            'currency' => 'SAR', // يمكنك تغييرها حسب إعدادات متجرك
            'issued_date' => $this->issued_at->format('Y-m-d h:i A'),
            
            // بيانات إضافية من الطلب (اختياري)
            'order_ref' => $order->order_number,
            'items_count' => $order->items->count(),
            
            // الرابط المطلوب
            'pdf_url' => $downloadUrl,

            // إذا كنت تريد تفاصيل المنتجات داخل الفاتورة
            'items' => ItemResource::collection($this->whenLoaded('items')), 
        ];
    }
}
