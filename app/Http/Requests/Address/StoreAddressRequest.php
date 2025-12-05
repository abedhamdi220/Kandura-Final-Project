<?php

namespace App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;


class StoreAddressRequest extends FormRequest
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
        $supported_locales = config("app.supported_locales");
        $rules = [
            'city_id' => [ 'required','nullable','exists:cities,id'],
            'street' => ['string', 'nullable'],
            'house_number' => ['nullable', 'string', 'max:50'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ];
        // foreach ($supported_locales as $locale) {
        //     $rules['country.' . $locale] = ['required', 'string', 'max:255'];
        //     $rules['city.' . $locale] = ['nullable', 'string', 'max:255'];
        //     $rules['street.' . $locale] = ['nullable', 'string', 'max:255'];
        // }
        return $rules;
    }
}
