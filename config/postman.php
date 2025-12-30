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
            'strategy' => 'nested_path', // This will use the URL structure to create folders
            'max_depth' => 5,

            // Here we map URL segments to Clean Folder Names
            'mapping' => [
                'v1' => 'v1', 
                
                // Main Modules
                'auth'    => 'Authentication',
                'account' => 'Account Settings',
                'shop'    => 'Store & Orders',
                'fcm_token'=>'Store & Delete Tokens',

                // Sub Modules
                'wallet'    => 'Wallet Operations',
                'addresses' => 'Address Book',
                'designs'   => 'My Designs',
                'orders'    => 'Order History',
            ],
        ],

        // Improved naming format for clarity
        'naming_format' => '[{method}] {uri}',

        'requests' => [
            'default_body_type' => 'raw', // JSON is standard
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Configuration (IMPORTANT)
    |--------------------------------------------------------------------------
    */
    'auth' => [
        'enabled' => true, // ENABLED THIS

        'type' => 'bearer',
        'location' => 'header',

        'default' => [
            'token' => '{{access_token}}', // Postman variable suggestion
        ],

        // Updated to match your actual middleware used in routes
        'protected_middleware' => [
            'auth:api', 
            'auth:customer' // Added this because your routes use auth:customer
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
