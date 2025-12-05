<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Customer\OrderController;
use App\Http\Controllers\Api\Customer\DesignController;
use App\Http\Controllers\Api\Customer\AddressController;
use App\Http\Controllers\Api\Customer\ProfileController;
use App\Http\Controllers\Api\Customer\NotificationController;

Route::prefix('v1')->group(function () {
Route::post('send-test-notification',[NotificationController::class,'send']);
    Route::prefix('user')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login',    [AuthController::class, 'login']);
    });
    Route::middleware('auth:customer')->prefix('user')->group(function () {

    Route::post('logout', [AuthController::class, 'logout']);

    Route::middleware('can:profile.manage')->group(function () {
        Route::get('profile',  [ProfileController::class, 'show']);
        Route::post('profile', [ProfileController::class, 'update']);
    });

    Route::apiResource('addresses', AddressController::class)
        ->middleware('can:addresses.manage'); 

    Route::apiResource('designs', DesignController::class)
        ->only(['index', 'show'])
        ->middleware('can:designs.view'); 

    Route::apiResource('designs', DesignController::class)
        ->except(['index', 'show'])
        ->middleware('can:designs.manage-own'); 

    Route::apiResource('orders', OrderController::class)
        ->only(['index', 'show'])
        ->middleware('can:orders.view-own'); 

    Route::apiResource('orders', OrderController::class)
        ->only(['store'])
        ->middleware('can:orders.create');

    Route::post('orders/{order}/reviews', [OrderController::class, 'addReview'])
            ->middleware('can:reviews.create'); 

    Route::get('wallet', [ProfileController::class, 'wallet']) 
            ->middleware('can:wallet.view'); 
});
});
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Api\Auth\AuthController;
// use App\Http\Controllers\Api\Customer\OrderController;
// use App\Http\Controllers\Api\Customer\DesignController;
// use App\Http\Controllers\Api\Customer\AddressController;
// use App\Http\Controllers\Api\Customer\ProfileController;


// Route::prefix('v1')->group(function () {


//     Route::prefix('user')->group(function () {
//         Route::post('register', [AuthController::class, 'register']);
//         Route::post('login',    [AuthController::class, 'login']);
//     });

//     Route::middleware('auth:customer')->prefix('user')->group(function () {
//         Route::post('logout', [AuthController::class, 'logout']);


//         Route::get('profile',  [ProfileController::class, 'show']);
//         Route::post('profile', [ProfileController::class, 'update']);
//         Route::apiResource('addresses', AddressController::class);
//         Route::apiResource('designs',   DesignController::class);
//         Route::apiResource('orders',  OrderController::class);
//     });
// });
