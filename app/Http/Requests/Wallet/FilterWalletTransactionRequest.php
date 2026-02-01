<?php

namespace App\Http\Requests\Wallet;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\WalletTransactionType;
// يفضل استيراد Enum الحالة أيضاً إذا كان موجوداً
// use App\Enums\WalletTransactionStatus;

class FilterWalletTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type'       => ['nullable', 'string'],
            // تمت إضافة الحالة
            'status'     => ['nullable', 'string'],
            'date_from'  => ['nullable', 'date'],
            'date_to'    => ['nullable', 'date', 'after_or_equal:date_from'],
            'per_page'   => ['nullable', 'integer', 'min:1', 'max:100'],
            'sort_dir'   => ['nullable', 'in:asc,desc'],
        ];
    }
}
