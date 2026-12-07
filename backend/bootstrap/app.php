<?php

use App\Http\Middleware\SecurityHeaders;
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
        $middleware->append(SecurityHeaders::class);
        // SecurePay posts from its own site, without our CSRF token or session cookie.
        $middleware->validateCsrfTokens(except: ['bayaran/callback', 'bayaran/kembali']);
        // Trusted proxies come from TRUSTED_PROXIES (see AppServiceProvider).
        // Trusting '*' would let anyone fake their IP with X-Forwarded-For.
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
