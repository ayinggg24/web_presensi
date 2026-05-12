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
                            ->paginate(10, ['*'], 'page');

        $dataEksternal = Presensi::where('kegiatan_id', $kegiatan->id)
                            ->where('tipe', 'eksternal')
                            ->paginate(10, ['*'], 'page_ext');

        $karyawans = Karyawan::select('nik', 'nama')->orderBy('nama')->get();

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

            Presensi::create([
                'kegiatan_id'  => $kegiatan->id,
                'tipe'         => 'internal',
                'nik'          => $request->nik,
                'nama'         => $request->nama,
                'jabatan'      => $request->jabatan,
                'divisi'       => $request->divisi,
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
        $kegiatan = Kegiatan::where('token', $token)->first();

        if (!$kegiatan) {
            return "Data tidak ditemukan";
        }

        $query = Presensi::where('kegiatan_id', $kegiatan->id);

        if ($request->filled('divisi')) {
            $query->where('divisi', $request->divisi);
        }

        $data    = $query->paginate(10)->withQueryString();
        $divisis = Divisi::orderBy('nama_divisi')->get();

        return view('presensi.view', compact('kegiatan', 'data', 'divisis'));
    }

    public function exportExcel(Request $request, $token)
    {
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
