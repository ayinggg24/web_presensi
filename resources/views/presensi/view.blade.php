@extends('layouts.presensi')

@section('title', 'Detail Kegiatan')

@section('content')

@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;
@endphp

<!-- HEADER -->
<div class="header-section d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center">
        <i class="bi bi-clipboard-check me-3" style="font-size:36px;"></i>
        <div><h2>Detail Kegiatan</h2></div>
    </div>
    <a href="/" class="btn btn-light fw-bold"
   onclick="sessionStorage.removeItem('tabelState_{{ $kegiatan->id }}')">
    <i class="bi bi-arrow-left me-1"></i> Kembali
</a>
</div>

<!-- INFO KEGIATAN -->
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="info-label" width="130">Agenda</td>
                        <td>:</td>
                        <td class="info-value">{{ $kegiatan->agenda }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Tanggal</td>
                        <td>:</td>
                        <td class="info-value">{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Jam</td>
                        <td>:</td>
                        <td class="info-value">{{ \Carbon\Carbon::parse($kegiatan->jam)->format('H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Link Rapat</td>
                        <td>:</td>
                        <td class="info-value">{{ $kegiatan->link }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Status</td>
                        <td>:</td>
                        <td>
                            @if($kegiatan->status == 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Closed</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- PRINT AREA -->
<div class="print-area">

    <div class="print-header">
        <div class="print-title">DAFTAR HADIR</div>
        <img src="{{ asset('assets/img/logo.png') }}" class="print-logo" alt="Logo">
    </div>

    <div class="print-info">
        <table>
            <tr><td>No Reg</td><td>:</td><td>{{ $kegiatan->no_reg }}</td></tr>
            <tr><td>Agenda</td><td>:</td><td>{{ $kegiatan->agenda }}</td></tr>
            <tr><td>Tanggal</td><td>:</td><td>{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d/m/Y') }}</td></tr>
            <tr><td>Jam</td><td>:</td><td>{{ \Carbon\Carbon::parse($kegiatan->jam)->format('H:i') }}</td></tr>
            <tr><td>Link Rapat</td><td>:</td><td>{{ preg_replace('/[\x00-\x1F\x7F]/u', '', $kegiatan->link) }}</td></tr>
        </table>
    </div>

    @if($dataInternalPrint->count() > 0)
    <div class="print-section-title internal">Daftar Hadir Internal</div>
    <table class="print-table internal">
        <thead>
            <tr><th>NIK</th><th>Nama</th><th>Jabatan</th><th>Divisi</th></tr>
        </thead>
        <tbody>
            @foreach($dataInternalPrint as $d)
            <tr>
                <td>{{ $d->nik }}</td>
                <td>{{ $d->nama }}</td>
                <td>{{ $d->jabatan }}</td>
                <td>{{ $d->divisi }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

  @if($dataEksternalPrint->count() > 0)
    <div class="print-section-title eksternal">Daftar Hadir Eksternal</div>
    <table class="print-table eksternal">
        <thead>
            <tr><th>Instansi</th><th>Nama</th><th>Jabatan</th><th>Divisi</th></tr>
        </thead>
        <tbody>
            @foreach($dataEksternalPrint as $d)
            <tr>
                <td>{{ $d->nama_instansi }}</td>
                <td>{{ $d->nama }}</td>
                <td>{{ $d->jabatan }}</td>
                <td>{{ $d->divisi }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="print-footer">
        <div class="qr-box">
            {!! QrCode::size(100)->generate(url('/verifikasi/'.$kegiatan->token)) !!}
            <div>Scan untuk verifikasi</div>
        </div>
    </div>

</div>

<!-- TABEL PRESENSI -->
<div class="card">
    <div class="card-body">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h6 class="section-title mb-0">
                <i class="bi bi-people me-2"></i> Daftar Hadir
            </h6>
            <form method="GET" action="{{ request()->url() }}" class="d-flex align-items-center gap-2">

                <select name="divisi" id="filterDivisi" class="form-select form-select-sm" style="min-width:180px;">
                    <option value="">-- Semua Divisi --</option>
                    @foreach($divisis as $div)
                    <option value="{{ $div->nama_divisi }}" {{ request('divisi') == $div->nama_divisi ? 'selected' : '' }}>
                        {{ $div->nama_divisi }}
                    </option>
                    @endforeach
                </select>

                @if(request('divisi'))
                <a href="{{ request()->url() }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-x-circle"></i>
                </a>
                @endif

                <a href="{{ cekAkses(3, 'export') ? '/export-presensi/'.$kegiatan->token.'?divisi='.request('divisi') : '#' }}"
   class="btn btn-success btn-sm fw-bold {{ !cekAkses(3, 'export') ? 'disabled' : '' }}"
   style="{{ !cekAkses(3, 'export') ? 'pointer-events:none; opacity:0.6;' : '' }}">
    <i class="bi bi-file-earmark-excel me-1"></i> Export
</a>

<button type="button"
        onclick="{{ cekAkses(3, 'cetak') ? 'window.print()' : '' }}"
        class="btn btn-primary btn-sm fw-bold"
        {{ !cekAkses(3, 'cetak') ? 'disabled' : '' }}>
    <i class="bi bi-printer me-1"></i> Cetak
</button>

            </form>
        </div>

        <!-- INTERNAL -->
        <div class="card mt-3">
            <div class="card-body">
                <div class="table-section-title internal d-flex align-items-center justify-content-between mb-3">
                    <div class="left">
                        <i class="bi bi-building"></i>
                        Daftar Hadir Internal
                    </div>
                    <button class="toggle-btn" onclick="toggleTabel('tabelInternal', 'iconInternal', this)">
                        <i class="bi bi-chevron-up" id="iconInternal"></i>
                        <span id="labelInternal">Tampilkan</span>
                    </button>
                </div>

                <div id="tabelInternal" style="display:none;">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-internal">
                            <tr>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Divisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dataInternal as $d)
                            <tr>
                                <td>{{ $d->nik }}</td>
                                <td>{{ $d->nama }}</td>
                                <td>{{ $d->jabatan }}</td>
                                <td>{{ $d->divisi }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Tidak ada data internal</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if($dataInternal->count())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="text-muted" style="font-size:14px;">
                    Menampilkan {{ $dataInternal->firstItem() }} - {{ $dataInternal->lastItem() }} dari {{ $dataInternal->total() }} data
                </span>
                {{ $dataInternal->appends(['page_eksternal' => request('page_eksternal')])->links('pagination::bootstrap-5') }}
            </div>
            @endif
                </div>
            </div>
        </div>

        <!-- EKSTERNAL -->
        <div class="card mt-3">
            <div class="card-body">
                <div class="table-section-title eksternal d-flex align-items-center justify-content-between mb-3">
                    <div class="left">
                        <i class="bi bi-people"></i>
                        Daftar Hadir Eksternal
                    </div>
                    <button class="toggle-btn" style="color:#1565c0;"
                            onclick="toggleTabel('tabelEksternal', 'iconEksternal', this)">
                        <i class="bi bi-chevron-up" id="iconEksternal"></i>
                        <span id="labelEksternal">Tampilkan</span>
                    </button>
                </div>

                <div id="tabelEksternal" style="display:none;">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-eksternal">
                            <tr>
                                <th>Instansi</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Divisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dataEksternal as $d)
                            <tr>
                                <td>{{ $d->nama_instansi }}</td>
                                <td>{{ $d->nama }}</td>
                                <td>{{ $d->jabatan }}</td>
                                <td>{{ $d->divisi }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Tidak ada data eksternal</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                  @if($dataEksternal->count())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="text-muted" style="font-size:14px;">
                    Menampilkan {{ $dataEksternal->firstItem() }} - {{ $dataEksternal->lastItem() }} dari {{ $dataEksternal->total() }} data
                </span>
                {{ $dataEksternal->appends(['page_internal' => request('page_internal')])->links('pagination::bootstrap-5') }}
            </div>
            @endif
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
const kegiatanId = '{{ $kegiatan->id }}';
const stateKey   = 'tabelState_' + kegiatanId;

function toggleTabel(tabelId, iconId, btn) {
    const tabel = document.getElementById(tabelId);
    const icon  = document.getElementById(iconId);
    const label = btn.querySelector('span');
    const buka  = tabel.style.display === 'none';
    tabel.style.display = buka ? 'block' : 'none';
    icon.className    = buka ? 'bi bi-chevron-down' : 'bi bi-chevron-up';
    label.textContent = buka ? 'Sembunyikan' : 'Tampilkan';
    sessionStorage.setItem(stateKey, tabel.style.display === 'block' ? 'open' : 'closed');
}

document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const divisi    = urlParams.get('divisi');
    const state     = sessionStorage.getItem(stateKey);

    // Buka jika ada divisi filter ATAU state open
    const shouldOpen = divisi || state === 'open';

    ['tabelInternal', 'tabelEksternal'].forEach(function (tabelId) {
        const iconId  = tabelId === 'tabelInternal' ? 'iconInternal' : 'iconEksternal';
        const labelId = tabelId === 'tabelInternal' ? 'labelInternal' : 'labelEksternal';

        if (shouldOpen) {
            document.getElementById(tabelId).style.display = 'block';
            document.getElementById(iconId).className = 'bi bi-chevron-down';
            document.getElementById(labelId).textContent = 'Sembunyikan';
        }
    });
});
</script>
@endpush

@endsection
