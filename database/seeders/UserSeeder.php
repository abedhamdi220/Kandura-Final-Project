<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run()
    {
        $super_admin = Admin::firstOrCreate(
            [
                'email' => 'super_admin@kandura.com',
                'password' => Hash::make('12345678'),
                'is_super_admin' => true,
            ]
        );
        if (!$super_admin->profile()->exists()) {
            $super_admin->profile()->create([
                'name' => ['en' => 'Super Admin', 'ar' => 'مدير عام'],
                'is_active' => true
            ]);
        }
        $superAdminRole = Role::where('name', 'super_admin')->where('guard_name', 'admin')->first();
        if ($superAdminRole) {
            $super_admin->assignRole($superAdminRole);
        }


        $admin = Admin::firstOrCreate([
            'email' => 'admin@kandura.com',
            'password' => Hash::make(value: '12345678'),
            'is_super_admin' => false
        ]);
        if (!$admin->profile()->exists()) {
            $admin->profile()->create([
                'name' => ['en' => 'Admin', 'ar' => 'مدير '],
                'is_active' => true
            ]);
        }
        $adminRole = Role::where('name', 'admin')->where('guard_name', 'admin')->first();
        if ($adminRole) {
            $admin->assignRole($adminRole);
        }
    }
}
