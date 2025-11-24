<?php

use App\Http\Controllers\Api\Auth\UserAuthController;
use App\Http\Controllers\Api\Customer\AddressController;
use App\Http\Controllers\Api\Customer\DesignController;
use App\Http\Controllers\Api\Customer\MeasurementController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('user')->group(function () {
        Route::post('/register', [UserAuthController::class, 'register']);
        Route::post('/login', [UserAuthController::class, 'login']);
    });
    Route::middleware('auth:customer')->prefix('user')->group(function () {
        Route::post('/logout', [UserAuthController::class, 'logout']);
        Route::get('/profile', [UserAuthController::class, 'profile']);
        Route::post('/profile/update/{user}', [UserAuthController::class, 'updateProfile']);

        Route::apiResource('addresses', AddressController::class);

         Route::apiResource('designs', DesignController::class);
    });
});
