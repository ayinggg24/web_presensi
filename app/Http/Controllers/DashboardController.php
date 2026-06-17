<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kegiatan;

class DashboardController extends Controller
{
    public function index()
{
    $isSuperadmin = auth()->user()->role === 'superadmin';

    // Kalau tidak punya akses dashboard, redirect ke presensi
    if (!cekAkses(1, 'akses') && !$isSuperadmin) {
        if (cekAkses(2, 'akses')) {
            return redirect('/kegiatan');
        }
        abort(403, 'Tidak ada akses.');
    }

    $totalUser  = User::count();
    $totalLink  = Kegiatan::count();
    $totalAktif = Kegiatan::where('status', 'active')->whereNull('deleted_at')->count();
    $totalStop  = Kegiatan::where('status', 'nonactive')->whereNull('deleted_at')->count();

    return view('dashboard', compact('totalUser', 'totalLink', 'totalAktif', 'totalStop'));
}
}
