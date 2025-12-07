<?php

use App\Http\Middleware\CartRateLimiter;
use App\Http\Middleware\ValidateSessionFingerprint;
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
        $middleware->validateCsrfTokens(except: [
            '/cart/add',
        ]);
        $middleware->alias([
            'cart.rate' => CartRateLimiter::class,
            'session.fingerprint' => ValidateSessionFingerprint::class,
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->renderable(function (AuthenticationException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Требуется авторизация'
                ], 401);
            }
            // Редирект на главную вместо /login
            return redirect('/');
        });
    })->create();
