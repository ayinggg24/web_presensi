<?php

namespace App\Http\Controllers;

use App\Models\MenuForm;
use App\Models\MenuGroup;
use App\Models\Permission;
use Illuminate\Http\Request;
use App\Models\UserPermission;
use App\Models\User;

class RolePermissionController extends Controller
{
    const COLS = ['akses','tambah','edit','hapus','view','export','cetak','stop','reopen'];

public function index()
{
    $roles = \App\Models\Role::where('nama_role', '!=', 'superadmin')
                ->orderBy('id')->get();

    $users = \App\Models\User::where('role', '!=', 'superadmin')->get();

    $menuGroups = MenuGroup::with('forms')->orderBy('urutan')->get();


    $allPermissions = \App\Models\Permission::all()
        ->groupBy('role')
        ->map(fn($rows) => $rows->keyBy('menu_form_id'));

    return view('master.role.index', [
        'roles'          => $roles,
        'users'          => $users,
        'menuGroups'     => $menuGroups,
        'allPermissions' => $allPermissions,
        'allowedCols'    => MenuForm::$allowedCols,
    ]);
}

 

 public function update(Request $request, string $role)
{
    try {
        $permissions = $request->input('permissions', []);
        $allFormIds  = MenuForm::pluck('id');

        foreach ($allFormIds as $formId) {
            $allowed = MenuForm::$allowedCols[$formId] ?? [];
            $data    = $permissions[$formId] ?? [];

            $row = [];
            foreach (self::COLS as $col) {
                $row[$col] = in_array($col, $allowed) && ($data[$col] ?? '0') === '1' ? true : false;
            }

            Permission::updateOrCreate(
                ['role' => $role, 'menu_form_id' => $formId],
                $row
            );
        }

        return redirect()->back()->with('success', "Permission untuk role '{$role}' berhasil disimpan.");

    } catch (\Exception $e) {
        dd($e->getMessage()); // ✅ tampilkan error aslinya
    }
}
}
