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

            // Here we map URL segments to Clean Folder Names
            'mapping' => [
                'v1' => 'v1', 
                
                // Main Modules
                'auth'    => 'Authentication',
                'account' => 'Account Settings',
                'shop'    => 'Store & Orders',
                'fcm_token'=>'Notifications', // تم تحسين الاسم ليكون أوضح

                // Sub Modules
                'wallet'    => 'Wallet Operations',
                'addresses' => 'Address Book',
                'designs'   => 'My Designs',
                'orders'    => 'Order History',
                'reviews'   => 'Product Reviews', // إضافة مفقودة
                
                // [NEW]: Added Mapping for Invoices
                'invoices'  => 'Billing & Invoices', 
            ],
        ],

        // Improved naming format for clarity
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
        'Content-Type' => 'application/json',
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