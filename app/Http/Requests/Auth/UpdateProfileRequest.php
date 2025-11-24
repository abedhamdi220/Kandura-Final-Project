<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $user = Auth::check();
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
            'name' => ['sometimes', 'array'],
            'email' => ['sometimes', 'string', 'email', 'max:255', 'unique:admins,email'],
            'password' => ['sometimes', 'string', 'min:8'],
            'phone' => ['nullable', 'sometimes', 'string', 'min:8', 'unique:customers,phone'],
            'profile_image' => ['nullable', 'sometimes', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ];
        foreach ($supported_locales as $locale) {
            $rules['name.' . $locale] = ['sometimes', 'string', 'max:255'];
        }
        return $rules;
    }
}
