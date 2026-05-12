<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $connection = 'mysql_induk';
    protected $table = 'karyawans';

    protected $fillable = [
        'nik',
        'nama',
        'divisi_id',
        'jabatan_id',
        'status',
    ];
}
