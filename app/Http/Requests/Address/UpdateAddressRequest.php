<?php

namespace App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;


class UpdateAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        $address = $this->route('address');
        return auth('customer')->check() && auth('customer')->user()->can('update', $address);
    }

    public function rules(): array
    {
        return [
            'city_id'      => ['nullable', 'sometimes', 'exists:cities,id'],
            'country_id'   => ['nullable', 'sometimes', 'exists:countries,id'],
            'street'       => ['nullable', 'sometimes', 'string', 'max:255'],
            'house_number' => ['nullable', 'sometimes', 'string', 'max:50'],
            'latitude'     => ['nullable', 'sometimes', 'numeric'],
            'longitude'    => ['nullable', 'sometimes', 'numeric'],
            'is_default'   => ['nullable', 'sometimes', 'boolean'],
        ];
    }
}
