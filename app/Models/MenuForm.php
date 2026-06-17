<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuForm extends Model
{
    protected $fillable = ['menu_group_id', 'nama_form', 'urutan'];


 public static array $allowedCols = [
    1 => ['akses'],
    2 => ['akses', 'tambah', 'view', 'export', 'stop', 'reopen', 'hapus'],
    3 => ['akses', 'export', 'cetak'],
    4 => ['akses', 'tambah', 'edit', 'hapus']

];

    public function menuGroup()
    {
        return $this->belongsTo(MenuGroup::class);
    }

    public function forms()
    {
        return $this->hasMany(MenuForm::class, 'menu_group_id');
    }

    public function permissions()
    {
        return $this->hasMany(Permission::class);
    }
}
