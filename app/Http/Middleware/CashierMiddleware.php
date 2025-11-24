<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CashierMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $guard = 'personal')
    {

            if(Auth::guard($guard)->check())
            {
                if(Auth::guard($guard)->user()->role_as == 'cashier')
                {
                    return $next($request);
                }
                else
                {
                    return redirect()->route('personal.dashboard');
                }
            }
            else
            {
                return redirect()->route('personal.login');
            }

    }
}
