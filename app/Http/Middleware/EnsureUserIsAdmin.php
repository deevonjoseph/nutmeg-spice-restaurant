<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keeps members out of the management area.
 *
 * Registered as the 'admin' alias in bootstrap/app.php and applied to the
 * dashboard and menu-management routes. A member who types the address by
 * hand gets a 403 rather than a page they should not see.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'The dashboard is limited to restaurant staff.');
        }

        return $next($request);
    }
}
