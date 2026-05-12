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

        <div>
            <h2>Detail Kegiatan</h2>
        </div>
    </div>

    <a href="/" class="btn btn-light fw-bold">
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
                        <td class="info-value">
                            {{ $kegiatan->agenda }}
                        </td>
                    </tr>

                    <tr>
                        <td class="info-label">Tanggal</td>
                        <td>:</td>
                        <td class="info-value">
                            {{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d/m/Y') }}
                        </td>
                    </tr>

                    <tr>
                        <td class="info-label">Jam</td>
                        <td>:</td>
                        <td class="info-value">
                            {{ \Carbon\Carbon::parse($kegiatan->jam)->format('H:i') }}
                        </td>
                    </tr>

                    <tr>
                        <td class="info-label">Link Rapat</td>
                        <td>:</td>
                        <td class="info-value">
                            {{ $kegiatan->link }}
                        </td>
                    </tr>

                    <tr>
                        <td class="info-label">Status</td>
                        <td>:</td>

                        <td>
                            @if($kegiatan->status == 'active')

                                <span class="badge bg-success">
                                    Active
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Closed
                                </span>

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

    <div class="print-title">
        DAFTAR HADIR
    </div>

    <!-- INFO -->
    <div class="print-info">

        <table>

            <tr>
                <td>No Reg</td>
                <td>:</td>
                <td>{{ $kegiatan->no_reg }}</td>
            </tr>

            <tr>
                <td>Agenda</td>
                <td>:</td>
                <td>{{ $kegiatan->agenda }}</td>
            </tr>

            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>
                    {{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d/m/Y') }}
                </td>
            </tr>

            <tr>
                <td>Jam</td>
                <td>:</td>
                <td>
                    {{ \Carbon\Carbon::parse($kegiatan->jam)->format('H:i') }}
                </td>
            </tr>

            <tr>
                <td>Link Rapat</td>
                <td>:</td>

                <td>
                    {{ preg_replace('/[\x00-\x1F\x7F]/u', '', $kegiatan->link) }}
                </td>
            </tr>

        </table>

    </div>

    <!-- INTERNAL -->
    @if(count($dataInternal) > 0)

    <div class="print-section-title">
        Daftar Hadir Internal
    </div>

    <table class="print-table">

        <thead>
            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Divisi</th>
            </tr>
        </thead>

        <tbody>

            @foreach($dataInternal as $d)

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

    <!-- EKSTERNAL -->
    @if(count($dataEksternal) > 0)

    <div class="print-section-title">
        Daftar Hadir Eksternal
    </div>

    <table class="print-table">

        <thead>
            <tr>
                <th>Instansi</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Divisi</th>
            </tr>
        </thead>

        <tbody>

            @foreach($dataEksternal as $d)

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

    <!-- QR -->
    <div class="print-footer">

        <div class="qr-box">

            {!! QrCode::size(100)->generate(url('/verifikasi/'.$kegiatan->token)) !!}

            <div>
                Scan untuk verifikasi
            </div>

        </div>

    </div>

</div>

<!-- TABEL PRESENSI -->
<div class="card">

    <div class="card-body">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

            <h6 class="section-title mb-0">
                <i class="bi bi-people me-2"></i>
                Daftar Hadir
            </h6>

            <form method="GET"
                  action="{{ request()->url() }}"
                  class="d-flex align-items-center gap-2">

                <!-- FILTER -->
                <select name="divisi"
                        id="filterDivisi"
                        class="form-select form-select-sm"
                        style="min-width:180px;">

                    <option value="">
                        -- Semua Divisi --
                    </option>

                    @foreach($divisis as $div)

                    <option value="{{ $div->nama_divisi }}"
                        {{ request('divisi') == $div->nama_divisi ? 'selected' : '' }}>

                        {{ $div->nama_divisi }}

                    </option>

                    @endforeach

                </select>

                <!-- RESET -->
                @if(request('divisi'))

                <a href="{{ request()->url() }}"
                   class="btn btn-secondary btn-sm">

                    <i class="bi bi-x-circle"></i>

                </a>

                @endif

                <!-- EXPORT -->
                <a href="/export-presensi/{{ $kegiatan->token }}?divisi={{ request('divisi') }}"
                   class="btn btn-success btn-sm fw-bold">

                    <i class="bi bi-file-earmark-excel me-1"></i>
                    Export

                </a>

                <!-- CETAK -->
                <button type="button"
                        onclick="window.print()"
                        class="btn btn-primary btn-sm fw-bold">

                    <i class="bi bi-printer me-1"></i>
                    Cetak

                </button>

            </form>

        </div>

        <!-- INTERNAL -->
        <div class="card mt-3">

            <div class="card-body">

                <div class="table-section-title internal">

                    <i class="bi bi-building"></i>
                    Daftar Hadir Internal

                </div>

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
                            <td colspan="4"
                                class="text-center text-muted">

                                Tidak ada data internal

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

                @if($dataInternal->count())

                <div class="mt-3">

                    {{ $dataInternal->appends([
                        'page_ext' => request('page_ext')
                    ])->links('pagination::bootstrap-5') }}

                </div>

                @endif

            </div>

        </div>

        <!-- EKSTERNAL -->
        <div class="card mt-3">

            <div class="card-body">

                <div class="table-section-title eksternal">

                    <i class="bi bi-people"></i>
                    Daftar Hadir Eksternal

                </div>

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
                            <td colspan="4"
                                class="text-center text-muted">

                                Tidak ada data eksternal

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

                @if($dataEksternal->count())

                <div class="mt-3">

                    {{ $dataEksternal->appends([
                        'page' => request('page')
                    ])->links('pagination::bootstrap-5') }}

                </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection

