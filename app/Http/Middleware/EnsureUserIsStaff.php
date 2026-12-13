<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keeps diners out of the service board.
 *
 * Registered as the 'staff' alias in bootstrap/app.php and applied to every
 * /staff route. Staff and the owner may pass; a signed-in member who types
 * the address by hand gets a 403. A guest is caught first by the 'auth'
 * middleware and sent to the login page.
 */
class EnsureUserIsStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isStaff()) {
            abort(403, 'The service board is limited to restaurant staff.');
        }

        return $next($request);
    }
}
