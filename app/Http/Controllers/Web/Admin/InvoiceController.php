<?php

namespace App\Http\Controllers\Web\Admin;

use App\Events\SendInvoiceEvent;
use App\Http\Controllers\Controller;
use App\Http\Service\InvoiceService;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(protected InvoiceService $invoiceService) {}

    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10);

        $invoices = $this->invoiceService->list($request->all(), $perPage);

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