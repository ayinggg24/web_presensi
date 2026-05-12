<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $menu)
    {
        if (!Auth::check() || !Auth::user()->hasPermission($menu)) {
            return redirect('/')->with('error', 'Akses ditolak!');
        }

        return $next($request);
    }
}
