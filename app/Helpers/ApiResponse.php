<?php

if (!function_exists('api_success')) {
    function api_success($data = null, string $message = "Operation completed successfully", int $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }
}

if (!function_exists('api_error')) {
    function api_error(string $message = "Operation failed", int $code = 400, $error = null)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'error' => $error,
        ], $code);
    }
}
if (!function_exists('api_paginate')) {
    function api_paginate($resource, string $message = "Operation completed successfully", int $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $resource->items(),
            'meta' => [
                'current_page' => $resource->currentPage(),
                'total' => $resource->total(),
                'per_page' => $resource->perPage(),
                'last_page' => $resource->lastPage(),
            ],
        ]);
    }
}

if (!function_exists('api_validation_error')) {
    function api_validation_error($errors, string $message = "Validation failed", int $code = 422)
    {
        $formattedErrors = [];

        if (is_array($errors)) {
            foreach ($errors as $field => $messages) {
                $formattedErrors[] = [
                    'field' => $field,
                    'error' => is_array($messages) ? ($messages[0] ?? "invalid value") : $messages,
                ];
            }
        } else {
            $formattedErrors[] = ['error' => $errors];
        }

        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $formattedErrors,
        ], $code);
    }
}













// <?php

// declare(strict_types=1);

// namespace App\Helpers;

// class ApiResponse
// {
//     public static function success($data = null, string $message = "Operation completed successfully", int $code = 200)
//     {
//         return response()->json([
//             'success' => true,
//             'message' => $message,
//             'data' => $data,
//         ], $code);
//     }

//     public static function error(string $message = "Operation failed", int $code = 400, $error = null)
//     {
//         return response()->json([
//             'success' => false,
//             'message' => $message,
//             'error' => $error,
//         ], $code);
//     }
//     public static function validationError($errors, string $message = "Validation failed", int $code = 422)
//     {
//         $formattedErrors = [];

//         if (is_array($errors)) {
//             foreach ($errors as $field => $messages) {
//                 $formattedErrors[] = [
//                     'field' => $field,
//                     'error' => is_array($messages) ? ($messages[0] ?? "invalid value") : $messages,
//                 ];
//             }
//         } else {
//             $formattedErrors[] = ['error' => $errors];
//         }

//         return response()->json([
//             'success' => false,
//             'message' => $message,
//             'errors' => $formattedErrors,
//         ], $code);
//     }


//     public static function paginated($resource, string $message = 'Data retrieved successfully')
//     {
//         return response()->json([
//             'success' => true,
//             'message' => $message,
//             'data' => $resource->items(),
//             'meta' => [
//                 'current_page' => $resource->currentPage(),
//                 'total' => $resource->total(),
//                 'per_page' => $resource->perPage(),
//                 'last_page' => $resource->lastPage(),
//             ],
//         ]);
//     }
// }
// if (!function_exists('api_success')) {
//     function api_success($data = null, string $message = "Operation completed successfully", int $code = 200)
//     {
//         return ApiResponse::success($data, $message, $code);
//     }
// }