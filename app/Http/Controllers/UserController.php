<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Karyawan;

class UserController extends Controller
{
    public function index(Request $request)
{
    $query = User::query();

    if ($request->search) {
        $query->where(function($q) use ($request) {
            $q->where('nama', 'like', '%'.$request->search.'%')
              ->orWhere('email', 'like', '%'.$request->search.'%');
        });
    }

    $users     = $query->paginate(10);
    $roles     = Role::all();
    $karyawans = Karyawan::whereNotIn('id', User::whereNotNull('karyawan_id')->pluck('karyawan_id'))->get();


    return view('master.user', compact('users', 'roles', 'karyawans')); // ← tambah karyawans
}

   public function store(Request $request)
{

    $request->validate([
        'karyawan_id' => 'required',
        'username'    => 'nullable|unique:mysql_induk.users,username',
        'password'    => 'required|min:6',
        'role'        => 'required',
    ]);

    if (User::where('karyawan_id', $request->karyawan_id)->exists()) {

    return redirect('/master/user')
        ->withErrors([
            'karyawan_id' => 'Karyawan sudah memiliki akun user'
        ]);
}

    // Ambil data nama & email langsung dari DB karyawan (bukan dari input user)
    $karyawan = Karyawan::findOrFail($request->karyawan_id);

    User::create([
        'karyawan_id' => $karyawan->id,
        'nama'        => $karyawan->nama,
        'email'       => $karyawan->email,
        'username'    => $request->username,
        'password'    => bcrypt($request->password),
        'role'        => $request->role,
    ]);

    return redirect('/master/user')
        ->with('success', 'User berhasil ditambahkan.')
        ->with('action', 'store');
}

   public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'nama'     => 'required',
        'email'    => 'required|email|unique:mysql_induk.users,email,' . $id,    
        'username' => 'nullable|unique:mysql_induk.users,username,' . $id,
        'role'     => 'required',
    ]);

    $data = [
        'nama'     => $request->nama,
        'email'    => $request->email,
        'username' => $request->username,
        'role'     => $request->role,
    ];

    if ($request->filled('password')) {
        if (!\Hash::check($request->password_lama, $user->password)) {
            return redirect('/master/user')
                ->withErrors(['password_lama' => 'Password lama tidak sesuai'])
                ->withInput();
        }
        $data['password'] = bcrypt($request->password);
    }

    $user->update($data);

    return redirect('/master/user')
        ->with('success', 'User berhasil diperbarui.')
        ->with('action', 'update');
}

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
    return redirect('/master/user')
    ->with('success', 'User berhasil dihapus.')
    ->with('action', 'destroy');
    }

    public function edit($id)
    {
        return redirect('/master/user');
    }
}
