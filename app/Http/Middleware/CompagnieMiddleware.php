<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CompagnieMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = 'compagnie')
    {
        if (Auth::guard($guard)->check()) {
            return redirect()->route('compagnie.dashboard');
        }

        return $next($request);
    }
}
