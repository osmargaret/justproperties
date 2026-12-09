<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\LocationMiddleware;
use App\Http\Middleware\VerificationMiddleware;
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
        $middleware->appendToGroup('web', LocationMiddleware::class);
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'verification' => VerificationMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
