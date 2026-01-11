<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        // نحدد نوع التحديث بناءً على الحقل المخفي في الفورم
        // update_type: 'general', 'password', 'social'
        $type = $this->input('update_type', 'general');

        return match ($type) {
            'password' => $this->passwordRules(),
            'social'   => $this->socialRules(),
            default    => $this->generalRules(),
        };
    }

    /**
     * قواعد التحقق للبيانات العامة والصورة
     */
    protected function generalRules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:255'],
            'job_title'     => ['nullable', 'string', 'max:100'],
            'country_id'    => ['nullable', 'exists:countries,id'],
            'address'       => ['nullable', 'string', 'max:255'],
            'bio'           => ['nullable', 'string', 'max:1000'],
            
            // التحقق من الصورة: يجب أن تكون ملف صورة حقيقي
            'profile_image' => [
                'nullable', 
                'image', 
                'mimes:jpeg,png,jpg,gif,webp', 
                'max:2048' // 2MB Max
            ],
        ];
    }

    /**
     * قواعد التحقق لكلمة المرور
     */
    protected function passwordRules(): array
    {
        return [
            'current_password' => ['required', 'current_password:admin'], // تأكدنا من الـ Guard
            'password'         => ['required', 'confirmed', Password::defaults()],
        ];
    }

    /**
     * قواعد التحقق لروابط التواصل الاجتماعي
     */
    protected function socialRules(): array
    {
        return [
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'twitter_url'  => ['nullable', 'url', 'max:255'],
            'github_url'   => ['nullable', 'url', 'max:255'],
        ];
    }

    /**
     * رسائل الخطأ المخصصة (اختياري)
     */
    public function messages(): array
    {
        return [
            'profile_image.max' => __('The image size must not exceed 2MB.'),
            'profile_image.image' => __('The file must be an image.'),
        ];
    }
}