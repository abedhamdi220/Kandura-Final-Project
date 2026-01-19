<?php

use App\Http\Controllers\Api\Customer\DeviceTokenController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Customer\AddressController;
use App\Http\Controllers\Api\Customer\DesignController;
use App\Http\Controllers\Api\Customer\InvoiceController; 
use App\Http\Controllers\Api\Customer\OrderController;
use App\Http\Controllers\Api\Customer\ProfileController;
use App\Http\Controllers\Api\Customer\ReviewController;
use App\Http\Controllers\Api\Customer\StripeWebhookController; 
use App\Http\Controllers\Api\Customer\WalletController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// 1. Public Routes (No Auth Required)
Route::prefix('v1')->group(function () {
    
    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login',    [AuthController::class, 'login']);
    });

    Route::post('webhooks/stripe', [StripeWebhookController::class, 'handle']);
});

// 2. Protected Routes (Auth Required)
Route::prefix('v1')->middleware('auth:customer')->group(function () {

    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
    });

    // --- Account Group ---
    Route::prefix('account')->group(function () {
        // Profile (Singleton Resource)
        Route::get('profile',  [ProfileController::class, 'show'])->middleware('permission:profile.view');
        Route::put('profile',  [ProfileController::class, 'update'])->middleware('permission:profile.update');
        
        // Wallet
        Route::prefix('wallet')->group(function () {
            Route::get('balance',      [WalletController::class, 'balance'])->middleware('permission:wallet.view');
            Route::get('transactions', [WalletController::class, 'transactions'])->middleware('permission:wallet.transactions-own');
        });

        // Addresses
        Route::apiResource('addresses', AddressController::class)
            ->middleware([
                'index'   => 'permission:addresses.view-own',
                'show'    => 'permission:addresses.view-own',
                'store'   => 'permission:addresses.create',
                'update'  => 'permission:addresses.update-own',
                'destroy' => 'permission:addresses.delete-own',
            ]);
            
        // --- Invoices Routes ---
        
        // [FIX]: Added dedicated route for downloading PDF
        // Must be placed BEFORE apiResource to avoid conflict with 'show' {id} param logic if strict
        Route::get('invoices/{id}/download', [InvoiceController::class, 'download'])
            ->middleware('permission:invoices.view-own'); 

        Route::apiResource('invoices', InvoiceController::class)
            ->only(['index', 'show'])
            ->middleware([
                'index' => 'permission:invoices.view-own', 
                'show'  => 'permission:invoices.view-own',
            ]);
    });

    // --- Shop Group ---
    Route::prefix('shop')->group(function () {
        // Designs
        Route::apiResource('designs', DesignController::class)
            ->middleware([
                'index'   => 'permission:designs.view',
                'show'    => 'permission:designs.view',
                'store'   => 'permission:designs.create',
                'update'  => 'permission:designs.update-own',
                'destroy' => 'permission:designs.delete-own',
            ]);

        // Orders
        Route::apiResource('orders', OrderController::class)
            ->only(['index', 'show', 'store', 'update', 'destroy'])
            ->middleware([
                'index'   => 'permission:orders.view-own',
                'show'    => 'permission:orders.track-own',
                'store'   => 'permission:orders.create',
                'update'  => 'permission:orders.reorder-own',
                'destroy' => 'permission:orders.cancel-own',
            ]);

        // Reviews
        Route::apiResource('reviews', ReviewController::class)
            ->only(['show', 'store', 'update', 'destroy'])
            ->middleware([
                'show'    => 'permission:reviews.view-own',
                'store'   => 'permission:reviews.create-own',
                'update'  => 'permission:reviews.update-own',
                'destroy' => 'permission:reviews.delete-own',
            ]);
    });

    // FCM Token (Notifications)
   
    Route::post('/fcm-token', [DeviceTokenController::class, 'store']);
    Route::delete('/fcm-token', [DeviceTokenController::class, 'destroy']); 
});