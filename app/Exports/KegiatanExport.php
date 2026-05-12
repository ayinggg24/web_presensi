<?php

namespace App\Exports;

use App\Models\Kegiatan;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KegiatanExport implements FromCollection, WithHeadings, WithMapping
{
  protected $tanggal;
protected $no_reg;
protected $agenda;

public function __construct($tanggal = null, $no_reg = null, $agenda = null)
{
    $this->tanggal = $tanggal;
    $this->no_reg = $no_reg;
    $this->agenda = $agenda;
}

   public function collection()
{
    $query = Kegiatan::orderBy('created_at', 'desc');

    // FILTER TANGGAL
    if ($this->tanggal) {
        $tanggal = Carbon::createFromFormat('d/m/Y', $this->tanggal)->format('Y-m-d');
        $query->whereDate('tanggal', $tanggal);
    }

    // FILTER NO REG
    if ($this->no_reg) {
        $query->where('no_reg', 'like', '%' . $this->no_reg . '%');
    }

    // FILTER AGENDA
    if ($this->agenda) {
        $query->where('agenda', 'like', '%' . $this->agenda . '%');
    }

    return $query->get();
}

    public function headings(): array
    {
        return ['No Reg', 'Agenda', 'Tanggal', 'Jam', 'Link', 'Status'];
    }

    public function map($row): array
    {
        return [
            $row->no_reg,
            $row->agenda,
            Carbon::parse($row->tanggal)->format('d/m/Y'),
            Carbon::parse($row->jam)->format('H:i'),
            $row->link,
            $row->status,
        ];
    }


}
