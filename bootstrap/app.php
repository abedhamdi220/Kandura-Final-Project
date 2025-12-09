<?php

use App\Http\Middleware\AuthUser;
use App\Http\Middleware\GuestUser;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use App\Exceptions\ApiHandlerException;
use App\Http\Middleware\CheckAdminStatus;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        // --- ADD THIS LINE ---
        // This line tells Laravel to load the routes from your api.php file.
        // It's essential for your apiResource to be registered.
        api: __DIR__ . '/../routes/api.php',
        // ---------------------
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        // This will apply the 'api' prefix to all routes in api.php
        apiPrefix: 'api',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            SetLocale::class,
        ]);
        $middleware->validateCsrfTokens(except: [
        'stripe/webhook', 
    ]);
        $middleware->alias([
            'admin' => AuthUser::class,
            'guest' => GuestUser::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(new ApiHandlerException);
    })->create();
