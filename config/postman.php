<?php

return [
    /*
    |--------------------------------------------------------------------------
    | API Basic Configuration
    |--------------------------------------------------------------------------
    */
    'name' => env('APP_NAME', 'Laravel API'),
    'description' => env('API_DESCRIPTION', 'Customer Mobile App API Documentation'),
    'base_url' => env('APP_URL', 'http://127.0.0.1:8000'),

    /*
    |--------------------------------------------------------------------------
    | Route Filtering Configuration
    |--------------------------------------------------------------------------
    */
    'routes' => [
        'prefix' => 'api',
        'include' => [
            'patterns' => [],
            'middleware' => [],
            'controllers' => [],
        ],
        'exclude' => [
            'patterns' => [],
            'middleware' => [],
            'controllers' => [],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Documentation Structure (IMPORTANT)
    |--------------------------------------------------------------------------
    */
    'structure' => [
        'folders' => [
            'strategy' => 'nested_path',
            'max_depth' => 5,

            // Mapping URL segments to Clean Folder Names in Postman
            'mapping' => [
                'v1' => 'v1',

                // 1. Auth & System
                'auth' => 'Authentication',
                'fcm-token' => 'Device Tokens', // تعيين الاسم لمسار الـ Token

                // 2. Account Group
                'account'       => 'My Account',
                'profile'       => 'Profile Settings',
                'wallet'        => 'Wallet Operations',
                'addresses'     => 'Address Book',
                'invoices'      => 'Billing & Invoices',
                'notifications' => 'Notification Center',

                // 3. Shop Group
                'shop'    => 'Store & Commerce',
                'designs' => 'Design Studio',
                'orders'  => 'My Orders',
                'reviews' => 'Product Reviews',

                // Webhooks
                'webhooks' => 'System Webhooks',
            ],
        ],

        // Naming format for the request items inside folders
        'naming_format' => '[{method}] {uri}',

        'requests' => [
            'default_body_type' => 'raw',
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Configuration (IMPORTANT)
    |--------------------------------------------------------------------------
    */
    'auth' => [
        'enabled' => true,
        'type' => 'bearer',
        'location' => 'header',
        'default' => [
            'token' => '{{access_token}}',
        ],
        // Guards to consider as "Protected" in documentation
        'protected_middleware' => [
            'auth:api',
            'auth:customer'
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Headers
    |--------------------------------------------------------------------------
    */
    'headers' => [
        'Accept' => 'application/json',
        // 'Content-Type' => 'application/json',
    ],

    /*
    |--------------------------------------------------------------------------
    | Output Configuration
    |--------------------------------------------------------------------------
    */
    'output' => [
        'driver' => env('POSTMAN_STORAGE_DISK', 'local'),
        'path' => env('POSTMAN_STORAGE_DIR', storage_path('postman')),
        'filename' => env('POSTMAN_STORAGE_FILE', 'api_collection'),
    ],
];
