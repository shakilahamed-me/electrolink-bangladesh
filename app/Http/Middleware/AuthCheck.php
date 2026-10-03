<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthCheck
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
        if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->status=='Active')
            return redirect()->route('admin.dashboard');
        elseif(auth()->guard('customer')->check() && auth()->guard('customer')->user()->status=='Active')
            return redirect()->route('customer.dashboard');
        else
            return $next($request);
    }
}
