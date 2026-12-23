<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: [
            'midtrans/callback',
        ]);
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(function (Request $request): string {
            // Jangan mengganggu alur login panel Filament (staf).
            if ($request->is('tadahuwuk-pengelola', 'tadahuwuk-pengelola/*')) {
                return '/tadahuwuk-pengelola/login';
            }

            if ($request->is('tadahuwuk-petugas', 'tadahuwuk-petugas/*')) {
                return '/tadahuwuk-petugas/login';
            }

            return route('login');
        });

        $middleware->redirectUsersTo(function (): string {
            return '/';
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

   
