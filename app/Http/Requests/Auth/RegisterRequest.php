<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;


class RegisterRequest extends FormRequest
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
    public function rules()
    {
        $supported_locales = config("app.supported_locales");
      $rules = [
            'name' => ['required','array'],
            'email' =>['required','string','email','max:255','unique:users'] ,
            'password' => ['required','string','min:8','confirmed'],
            'phone' => ['nullable','string','min:8','unique:users'],
            'profile_image' => ['nullable','image','mimes:jpeg,png,jpg,gif,svg','max:2048'],

        ];
        foreach ($supported_locales as $locale) {
            $rules['name.' . $locale] = ['required', 'string', 'max:255'];
        }
        return $rules;
    }
}
