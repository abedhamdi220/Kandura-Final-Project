<?php

namespace App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;

class FilterAddressRequest extends FormRequest
{
    /**a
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
        return [
                'q' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'integer'],
            'user_name' => ['nullable', 'string', 'max:255'],
            'street' => ['nullable', 'string', 'max:255'],
            'sort_by' => ['nullable', 'string', 'in:id,created_at,city_id,is_default'],
            'sort_dir' => ['nullable', 'string', 'in:asc,desc'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
