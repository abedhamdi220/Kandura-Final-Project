<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListCustomerNotificationsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'filter'   => 'nullable|in:all,read,unread',
            'per_page' => 'nullable|integer|max:100',
        ];
    }

    public function validatedFilters(): array
    {
        return $this->validated();
    }
}
