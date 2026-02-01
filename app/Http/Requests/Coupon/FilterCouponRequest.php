<?php

namespace App\Http\Requests\Coupon;

use Illuminate\Foundation\Http\FormRequest;

class FilterCouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search'   => ['nullable', 'string', 'max:255'],
            'perPage'  => ['nullable', 'integer', 'min:1', 'max:100'],
            'status'   => ['nullable', 'boolean'],
        ];
    }
}
