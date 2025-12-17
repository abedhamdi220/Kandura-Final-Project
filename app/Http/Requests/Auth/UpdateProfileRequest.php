<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateProfileRequest extends FormRequest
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
        ];
        foreach ($supported_locales as $locale) {
            $rules['name.' . $locale] = ['sometimes', 'string', 'max:255'];
        }
        return $rules;
    }
}
