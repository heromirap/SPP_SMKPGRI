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
        // add redirect auth and guest middleware

        $middleware->redirectGuestsTo(fn () => route('beranda'));
        $middleware->redirectUsersTo(fn () => route('beranda'));

        $middleware->validateCsrfTokens(except: [
            'siswa/midtrans/finish',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
