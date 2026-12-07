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
    ->withMiddleware(function (Middleware $middleware): void {
        // Anyone who reaches a protected page without a session is sent to
        // the login page, which is what the brief asks for.
        $middleware->redirectGuestsTo('/login');

        // The published copy is reached through a tunnel that runs on this
        // machine, so the proxy is always loopback. Trusting only loopback
        // means a forwarded scheme (X-Forwarded-Proto) is honoured — keeping
        // generated links on https — without letting an outside client spoof
        // forwarded headers.
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);

        // 'admin' restricts a route to accounts with the admin role.
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
