<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class FilterOrderRequest extends FormRequest
{
  
    public function authorize(): bool
    {
        return true;
    }

   
    public function rules(): array
    {
        return [
            'search'        => ['nullable', 'string', 'max:100'],
            'status'        => ['nullable', 'string', 'in:pending,processing,completed,cancelled'],
            'date_from'     => ['nullable', 'date'],
            'date_to'       => ['nullable', 'date', 'after_or_equal:date_from'],
            'min_total'     => ['nullable', 'numeric', 'min:0'],
            'max_total'     => ['nullable', 'numeric', 'gte:min_total'],
            'design_id'     => ['nullable', 'exists:designs,id'],
        ];
    }
}
