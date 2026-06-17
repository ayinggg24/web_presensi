<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminGroup extends Model
{
    protected $fillable = ['nama'];

    /** User-user yang tergabung ke grup ini */
    public function users()
    {
        return $this->hasMany(User::class, 'admin_group_id');
        // atau jika pakai pivot table:
        // return $this->belongsToMany(User::class, 'admin_group_user');
    }

    /** Permission grup ini */
    public function permissions()
    {
        return $this->hasMany(UserPermission::class, 'admin_group_id');
        // sesuaikan nama model permission Anda
    }
}
