<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceResource;
use App\Http\Service\InvoiceService;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(protected InvoiceService $invoiceService) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $perPage = $request->input('per_page', 10);

        // استخدام السيرفس للفلترة
        $invoices = $this->invoiceService->list(
            $request->all(), 
            $perPage, 
            $user->id
        );

        return api_paginate(InvoiceResource::collection($invoices));
    }

    public function show($id)
    {
        $user = request()->user();
        
        // استخدام السيرفس لجلب الفاتورة
        $invoice = $this->invoiceService->findInvoice($id, $user->id);

        return api_success(new InvoiceResource($invoice));
    }

    // دالة جديدة لتحميل الفاتورة PDF للعميل
    public function download($id)
    {
        $user = request()->user();

        // 1. جلب الفاتورة والتأكد أنها تخص العميل
        $invoice = $this->invoiceService->findInvoice($id, $user->id);

        // 2. توليد الـ PDF باستخدام السيرفس
        $pdf = $this->invoiceService->generatePdf($invoice->order);

        // 3. تنزيل الملف
        $filename = 'invoice-' . $invoice->invoice_number . '.pdf';
        return $pdf->download($filename);
    }
}