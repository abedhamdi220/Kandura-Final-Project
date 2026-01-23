<?php

namespace App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;


class UpdateAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
         $address=$this->route('address');
      return auth('customer')->check() && auth('customer')->user()->can('update', $address);
    }

    public function rules(): array
    {
        $supported_locales = config("app.supported_locales");
        $rules = [
            'country' => ['array', 'sometimes'],
            'city' => ['array', 'sometimes'],
            'street' => ['array', 'sometimes'],
            'house_number' => ['nullable', 'sometimes', 'string', 'max:50'],
            'latitude' => ['nullable', 'sometimes', 'numeric'],
            'longitude' => ['nullable', 'sometimes', 'numeric'],
        ];
        foreach ($supported_locales as $locale) {
            $rules['country.' . $locale] = ['sometimes', 'string', 'max:255'];
            $rules['city.' . $locale] = ['sometimes', 'string', 'max:255'];
            $rules['street.' . $locale] = ['sometimes', 'string', 'max:255'];
        }
        return $rules;
    }
}
