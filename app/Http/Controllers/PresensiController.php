<?php
namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Presensi;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use App\Exports\PresensiExport;
use Maatwebsite\Excel\Facades\Excel;

class PresensiController extends Controller
{
    // form presensi
    public function form($token)
    {
        $kegiatan = Kegiatan::where('token', $token)->first();

        if (!$kegiatan || $kegiatan->status == 'nonactive') {
            return view('presensi.tutup');
        }


        $dataInternal  = Presensi::where('kegiatan_id', $kegiatan->id)
                            ->where('tipe', 'internal')
                            ->paginate(10, ['*'], 'page_internal');

        $dataEksternal = Presensi::where('kegiatan_id', $kegiatan->id)
                            ->where('tipe', 'eksternal')
                            ->paginate(10, ['*'], 'page_eksternal');

       $karyawans = Karyawan::with(['jabatan', 'divisi'])
    ->select('id','nik','nama','jabatan_id','divisi_id')
    ->orderBy('nama')
    ->get();

        $divisis  = Divisi::orderBy('nama_divisi')->get();
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();

        return view('presensi.form', compact(
            'kegiatan',
            'dataInternal',
            'dataEksternal',
            'karyawans',
            'divisis',
            'jabatans'
        ));
    }

    // simpan presensi
    public function store(Request $request, $token)
    {
        $kegiatan = Kegiatan::where('token', $token)->first();

        if (!$kegiatan || $kegiatan->status == 'closed') {
            return redirect()->back()->with('error', 'Presensi sudah ditutup');
        }

        $tipe = $request->input('tipe', 'internal'); // ← ambil tipe


        if ($tipe === 'internal') {
            $request->validate([
                'nik'     => 'required',
                'nama'    => 'required',
                'jabatan' => 'required',
                'divisi'  => 'required',
            ], [
                'nik.required'     => 'NIK wajib diisi',
                'nama.required'    => 'Nama wajib diisi',
                'jabatan.required' => 'Jabatan wajib diisi',
                'divisi.required'  => 'Divisi wajib diisi',
            ]);

            // Cek duplikat berdasarkan NIK
            $cek = Presensi::where('kegiatan_id', $kegiatan->id)
                            ->where('tipe', 'internal')
                            ->where('nik', $request->nik)
                            ->first();

            if ($cek) {
                return back()->with('error', 'Anda sudah absen');
            }
                $jabatan = Jabatan::find($request->jabatan);
                $divisi  = Divisi::find($request->divisi);

            Presensi::create([
                'kegiatan_id'  => $kegiatan->id,
                'tipe'         => 'internal',
                'nik'          => $request->nik,
                'nama'         => $request->nama,
               'jabatan'       => $jabatan ? $jabatan->nama_jabatan : $request->jabatan,
                'divisi'       => $divisi  ? $divisi->nama_divisi   : $request->divisi,
                'nama_instansi'=> null,
            ]);

        } else {
            // Eksternal
            $request->validate([
                'nama'          => 'required',
                'jabatan'       => 'required',
                'divisi'        => 'required',
                'nama_instansi' => 'required',
            ], [
                'nama.required'          => 'Nama wajib diisi',
                'jabatan.required'       => 'Jabatan wajib diisi',
                'divisi.required'        => 'Divisi wajib diisi',
                'nama_instansi.required' => 'Nama instansi wajib diisi',
            ]);


            $cek = Presensi::where('kegiatan_id', $kegiatan->id)
                    ->where('tipe', 'eksternal')
                    ->whereRaw('LOWER(nama) = ?', [strtolower($request->nama)])
                    ->first();

            if ($cek) {
            return back()->with('error', 'Nama ' . $request->nama . ' sudah absen');
            }

            Presensi::create([
                'kegiatan_id'  => $kegiatan->id,
                'tipe'         => 'eksternal',
                'nik'          => null,
                'nama'         => $request->nama,
                'jabatan'      => $request->jabatan,
                'divisi'       => $request->divisi,
                'nama_instansi'=> $request->nama_instansi,
            ]);
        }

        return back()->with('success', 'Berhasil absen');
    }

    // view presensi admin
    public function view(Request $request, $token)
{
    if (!cekAkses(3, 'akses')) {
        abort(403);
    }

    $kegiatan = Kegiatan::where('token', $token)->first();

    if (!$kegiatan) {
        return "Data tidak ditemukan";
    }

    // INTERNAL
    $dataInternal = Presensi::where('kegiatan_id', $kegiatan->id)
        ->where('tipe', 'internal');
    $dataInternalPrint = Presensi::where('kegiatan_id', $kegiatan->id)
    ->where('tipe', 'internal')
    ->get();
    // EKSTERNAL
    $dataEksternal = Presensi::where('kegiatan_id', $kegiatan->id)
        ->where('tipe', 'eksternal');
    $dataEksternalPrint = Presensi::where('kegiatan_id', $kegiatan->id)
    ->where('tipe', 'eksternal')
    ->get();
    // FILTER DIVISI
    if ($request->filled('divisi')) {
        $dataInternal->where('divisi', $request->divisi);
        $dataEksternal->where('divisi', $request->divisi);
    }

    // PAGINATION BERBEDA
    $dataInternal = $dataInternal
        ->paginate(10, ['*'], 'page_internal')
        ->withQueryString();

    $dataEksternal = $dataEksternal
        ->paginate(10, ['*'], 'page_eksternal')
        ->withQueryString();

    $divisis = Divisi::orderBy('nama_divisi')->get();

    return view('presensi.view', compact(
        'kegiatan',
        'dataInternal',
        'dataEksternal',
        'dataInternalPrint',
        'dataEksternalPrint',
        'divisis'
    ));
}

  public function exportExcel(Request $request, $token)
{
    if (!cekAkses(3, 'export')) {  // ← tambah ini
        abort(403);
    }

    $kegiatan = Kegiatan::where('token', $token)->first();
        $divisi   = $request->query('divisi');

        $filename = 'Presensi-' . $kegiatan->agenda . '-' . \Carbon\Carbon::parse($kegiatan->tanggal)->format('d-m-Y');

        if ($divisi) {
            $filename .= '-' . $divisi;
        }

        $filename .= '.xlsx';

        return Excel::download(new PresensiExport($token, $divisi), $filename);
    }

    public function show($token)
    {
        $kegiatan = Kegiatan::where('token', $token)->firstOrFail();

        $data = Presensi::where('kegiatan_id', $kegiatan->id)->paginate(10);

        $divisis  = Divisi::orderBy('nama_divisi')->get();
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();

        return view('presensi', compact('kegiatan', 'data', 'divisis', 'jabatans'));
    }

    public function destroy($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        Presensi::where('kegiatan_id', $id)->delete();

        $kegiatan->delete();

        return redirect('/')->with('success', 'Kegiatan berhasil dihapus');
    }

 public function exportPresensi(Request $request, $token)
{

 if (!cekAkses(3, 'export')) {  
        abort(403);
    }
    $kegiatan = \App\Models\Kegiatan::where('token', $token)->firstOrFail();

    $suffix = $request->divisi
        ? $request->divisi
        : $kegiatan->agenda;

    $filename = 'presensi_' . $suffix . '_' . now()->format('Ymd') . '.xlsx';

    return Excel::download(
        new PresensiExport($token, $request->divisi),
        $filename
    );
}
}
