<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log; // إضافة اللوج لمعرفة الخطأ

class AdminDeviceTokenController extends Controller
{
    /**
     * Store the Admin's device token.
     */
    public function store(Request $request)
    {
        // 1. Validation
        $validator = Validator::make($request->all(), [
            'device_token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // 2. Get Admin User
            // محاولة جلب الأدمن من الجارد المخصص أو الافتراضي
            $admin = Auth::guard('admin')->user();

            if (!$admin) {
                // محاولة أخيرة: ربما المستخدم مسجل دخول بالجارد الافتراضي web
                $admin = Auth::user();
            }

            if (!$admin) {
                return response()->json([
                    'status' => false, 
                    'message' => 'Unauthorized: User not found or not logged in'
                ], 401);
            }

            // 3. Check if relationship exists (للتأكد من وجود العلاقة في المودل)
            if (!method_exists($admin, 'deviceTokens')) {
                Log::error("Relationship 'deviceTokens' method is missing in Admin model class: " . get_class($admin));
                return response()->json([
                    'status' => false, 
                    'message' => 'Server Error: deviceTokens relationship not defined on Admin model.'
                ], 500);
            }

            // 4. Save Token
            $admin->addDeviceToken($request->device_token);

            // 5. Success Response (Standard JSON)
            return response()->json([
                'status' => true,
                'message' => 'Device token stored successfully'
            ], 200);

        } catch (\Exception $e) {
            // تسجيل الخطأ في ملف اللوج storage/logs/laravel.log
            Log::error("Error storing device token: " . $e->getMessage());

            // 6. Error Response (Standard JSON)
            return response()->json([
                'status' => false,
                'message' => 'Internal Server Error',
                'error_debug' => $e->getMessage() // يمكنك إزالة هذا السطر عند الرفع للإنتاج
            ], 500);
        }
    }
}