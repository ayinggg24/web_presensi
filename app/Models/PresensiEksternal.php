<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresensiEksternal extends Model
{
    protected $table = 'presensi_eksternals';

    protected $fillable = [
        'kegiatan_id',
        'nama_instansi',
        'nama',
        'jabatan',
        'divisi',
    ];
}
