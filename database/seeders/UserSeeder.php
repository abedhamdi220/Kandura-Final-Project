<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run()
    {

        User::firstOrCreate(
            ['email' => 'Admin@example.com'],
            [
                'name' => 'admin',
                'password' => Hash::make('123456')
            ]
        );

        User::firstOrCreate(
            ['email' => 'Super_Admin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('123456')
            ]
        );

        User::firstOrCreate(
            ['email' => 'User@example.com'],
            [
                'name' => 'User',
                'password' => Hash::make('123456')
            ]
        );


        $adminRoleWeb = Role::where("name", "admin")->where('guard_name', "web")->first();
        $adminRoleApi = Role::where("name", "admin")->where('guard_name', "api")->first();

        $superAdminRoleWeb = Role::where("name", "super_admin")->where('guard_name', "web")->first();
        $superAdminRoleApi = Role::where("name", "super_admin")->where('guard_name', "api")->first();

        $userRoleApi = Role::where("name", "user")->where('guard_name', "api")->first();



        $user = User::where('email', 'User@example.com')->first();
        if ($userRoleApi && $user) {
            $user->assignRole($userRoleApi);
        }


        $admin = User::where('email', 'Admin@example.com')->first();
        if ($admin) {
            if ($adminRoleWeb) {
                $admin->assignRole($adminRoleWeb);
            }
            if ($adminRoleApi) {
                $admin->assignRole($adminRoleApi);
            }
        }


        $superAdmin = User::where('email', 'Super_Admin@example.com')->first();
        if ($superAdmin) {
            if ($superAdminRoleWeb) {
                $superAdmin->assignRole($superAdminRoleWeb);
            }
            if ($superAdminRoleApi) {
                $superAdmin->assignRole($superAdminRoleApi);
            }
        }
    }
}
