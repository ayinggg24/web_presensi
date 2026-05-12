<?php

namespace App\Exports;

use App\Models\Presensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PresensiEksternalSheet implements FromCollection, WithHeadings, WithTitle, WithStyles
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
                         ->where('tipe', 'eksternal'); // ← pakai tipe, bukan tabel terpisah

        if ($this->divisi) {
            $query->where('divisi', $this->divisi);
        }

        return $query->get(['nama_instansi', 'nama', 'jabatan', 'divisi']);
    }

    public function headings(): array
    {
        return ['Instansi', 'Nama', 'Jabatan', 'Divisi'];
    }

    public function title(): string
    {
        return 'Eksternal';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1D5C2E']],
            ],
        ];
    }
}
