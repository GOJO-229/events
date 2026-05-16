<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DashboardMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user || ! $user->hasDashboardAccess()) {
            abort(403, 'Accès réservé aux administrateurs, organisateurs et participants autorisés.');
        }
        return $next($request);
    }
}
