<?php

namespace App\Http\Requests\Design;

use App\Enums\DesignOptionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDesignOptionRequest extends FormRequest
{
 
    public function authorize(): bool
    {
        return true;
    }

          public function rules(): array
    {
        $supported_locales = config("app.supported_locales");
        $rules = [
            'type' => ['sometimes', Rule::enum(DesignOptionType::class)],
            'name' => ['sometimes', 'array'],
            'is_active' => ['sometimes','boolean'],
        ];
          foreach ($supported_locales as $locale) {
            $rules['name.' . $locale] = ['required', 'string', 'max:255','min:6'];
        }

        return $rules;
    }
    public function messages()
    {
       //
    }

}
