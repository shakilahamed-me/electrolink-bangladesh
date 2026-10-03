<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifySeller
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
        if(auth('seller')->check() && auth('seller')->user()->status=='Active' && auth('seller')->user()->is_verified=='Verified'){
            return $next($request);
        }
        else{
            session()->flash('errMsg','Please Verify Your Shop First.Contact To Administrator.');
            return redirect()->back();
        }
    }
}
