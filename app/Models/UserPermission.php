<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPermission extends Model
{
    protected $connection = 'mysql'; // presensi_db
    protected $table = 'user_permissions';
    protected $fillable = [
        'user_id', 'menu_form_id',
        'akses', 'tambah', 'edit', 'hapus',
        'view', 'export', 'cetak', 'stop', 'reopen',
    ];
}
