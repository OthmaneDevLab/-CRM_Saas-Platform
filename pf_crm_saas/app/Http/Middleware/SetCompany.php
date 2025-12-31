<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCompany
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();

        if (! $user || ! $user->company_id) {
            return response()->json([
                'success' => false,
                'message' => 'Company context missing'
            ], 403);
        }

        app()->instance('company', $user->company);

        return $next($request);
    }
}
