<?php

namespace App\Http\Requests\Order;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'address_id'        => ['required', 'exists:addresses,id'], // تأكد أن العنوان يتبع لنفس العميل (يمكن إضافتها كقاعدة مخصصة)
            'note'              => ['nullable', 'string', 'max:1000'],
            'items'             => ['required', 'array', 'min:1'],
            'items.*.design_id' => ['required', 'exists:designs,id'], // يمكن إضافة شرط أن التصميم متاح active
            'items.*.quantity'  => ['nullable', 'integer', 'min:1'],
            'items.*.size_id'   => ['nullable', 'exists:sizes,id'],
            'items.*.options'   => ['nullable', 'array'],
            'items.*.options.*' => ['exists:design_options,id'],

            // التحقق من القيم المسموحة للـ Enum
            'payment_method'    => ['nullable', new Enum(PaymentMethod::class)],

            // نتحقق من وجود الكود فقط، أما الصلاحية (التاريخ/العدد) تتولاها Service
            'coupon_code'       => ['nullable', 'string', 'exists:coupons,code'],
        ];
    }

    public function messages()
    {
        return [
            //
        ];
    }
}
