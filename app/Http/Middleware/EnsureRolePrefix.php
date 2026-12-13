<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class EnsureRolePrefix
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $route = $request->route();
        $routeRole = $route?->parameter('role');

        if (! $user || ! in_array($user->role, ['admin', 'petugas'], true) || $routeRole !== $user->role) {
            abort(403);
        }

        URL::defaults(['role' => $user->role]);
        $route->forgetParameter('role');

        return $next($request);
    }
}
