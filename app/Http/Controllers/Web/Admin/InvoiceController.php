<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\Order;
use App\Models\Invoice;
use App\Events\SendInvoiceEvent;
use App\Services\InvoiceService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invoice\FilterInvoiceRequest;

class InvoiceController extends Controller
{
    public function __construct(protected InvoiceService $invoiceService) {}

    public function index(FilterInvoiceRequest $request)
    {
        $filters = $request->validated();
        $invoices = $this->invoiceService->list($filters);

        return view('admin.apps.invoices.index', [
            'catName' => 'app',
            'submenu' => 'invoice',
            'invoices' => $invoices,
            'title' => 'Invoice List',
            'breadcrumbs' => ['Apps', 'Invoices', 'List'],
            'scrollspy' => 0,
            'simplePage' => 0
        ]);
    }

    public function preview(Invoice $invoice)
    {
        // تم التأكد من تحميل العلاقات الصحيحة المستخدمة في ملف العرض
        // customer.profile: لبيانات العميل (الاسم، الصورة)
        // order.items.design: لعناصر الفاتورة والتصاميم
        // order.address: لعنوان الشحن
        $invoice->load(['customer.profile', 'order.items.design', 'order.address']);

        return view('admin.apps.invoices.preview', [
            'catName' => 'app',
            'submenu' => 'invoice',
            'title' => 'Invoice Preview',
            'invoice' => $invoice,
            "breadcrumbs" => ["Apps", "Invoice", "Preview"],
            'scrollspy' => 0,
            'simplePage' => 0
        ]);
    }

    public function send(Order $order)
    {
        SendInvoiceEvent::dispatch($order);
        return back()->with('success', __('messages.invoice_sending_started'));
    }

    public function downloadPublic(Order $order, $hash)
    {
        if (!$this->invoiceService->validatePublicLink($order, $hash)) {
            abort(403, __('messages.invalid_expired_link'));
        }
        $pdf = $this->invoiceService->generatePdf($order);

        return $pdf->download('invoice-' . $order->id . '.pdf');
    }
}
