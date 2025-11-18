<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->unique()->phoneNumber(),
            'email_verified_at' => now(),
            'password' => bcrypt('password'), // كلمة المرور الافتراضية
            'role' => 'user', // القيمة الافتراضية للحقل في الجدول
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * ربط المستخدم بالمحفظة والدور بعد إنشائه
     */
    public function configure()
    {
        return $this->afterCreating(function (User $user) {
            // 1. إنشاء محفظة لكل مستخدم (علاقة 1-to-1)
            Wallet::factory()->create(['user_id' => $user->id]);

            // 2. ربط المستخدم بالدور في Spatie بناءً على الحقل 'role'
            //    (الـ Seeder الرئيسي سيقوم بإنشاء الأدوار أولاً)
            if ($user->role) {
                $user->assignRole($user->role);
            }
        });
    }


    
    public function inactive()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_active' => false,
            ];
        });
    }
}