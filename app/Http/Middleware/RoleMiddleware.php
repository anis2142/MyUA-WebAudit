<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    // Person 2: implement safe role checking and register alias in bootstrap/app.php
    // with PM approval. Not registered yet. Fail closed if called before completion.
    public function handle(Request $request, Closure $next, string $role)
    {
        abort(501, 'Role authorization is not implemented yet.');
    }
}
