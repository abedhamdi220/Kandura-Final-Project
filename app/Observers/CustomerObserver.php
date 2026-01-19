<?php

namespace App\Observers;

use App\Models\Customer;


class CustomerObserver
{
    /**
     * Clean Code:
     * إنشاء المحفظة فور تسجيل العميل يضمن أن كل عميل لديه محفظة دائماً.
     * هذا يزيل الحاجة للتحقق من وجودها في كل مكان آخر في التطبيق.
     */
    public function created(Customer $customer): void
    {
        $customer->wallet()->create([
            'balance' => 0,
            // أي حقول افتراضية أخرى
        ]);
    }
}
