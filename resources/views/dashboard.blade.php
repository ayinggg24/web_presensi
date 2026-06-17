@extends('layouts.app')
@section('title', 'Dashboard')

@push('styles')
<style>
    .card-klik {
        transition: transform .15s, box-shadow .15s;
        cursor: pointer;
    }
    .card-klik:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12) !important;
    }
</style>
@endpush

@section('content')

<div class="header-section d-flex align-items-center">
    <div>
        <h2 class="mb-0 fw-bold">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </h2>
        <small style="opacity:.8;">Selamat datang, {{ auth()->user()->nama }}</small>
    </div>
</div>

<div class="row g-4 mt-1">

    {{-- Total User --}}
    <div class="col-md-3">
        <a href="/master/user" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm card-klik">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    <div style="width:56px;height:56px;border-radius:14px;background:#e8f5e9;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-people-fill text-success" style="font-size:1.6rem;"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Total User</div>
                        <div class="fw-bold" style="font-size:2rem;color:#1b5e20;line-height:1.1;">{{ $totalUser }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- Total Link Dibuat --}}
    <div class="col-md-3">
        <a href="/kegiatan" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm card-klik">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    <div style="width:56px;height:56px;border-radius:14px;background:#e3f2fd;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-link-45deg text-primary" style="font-size:1.6rem;"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Total Link Dibuat</div>
                        <div class="fw-bold" style="font-size:2rem;color:#1565c0;line-height:1.1;">{{ $totalLink }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- Kegiatan Aktif --}}
    <div class="col-md-3">
<a href="/kegiatan?status=nonactive" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm card-klik">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    <div style="width:56px;height:56px;border-radius:14px;background:#f3e5f5;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-calendar-check-fill" style="font-size:1.6rem;color:#7b1fa2;"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Kegiatan Aktif</div>
                        <div class="fw-bold" style="font-size:2rem;color:#7b1fa2;line-height:1.1;">{{ $totalAktif }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- Kegiatan Distop --}}
    <div class="col-md-3">
        <a href="/kegiatan?status=nonactive" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm card-klik">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    <div style="width:56px;height:56px;border-radius:14px;background:#fff3e0;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-stop-circle-fill text-warning" style="font-size:1.6rem;"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Kegiatan Distop</div>
                        <div class="fw-bold" style="font-size:2rem;color:#e65100;line-height:1.1;">{{ $totalStop }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>

</div>

@endsection
