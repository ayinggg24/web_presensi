@extends('layouts.app')

@section('title', 'Master User')

@section('content')

@push('styles')
<style>
    .select2-container--default .select2-selection--single {
        height: 45px !important;
        border: 1.5px solid #c8e6c9 !important;
        border-radius: 10px !important;
        padding: 6px 14px !important;
        display: flex !important;
        align-items: center !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: normal !important;
        padding: 0 !important;
        color: #333 !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 43px !important;
        right: 10px !important;
    }

    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #43a047 !important;
        box-shadow: 0 0 0 3px rgba(67,160,71,0.15) !important;
    }

    .select2-container {
        width: 100% !important;
    }

.select2-dropdown {
    z-index: 9999 !important;
}
</style>
@endpush
<div class="header-section d-flex justify-content-between align-items-center">
    <h2 class="mb-0 fw-bold">
        <i class="bi bi-people me-2"></i>Master User
    </h2>
@if(cekAkses(4, 'tambah'))
<button class="btn btn-light fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambah">
    + Tambah User
</button>
@else
<button class="btn btn-light fw-bold" disabled>
    + Tambah User
</button>
@endif
</div>

{{-- ================= NOTIFIKASI POPUP ================= --}}
@if(session('success') && session('action'))
<div class="modal fade" id="modalSuccess" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content text-center border-0 shadow">
            <div class="modal-body py-4">
                <div class="mb-3">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                </div>
                <h5 class="fw-bold">Berhasil!</h5>
                <p class="text-muted mb-3">{{ session('success') }}</p>
                <button class="btn btn-success px-4" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endif

@if($errors->any())
<div class="modal fade" id="modalError" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content text-center border-0 shadow">
            <div class="modal-body py-4">
                <div class="mb-3">
                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 3rem;"></i>
                </div>
                <h5 class="fw-bold">Gagal!</h5>
                @foreach($errors->all() as $error)
                    <p class="text-muted mb-1">{{ $error }}</p>
                @endforeach
                <button class="btn btn-danger px-4 mt-2" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endif
{{-- ================= END NOTIFIKASI ================= --}}

