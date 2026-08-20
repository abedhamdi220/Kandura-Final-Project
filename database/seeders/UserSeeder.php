<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run()
    {
        $this->seedAdmins();
        $this->seedCustomers();
    }

    private function seedAdmins()
    {
        $superAdmin = Admin::firstOrCreate(
            ['email' => 'super_admin@kandura.com'],
            [
                'password' => Hash::make('12345678'),
                'is_super_admin' => true,
            ]
        );
        $this->setupAdminProfile($superAdmin, 'Super Admin', 'مدير عام');
        $this->assignAdminRole($superAdmin, 'super_admin');

        $ordersAdmin = Admin::firstOrCreate(
            ['email' => 'orders@kandura.com'],
            [
                'password' => Hash::make('12345678'),
                'is_super_admin' => false,
            ]
        );
        $this->setupAdminProfile($ordersAdmin, 'Orders Manager', 'مدير الطلبات');
        $this->assignAdminRole($ordersAdmin, 'orders_manager');

        $financeAdmin = Admin::firstOrCreate(
            ['email' => 'finance@kandura.com'],
            [
                'password' => Hash::make('12345678'),
                'is_super_admin' => false,
            ]
        );
        $this->setupAdminProfile($financeAdmin, 'Finance Manager', 'المدير المالي');
        $this->assignAdminRole($financeAdmin, 'finance_manager');

        $designAdmin = Admin::firstOrCreate(
            ['email' => 'design@kandura.com'],
            [
                'password' => Hash::make('12345678'),
                'is_super_admin' => false,
            ]
        );
        $this->setupAdminProfile($designAdmin, 'Design Manager', 'مدير التصاميم');
        $this->assignAdminRole($designAdmin, 'design_manager');

        $supportAdmin = Admin::firstOrCreate(
            ['email' => 'support@kandura.com'],
            [
                'password' => Hash::make('12345678'),
                'is_super_admin' => false,
            ]
        );
        $this->setupAdminProfile($supportAdmin, 'Customer Support', 'خدمة العملاء');
        $this->assignAdminRole($supportAdmin, 'customers_manager');
    }

    private function seedCustomers()
    {
        $customer = Customer::firstOrCreate(
            ['phone' => '971500000001'],
            ['password' => Hash::make('12345678')]
        );
        $this->setupCustomerProfile($customer, 'Ahmed Ali');
        $this->assignCustomerRole($customer, 'customer');

        $vipCustomer = Customer::firstOrCreate(
            ['phone' => '971500000002'],
            ['password' => Hash::make('12345678')]
        );
        $this->setupCustomerProfile($vipCustomer, 'Sheikh Mohammed (VIP)');
        $this->assignCustomerRole($vipCustomer, 'vip_customer');

        $restrictedCustomer = Customer::firstOrCreate(
            ['phone' => '971500000003'],
            ['password' => Hash::make('12345678')]
        );
        $this->setupCustomerProfile($restrictedCustomer, 'Restricted User');
        $this->assignCustomerRole($restrictedCustomer, 'restricted_customer');
    }


    private function setupAdminProfile($admin, $enName, $arName)
    {
        if (!$admin->profile()->exists()) {
            $admin->profile()->create([
                'name' => ['en' => $enName, 'ar' => $arName],
                'is_active' => true
            ]);
        }
    }

    private function setupCustomerProfile($customer, $name)
    {
        if (!$customer->profile()->exists()) {
            $customer->profile()->create([
                'name' => ['en' => $name, 'ar' => $name], 
                'is_active' => true
            ]);
        }
    }

    private function assignAdminRole($user, $roleName)
    {
        $role = Role::where('name', $roleName)->where('guard_name', 'admin')->first();
        if ($role) {
            $user->assignRole($role);
        }
    }

    private function assignCustomerRole($user, $roleName)
    {
        $role = Role::where('name', $roleName)->where('guard_name', 'customer')->first();
        if ($role) {
            $user->assignRole($role);
        }
    }
}
