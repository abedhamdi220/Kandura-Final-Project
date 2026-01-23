<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;


class UpdateAdminProfileRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

   
    public function rules(): array
    {
        $type = $this->input('update_type', 'general');

        return match ($type) {
            'password' => $this->passwordRules(),
            'social'   => $this->socialRules(),
            default    => $this->generalRules(),
        };
    }

    
    protected function generalRules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:255'],
            'job_title'     => ['nullable', 'string', 'max:100'],
            'country_id'    => ['nullable', 'exists:countries,id'],
            'address'       => ['nullable', 'string', 'max:255'],
            'bio'           => ['nullable', 'string', 'max:1000'],
            
           
            'profile_image' => [
                'nullable', 
                'image', 
                'mimes:jpeg,png,jpg,gif,webp', 
                'max:2048' 
            ],
        ];
    }

    /**
     * قواعد التحقق الخاصة بكلمة المرور
     */
    protected function passwordRules(): array
    {
        return [
            'current_password' => ['required', 'current_password:admin'], 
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
     * رسائل الخطأ المخصصة باللغة العربية/الإنجليزية
     */
    public function messages(): array
    {
        return [
            'profile_image.max'   => __('The image size must not exceed 2MB.'),
            'profile_image.image' => __('The file must be an image.'),
            'profile_image.mimes' => __('Supported image formats are: jpeg, png, jpg, gif, webp.'),
        ];
    }
}