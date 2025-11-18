<?php

use App\Exceptions\ApiHandlerException;
use Illuminate\Foundation\Application;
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
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(new ApiHandlerException);
    })->create();