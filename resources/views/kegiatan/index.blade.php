@extends('layouts.app')
@section('title', 'Manajemen Presensi')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .form-control { border-radius: 10px; border: 1.5px solid #c8e6c9; padding: 10px 14px; transition: all 0.2s; }
    .form-control:focus { border-color: #43a047; box-shadow: 0 0 0 3px rgba(67,160,71,0.15); }
    .flatpickr-input { background: white !important; cursor: pointer; }
    .th-filter { border-radius: 6px; border: 1px solid #a5d6a7; padding: 5px 8px; font-size: 12px; font-weight: 400; color: #333; width: 100%; margin-top: 6px; transition: all 0.2s; }
    .th-filter:focus { border-color: #43a047; outline: none; box-shadow: 0 0 0 2px rgba(67,160,71,0.15); }
    .section-title { font-weight: 700; color: #2e7d32; font-size: 18px; }
    .card { border: none; border-radius: 14px; box-shadow: 0 4px 20px rgba(0,0,0,0.07); margin-bottom: 20px; }
    .card-body { padding: 24px; }
    tr.deleted-row { opacity: 0.45; background-color: #fce4ec !important; }
    tr.deleted-row:hover { background-color: #fce4ec !important; }
    .table thead tr { background: linear-gradient(135deg, #2e7d32, #43a047); color: white; }
    .table thead th { border: none; font-weight: 600; padding: 10px 14px; vertical-align: top; }
    .table tbody tr:hover { background-color: #f1f8e9; }
    .table tbody td { padding: 12px 16px; vertical-align: middle; }
    .table thead th:last-child, .table tbody td:last-child { min-width: 290px; white-space: nowrap; }
    .flatpickr-day.flatpickr-disabled, .flatpickr-day.flatpickr-disabled:hover { color: #ccc !important; background: transparent !important; cursor: not-allowed !important; text-decoration: line-through; }
    div.small.text-muted { display: none !important; }
    .page-link { color: #2e7d32; border-radius: 8px !important; margin: 0 2px; }
    .page-item.active .page-link { background-color: #2e7d32; border-color: #2e7d32; }

    
.btn-primary {
    background: linear-gradient(135deg, #2e7d32, #43a047);
    border: none;
    border-radius: 10px;
    padding: 10px;
    font-weight: 600;
    transition: all 0.2s;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #1b5e20, #2e7d32);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(46,125,50,0.3);
}
.btn-success {
    background: linear-gradient(135deg, #388e3c, #66bb6a);
    border: none;
    border-radius: 10px;
    font-weight: 600;
}
.btn-success:hover {
    background: linear-gradient(135deg, #2e7d32, #43a047);
    transform: translateY(-1px);
}
.btn-info {
    background: linear-gradient(135deg, #0288d1, #29b6f6);
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: 500;
}
.btn-info:disabled, .btn-info.disabled {
    background: #b0bec5;
    border: none;
    cursor: not-allowed;
    opacity: 1;
}
.btn-danger { border-radius: 8px; font-weight: 500; }
.btn-secondary { border-radius: 8px; }
.btn-warning { border-radius: 8px; font-weight: 500; }

/* Modal */
.modal-content { border: none; border-radius: 16px; }
.modal-header {
    background: linear-gradient(135deg, #2e7d32, #43a047);
    color: white;
    border-radius: 16px 16px 0 0;
    border: none;
}
.modal-header .btn-close { filter: brightness(0) invert(1); }

/* Badge & Alert */
.badge { padding: 6px 12px; border-radius: 50px; font-weight: 500; }
.alert { border: none; border-radius: 12px; }
</style>
@endpush

@section('content')

<div class="header-section d-flex align-items-center">
    <h2 class="mb-0 fw-bold">Manajemen Presensi</h2>
</div>

{{-- FORM GENERATE --}}
<div class="card">
    <div class="card-body">
        <h6 class="section-title mb-3"><i class="bi bi-plus-circle me-2"></i>Buat Link Presensi</h6>
        <form method="POST" action="/generate" id="generateForm">
            @csrf
            <fieldset {{ !cekAkses(2, 'tambah') && auth()->user()->role !== 'superadmin' ? 'disabled' : '' }}
                      style="{{ !cekAkses(2, 'tambah') && auth()->user()->role !== 'superadmin' ? 'opacity:.5;' : '' }}">
            <div class="row mb-3">
                <div class="col-md-3">
                    <input class="form-control @error('no_reg') is-invalid @enderror"
                           name="no_reg" value="{{ old('no_reg') }}" placeholder="No Reg" required>
                    @error('no_reg')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-md-3">
                    <input class="form-control" name="agenda" value="{{ old('agenda') }}" placeholder="Agenda" required>
                </div>
                <div class="col-md-3">
                    <input class="form-control" id="tanggal_display" placeholder="Pilih tanggal" autocomplete="off" style="cursor:pointer;" required>
                    <input type="hidden" id="tanggal" name="tanggal" value="{{ old('tanggal') }}">
                </div>
                <div class="col-md-3">
                    <input class="form-control" id="jam_display" placeholder="Pilih jam" autocomplete="off" required>
                    <input type="hidden" id="jam" name="jam" value="{{ old('jam') }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-9">
                    <input class="form-control" type="url" name="link" value="{{ old('link') }}" placeholder="Link Zoom / Rapat" required>
                </div>
                <div class="col-md-3">
                    <button id="btnSubmit" class="btn btn-primary w-100 fw-bold" disabled>
                        <i class="bi bi-link-45deg me-1"></i> Generate
                    </button>
                </div>
            </div>
            </fieldset>
        </form>
    </div>
</div>

{{-- Modal Link --}}
<div class="modal fade" id="modalLink" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Link Berhasil Dibuat!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted mb-2">Link presensi otomatis tersalin:</p>
                <div class="input-group">
                    <input class="form-control" id="linkHasil" value="{{ session('link', '') }}" readonly>
                    <button class="btn btn-success" type="button" onclick="copyLink()">
                        <i class="bi bi-clipboard"></i> Salin
                    </button>
                </div>
                <small id="copyInfo" class="text-success mt-2 d-none">
                    <i class="bi bi-check2"></i> Link berhasil disalin!
                </small>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- TABEL KEGIATAN --}}
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="section-title mb-0"><i class="bi bi-calendar-check me-2"></i>Daftar Kegiatan</h6>
            @if(cekAkses(2, 'export') || auth()->user()->role === 'superadmin')
            <a href="/export-excel?{{ http_build_query(request()->all()) }}" class="btn btn-success btn-sm fw-bold">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>
            @else
            <button class="btn btn-success btn-sm fw-bold" disabled>
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </button>
            @endif
        </div>

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th style="width:16%;">
                        No Reg
                        <form method="GET" action="" class="filter-col-form">
                            @foreach(request()->except('no_reg') as $k => $v)
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endforeach
                            <input type="text" name="no_reg" class="th-filter" value="{{ request('no_reg') }}" placeholder="Cari no reg">
                        </form>
                    </th>
                    <th style="width:26%;">
                        Agenda
                        <form method="GET" action="" class="filter-col-form">
                            @foreach(request()->except('agenda') as $k => $v)
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endforeach
                            <input type="text" name="agenda" class="th-filter" value="{{ request('agenda') }}" placeholder="Cari agenda">
                        </form>
                    </th>
                    <th style="width:18%;">
                        Tanggal
                        <form method="GET" action="" class="filter-col-form" id="filterTanggalForm">
                            @foreach(request()->except('tanggal') as $k => $v)
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endforeach
                            <input type="text" id="filter_tanggal" name="tanggal" class="th-filter" style="cursor:pointer;"
                                   value="{{ request('tanggal') }}" placeholder="Filter tanggal" readonly>
                        </form>
                    </th>
                    <th style="width:12%;">Status</th>
                    <th style="width:28%; min-width:290px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kegiatan as $k)
                <tr class="{{ $k->deleted_at ? 'deleted-row' : '' }}">
                    <td>{{ $k->no_reg }}</td>
                    <td>{{ $k->agenda }}</td>
                    <td>{{ \Carbon\Carbon::parse($k->tanggal)->format('d/m/Y') }} {{ $k->jam }}</td>
                    <td>
                        @if($k->deleted_at)
                            <span class="badge bg-secondary">Dihapus</span>
                        @elseif($k->status == 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Closed</span>
                        @endif
                    </td>
                    <td style="white-space: nowrap; min-width: 290px;">

                        {{-- VIEW --}}
                        @if(cekAkses(2, 'view') || auth()->user()->role === 'superadmin')
                            @if($k->status == 'active' || $k->deleted_at)
                                <span data-bs-toggle="tooltip" title="{{ $k->deleted_at ? 'Data sudah dihapus' : 'Presensi masih aktif, stop terlebih dahulu' }}">
                                    <a class="btn btn-info btn-sm disabled mb-1" aria-disabled="true" style="pointer-events:none;"><i class="bi bi-eye me-1"></i>View</a>
                                </span>
                            @else
                                <a href="/view/{{ $k->token }}" class="btn btn-info btn-sm mb-1"><i class="bi bi-eye me-1"></i>View</a>
                            @endif
                        @else
                            <a class="btn btn-info btn-sm disabled mb-1" aria-disabled="true" style="pointer-events:none;"><i class="bi bi-eye me-1"></i>View</a>
                        @endif

                        {{-- STOP --}}
                        @if(cekAkses(2, 'stop') || auth()->user()->role === 'superadmin')
                            @if($k->status == 'active' && !$k->deleted_at)
                                <button class="btn btn-warning btn-sm mb-1" onclick="konfirmasiStop({{ $k->id }})"><i class="bi bi-stop-circle me-1"></i>Stop</button>
                                <form id="form-stop-{{ $k->id }}" action="/stop/{{ $k->id }}" method="POST" style="display:none;">@csrf</form>
                            @else
                                <button class="btn btn-warning btn-sm mb-1 disabled" disabled data-bs-toggle="tooltip"
                                        title="{{ $k->deleted_at ? 'Data sudah dihapus' : 'Presensi sudah distop' }}">
                                    <i class="bi bi-stop-circle me-1"></i>Stop
                                </button>
                            @endif
                        @else
                            <button class="btn btn-warning btn-sm mb-1" disabled><i class="bi bi-stop-circle me-1"></i>Stop</button>
                        @endif

                        {{-- REOPEN --}}
                        @if(cekAkses(2, 'reopen') || auth()->user()->role === 'superadmin')
                            @if(strtolower($k->status) == 'nonactive' && !$k->deleted_at)
                                <button class="btn btn-success btn-sm mb-1" onclick="konfirmasiOpen({{ $k->id }})"><i class="bi bi-arrow-repeat me-1"></i>Reopen</button>
                                <form id="form-open-{{ $k->id }}" action="/reopen/{{ $k->id }}" method="POST" style="display:none;">@csrf</form>
                            @else
                                <button class="btn btn-success btn-sm mb-1 disabled" disabled data-bs-toggle="tooltip"
                                        title="{{ $k->deleted_at ? 'Data sudah dihapus' : 'Presensi masih aktif' }}">
                                    <i class="bi bi-arrow-repeat me-1"></i>Reopen
                                </button>
                            @endif
                        @else
                            <button class="btn btn-success btn-sm mb-1" disabled><i class="bi bi-arrow-repeat me-1"></i>Reopen</button>
                        @endif

                        {{-- HAPUS --}}
                        @if(cekAkses(2, 'hapus') || auth()->user()->role === 'superadmin')
                            @if(!$k->deleted_at)
                                <button class="btn btn-danger btn-sm mb-1" onclick="konfirmasiHapus({{ $k->id }})"><i class="bi bi-trash me-1"></i>Hapus</button>
                                <form id="form-hapus-{{ $k->id }}" action="/kegiatan/{{ $k->id }}" method="POST" style="display:none;">
                                    @csrf @method('DELETE')
                                </form>
                            @else
                                <form action="/kegiatan/{{ $k->id }}/restore" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success mb-1"><i class="bi bi-arrow-counterclockwise me-1"></i>Pulihkan</button>
                                </form>
                            @endif
                        @else
                            <button class="btn btn-danger btn-sm mb-1" disabled><i class="bi bi-trash me-1"></i>Hapus</button>
                        @endif

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="text-muted" style="font-size:14px;">
                Menampilkan {{ $kegiatan->firstItem() }}-{{ $kegiatan->lastItem() }} dari {{ $kegiatan->total() }} data
            </span>
            {{ $kegiatan->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script>
function copyLink() {
    const input = document.getElementById('linkHasil');
    input.select();
    navigator.clipboard.writeText(input.value);
    document.getElementById('copyInfo').classList.remove('d-none');
}

document.getElementById('modalLink').addEventListener('hidden.bs.modal', function () {
    document.getElementById('copyInfo').classList.add('d-none');
});

@if(session('link'))
document.addEventListener('DOMContentLoaded', function () {
    const modalLink = new bootstrap.Modal(document.getElementById('modalLink'));
    modalLink.show();
    document.getElementById('modalLink').addEventListener('shown.bs.modal', function () {
        const input = document.getElementById('linkHasil');
        input.select();
        navigator.clipboard.writeText(input.value).catch(function() {});
        document.getElementById('copyInfo').classList.remove('d-none');
    }, { once: true });
});
@endif

// Flatpickr tanggal
const fpTanggal = flatpickr("#tanggal_display", {
    dateFormat: "d/m/Y", minDate: "today", defaultDate: "today",
    locale: "id", disableMobile: true, allowInput: false,
    onChange: function(selectedDates, dateStr) {
        document.getElementById('tanggal').value = dateStr;
        updateJamMinTime(selectedDates[0]);
        fpJam.clear();
        document.getElementById('jam').value = '';
        checkForm();
    },
    onReady: function(selectedDates, dateStr) {
        document.getElementById('tanggal').value = dateStr;
        checkForm();
    }
});

// Flatpickr jam
const fpJam = flatpickr("#jam_display", {
    enableTime: true, noCalendar: true, dateFormat: "H:i",
    time_24hr: true, locale: "id", minuteIncrement: 1,
    disableMobile: true, allowInput: true,
    minTime: getMinTime(),
    onChange: function(selectedDates, dateStr) {
        document.getElementById('jam').value = dateStr;
        checkForm();
    }
});

// Flatpickr filter tanggal
flatpickr("#filter_tanggal", {
    dateFormat: "d/m/Y", locale: "id",
    defaultDate: "{{ request('tanggal') }}",
    disableMobile: true, allowInput: false,
    onChange: function() {
        document.getElementById('filterTanggalForm').submit();
    }
});

function getMinTime() {
    const tanggalVal = document.getElementById('tanggal').value;
    const today = flatpickr.formatDate(new Date(), "d/m/Y");
    if (!tanggalVal || tanggalVal === today) {
        const now = new Date(); now.setMinutes(now.getMinutes() + 1);
        return now.getHours() + ":" + String(now.getMinutes()).padStart(2, '0');
    }
    return "00:00";
}

function updateJamMinTime(selectedDate) {
    const today = new Date(); today.setHours(0, 0, 0, 0);
    const sel = new Date(selectedDate); sel.setHours(0, 0, 0, 0);
    if (sel.getTime() === today.getTime()) {
        const now = new Date(); now.setMinutes(now.getMinutes() + 1);
        fpJam.set('minTime', now.getHours() + ":" + String(now.getMinutes()).padStart(2, '0'));
    } else {
        fpJam.set('minTime', "00:00");
    }
}

// Input jam manual
const jamDisplay = document.getElementById('jam_display');
jamDisplay.addEventListener('keydown', function(e) {
    const allowed = ['Backspace','Delete','Tab','ArrowLeft','ArrowRight'];
    if (!allowed.includes(e.key) && !/^\d$/.test(e.key)) e.preventDefault();
});
jamDisplay.addEventListener('input', function() {
    let val = this.value.replace(/\D/g, '');
    if (val.length >= 3) val = val.substring(0, 2) + ':' + val.substring(2, 4);
    this.value = val;
});
jamDisplay.addEventListener('blur', function() {
    const parts = this.value.split(':');
    if (parts.length !== 2) { this.value = ''; document.getElementById('jam').value = ''; checkForm(); return; }
    let jam = parseInt(parts[0]), menit = parseInt(parts[1]);
    if (isNaN(jam) || isNaN(menit) || jam > 23 || menit > 59) {
        Swal.fire({ icon: 'warning', title: 'Format Jam Salah', text: 'Contoh: 08:30 atau 21:00', confirmButtonColor: '#2e7d32' });
        this.value = ''; document.getElementById('jam').value = ''; checkForm(); return;
    }
    const formatted = String(jam).padStart(2, '0') + ':' + String(menit).padStart(2, '0');
    this.value = formatted; document.getElementById('jam').value = formatted;
    fpJam.setDate(formatted, true, 'H:i'); checkForm();
});

// Input tanggal - block manual input
const elTanggal = document.getElementById('tanggal_display');
['keydown','keypress','keyup','paste','cut','input','drop'].forEach(ev => {
    elTanggal.addEventListener(ev, e => e.preventDefault());
});

// Validasi form generate
const formGenerate = document.getElementById("generateForm");
const btnSubmit = document.getElementById("btnSubmit");
formGenerate.addEventListener("input", checkForm);
function checkForm() {
    let valid = true;
    formGenerate.querySelectorAll("input[required]:not([type=hidden])").forEach(input => {
        if (input.value.trim() === "") valid = false;
    });
    if (!document.getElementById('tanggal').value) valid = false;
    if (!document.getElementById('jam').value) valid = false;
    btnSubmit.disabled = !valid;
}
formGenerate.addEventListener("submit", function() {
    btnSubmit.innerHTML = "<span class='spinner-border spinner-border-sm me-1'></span> Loading...";
    btnSubmit.disabled = true;
});

// Filter teks
document.querySelectorAll('.filter-col-form').forEach(function(form) {
    const input = form.querySelector('.th-filter');
    if (!input || input.id === 'filter_tanggal') return;
    let timer;
    input.addEventListener('input', function() {
        clearTimeout(timer);
        timer = setTimeout(() => form.submit(), 500);
    });
});

// Tooltip
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));

// Konfirmasi
function konfirmasiHapus(id) {
    Swal.fire({ title: 'Hapus Kegiatan?', text: 'Data akan disembunyikan dan bisa dipulihkan.', icon: 'warning',
        showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal'
    }).then(result => { if (result.isConfirmed) document.getElementById('form-hapus-' + id).submit(); });
}
function konfirmasiStop(id) {
    Swal.fire({ title: 'Stop Presensi?', text: 'Peserta tidak bisa absen setelah distop.', icon: 'question',
        showCancelButton: true, confirmButtonColor: '#e53935', cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Stop!', cancelButtonText: 'Batal'
    }).then(result => { if (result.isConfirmed) { saveScrollPosition(); document.getElementById('form-stop-' + id).submit(); } });
}
function konfirmasiOpen(id) {
    Swal.fire({ title: 'Reopen Presensi?', text: 'Link akan aktif kembali.', icon: 'question',
        showCancelButton: true, confirmButtonColor: '#2e7d32', cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Reopen!', cancelButtonText: 'Batal'
    }).then(result => { if (result.isConfirmed) { saveScrollPosition(); document.getElementById('form-open-' + id).submit(); } });
}

// Scroll position
function saveScrollPosition() { localStorage.setItem('scrollPosition', window.scrollY); }
window.addEventListener('load', function() {
    const pos = localStorage.getItem('scrollPosition');
    if (pos !== null) { window.scrollTo({ top: parseInt(pos), behavior: 'instant' }); localStorage.removeItem('scrollPosition'); }
});
</script>
@endpush