<div class="card">
    <div class="card-body">

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($users as $i => $user)
                <tr>
                    <td>{{ $users->firstItem() + $i }}</td>
                    <td>{{ $user->nama }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge bg-primary">{{ $user->role }}</span>
                    <td class="d-flex gap-2">
    @if(cekAkses(4, 'edit'))
    <button class="btn btn-warning btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#modalEdit{{ $user->id }}">
        <i class="bi bi-pencil-square me-1"></i>Edit
    </button>
    @else
    <button class="btn btn-warning btn-sm" disabled>
        <i class="bi bi-pencil-square me-1"></i>Edit
    </button>
    @endif

   @if(cekAkses(4, 'hapus'))
    <form action="/master/user/{{ $user->id }}" method="POST">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger btn-sm" type="button"
            onclick="konfirmasiHapus(this)">
            <i class="bi bi-trash me-1"></i>Hapus
        </button>
    </form>
    @else
    <button class="btn btn-danger btn-sm" disabled>
        <i class="bi bi-trash me-1"></i>Hapus
    </button>
    @endif
</td>

                <!-- ================= MODAL EDIT ================= -->
                <div class="modal fade" id="modalEdit{{ $user->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit User</h5>
                                <button class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="/master/user/{{ $user->id }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Nama</label>
                                        <input class="form-control" name="nama"
                                               value="{{ $user->nama }}"
                                               placeholder="Nama lengkap" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Email</label>
                                        <input class="form-control" type="email" name="email"
                                               value="{{ $user->email }}"
                                               placeholder="Email" required>
                                    </div>

                                    <div class="mb-3">
    <label class="form-label fw-semibold">Username</label>
    <input class="form-control" type="text" name="username"
           value="{{ $user->username }}"
           placeholder="Username untuk login">
</div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Password Lama</label>
                                        <input class="form-control" type="password" name="password_lama"
                                               placeholder="Masukkan password lama">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Password Baru</label>
                                        <input class="form-control" type="password" name="password"
                                               placeholder="Password baru">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Role</label>
                                       <select class="form-control select-role-edit" name="role" required>
    <option value="" disabled> Pilih Role </option>
    @foreach($roles as $role)
        <option value="{{ $role->nama_role }}"
            {{ $user->role == $role->nama_role ? 'selected' : '' }}>
            {{ ucfirst($role->nama_role) }}
        </option>
    @endforeach
</select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- ================= END MODAL EDIT ================= -->

            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>

<!-- ================= MODAL KONFIRMASI HAPUS ================= -->
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content text-center border-0 shadow">
            <div class="modal-body py-4">
                <div class="mb-3">
                    <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 3rem;"></i>
                </div>
                <h5 class="fw-bold">Hapus User?</h5>
                <p class="text-muted mb-3">Data yang dihapus tidak dapat dikembalikan.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-danger" id="btnHapusKonfirm">
                        <i class="bi bi-trash me-1"></i>Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ================= END MODAL KONFIRMASI HAPUS ================= -->

<!-- ================= MODAL TAMBAH ================= -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Tambah User</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/master/user" method="POST">
                @csrf
                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Karyawan</label>
                        <select class="form-control" name="karyawan_id" id="selectKaryawan" required>
                            <option value="" disabled selected>Pilih Karyawan</option>
                            @foreach($karyawans as $k)
                                <option value="{{ $k->id }}"
                                    data-nama="{{ $k->nama }}"
                                    data-email="{{ $k->email }}">
                                    {{ $k->nik }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
    <label class="form-label fw-semibold">Nama</label>

    <select class="form-control" name="nama" id="inputNama" required>
        <option value="">-- Cari Nama --</option>

        @foreach($karyawans as $k)
           <option value="{{ $k->nama }}"
    data-id="{{ $k->id }}"
    data-email="{{ $k->email }}">
    {{ $k->nama }}
</option>
        @endforeach
    </select>
</div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input class="form-control bg-light" type="email" name="email" id="inputEmail"
                               placeholder="Email" readonly required>
                    </div>
                    <div class="mb-3">
<label class="form-label fw-semibold">Username</label>
<input class="form-control" type="text" name="username"
       placeholder="Username untuk login (opsional)" (opsional)>
</div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input class="form-control" type="password" name="password"
                               placeholder="Password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role</label>
                        <select class="form-control" name="role" id="selectRoleTambah" required>
                            <option value="" disabled selected> Pilih Role </option>
                            @foreach($roles as $role)
                                <option value="{{ $role->nama_role }}">{{ ucfirst($role->nama_role) }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- ================= END MODAL TAMBAH ================= -->



{{-- ================= SCRIPT ================= --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        @if(session('success') && session('action'))
            const modalSuccess = new bootstrap.Modal(document.getElementById('modalSuccess'));
            modalSuccess.show();

            // Clear flag saat popup ditutup, supaya next action bisa muncul lagi
            document.getElementById('modalSuccess').addEventListener('hidden.bs.modal', function () {
                sessionStorage.removeItem('popup_shown');
            });
        @endif

        @if($errors->any())
            new bootstrap.Modal(document.getElementById('modalError')).show();
        @endif

    });

    // Konfirmasi hapus
    let formHapus = null;

    function konfirmasiHapus(btn) {
        formHapus = btn.closest('form');
        new bootstrap.Modal(document.getElementById('modalHapus')).show();
    }

    document.getElementById('btnHapusKonfirm').addEventListener('click', function () {
        if (formHapus) formHapus.submit();
    });
    </script>
 @endsection

 @push('scripts')
<script>

$('#selectKaryawan').select2({
    dropdownParent: $('#modalTambah'),
    placeholder: 'Cari ID Karyawan',
    allowClear: true,
    width: '100%',
});

$('#inputNama').select2({
    dropdownParent: $('#modalTambah'),
    placeholder: 'Cari Nama',
    allowClear: true,
    width: '100%',
});


// ================= PILIH DARI KARYAWAN =================
$('#selectKaryawan').on('change', function () {

    const selected = $(this).find(':selected');

    const nama  = selected.data('nama');
    const email = selected.data('email');

    // isi nama
    $('#inputNama').val(nama).trigger('change.select2');

    // isi email
    $('#inputEmail').val(email || '');

});


// ================= PILIH DARI NAMA =================
$('#inputNama').on('change', function () {

    const selected = $(this).find(':selected');

    const id    = selected.data('id');
    const email = selected.data('email');

    // set karyawan
    $('#selectKaryawan').val(id).trigger('change.select2');

    // isi email
    $('#inputEmail').val(email || '');

});


// ================= RESET MODAL =================
$('#modalTambah').on('hidden.bs.modal', function () {

    $('#selectKaryawan').val(null).trigger('change.select2');

    $('#inputNama').val(null).trigger('change.select2');

    $('#inputEmail').val('');

});

$('#selectRoleTambah').select2({
    dropdownParent: $('#modalTambah'),
    placeholder: 'Pilih Role',
    allowClear: true,
    width: '100%',
    minimumResultsForSearch: 0,
});


$(document).on('show.bs.modal', '[id^="modalEdit"]', function () {
    const $modal = $(this);
    const $select = $modal.find('.select-role-edit');
    const currentVal = $select.val(); // simpan nilai terpilih

    if ($select.hasClass('select2-hidden-accessible')) {
        $select.select2('destroy');
    }

    $select.select2({
        dropdownParent: $modal,
        placeholder: 'Pilih Role',
        allowClear: true,
        width: '100%',
        minimumResultsForSearch: 0,
    });

    // Kembalikan nilai yang sudah selected
    $select.val(currentVal).trigger('change.select2');
});

$('#modalTambah').on('hidden.bs.modal', function () {
    $('#selectRoleTambah').val(null).trigger('change.select2');
});

</script>

@endpush
