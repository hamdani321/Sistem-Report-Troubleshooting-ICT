<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // $middleware->redirectUsersTo('/teknisi/dashboard');
        $middleware->redirectUsersTo(function () {
            $user = auth()->user();

            if ($user->hasRole('admin')) {
                return route('admin.dashboard');
            }

            if ($user->hasRole('teknisi')) {
                return route('teknisi.dashboard');
            }

            return route('user.dashboard');
        });
        $middleware->alias([
            'role' => Spatie\Permission\Middleware\RoleMiddleware::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
