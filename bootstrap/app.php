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
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'courier' => \App\Http\Middleware\CourierMiddleware::class,
            'redirect.internal' => \App\Http\Middleware\RedirectIfInternalRole::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'midtrans/callback',
            'login',
            'logout',
            'cart/*',
            'orders/*',
            'courier/*',
            'admin/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
