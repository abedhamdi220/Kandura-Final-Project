<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $order=$this->route('order');
        return $this->user()->can('update', $order);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
       'address_id' => ['nullable', 'exists:addresses,id'],
            'note' => ['nullable', 'string', 'max:1000'],
            'items' => ['nullable', 'array', 'min:1'],
            'items.*.design_id' => ['required_with:items', 'exists:designs,id'],
            'items.*.quantity' => ['required_with:items', 'integer', 'min:1'],
            'items.*.size_id' => ['nullable', 'exists:sizes,id'],
            'items.*.options' => ['nullable', 'array'],
            'items.*.options.*' => ['exists:design_options,id'],
            'payment_method' => ['nullable', 'in:cash,wallet,card'],
        ];
    }
}
