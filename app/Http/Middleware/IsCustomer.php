<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsCustomer
{
    public function handle(Request $request, Closure $next)
{
    if (auth()->check() && auth()->user()->role == 2) {
        return $next($request);
    }

    return redirect('/')->with('error', 'Akses ditolak');
}
}