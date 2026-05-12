<?php

namespace App\Exports;

use App\Models\Kegiatan;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PresensiExport implements WithMultipleSheets
{
    protected $token;
    protected $divisi;

    public function __construct($token, $divisi = null)
    {
        $this->token = $token;
        $this->divisi = $divisi;
    }

    public function sheets(): array
    {
        $kegiatan = Kegiatan::where('token', $this->token)->firstOrFail();

        return [
            'internal'  => new PresensiInternalSheet($kegiatan, $this->divisi),
            'eksternal' => new PresensiEksternalSheet($kegiatan, $this->divisi),
        ];
    }
}
