<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $req, Closure $next)
    {
        if (Auth::check()) {
            if (Auth::check() && Auth::user()->type === 'admin') {
                return $next($req);
            }
            abort(403); 
        }
        return redirect('/login');
    }
}
