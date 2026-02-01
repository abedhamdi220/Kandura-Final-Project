<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceService
{
    public function list(array $filters, $customerId = null)
    {
        // تم تعديل الترتيب ليتوافق مع الاستدعاء في الكنترولر
        return Invoice::with(['customer.profile', 'order'])
            ->when($customerId, function ($q) use ($customerId) {
                $q->where('customer_id', $customerId);
            })
            ->filter($filters)
            ->latest('issued_at')
            ->paginate($filters['perPage'] ?? 10);
    }

    public function findInvoice($id, $customerId = null)
    {
        $query = Invoice::with(['order.items.design', 'customer.profile']);

        if ($customerId) {
            $query->where('customer_id', $customerId);
        }

        return $query->findOrFail($id);
    }

    public function generatePdf(Order $order)
    {
        // التأكد من تحميل كافة العلاقات اللازمة للقالب
        $order->loadMissing(['customer.profile', 'items.design', 'invoice']);

        $pdf = Pdf::loadView('admin.apps.invoices.pdf-template', ['order' => $order]);

        return $pdf;
    }

    public function validatePublicLink(Order $order, $hash)
    {
        // هذه الدالة اختيارية في حال رغبت باستخدام الهاش اليدوي بدلاً من Signed URLs
        return $hash === md5($order->created_at . $order->id);
    }
}
