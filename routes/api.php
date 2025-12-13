<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Customer\AddressController;
use App\Http\Controllers\Api\Customer\DesignController;
use App\Http\Controllers\Api\Customer\OrderController;
use App\Http\Controllers\Api\Customer\ProfileController;
use App\Http\Controllers\Api\Customer\WalletController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('user')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login',    [AuthController::class, 'login']);
    });

    Route::prefix('user')->middleware('auth:customer')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);

        // Profile (single routes keep as-is)
        Route::get('profile',  [ProfileController::class, 'show'])
            ->middleware('permission:profile.view');
        Route::post('profile', [ProfileController::class, 'update'])
            ->middleware('permission:profile.update');

        // Addresses - per-action middleware (same pattern you showed)
        Route::apiResource('addresses', AddressController::class)
            ->middleware([
                'index'   => 'permission:addresses.view-own',
                'show'    => 'permission:addresses.view-own',
                'store'   => 'permission:addresses.create',
                'update'  => 'permission:addresses.update-own',
                'destroy' => 'permission:addresses.delete-own',
            ]);

        // Designs - resource with per-action permission mapping
        Route::apiResource('designs', DesignController::class)
            ->middleware([
                'index'   => 'permission:designs.view',
                'show'    => 'permission:designs.view',
                'store'   => 'permission:designs.create',
                'update'  => 'permission:designs.update-own',
                'destroy' => 'permission:designs.delete-own',
            ]);

        // Orders - only index/show/store are used here; map per-action permissions
        Route::apiResource('orders', OrderController::class)
            ->only(['index', 'show', 'store'])
            ->middleware([
                'index' => 'permission:orders.view-own',
                'show'  => 'permission:orders.view-own',
                'store' => 'permission:orders.create',
            ]);

        // Order reviews (custom nested route)
        Route::post('orders/{order}/reviews', [OrderController::class, 'addReview'])
            ->middleware('permission:reviews.create-own');

        // Wallet
        Route::get('get/balance', [WalletController::class, 'balance'])
            ->middleware('permission:wallet.view');
        Route::get('get/transactions', [WalletController::class, 'transactions'])
            ->middleware('permission:wallet.transactions-own');
    });
});
// Route::prefix('v1')->group(function () {
//     Route::prefix('user')->group(function () {
//         Route::post('register', [AuthController::class, 'register']);
//         Route::post('login',    [AuthController::class, 'login']);
//     });

//     Route::prefix('user')->middleware('auth:customer')->group(function () {
//         Route::post('logout', [AuthController::class, 'logout']);

      
//         Route::get('profile',  [ProfileController::class, 'show'])
//              ->middleware('permission:profile.view');
//         Route::post('profile', [ProfileController::class, 'update'])
//              ->middleware('permission:profile.update');

      
//         Route::apiResource('addresses', AddressController::class)
//             ->middleware('permission:addresses.create|addresses.view-own|addresses.update-own|addresses.delete-own');

     
//         Route::get('designs', [DesignController::class, 'index'])
//             ->middleware('permission:designs.view');
//         Route::get('designs/{design}', [DesignController::class, 'show'])
//             ->middleware('permission:designs.view');


//         Route::post('designs', [DesignController::class, 'store'])
//             ->middleware('permission:designs.create');
//         Route::put('designs/{design}', [DesignController::class, 'update'])
//             ->middleware('permission:designs.update-own'); 
//         Route::delete('designs/{design}', [DesignController::class, 'destroy'])
//             ->middleware('permission:designs.delete-own'); 
  
//         Route::get('orders', [OrderController::class, 'index'])
//             ->middleware('permission:orders.view-own'); 
//         Route::get('orders/{order}', [OrderController::class, 'show'])
//             ->middleware('permission:orders.view-own'); 
//         Route::post('orders', [OrderController::class, 'store'])
//             ->middleware('permission:orders.create');

//         Route::post('orders/{order}/reviews', [OrderController::class, 'addReview'])
//             ->middleware('permission:reviews.create-own');

   
//         Route::get('get/balance', [WalletController::class, 'balance'])
//             ->middleware('permission:wallet.view');
//         Route::get('get/transactions', [WalletController::class, 'transactions'])
//             ->middleware('permission:wallet.transactions-own');

//     });
// });