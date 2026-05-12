<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {

        $roles = Role::all();



        $actions = [
            'dashboard' => 'Dashboard',
            'view' => 'View',
            'stop' => 'Stop',
            'reopen' => 'Reopen',
            'delete' => 'Delete',
            'restore' => 'Restore',
            'master_user' => 'Master User',
            'tambah_user' => 'Tambah User',
            'edit_user' => 'Edit User',
            'hapus_user' => 'Hapus User',
        ];

        // Ambil permission per role
        $permissions = Permission::all()->groupBy('role');

        return view('master.role', compact(
            'roles',
            'actions',
            'permissions'
        ));
    }

    public function update(Request $request, $role)
    {
        // Hapus permission lama
        Permission::where('role', $role)->delete();

        // Simpan permission baru
        if ($request->permissions) {

            foreach ($request->permissions as $action) {

                Permission::create([
                    'role' => $role,
                    'action' => $action,
                ]);
            }
        }

        return redirect('/master/role')
            ->with('success', 'Permission berhasil diupdate');
    }
}
