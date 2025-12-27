<?php

use App\Http\Controllers\Api\DeviceTokenController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Customer\AddressController;
use App\Http\Controllers\Api\Customer\DesignController;
use App\Http\Controllers\Api\Customer\OrderController;
use App\Http\Controllers\Api\Customer\ProfileController;
use App\Http\Controllers\Api\Customer\ReviewController;
use App\Http\Controllers\Api\Customer\WalletController;
use Illuminate\Support\Facades\Route;






Route::prefix('v1')->group(function () {

    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login',    [AuthController::class, 'login']);

        // Logout 
        Route::middleware('auth:customer')->post('logout', [AuthController::class, 'logout']);
    });

    Route::middleware('auth:customer')->group(function () {

        Route::post('/fcm-token', [DeviceTokenController::class, 'store']);
        Route::post('/fcm-token/remove', [DeviceTokenController::class, 'destroy']);

        // 2. Account 
        Route::prefix('account')->group(function () {
            // Profile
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
        });

        // Shop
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
                    'index' => 'permission:orders.view-own',
                    'show'  => 'permission:orders.track-own',
                    'store' => 'permission:orders.create',
                    'update' => 'permission:orders.reorder-own',
                    'destroy' => 'permission:orders.cancel-own',
                ]);
            // Order Reviews
            Route::post('reviews', [ReviewController::class, 'store'])
                ->middleware('permission:reviews.create-own');
        });
    });
});
