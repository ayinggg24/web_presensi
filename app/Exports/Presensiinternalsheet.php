<?php

namespace App\Exports;

use App\Models\Presensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PresensiInternalSheet implements FromCollection, WithHeadings, WithTitle, WithStyles
{
    protected $kegiatan;
    protected $divisi;

    public function __construct($kegiatan, $divisi = null)
    {
        $this->kegiatan = $kegiatan;
        $this->divisi   = $divisi;
    }

    public function collection()
    {
        $query = Presensi::where('kegiatan_id', $this->kegiatan->id)
                         ->where('tipe', 'internal');

        if ($this->divisi) {
            $query->where('divisi', $this->divisi);
        }

        return $query->get(['nik', 'nama', 'jabatan', 'divisi']);
    }

    public function headings(): array
    {
        return ['NIK', 'Nama', 'Jabatan', 'Divisi'];
    }

    public function title(): string
    {
        return 'Internal';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '2e7d32']],
            ],
        ];
    }
}
