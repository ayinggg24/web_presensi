@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;
@endphp
<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi Daftar Hadir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: linear-gradient(135deg, #e8f5e9, #f1f8e9); min-height: 100vh; }

        .header-section {
            background: linear-gradient(135deg, #2e7d32, #43a047);
            border-radius: 16px; padding: 20px 24px; color: white;
            margin-bottom: 20px; box-shadow: 0 4px 15px rgba(46,125,50,0.3);
        }
        .header-section h2 { color: white; font-weight: 700; margin: 0; }

        .card { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.07); margin-bottom: 20px; }
        .card-body { padding: 24px; }

        .info-label { color: #555; font-weight: 600; }
        .info-value { color: #222; }

        .table thead tr { background: linear-gradient(135deg, #2e7d32, #43a047); color: white; }
        .table thead th { border: none; font-weight: 600; padding: 12px 16px; }
        .table tbody tr:hover { background-color: #f1f8e9; }
        .table tbody td { padding: 12px 16px; vertical-align: middle; }

        .section-title { font-weight: 700; color: #2e7d32; font-size: 18px; }

        .page-link { color: #2e7d32; border-radius: 8px !important; margin: 0 2px; }
        .page-item.active .page-link { background-color: #2e7d32; border-color: #2e7d32; }
        div.small.text-muted { display: none !important; }

        /* BANNER VERIFIKASI */
        #verifikasiBanner {
            position: fixed; bottom: 0; left: 0; right: 0; z-index: 9999;
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            color: white; padding: 18px 24px;
            display: none;
            align-items: center; justify-content: center; gap: 12px;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.2);
        }
        #verifikasiBanner.show-banner {
            display: flex;
            animation: slideUp 0.5s ease;
        }
        @keyframes slideUp {
            from { transform: translateY(100%); opacity: 0; }
            to   { transform: translateY(0);    opacity: 1; }
        }
        #verifikasiBanner .banner-icon {
            font-size: 32px; color: #69f0ae;
        }
        #verifikasiBanner .banner-text {
            font-size: 15px; font-weight: 600; line-height: 1.4;
        }
        #verifikasiBanner .banner-text span {
            display: block; font-size: 12px; font-weight: 400; opacity: 0.85;
        }

        /* TOGGLE TABLE */
        .toggle-btn {
            background: none; border: none; cursor: pointer;
            color: #2e7d32; font-size: 13px; font-weight: 600;
            display: flex; align-items: center; gap: 6px;
            padding: 0;
        }
        .toggle-btn:hover { color: #1b5e20; }

        .table-section-title {
            font-weight: 600; font-size: 16px; color: #2e7d32;
            display: flex; align-items: center; justify-content: space-between;
            gap: 8px; margin-bottom: 0;
        }
        .table-section-title.eksternal { color: #1565c0; }
        .table-section-title .left { display: flex; align-items: center; gap: 8px; }

        /* INFO TABLE */
        .info-table td {
            padding: 14px 8px;
            vertical-align: top;
            border: none;
        }
        .info-table .label {
            width: 180px;
            font-weight: 700;
            color: #222;
            white-space: nowrap;
        }
        .info-table .separator {
            width: 20px;
            text-align: center;
            font-weight: 600;
            color: #222;
        }
        .info-table .value {
            color: #222;
            word-break: break-word;
        }

        /* MODAL SALIN LINK */
        .modal-content { border-radius: 16px !important; }
        .btn-salin-link {
            background: linear-gradient(135deg, #2e7d32, #43a047);
            border: none; color: white; font-weight: 600;
        }
        .btn-salin-link:hover { background: linear-gradient(135deg, #1b5e20, #2e7d32); color: white; }
        #inputLink { font-size: 13px; background: #f8f9fa; }


        #mainContent {
    display: none;
}
    </style>
</head>
<body>

<!-- MODAL SALIN LINK (muncul pertama saat halaman dibuka) -->
<div class="modal fade" id="modalSalinLink" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:40px;height:40px;background:linear-gradient(135deg,#2e7d32,#43a047);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-link-45deg text-white" style="font-size:20px;"></i>
                    </div>
                    <h5 class="modal-title fw-bold mb-0"> Link Verifikasi</h5>
                </div>
            </div>

            <div class="modal-body pt-2">
                <p class="text-muted mb-3" style="font-size:14px;">
                   Klik atau salin link berikut untuk membuka halaman verifikasi daftar hadir.
                </p>
                <div class="input-group">
<a href="#"
   id="bukaHalaman"
   data-link="{{ url('/verifikasi/'.$kegiatan->token).'?open=true' }}"
   class="form-control text-decoration-none d-flex align-items-center"
   style="background:#f8f9fa;">
   {{ url('/verifikasi/'.$kegiatan->token).'?open=true' }}
</a>
                    <button class="btn btn-salin-link px-3" onclick="salinLink()" id="btnSalin">
                        <i class="bi bi-clipboard me-1"></i> Salin
                    </button>
                </div>
                <div id="pesanSalin" class="text-success mt-2" style="font-size:13px; display:none;">
                    <i class="bi bi-check-circle me-1"></i> Link berhasil disalin!
                </div>
            </div>

        </div>
    </div>
</div>

{{-- BANNER VERIFIKASI --}}
<div id="verifikasiBanner">
    <div class="banner-icon"><i class="bi bi-patch-check-fill"></i></div>
    <div class="banner-text">
        Daftar Hadir ini telah diverifikasi oleh PT Mitra Tani 27
    </div>
</div>

<div class="container mt-4 pb-5" id="mainContent">

    <!-- HEADER -->
    <div class="header-section d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <i class="bi bi-patch-check me-3" style="font-size:36px;"></i>
            <div>
                <h2>Verifikasi Daftar Hadir</h2>
            </div>
        </div>
    </div>

    <!-- INFO KEGIATAN -->
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <table class="table table-borderless mb-0 info-table">
                        <tr>
                            <td class="info-label">Agenda</td>
                            <td class="colon">:</td>
                            <td class="info-value">{{ $kegiatan->agenda }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Tanggal</td>
                            <td class="colon">:</td>
                            <td class="info-value">{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Jam</td>
                            <td class="colon">:</td>
                            <td class="info-value">{{ \Carbon\Carbon::parse($kegiatan->jam)->format('H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Link Rapat</td>
                            <td class="colon">:</td>
                            <td class="info-value">{{ $kegiatan->link }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL INTERNAL -->
    <div class="card">
        <div class="card-body">
            <div class="table-section-title internal mb-3">
                <div class="left">
                    <i class="bi bi-building"></i> Daftar Hadir Internal
                </div>
                <button class="toggle-btn" onclick="toggleTabel('tabelInternal', 'iconInternal', this)">
                    <i class="bi bi-chevron-up" id="iconInternal"></i>
                    <span id="labelInternal">Tampilkan</span>
                </button>
            </div>
            <div id="tabelInternal" style="display:none;">
                <table class="table table-bordered table-hover">
                    <thead>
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
             {{ $dataInternal->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
            @endif
            </div>
        </div>
    </div>

    <!-- TABEL EKSTERNAL -->
    <div class="card">
        <div class="card-body">
            <div class="table-section-title eksternal mb-3">
                <div class="left">
                    <i class="bi bi-people"></i> Daftar Hadir Eksternal
                </div>
                <button class="toggle-btn" style="color:#1565c0;"
                        onclick="toggleTabel('tabelEksternal', 'iconEksternal', this)">
                    <i class="bi bi-chevron-up" id="iconEksternal"></i>
                    <span id="labelEksternal">Tampilkan</span>
                </button>
            </div>
            <div id="tabelEksternal" style="display:none;">
                <table class="table table-bordered table-hover">
                    <thead>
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
 {{ $dataEksternal->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
            @endif
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
window.addEventListener('load', function () {

    const mainContent  = document.getElementById('mainContent');
    const modalElement = document.getElementById('modalSalinLink');
    const banner       = document.getElementById('verifikasiBanner');
    const bukaHalaman  = document.getElementById('bukaHalaman');

    const modal = new bootstrap.Modal(modalElement);

    const params = new URLSearchParams(window.location.search);
    const open   = params.get('open');

    const isVerified = sessionStorage.getItem('verified') === '1';

    if (open === 'true' || isVerified) {

        sessionStorage.setItem('verified', '1');

        mainContent.style.display = 'block';

        if (!isVerified) {

            setTimeout(() => {

                banner.classList.add('show-banner');

                setTimeout(() => {
                    banner.style.transition =
                        'opacity 0.5s ease, transform 0.5s ease';

                    banner.style.opacity = '0';
                    banner.style.transform = 'translateY(100%)';

                    setTimeout(() => {
                        banner.classList.remove('show-banner');
                        banner.style.opacity = '';
                        banner.style.transform = '';
                    }, 500);

                }, 3000);

            }, 300);
        }

    } else {
        mainContent.style.display = 'none';
        modal.show();
    }

    bukaHalaman.addEventListener('click', function (e) {
        e.preventDefault();
        window.location.href = this.getAttribute('data-link');
    });

});
</script>

<script>
function toggleTabel(tabelId, iconId, btn) {

    const tabel = document.getElementById(tabelId);
    const icon  = document.getElementById(iconId);
    const label = btn.querySelector('span');

    const buka = tabel.style.display === 'none';

    tabel.style.display = buka ? 'block' : 'none';

    icon.className = buka ? 'bi bi-chevron-up' : 'bi bi-chevron-down';
    label.textContent = buka ? 'Sembunyikan' : 'Tampilkan';

    localStorage.setItem(tabelId, buka ? 'open' : 'close');
}

window.addEventListener('load', function () {

    const internal = document.getElementById('tabelInternal');
    const eksternal = document.getElementById('tabelEksternal');

    if (localStorage.getItem('tabelInternal') === 'open') {
        internal.style.display = 'block';
    }

    if (localStorage.getItem('tabelEksternal') === 'open') {
        eksternal.style.display = 'block';
    }
});
</script>

<script>
function salinLink() {

    const link = document
        .getElementById('bukaHalaman')
        .getAttribute('data-link');

    navigator.clipboard.writeText(link).then(function () {

        document.getElementById('pesanSalin').style.display = 'block';

        document.getElementById('btnSalin').innerHTML =
            '<i class="bi bi-clipboard-check me-1"></i> Disalin';
    });
}
</script>
</body>
</html>
