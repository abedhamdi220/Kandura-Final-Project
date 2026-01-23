<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    use AuthorizesRequests; 

    public function __construct(protected InvoiceService $invoiceService) 
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Invoice::class);

         $customer = Auth::guard('customer')->user();
        $perPage = $request->input('per_page', 10);
        $invoices = $this->invoiceService->list(
            $request->all(), 
            $perPage, 
            $customer->id
        );

        return api_paginate(InvoiceResource::collection($invoices));
    }

    public function show($id)
    {
         $customer = Auth::guard('customer')->user();
        $invoice = $this->invoiceService->findInvoice($id, $customer->id);

        $this->authorize('view', $invoice);

        return api_success(new InvoiceResource($invoice));
    }

    public function download($id)
    {
        $customer = Auth::guard('customer')->user();

        $invoice = $this->invoiceService->findInvoice($id, $customer->id);
        $this->authorize('view', $invoice);

        $pdf = $this->invoiceService->generatePdf($invoice->order);
        $filename = 'invoice-' . $invoice->invoice_number . '.pdf';
        return $pdf->download($filename);
    }
}