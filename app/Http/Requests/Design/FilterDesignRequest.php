<?php

namespace App\Http\Requests\Design;

use Illuminate\Foundation\Http\FormRequest;

class FilterDesignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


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
