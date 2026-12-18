<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class loginrental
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
        if ($request->route('tenant') && $request->route('tenant') === $request->session()->get('rental_tenant')) {
            return $next($request);
        }
        return redirect()->route('rental.owner.login');
    }
}
