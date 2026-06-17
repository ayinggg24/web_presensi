<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = [
        'role', 'menu_form_id',
        'akses', 'tambah', 'edit', 'hapus',
        'view', 'export', 'cetak', 'stop', 'reopen',
    ];

    protected $casts = [
        'akses'  => 'boolean',
        'tambah' => 'boolean',
        'edit'   => 'boolean',
        'hapus'  => 'boolean',
        'view'   => 'boolean',
        'export' => 'boolean',
        'cetak'  => 'boolean',
        'stop'   => 'boolean',
        'reopen' => 'boolean',
    ];

    public function menuForm()
    {
        return $this->belongsTo(MenuForm::class);
    }
}
