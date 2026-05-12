<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    protected $fillable = [
        'kegiatan_id',
        'nik',
        'nama',
        'jabatan',
        'divisi',
        'tipe',
        'nama_instansi'

    ];
}
