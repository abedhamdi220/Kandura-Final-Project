<?php

namespace App\Http\Controllers\Web\Admin;

use App\Events\SendInvoiceEvent;
use App\Http\Controllers\Controller;
use App\Http\Service\InvoiceService; // Import Service
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    // حقن السيرفس
    public function __construct(protected InvoiceService $invoiceService) {}

    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10);

        // استخدام السيرفس
        $invoices = $this->invoiceService->list($request->all(), $perPage);

        return view('admin.apps.invoices.list', [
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
        // استخدام السيرفس (أو الموديل مباشرة للعرض البسيط)
        // هنا قمنا بتحميل العلاقات في السيرفس، يمكننا استخدام findInvoice إذا أردنا
        // ولكن بما أن الـ Route Model Binding قام بجلبها، سنقوم بتحميل العلاقات فقط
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
        return back()->with('success', 'Invoice sending process has started in the background.');
    }

    public function downloadPublic(Order $order, $hash)
    {
        // استخدام السيرفس للتحقق
        if (!$this->invoiceService->validatePublicLink($order, $hash)) {
            abort(403, 'Invalid or expired link');
        }

        // استخدام السيرفس للتوليد
        $pdf = $this->invoiceService->generatePdf($order);

        return $pdf->download('invoice-' . $order->id . '.pdf');
    }
}