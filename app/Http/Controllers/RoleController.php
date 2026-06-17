<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use App\Models\UserPermission;

class RoleController extends Controller
{
    private array $actions = [
        'dashboard'   => 'Dashboard',
        'view'        => 'View',
        'stop'        => 'Stop',
        'reopen'      => 'Reopen',
        'delete'      => 'Delete',
        'restore'     => 'Restore',
        'master_user' => 'Master User',
        'tambah_user' => 'Tambah User',
        'edit_user'   => 'Edit User',
        'hapus_user'  => 'Hapus User',
    ];

  public function index()
{
    return redirect()->route('role.permission.index');
}

    // -------------------------------------------------------
    // Simpan permission untuk satu user (dipanggil dari modal)
    // -------------------------------------------------------
    public function update(Request $request, $userId)
    {
        $user = User::findOrFail($userId);

        // Superadmin tidak bisa diubah
        if ($user->role === 'superadmin') {
            return back()->with('error', 'Permission superadmin tidak dapat diubah.');
        }

        $allowed   = array_keys($this->actions);
        $incoming  = $request->input('permissions', []);
        $validated = array_intersect($incoming, $allowed);

        // Hapus permission lama user ini, ganti dengan yang baru
        UserPermission::where('user_id', $user->id)->delete();

        foreach ($validated as $action) {
            UserPermission::create([
                'user_id' => $user->id,
                'action'  => $action,
            ]);
        }

        return back()->with('success', "Permission untuk {$user->nama} berhasil disimpan.");
    }

public function store(Request $request)
{
    $request->validate([
        'nama_role' => 'required|string|max:255|unique:roles,nama_role', // ✅ ganti name -> nama_role
    ]);

    Role::create(['nama_role' => $request->nama_role]);

    return redirect()->route('role.permission.index')->with('success', 'Role berhasil dibuat.');
}
    public function destroy($id)
    {
        Role::findOrFail($id)->delete();

        return redirect()->route('role.permission.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}



