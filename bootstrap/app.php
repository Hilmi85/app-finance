<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\IsAdmin; 
use App\Http\Middleware\IsStaff;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class,
            'is_admin' => IsAdmin::class,
            'is_staff' => IsStaff::class,
        ]);
        // $middleware->append([
        //     'auth' => \App\Http\Middleware\Authenticate::class,
        //     'is_admin' => IsAdmin::class,
        //     'is_staff' => IsStaff::class,
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
