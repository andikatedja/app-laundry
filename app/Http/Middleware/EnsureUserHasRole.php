<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Send users to their own dashboard when they open another role's area.
     * Runs after the "auth" middleware, e.g. "role:admin".
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $userRole = $request->user()?->role;

        abort_unless($userRole instanceof Role, 403);

        if (strtolower($userRole->name) !== $role) {
            return redirect()->route($userRole->homeRoute());
        }

        return $next($request);
    }
}
