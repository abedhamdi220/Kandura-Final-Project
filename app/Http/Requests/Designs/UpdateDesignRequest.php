<?php

namespace App\Http\Requests\Designs;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateDesignRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::guard('customer')->check();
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
            'name' => ['array', 'sometimes'],
            'description' => ['sometimes', 'array', 'nullable'],
            'size_id' => ['sometimes', 'integer', 'exists:sizes,id'],
            'total_price' => ['sometimes', 'numeric', 'min:0'],
            'options'            => ['sometimes', 'nullable', 'array'],
            'options.*.id'       => ['required_with:options', 'integer', 'exists:design_options,id'],
            'options.*.quantity' => ['nullable', 'integer', 'min:1'],
            'images'   => ['sometimes', 'nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ];
        foreach ($supported_locales as $locale) {
            $rules['name.' . $locale]        = ['sometimes', 'string', 'max:255'];
            $rules['description.' . $locale] = ['sometimes', 'nullable', 'string', 'max:1000'];
        }

        return $rules;
    }
}
