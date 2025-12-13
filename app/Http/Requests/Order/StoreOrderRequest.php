<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'address_id' => ['required', 'exists:addresses,id'],
            'note' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.design_id' => ['required', 'exists:designs,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.size_id' => ['nullable', 'exists:sizes,id'],
            'items.*.options' => ['nullable', 'array'],
            'items.*.options.*' => ['exists:design_options,id'],
            'payment_method' => ['required', 'in:cash,wallet,card'],
            'coupon_code' => ['nullable', 'string', 'exists:coupons,code'],
        ];
    }
}
