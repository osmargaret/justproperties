<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next, string ...$roleSlugs): Response
    {
        $user = $request->user();

        $allowed = $roleSlugs !== [] ? $roleSlugs : Role::PREDEFINED_SLUGS;

        if (! $user || ! $user->hasAnyAdminRole($allowed)) {
            abort(403);
        }

        return $next($request);
    }
}