<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class MerchantAuth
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
        if(auth()->guard('merchant')->check() && auth()->guard('merchant')->user()->status=='Active'){
            return $next($request);
        }
        else{
            session()->flash('errMsg','Please Login First.');
            return redirect()->route('merchant.login');
        }
    }
}
