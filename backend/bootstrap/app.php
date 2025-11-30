<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php', //API Routes
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        /**
         * --------------------------------------------------------------------------
         * Middleware Aliases
         * --------------------------------------------------------------------------
         * These aliases allow us to use middleware names like 'auth:api' in routes.
         */

        $middleware->alias([
            'auth' => \Illuminate\Auth\Middleware\Authenticate::class,

            // JWT Guard Authentication
            'auth.api' => \Illuminate\Auth\Middleware\Authenticate::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
