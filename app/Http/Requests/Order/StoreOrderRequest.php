<?php

namespace App\Http\Requests\Order;

use App\Enums\PaymentMethod; // استيراد الـ Enum
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum; // استيراد قاعدة الـ Enum

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'address_id'        => ['required', 'exists:addresses,id'],
            'note'              => ['nullable', 'string', 'max:1000'],
            'items'             => ['required', 'array', 'min:1'],
            'items.*.design_id' => ['required', 'exists:designs,id'],
            'items.*.quantity'  => ['required', 'integer', 'min:1'],
            'items.*.size_id'   => ['nullable', 'exists:sizes,id'],
            'items.*.options'   => ['nullable', 'array'],
            'items.*.options.*' => ['exists:design_options,id'],
            
            // التعديل هنا: استخدام الـ Enum للتحقق من طريقة الدفع
            'payment_method'    => ['required', new Enum(PaymentMethod::class)],
            
            'coupon_code'       => ['nullable', 'string', 'exists:coupons,code'],
        ];
    }
}