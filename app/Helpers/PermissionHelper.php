<?php

function cekAkses($menuId, $action)
{
    $user = auth()->user();

    if (!$user) return false;

    $role = strtolower(trim($user->role));

    if ($role === 'superadmin') return true;

    $allowedColumns = ['akses','tambah','edit','hapus','view','export','cetak','stop','reopen'];

    if (!in_array($action, $allowedColumns)) return false;

    
    return \App\Models\Permission::where('role', $role)
        ->where('menu_form_id', $menuId)
        ->where($action, 1)
        ->exists();
}
