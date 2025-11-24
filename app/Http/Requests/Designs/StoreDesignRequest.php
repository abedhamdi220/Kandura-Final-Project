<?php

namespace App\Http\Requests\Designs;

use App\Rules\UniqueDesignOptionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;


class StoreDesignRequest extends FormRequest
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
            'name' => ['array', 'required'],
            'description' => ['array', 'nullable'],
            'size_id' => ['required', 'integer', 'exists:sizes,id'],
            'total_price' => ['required', 'numeric', 'min:0'],
            'options'            => ['nullable', 'array',new UniqueDesignOptionType],
            'options.*.id'       => ['required_with:options', 'integer', 'exists:design_options,id'],
            'options.*.quantity' => ['nullable', 'integer', 'min:1'],
            'images'   => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ];
        foreach ($supported_locales as $locale) {
            $rules['name.' . $locale]        = ['required', 'string', 'max:255'];
            $rules['description.' . $locale] = ['nullable', 'string', 'max:1000'];
        }

        return $rules;
    }
    public function messages(): array
    {
        return [
            'size_id.exists'        => 'المقاس المختار غير صحيح.',
            'options.*.id.exists'   => 'أحد الخيارات المختارة غير موجود في النظام.',
            'images.*.max'          => 'يجب ألا يتجاوز حجم الصورة 2 ميجابايت.',
        ];
    }

}
