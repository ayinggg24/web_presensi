@extends('layouts.app')

@section('title', 'Master Role & Permission')

@push('styles')
<style>
    .form-check-input:checked {
        background-color: #2e7d32 !important;
        border-color: #2e7d32 !important;
    }
    .form-check-input:focus {
        box-shadow: 0 0 0 3px rgba(46,125,50,0.25) !important;
        border-color: #2e7d32 !important;
    }
    .badge-superadmin { background-color: #1565c0; }
    .badge-admin      { background-color: #2e7d32; }
    .badge-operator   { background-color: #e65100; }

    .btn-permission {
        font-size: 0.8rem;
        padding: 4px 10px;
    }
    .perm-section-title {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: #6c757d;
        border-bottom: 1px solid #dee2e6;
        padding-bottom: 6px;
        margin-bottom: 10px;
    }
    .modal-user-name {
        font-size: 1rem;
        font-weight: 600;
        color: #1b5e20;
    }
</style>
@endpush

@section('content')

{{-- ============================================================
     NOTIFIKASI SUCCESS
     ============================================================ --}}
@if(session('success'))
<div class="modal fade" id="modalSuccess" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content text-center border-0 shadow">
            <div class="modal-body py-4">
                <i class="bi bi-check-circle-fill text-success" style="font-size:3rem"></i>
                <h5 class="fw-bold mt-2">Berhasil!</h5>
                <p class="text-muted">{{ session('success') }}</p>
                <button class="btn btn-success px-4" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-circle me-1"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- ============================================================
     HEADER
     ============================================================ --}}
<div class="header-section d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0 fw-bold">
        <i class="bi bi-shield-lock me-2"></i>Master Role & Permission
    </h2>
</div>

{{-- ============================================================
     TABEL DAFTAR USER
     ============================================================ --}}
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3" style="width:50px">#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-center" style="width:160px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $user)
                <tr>
                    <td class="ps-3 text-muted">{{ $i + 1 }}</td>
                    <td class="fw-semibold">{{ $user->nama }}</td>
                    <td class="text-muted">{{ $user->email }}</td>
                    <td>
                        <span class="badge badge-{{ $user->role }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>
                        @if($user->status === 'aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($user->role === 'superadmin')
                            <span class="text-muted small fst-italic">Semua akses</span>
                        @else
                            <button
                                class="btn btn-outline-success btn-permission"
                                data-bs-toggle="modal"
                                data-bs-target="#modalPermission"
                                data-user-id="{{ $user->id }}"
                                data-user-name="{{ $user->nama }}"
                                data-user-role="{{ ucfirst($user->role) }}"
                                data-user-perms="{{ $user->userPermissions->pluck('action')->implode(',') }}"
                            >
                                <i class="bi bi-sliders me-1"></i>Atur Permission
                            </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="bi bi-inbox me-1"></i>Belum ada user.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ============================================================
     MODAL PERMISSION
     ============================================================ --}}
<div class="modal fade" id="modalPermission" tabindex="-1" aria-labelledby="modalPermissionLabel">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-sm">

            <div class="modal-header border-bottom">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="modalPermissionLabel">
                        <i class="bi bi-shield-check me-2 text-success"></i>Atur Permission
                    </h5>
                    <small class="text-muted">
                        <span id="modal-user-name-display" class="modal-user-name"></span>
                        &mdash; <span id="modal-user-role-display"></span>
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="formPermission" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body">

                    {{-- Grup 1: Menu Utama --}}
                    <div class="perm-section-title">Menu Utama</div>
                    <div class="row mb-3">
                        @foreach(['dashboard' => 'Dashboard', 'view' => 'View', 'reopen' => 'Reopen'] as $key => $label)
                        <div class="col-md-4 mb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input perm-toggle"
                                       type="checkbox"
                                       name="permissions[]"
                                       value="{{ $key }}"
                                       id="perm_{{ $key }}">
                                <label class="form-check-label" for="perm_{{ $key }}">{{ $label }}</label>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Grup 2: Manajemen Data --}}
                    <div class="perm-section-title">Manajemen Data</div>
                    <div class="row mb-3">
                        @foreach(['delete' => 'Delete', 'stop' => 'Stop', 'restore' => 'Restore'] as $key => $label)
                        <div class="col-md-4 mb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input perm-toggle"
                                       type="checkbox"
                                       name="permissions[]"
                                       value="{{ $key }}"
                                       id="perm_{{ $key }}">
                                <label class="form-check-label" for="perm_{{ $key }}">{{ $label }}</label>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Grup 3: Manajemen User --}}
                    <div class="perm-section-title">Manajemen User</div>
                    <div class="row">
                        @foreach(['master_user' => 'Master User', 'tambah_user' => 'Tambah User', 'edit_user' => 'Edit User', 'hapus_user' => 'Hapus User'] as $key => $label)
                        <div class="col-md-4 mb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input perm-toggle"
                                       type="checkbox"
                                       name="permissions[]"
                                       value="{{ $key }}"
                                       id="perm_{{ $key }}">
                                <label class="form-check-label" for="perm_{{ $key }}">{{ $label }}</label>
                            </div>
                        </div>
                        @endforeach
                    </div>

                </div>

                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i>Simpan Permission
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Auto-show modal sukses
    @if(session('success'))
        new bootstrap.Modal(document.getElementById('modalSuccess')).show();
    @endif

    // Isi modal permission saat tombol diklik
    const modalEl = document.getElementById('modalPermission');
    modalEl.addEventListener('show.bs.modal', function (event) {
        const btn      = event.relatedTarget;
        const userId   = btn.dataset.userId;
        const userName = btn.dataset.userName;
        const userRole = btn.dataset.userRole;
        const perms    = btn.dataset.userPerms
                            ? btn.dataset.userPerms.split(',').filter(Boolean)
                            : [];

        // Update info header modal
        document.getElementById('modal-user-name-display').textContent = userName;
        document.getElementById('modal-user-role-display').textContent = userRole;

        // Update action URL form
        document.getElementById('formPermission').action = `/master/role/permission/${userId}`;

        // Reset & set toggle sesuai permission user
        document.querySelectorAll('.perm-toggle').forEach(function (cb) {
            cb.checked = perms.includes(cb.value);
        });
    });

});
</script>
@endpush
