<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // User yang sudah login diarahkan sesuai role, bukan balik ke "/"
        $middleware->redirectUsersTo(function () {
            return auth()->user()?->role === 'admin'
                ? route('admin.dashboard')
                : route('ProductCustIndex');
        });

        $middleware->validateCsrfTokens(except: [
            'midtrans/notification',
            'u/*/wishes',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();