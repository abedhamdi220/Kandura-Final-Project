<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class DeviceTokenController extends Controller
{
 
    public function store(Request $request)
    {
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
            $user = Auth::guard('customer')->user(); 

            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthorized'], 401);
            }
            $user->addDeviceToken($request->device_token);

            return response()->json([
                'status' => true,
                'message' => 'Device token added successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to add token',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function destroy(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'device_token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Device token is required to remove it.',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::guard('customer')->user();
        
        if ($user) {
            $user->removeDeviceToken($request->device_token);
        }
        return response()->json(['status' => true, 'message' => 'Token removed successfully']);
    }
    
}