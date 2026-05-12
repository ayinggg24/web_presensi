<?php

use App\Models\Permission;

function cekAkses($action)
{
    $user = auth()->user();

    if (!$user) return false;

    $role = strtolower(trim($user->role));

    if ($role === 'superadmin') {
        return true;
    }

    return \App\Models\Permission::where('role', $role)
        ->where('action', $action)
        ->exists();
}
