<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kegiatan extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'no_reg',
        'agenda',
        'tanggal',
        'jam',
        'link',
        'token',
        'status'
    ];

    protected $dates = ['deleted_at'];
}
