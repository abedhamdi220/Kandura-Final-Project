<?php

namespace App\Http\Requests\Auth\Api;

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
            'phone' =>['required','string','max:25','unique:customers'] ,
            'password' => ['required','string','min:8','confirmed'],
            'profile_image' => ['nullable','image','mimes:jpeg,png,jpg,gif,svg','max:2048'],

        ];
        foreach ($supported_locales as $locale) {
            $rules['name.' . $locale] = ['nullable', 'string', 'max:255'];
        }
        return $rules;
    }
}
