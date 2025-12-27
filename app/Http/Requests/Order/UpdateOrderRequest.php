<?php

namespace App\Http\Requests\Order;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        $order = $this->route('order');
        return $this->user()->can('update', $order);
    }

    public function rules(): array
    {
        return [
            'address_id'        => ['nullable', 'exists:addresses,id'],
            'note'              => ['nullable', 'string', 'max:1000'],
            'items'             => ['nullable', 'array', 'min:1'],
            'items.*.design_id' => ['required_with:items', 'exists:designs,id'],
            'items.*.quantity'  => ['required_with:items', 'integer', 'min:1'],
            'items.*.size_id'   => ['nullable', 'exists:sizes,id'],
            'items.*.options'   => ['nullable', 'array'],
            'items.*.options.*' => ['exists:design_options,id'],
            
            // التعديل هنا: استخدام الـ Enum للتحقق
            'payment_method'    => ['nullable', new Enum(PaymentMethod::class)],
        ];
    }
}