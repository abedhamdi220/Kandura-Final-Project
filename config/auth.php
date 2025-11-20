<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    */

    'defaults' => [
        'guard' => 'admin', // سنجعل الأدمن هو الافتراضي للويب
        'passwords' => 'users', // أو admins حسب رغبتك
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    */

    'guards' => [
        // 1. Dashboard Guard (Admin)
        // قمنا بتسميته admin للوضوح، ويمكن استخدامه في الـ Web Routes
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],

        // 2. API Guard (Customer)
        // هذا للـ Mobile App / Frontend
        'customer' => [
            'driver' => 'passport', // أو sanctum حسب المستخدم
            'provider' => 'customers',
        ],
        'api' => [
            'driver' => 'passport',
            'provider' => 'customers',
        ],
        'web' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    */

    'providers' => [
        // 'users' => [...] // لم نعد بحاجة له إذا لم يكن لدينا مودل User عام

        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],

        'customers' => [
            'driver' => 'eloquent',
            'model' => App\Models\Customer::class,
        ],
    ],

    // ... Passwords array remains separate for admins/customers
    'passwords' => [
        'admins' => [
            'provider' => 'admins',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
        'customers' => [
            'provider' => 'customers',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];
