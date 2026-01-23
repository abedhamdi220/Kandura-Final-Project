<?php

namespace App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;


class StoreAddressRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $supported_locales = config("app.supported_locales");
        $rules = [
            'city_id' => [ 'required','nullable','exists:cities,id'],
            'street' => ['string', 'nullable'],
            'house_number' => ['nullable', 'string', 'max:50'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ];
      
        return $rules;
    }
}
