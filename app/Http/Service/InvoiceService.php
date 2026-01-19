<?php

namespace App\Http\Service;

use App\Models\Invoice;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;


class InvoiceService
{
    public function list(array $filters, int $perPage = 10, $customerId = null)
    {
        return Invoice::with(['customer.profile', 'order'])
            ->when($customerId, function ($q) use ($customerId) {
                $q->where('customer_id', $customerId);
            })
            ->filter($filters) 
            ->latest('issued_at')
            ->paginate($perPage);
    }

    public function findInvoice($id, $customerId = null)
    {
        $query = Invoice::with(['order.items.design', 'order.address', 'customer.profile']);

        if ($customerId) {
            $query->where('customer_id', $customerId);
        }

        return $query->findOrFail($id);
    }

    public function generatePdf(Order $order)
    {
        $order->load(['customer.profile', 'items.design']);
        $pdf = Pdf::loadView('admin.apps.invoices.pdf-template', ['order' => $order]);
        return $pdf;
    }

    public function validatePublicLink(Order $order, $hash)
    {
        return $hash === md5($order->created_at . $order->id);
    }
}