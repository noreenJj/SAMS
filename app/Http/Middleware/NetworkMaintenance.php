<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class NetworkMaintenance
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $allowedNetworks = config('global.ALLOWED_NETWORKS');

        $ip = $request->ip();

        foreach ($allowedNetworks as $network) {
            if (str_starts_with($ip, $network)) {
                return $next($request);
            }
        }

        return response()->view('errors.503', [], 503);
    }
}
