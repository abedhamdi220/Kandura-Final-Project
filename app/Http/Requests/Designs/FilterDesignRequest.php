<?php

namespace App\Http\Requests\Designs;

use Illuminate\Foundation\Http\FormRequest;

class FilterDesignRequest extends FormRequest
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
        return [
       'page'      => 'integer|min:1',
            'per_page'  => 'integer|min:1|max:100',
            'mine'      => 'nullable|boolean',
            'others'    => 'nullable|boolean',
            'search'    => 'nullable|string|max:100',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|gte:min_price',
            'size_id'   => 'nullable|integer|exists:sizes,id',
            'option_id' => 'nullable|integer|exists:design_options,id',
        ];
    }
}
