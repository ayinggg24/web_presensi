<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $connection = 'mysql_induk';

    protected $table = 'users';

    protected $fillable = [
        'nama',
        'email',
        'username',
        'password',
        'role',
        'karyawan_id',
        'status',
        'divisi_id',
        'website_id',
    ];

public function userPermissions()
{
    return $this->hasMany(\App\Models\UserPermission::class);
}
public function permissions()
{
    return $this->hasMany(\App\Models\UserPermission::class);
}
public function hasPermission(string $action): bool
{
    if ($this->role === 'superadmin') {
        return true;
    }

    return $this->userPermissions->contains('action', $action);
}
public function role()
{
    return $this->belongsTo(Role::class, 'id_role');
}
}
