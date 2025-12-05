<?php

namespace App\Http\Requests\Auth\Web;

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
        // تم حذف حلقة الـ foreach والتعامل مع الاسم كمصفوفة
        $rules = [
            // 1. التعديل: الاسم حقل مطلوب ونوع نصي (String)
            'name' => ['required', 'string', 'max:255'],

            // 2. التعديل: زيادة الطول الأقصى للبريد الإلكتروني إلى 255 (القيمة القياسية)
            'email' =>['required', 'string', 'email', 'max:255', 'unique:admins'] ,

            'password' => ['required', 'string', 'min:8', 'confirmed'],

            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],

        ];

        return $rules;
    }
}
