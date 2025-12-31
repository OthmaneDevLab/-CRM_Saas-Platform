<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    public function handle($request, Closure $next, $permission)
    {
        if (! $request->user()->hasPermission($permission)) {
            return response()->json([
                'success' => false,
                'message' => 'Permission denied'
            ], 403);
        }
        return $next($request);
    }
}
