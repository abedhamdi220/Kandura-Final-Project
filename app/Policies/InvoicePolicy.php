<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\Customer;
use Illuminate\Auth\Access\Response;

class InvoicePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny($user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view($user, Invoice $invoice): Response
    {
        // التحقق من أن الفاتورة تابعة للعميل الحالي
        return $user->id === $invoice->customer_id
            ? Response::allow()
            : Response::deny(__('You do not have permission to view this invoice.'));
    }
}
