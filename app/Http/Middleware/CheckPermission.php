<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $menu)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Map nama menu ke menu_form_id
        $menuMap = [
            'master_user' => 4,
        ];

        $menuId = $menuMap[$menu] ?? null;

        if (!$menuId || !cekAkses($menuId, 'akses')) {
            return redirect('/')->with('error', 'Akses ditolak!');
        }

        return $next($request);
    }
}
