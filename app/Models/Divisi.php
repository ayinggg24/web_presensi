<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{
     protected $connection = 'mysql_induk';
    protected $table = 'divisi';
    protected $fillable = ['id', 'nama_divisi'];

    public function karyawans()
    {
        return $this->hasMany(Karyawan::class, 'divisi_id');
    }
}
