<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Presensi;
use App\Exports\KegiatanExport;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class KegiatanController extends Controller
{
    public function index(Request $request)
{
    $query = \App\Models\Kegiatan::query();

    // FILTER NO REG
    if ($request->no_reg) {
        $query->where('no_reg', 'like', '%' . $request->no_reg . '%');
    }

    // FILTER AGENDA
    if ($request->agenda) {
        $query->where('agenda', 'like', '%' . $request->agenda . '%');
    }

    // FILTER TANGGAL
    if ($request->tanggal) {
        $tanggal = \Carbon\Carbon::createFromFormat('d/m/Y', $request->tanggal)->format('Y-m-d');
        $query->whereDate('tanggal', $tanggal);
    }

    if ($request->search) {
    $query->where(function($q) use ($request) {
        $q->where('no_reg', 'like', '%' . $request->search . '%')
          ->orWhere('agenda', 'like', '%' . $request->search . '%');
    });
}

    $kegiatan = $query->latest()->paginate(10);

    return view('admin.index', compact('kegiatan'));
    }
    public function generate(Request $request)
    {
    $request->validate([
        'no_reg' => 'required|unique:kegiatans,no_reg',
        'agenda' => 'required',
        'tanggal' => 'required|date_format:d/m/Y',
        'jam' => 'required',
        'link' => 'required|url',
    ], [
        'no_reg.required' => 'No Reg wajib diisi',
        'no_reg.unique' => 'No Reg sudah digunakan pada kegiatan ini',
        'agenda.required' => 'Agenda wajib diisi',
        'tanggal.required' => 'Tanggal wajib diisi',
        'tanggal.date_format' => 'Format tanggal harus dd/mm/yyyy',
        'jam.required' => 'Jam wajib diisi',
        'link.required' => 'Link wajib diisi',
        'link.url' => 'Link harus berupa URL yang valid',
    ]);

    $token = Str::random(20);

    $tanggal = Carbon::createFromFormat('d/m/Y', $request->tanggal)
                ->format('Y-m-d');

    Kegiatan::create([
        'no_reg'   => $request->no_reg,
        'agenda'   => $request->agenda,
        'tanggal'  => $tanggal,
        'jam'      => $request->jam,
        'link'     => $request->link,
        'token'    => $token,
        'status'   => 'active'
    ]);

    return back()->with('link', url('/presensi/' . $token));
}

   public function stop($id)
{
    if (!cekAkses('stop')) {
        abort(403);
    }

    $kegiatan = Kegiatan::find($id);
    $kegiatan->status = 'nonactive';
    $kegiatan->save();

    return back();
}

    public function reopen($id)
{
    if (!cekAkses('reopen')) {
        abort(403);
    }

    $kegiatan = Kegiatan::findOrFail($id);

    $kegiatan->status = 'active';
    $kegiatan->save();

    return back()->with('success', 'Link berhasil dibuka kembali');
}

    public function exportExcel(Request $request)
    {
    $query = Kegiatan::query();

    // FILTER NO REG
    if ($request->no_reg) {
        $query->where('no_reg', 'like', '%' . $request->no_reg . '%');
    }

    // FILTER AGENDA
    if ($request->agenda) {
        $query->where('agenda', 'like', '%' . $request->agenda . '%');
    }

    // FILTER TANGGAL
    if ($request->tanggal) {
        $tanggal = \Carbon\Carbon::createFromFormat('d/m/Y', $request->tanggal)
                    ->format('Y-m-d');

        $query->whereDate('tanggal', $tanggal);
    }

    // ===== BUAT NAMA FILE =====
    $namaFile = 'kegiatan';

    if ($request->no_reg) {
        $namaFile .= '_' . $request->no_reg;
    }

    if ($request->agenda) {
        $namaFile .= '_' . str_replace(' ', '-', $request->agenda);
    }

    if ($request->tanggal) {
        $tanggal = \Carbon\Carbon::createFromFormat('d/m/Y', $request->tanggal)
                    ->format('d-m-Y');
        $namaFile .= '_' . $tanggal;
    }

    $namaFile .= '.xlsx';

    // ===== EXPORT =====
    return Excel::download(
        new KegiatanExport(
            $request->tanggal,
            $request->no_reg,
            $request->agenda
        ),
        $namaFile
    );


}

    public function showPresensi(Request $request, $token)
{
    $kegiatan = \App\Models\Kegiatan::where('token', $token)->firstOrFail();

    // QUERY INTERNAL
    $queryInternal = \App\Models\Presensi::where('kegiatan_id', $kegiatan->id)
        ->where('tipe', 'internal');

    // QUERY EKSTERNAL
    $queryEksternal = \App\Models\Presensi::where('kegiatan_id', $kegiatan->id)
        ->where('tipe', 'eksternal');

    // FILTER DIVISI (kalau ada)
    if ($request->divisi) {
        $queryInternal->where('divisi', $request->divisi);
        $queryEksternal->where('divisi', $request->divisi);
    }

    $dataInternal = $queryInternal->paginate(10);
    $dataEksternal = $queryEksternal->paginate(10);

    // ambil divisi untuk filter
    $divisis = \App\Models\Divisi::all();

    return view('presensi.view', compact(
        'kegiatan',
        'dataInternal',
        'dataEksternal',
        'divisis'
    ));
}



public function destroy($id)
{
    if (!cekAkses('delete')) {
        abort(403);
    }

    $kegiatan = Kegiatan::findOrFail($id);
    $kegiatan->delete();

    return redirect()->back()->with('success', 'Kegiatan berhasil dihapus.');
}

public function restore($id)
{
    if (!cekAkses('restore')) {
        abort(403);
    }

    $kegiatan = Kegiatan::withTrashed()->findOrFail($id);
    $kegiatan->restore();

    return redirect()->back()->with('success', 'Kegiatan berhasil dipulihkan.');
}
public function verifikasi($token)
{
    $kegiatan = Kegiatan::where('token', $token)->firstOrFail();

    $dataInternal = \App\Models\Presensi::where('kegiatan_id', $kegiatan->id)
        ->where('tipe', 'internal')
        ->paginate(10, ['*'], 'page');

    $dataEksternal = \App\Models\Presensi::where('kegiatan_id', $kegiatan->id)
        ->where('tipe', 'eksternal')
        ->paginate(10, ['*'], 'page_ext');

    $divisis = \App\Models\Divisi::all();

    return view('verifikasi', compact('kegiatan', 'dataInternal', 'dataEksternal', 'divisis'));
}
}
