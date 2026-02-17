<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\AdminMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Register middleware aliases
        $middleware->alias([
            'admin' => AdminMiddleware::class
        ]);

        // Or if you want to add middleware to groups
        $middleware->appendToGroup('web', [
            // additional middleware for web group
        ]);

        $middleware->appendToGroup('api', [
            // additional middleware for api group
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
