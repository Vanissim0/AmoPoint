<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStatsAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('stats_authenticated')) {
            if ($request->expectsJson()) {
                abort(403);
            }

            return redirect()->route('stats.login');
        }

        return $next($request);
    }
}
