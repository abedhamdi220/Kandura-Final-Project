<?php

namespace App\Http\Requests\Design;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\DesignOptionType;
use Illuminate\Validation\Rules\Enum;

class UpdateDesignOptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name.ar' => ['required', 'string', 'max:255'],
            'name.en' => ['required', 'string', 'max:255'],
            'type'    => ['required', new Enum(DesignOptionType::class)],
            'image'   => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'is_active' => ['nullable'],
        ];
    }

    public function attributes(): array
    {
        return [
            // 'name.ar' => __('menu.Name (Arabic)'),
            // 'name.en' => __('menu.Name (English)'),
            // 'type'    => __('menu.Type'),
            // 'image'   => __('menu.Image'),
        ];
    }
}
