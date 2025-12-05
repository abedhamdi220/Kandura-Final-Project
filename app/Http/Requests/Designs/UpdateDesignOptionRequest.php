<?php

namespace App\Http\Requests\Designs;

use App\Enums\DesignOptionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDesignOptionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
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
            'type' => ['sometimes', Rule::enum(DesignOptionType::class)],
            'name' => ['sometimes', 'array'],
            'price_adjustment' => ['sometimes', 'numeric', 'min:0'],
            'is_active' => ['sometimes','boolean'],
        ];
          foreach ($supported_locales as $locale) {
            $rules['name.' . $locale] = ['required', 'string', 'max:255','min:6'];
        }

        return $rules;
    }
    public function messages()
    {
        return [
            'type.enum' => 'النوع المختار غير صحيح، يرجى الاختيار من القائمة المتاحة.',
        ];
    }

}
