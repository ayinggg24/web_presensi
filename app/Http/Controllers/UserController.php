<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;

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

        $users  = $query->paginate(10);
        $roles  = Role::all();

        return view('master.user', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required',
        ]);

        User::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => $request->role,
        ]);

        return redirect('/master/user')
    ->with('success', 'User berhasil ditambahkan.')
    ->with('action', 'store');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama'  => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role'  => 'required',
        ]);

        $data = [
            'nama'  => $request->nama,
            'email' => $request->email,
            'role'  => $request->role,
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
