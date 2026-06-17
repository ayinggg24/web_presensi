<!DOCTYPE html>
<html>
<head>
    <title>Web Presensi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <style>
        * { font-family: 'Poppins', sans-serif; }

        body {
            background: linear-gradient(135deg, #e8f5e9, #f1f8e9);
            min-height: 100vh;
        }

        .header-section {
            background: linear-gradient(135deg, #2e7d32, #43a047);
            border-radius: 16px;
            padding: 20px 24px;
            color: white;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(46,125,50,0.3);
        }
        .header-section h2 {
            color: white;
            font-weight: 700;
            margin: 0;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.07);
            margin-bottom: 20px;
        }

        .card-body { padding: 24px; }

        .section-title {
            font-weight: 700;
            color: #2e7d32;
            font-size: 18px;
        }

        .form-control, .form-select {
            border-radius: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2e7d32, #43a047);
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
        }

        .table thead tr {
            background: linear-gradient(135deg, #2e7d32, #43a047);
            color: white;
        }

        .page-link { color: #2e7d32; border-radius: 8px !important; }
        .page-item.active .page-link { background-color: #2e7d32; border-color: #2e7d32; }

        .select2-container .select2-selection--single {
            height: 38px;
            border-radius: 10px !important;
        }

        .select2-selection__rendered {
            line-height: 28px !important;
        }

        .thead-internal th,
.thead-eksternal th {
    text-align: center !important;
}

        .select2-container--default .select2-results__option--highlighted {
            background-color: #2e7d32 !important;
            color: #fff;
        }

        .select2-container--default .select2-results__option--selected {
            background-color: #a5d6a7 !important;
            color: #000;
        }

        /* Tipe Toggle */
        .tipe-toggle {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .tipe-btn {
            flex: 1;
            padding: 12px;
            border-radius: 12px;
            border: 2px solid #c8e6c9;
            background: white;
            color: #555;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .tipe-btn.active {
            background: linear-gradient(135deg, #2e7d32, #43a047);
            border-color: #2e7d32;
            color: white;
            box-shadow: 0 4px 12px rgba(46,125,50,0.3);
        }

        .tipe-btn:hover:not(.active) {
            border-color: #2e7d32;
            color: #2e7d32;
            background: #f1f8e9;
        }

        /* Badge tipe */
        .badge-internal {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .badge-eksternal {
            background-color: #e3f2fd;
            color: #1565c0;
            border: 1px solid #90caf9;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .table-section-title.internal {
        background: none !important;
        padding: 0;
        }

        .table-section-title.eksternal {
        background: none !important;
        padding: 0;
        }

        /* Tabel section */
        .table-section-title {
            font-weight: 700;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 10px;
            margin-bottom: 14px;
        }

        .table-section-title.internal {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .table-section-title.eksternal {
            background: #e3f2fd;
            color: #1565c0;
        }

        .table thead.thead-internal tr {
            background: linear-gradient(135deg, #2e7d32, #43a047);
        }

        .table thead.thead-eksternal tr {
            background: linear-gradient(135deg, #1565c0, #1976d2);
        }

        /* Autofill indicator */
        .autofill-badge {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: #e8f5e9;
            color: #2e7d32;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 20px;
            border: 1px solid #a5d6a7;
            font-weight: 600;
            display: none;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .form-control.autofilled {
            border-color: #43a047;
            background: #f9fff9;
        }

        .select2-container--default .select2-results__option[aria-selected="true"] {
    background-color: #a5d6a7 !important; /* hijau */
    color: #000 !important;
}

/* kalau option sedang diklik / focus */
.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: #2e7d32 !important;
    color: #fff !important;
}
    </style>
</head>

<body>

    @if($kegiatan->status != 'active')
<!-- MODAL DITUTUP -->
<div class="modal fade" id="modalDitutup" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center" style="border:none; border-radius:20px; box-shadow:0 10px 40px rgba(0,0,0,0.1); padding:40px; animation: fadeInUp 0.6s ease;">

            <div style="width:90px; height:90px; background:#ffe5e5; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; font-size:40px; animation: pulse 2s infinite;">
                🔒
            </div>

            <span style="background:#ffe5e5; color:#dc3545; padding:6px 16px; border-radius:50px; font-size:13px; font-weight:600;" class="mb-3 d-inline-block">
                Sesi Berakhir
            </span>

            <h4 style="font-weight:700;" class="mb-2">Presensi Sudah Ditutup</h4>

            <p class="text-muted" style="font-size:14px;">
                Maaf, form presensi ini sudah tidak dapat diisi lagi.
            </p>

            <hr style="border:none; border-top:2px dashed #dee2e6; margin:20px 0;">

        </div>
    </div>
</div>

<style>
@keyframes fadeInUp {
    from { opacity:0; transform:translateY(30px); }
    to   { opacity:1; transform:translateY(0); }
}
@keyframes pulse {
    0%   { box-shadow: 0 0 0 0 rgba(220,53,69,0.3); }
    70%  { box-shadow: 0 0 0 15px rgba(220,53,69,0); }
    100% { box-shadow: 0 0 0 0 rgba(220,53,69,0); }
}
</style>
@endif

<div class="container mt-4 pb-4">

    <!-- HEADER -->
    <div class="header-section d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <i class="bi bi-person-check me-3" style="font-size:36px;"></i>
            <h2 class="mb-0">Daftar Kehadiran</h2>
        </div>
    </div>

    <!-- INFO KEGIATAN -->
    <div class="card">
        <div class="card-body">
            <table class="table table-borderless mb-0">
                <tr>
                    <td width="130">Agenda</td>
                    <td>:</td>
                    <td>{{ $kegiatan->agenda }}</td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td>:</td>
                    <td>{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td>Jam</td>
                    <td>:</td>
                    <td>{{ \Carbon\Carbon::parse($kegiatan->jam)->format('H:i') }}</td>
                </tr>
                <tr>
                    <td>Link Rapat</td>
                    <td>:</td>
                    <td>{{ $kegiatan->link }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- FORM PRESENSI -->
    @if($kegiatan->status == 'active')
    <div class="card">
        <div class="card-body">

            <h6 class="section-title mb-3">
                <i class="bi bi-pencil-square me-2"></i>Form Presensi
            </h6>

            @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger">
                <i class="bi bi-x-circle me-2"></i> {{ session('error') }}
            </div>
            @endif

            <!-- PILIH TIPE PESERTA -->
            <div class="tipe-toggle">
                <button type="button" class="tipe-btn active" id="btn-internal" onclick="setTipe('internal')">
                    <i class="bi bi-building"></i> Internal
                </button>
                <button type="button" class="tipe-btn" id="btn-eksternal" onclick="setTipe('eksternal')">
                    <i class="bi bi-people"></i> Eksternal
                </button>
            </div>

            <!-- FORM INTERNAL -->
            <div id="form-internal">
                <form method="POST" action="{{ url('presensi/'.$kegiatan->token) }}">
                    @csrf
                    <input type="hidden" name="tipe" value="internal">

                    <div class="row mb-3">
                        <div class="col">
                            <div class="input-wrapper">
                               <select name="nik" id="nik-internal"
    class="form-control select2-nik @error('nik') is-invalid @enderror">
    <option value="">-- Pilih / Ketik NIK --</option>
    @foreach($karyawans as $k)
        <option value="{{ $k->nik }}">{{ $k->nik }} </option>
    @endforeach
</select>
                            </div>
                        </div>

                        <div class="col">
  <div class="input-wrapper">
    <select id="nama-internal"
        class="form-control select2-nama">
        <option value="">-- Pilih Nama --</option>
        @foreach($karyawans as $k)
            <option value="{{ $k->nik }}">{{ $k->nama }}</option>
        @endforeach
    </select>

    <input type="hidden" name="nama" id="nama-hidden">
<input type="hidden" name="jabatan" id="jabatan-hidden">
<input type="hidden" name="divisi" id="divisi-hidden">
</div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col">
                            <select name="jabatan" class="form-control select2-jabatan @error('jabatan') is-invalid @enderror">
    <option value="">-- Pilih Jabatan --</option>
    @foreach($jabatans as $j)
        <option value="{{ $j->id }}"
            {{ old('jabatan') == $j->id ? 'selected' : '' }}>
            {{ $j->nama_jabatan }}
        </option>
    @endforeach
</select>
                            @error('jabatan')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col">
                            <select name="divisi" class="form-control select2-divisi @error('divisi') is-invalid @enderror">
    <option value="">-- Pilih Divisi --</option>
    @foreach($divisis as $d)
        <option value="{{ $d->id }}"
            {{ old('divisi') == $d->id ? 'selected' : '' }}>
            {{ $d->nama_divisi }}
        </option>
    @endforeach
</select>
                            @error('divisi')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button class="btn btn-primary px-4">
                        <i class="bi bi-check2 me-1"></i> Hadir
                    </button>
                </form>
            </div>

            <!-- FORM EKSTERNAL -->
            <div id="form-eksternal" style="display:none;">
                <form method="POST" action="{{ url('presensi/'.$kegiatan->token) }}">
                    @csrf
                    <input type="hidden" name="tipe" value="eksternal">

                    <div class="row mb-3">
                        <div class="col">
                            <input type="text" name="nama"
                                class="form-control @error('nama') is-invalid @enderror"
                                placeholder="Nama Lengkap"
                                value="{{ old('nama') }}">
                            @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col">
                            <input type="text" name="nama_instansi"
                                class="form-control @error('nama_instansi') is-invalid @enderror"
                                placeholder="Nama Instansi / Perusahaan"
                                value="{{ old('nama_instansi') }}">
                            @error('nama_instansi')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col">
                            <input type="text" name="jabatan"
                                 class="form-control @error('jabatan') is-invalid @enderror"
                                    placeholder="Masukkan Jabatan"
                                    value="{{ old('jabatan') }}">
                            @error('jabatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col">
                           <input type="text" name="divisi"
                                class="form-control @error('divisi') is-invalid @enderror"
                                placeholder="Masukkan Divisi"
                                value="{{ old('divisi') }}">
                            @error('divisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button class="btn btn-primary px-4" style="background: linear-gradient(135deg,#1565c0,#1976d2);">
                        <i class="bi bi-check2 me-1"></i> Hadir
                    </button>
                </form>
            </div>

        </div>
    </div>
    @endif

    <!-- TABEL HADIR INTERNAL -->
    <div class="card">
        <div class="card-body">
            <div class="table-section-title internal">
                <i class="bi bi-building"></i> Daftar Hadir Internal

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
                        <td colspan="4" class="text-center text-muted">
                            <i class="bi bi-inbox me-1"></i> Belum ada peserta internal
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($dataInternal->count())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="text-muted" style="font-size:14px;">
                    Menampilkan {{ $dataInternal->firstItem() }} - {{ $dataInternal->lastItem() }} dari {{ $dataInternal->total() }} data
                </span>
                {{ $dataInternal->appends(['page_ext' => request('page_ext')])->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </div>

    <!-- TABEL HADIR EKSTERNAL -->
    <div class="card">
        <div class="card-body">
            <div class="table-section-title eksternal">
                <i class="bi bi-people"></i> Daftar Hadir Eksternal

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
                        <td colspan="4" class="text-center text-muted">
                            <i class="bi bi-inbox me-1"></i> Belum ada peserta eksternal
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($dataEksternal->count())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="text-muted" style="font-size:14px;">
                    Menampilkan {{ $dataEksternal->firstItem() }} - {{ $dataEksternal->lastItem() }} dari {{ $dataEksternal->total() }} data
                </span>
                {{ $dataEksternal->appends(['page' => request('page')])->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
const karyawanData = @json($karyawans ?? []);

const byNik = {};
karyawanData.forEach(k => {
    byNik[k.nik] = {
        nama    : k.nama,
        jabatan : k.jabatan_id,
        divisi  : k.divisi_id
    };
});

let sedangFilter = false;

// ===== FILTER NAMA — hanya berdasarkan divisi =====
function filterNama() {
    const divisiId   = $('select[name="divisi"]').val();
    const namaSelect = $('#nama-internal');

    sedangFilter = true;
    namaSelect.val('').trigger('change');
    namaSelect.find('option:not(:first)').remove();

    karyawanData
        .filter(k => divisiId ? String(k.divisi_id) === String(divisiId) : true)
        .forEach(k => namaSelect.append(new Option(k.nama, k.nik)));

    namaSelect.trigger('change.select2');
    sedangFilter = false;
}

// ===== EVENT DIVISI =====
$('select[name="divisi"]').on('change', function () {
    if (sedangFilter) return;
    filterNama();
});

// ===== PILIH NIK =====
$('#nik-internal').on('change', function () {
    const nik = $(this).val();
    if (!byNik[nik]) return;
    const data = byNik[nik];

    sedangFilter = true;
    $('#nama-internal').val(nik).trigger('change.select2');
    $('#nama-hidden').val(data.nama);
    $('select[name="jabatan"]').val(data.jabatan).trigger('change.select2');
    $('select[name="divisi"]').val(data.divisi).trigger('change.select2');
    sedangFilter = false;
});

// Reset saat NIK di-clear
$('#nik-internal').on('select2:clear', function () {
    sedangFilter = true;
    $('#nama-internal').val('').trigger('change.select2');
    $('#nama-hidden').val('');
    $('select[name="jabatan"]').val('').trigger('change.select2');
    $('select[name="divisi"]').val('').trigger('change.select2');
    filterNama();
    sedangFilter = false;
});

// ===== PILIH NAMA =====
$('#nama-internal').on('change', function () {
    if (sedangFilter) return;
    const nik = $(this).val();
    if (!byNik[nik]) return;
    const data = byNik[nik];

    sedangFilter = true;
    $('#nik-internal').val(nik).trigger('change.select2');
    $('#nama-hidden').val(data.nama);
    $('select[name="jabatan"]').val(data.jabatan).trigger('change.select2');
    $('select[name="divisi"]').val(data.divisi).trigger('change.select2');
    sedangFilter = false;
});

// Reset saat Nama di-clear
$('#nama-internal').on('select2:clear', function () {
    sedangFilter = true;
    $('#nik-internal').val('').trigger('change.select2');
    $('#nama-hidden').val('');
    $('select[name="jabatan"]').val('').trigger('change.select2');
    $('select[name="divisi"]').val('').trigger('change.select2');
    sedangFilter = false;
});

// ===== TOGGLE TIPE =====
function setTipe(tipe) {
    const formInternal  = document.getElementById('form-internal');
    const formEksternal = document.getElementById('form-eksternal');
    const btnInternal   = document.getElementById('btn-internal');
    const btnEksternal  = document.getElementById('btn-eksternal');

    if (tipe === 'internal') {
        formInternal.style.display  = 'block';
        formEksternal.style.display = 'none';
        btnInternal.classList.add('active');
        btnEksternal.classList.remove('active');
    } else {
        formInternal.style.display  = 'none';
        formEksternal.style.display = 'block';
        btnEksternal.classList.add('active');
        btnInternal.classList.remove('active');
    }
}

// ===== SELECT2 =====
$('.select2-nik').select2({
    placeholder: 'Pilih atau ketik NIK',
    allowClear: true,
    width: '100%'
});

$('.select2-nama').select2({
    placeholder: 'Pilih atau ketik Nama',
    allowClear: true,
    width: '100%'
});

$('.select2-jabatan').select2({
    placeholder: 'Pilih Jabatan',
    allowClear: true,
    width: '100%'
});

$('.select2-divisi').select2({
    placeholder: 'Pilih Divisi',
    allowClear: true,
    width: '100%'
});

@if(old('tipe') == 'eksternal')
    setTipe('eksternal');
@endif
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
@if($kegiatan->status != 'active')
document.addEventListener('DOMContentLoaded', function () {
    new bootstrap.Modal(document.getElementById('modalDitutup')).show();
});
@endif
</script>

</body>
</html>

