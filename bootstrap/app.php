<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsStaff;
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

        // Trusted proxies decide whether a forwarded scheme (X-Forwarded-Proto)
        // is honoured, so generated links stay on https. By default only the
        // loopback tunnel this machine runs is trusted; a host that sits behind
        // its own edge proxy sets TRUSTED_PROXIES=* in the environment.
        $trustedProxies = env('TRUSTED_PROXIES', '127.0.0.1,::1');

        $middleware->trustProxies(
            at: $trustedProxies === '*' ? '*' : explode(',', $trustedProxies),
        );

        // 'admin' restricts a route to the owner's role; 'staff' admits anyone
        // on the restaurant's own email domain (see config/staff.php).
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'staff' => EnsureUserIsStaff::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
