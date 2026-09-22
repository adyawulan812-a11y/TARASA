<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
       if (!Auth::check()) {
    return redirect('/login');
}

// Jika role = 0 atau 1 → izinkan ke dashboard (super admin & admin)
if (in_array(Auth::user()->role, [0, 1])) {
    return $next($request);
}

// Jika role = 2 → lempar ke home
return redirect('/home');
    }
}
