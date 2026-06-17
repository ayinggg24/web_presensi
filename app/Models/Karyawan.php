<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Jabatan;
use App\Models\Divisi;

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

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }
}
