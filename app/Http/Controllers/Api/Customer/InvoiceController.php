<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceResource;
use App\Http\Service\InvoiceService;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // تأكد من وجود هذا التريت

class InvoiceController extends Controller
{
    use AuthorizesRequests; // مهم جداً لتفعيل دوال authorize

    public function __construct(protected InvoiceService $invoiceService) 
    {
        // يمكن تفعيل الـ authorizeResource هنا إذا أردت التحقق التلقائي
        // ولكن للتحكم الدقيق سنستخدم authorize داخل الدوال
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Invoice::class);

        $user = $request->user();
        $perPage = $request->input('per_page', 10);

        // الخدمة تقوم بالتصفية بناء على الـ ID، وهذا ممتاز للأداء
        $invoices = $this->invoiceService->list(
            $request->all(), 
            $perPage, 
            $user->id
        );

        return api_paginate(InvoiceResource::collection($invoices));
    }

    public function show($id)
    {
        // 1. نجلب الفاتورة (الخدمة حالياً تتحقق من الملكية أيضاً، وهذا أمان مضاعف)
        $user = request()->user();
        $invoice = $this->invoiceService->findInvoice($id, $user->id);

        // 2. نطبق السياسة للتأكد والتوثيق (Policy Check)
        $this->authorize('view', $invoice);

        return api_success(new InvoiceResource($invoice));
    }

    public function download($id)
    {
        $user = request()->user();
        
        // جلب الفاتورة
        $invoice = $this->invoiceService->findInvoice($id, $user->id);

        // التحقق من الصلاحية قبل التنزيل
        $this->authorize('view', $invoice);

        $pdf = $this->invoiceService->generatePdf($invoice->order);

        $filename = 'invoice-' . $invoice->invoice_number . '.pdf';
        return $pdf->download($filename);
    }
}