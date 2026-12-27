
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Check whether the user is authenticated.
        if (!$request->user()) {
            abort(401, 'You must be logged in to access this page.');
        }

        // Check whether the user's role matches the required role.
        if ($request->user()->role !== $role) {
            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}
