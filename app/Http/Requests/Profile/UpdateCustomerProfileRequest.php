<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateCustomerProfileRequest extends FormRequest
{
  
    public function authorize(): bool
    {
        return true;
    }

      public function rules(): array
    {
        $supported_locales = config("app.supported_locales");
        $customerId = Auth::guard('customer')->id();

        $rules = [
            'name' => ['sometimes', 'array'], 
            'password' => [
                'sometimes',
                Password::defaults()
            ],
            'phone' => [
                'nullable',
                'sometimes',
                'string',
                'min:8',
                Rule::unique('customers', 'phone')->ignore($customerId),
            ],
            
            'profile_image' => ['nullable', 'sometimes', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'country_id' => [ 'required','nullable','exists:countries,id'],
        ];
        foreach ($supported_locales as $locale) {
            $rules['name.' . $locale] = ['sometimes', 'string', 'max:255'];
        }
        return $rules;
    }
}
