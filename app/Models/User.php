<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $connection = 'mysql_induk'; // DB INDUK

    protected $table = 'users';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'karyawan_id',
        'status',
        'divisi_id',
        'website_id',
    ];



public function hasPermission(string $action): bool
{
    $role = strtolower(trim($this->role));

    if ($role === 'superadmin') {
        return true;
    }

    return \App\Models\Permission::where('role', $role)
        ->where('action', $action)
        ->exists();
}
}
