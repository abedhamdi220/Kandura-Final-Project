<?php

namespace App\Policies;

use App\Models\Address;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Auth\Authenticatable; // استدعاء الواجهة العامة

class AddressPolicy
{
    /**
     * ملاحظة: قمنا بإزالة (User $user) واستبدالها بـ (Authenticatable $user)
     * لكي يقبل النظام كلاً من Admin و Customer
     */

    public function viewAny(Authenticatable $user): bool
    {
        // في الـ Seeder، الأدمن لديه 'addresses.manage-all'
        // والعميل ليس لديه صلاحية لعرض كل العناوين
        return $user->can('addresses.manage-all') || $user->can('addresses.manage');
    }

    public function view(Authenticatable $user, Address $address): bool
    {
        // 1. إذا كان المستخدم لديه صلاحية إدارة الكل (مثل الأدمن)
        if ($user->can('addresses.manage-all')) {
            return true;
        }

        // 2. إذا كان المستخدم هو صاحب العنوان ولديه صلاحية إدارة خاصته
        // نتأكد أيضاً أن المستخدم ليس أدمن لتجنب تشابه الـ ID
        if ($user->tokenCan('role:customer') || $user instanceof \App\Models\Customer) {
             return $user->id === $address->user_id && $user->can('addresses.manage-own');
        }

        return false;
    }

    public function create(Authenticatable $user): bool
    {
        // العملاء ينشئون عناوينهم، والأدمن قد ينشئ أيضاً
        return $user->can('addresses.manage-own') || $user->can('addresses.manage-all');
    }

    public function update(Authenticatable $user, Address $address): bool
    {
        // الأدمن يمكنه التعديل
        if ($user->can('addresses.manage-all')) {
            return true;
        }

        // العميل يعدل عنوانه فقط
        return $user->id === $address->user_id && $user->can('addresses.manage-own');
    }

    public function delete(Authenticatable $user, Address $address): bool
    {
        if ($user->can('addresses.manage-all')) {
            return true;
        }

        return $user->id === $address->user_id && $user->can('addresses.manage-own');
    }
}
