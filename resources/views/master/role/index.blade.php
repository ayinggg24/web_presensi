@extends('layouts.app')
@section('title', 'Master Role & Permission')

@push('styles')
<style>
    .role-container {
        display: flex;
        gap: 20px;
        margin-top: 20px;
        align-items: flex-start;
    }

    .role-sidebar {
        width: 250px;
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 2px 8px rgba(0,0,0,.06);
        align-self: flex-start;
    }

    .role-sidebar-title {
        font-size: .75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #9e9e9e;
        letter-spacing: .06em;
        margin-bottom: 12px;
    }

    .role-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .role-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 14px;
        background: #f8f9fa;
        border-radius: 8px;
        cursor: pointer;
        font-size: .875rem;
        font-weight: 500;
        color: #333;
        transition: all .2s;
        border: 1px solid transparent;
    }

    .role-item:hover {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .role-item.active {
        background: #1b5e20;
        color: #fff;
        font-weight: 600;
    }

    .role-badge {
        font-size: .7rem;
        padding: 2px 8px;
        border-radius: 10px;
        background: #e9ecef;
        color: #495057;
    }

    .role-item.active .role-badge {
        background: rgba(255,255,255,0.2);
        color: #fff;
    }

    .role-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #f0f0f0;
    }

    .role-pagination button {
        width: 28px;
        height: 28px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .perm-wrapper {
        flex: 1;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,.06);
        background: #fff;
        align-self: flex-start;
    }

    .perm-header {
        background: #e8f5e9;
        border-bottom: 1px solid #dee2e6;
        padding: 12px 16px;
        font-size: .85rem;
        color: #1b5e20;
        font-weight: 500;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .sub-tabs {
        display: flex;
        gap: 4px;
        padding: 10px 16px 0 16px;
        background: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }

    .sub-tab-btn {
        padding: 8px 16px;
        border: 1px solid transparent;
        border-bottom: none;
        background: transparent;
        border-radius: 6px 6px 0 0;
        font-size: .875rem;
        font-weight: 500;
        color: #6c757d;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: -1px;
    }

    .sub-tab-btn.active {
        background: #fff;
        border-color: #dee2e6;
        color: #1b5e20;
        font-weight: 600;
    }

    .perm-tabs {
        display: flex;
        gap: 8px;
        padding: 12px 16px;
        background: #fff;
        border-bottom: 1px solid #dee2e6;
    }

    .tab-btn {
        padding: 6px 14px;
        border: 1px solid #ced4da;
        background: #fff;
        border-radius: 6px;
        font-size: .82rem;
        font-weight: 500;
        color: #495057;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: all .15s;
    }

    .tab-btn:hover { background: #f0faf0; border-color: #2e7d32; color: #2e7d32; }
    .tab-btn.active { background: #2e7d32; border-color: #2e7d32; color: #fff; }

    .perm-main { overflow: auto; max-height: 50vh; }
    .perm-table { font-size: .8rem; margin-bottom: 0; width: 100%; }

    .perm-table thead th {
        background: #1b5e20; color: #fff;
        position: sticky; top: 0; z-index: 2;
        white-space: nowrap; text-align: center; vertical-align: middle;
        padding: 10px 8px; border: none;
    }

    .perm-table thead th:first-child { text-align: left; padding-left: 14px; min-width: 210px; }
    .perm-table tbody tr:hover td { background: #f9fbe7; }
    .perm-table td { vertical-align: middle; text-align: center; padding: 8px; border-color: #e9ecef; }
    .perm-table td.form-name { text-align: left; padding-left: 14px; color: #555; font-weight: 500; }

    .cb-perm { width: 16px; height: 16px; accent-color: #2e7d32; cursor: pointer; }
    .cb-all-col { width: 16px; height: 16px; accent-color: #fff; cursor: pointer; }
    .cb-all-row { width: 16px; height: 16px; accent-color: #e65100; cursor: pointer; }
    .cb-perm:disabled, .cb-all-col:disabled, .cb-all-row:disabled { opacity: .3; cursor: not-allowed; }

    .cell-disabled { background: #f8f9fa !important; position: relative; }
    .cell-disabled::after { content: '×'; font-size: 1.1rem; color: #ced4da; font-weight: 700; }

    .th-inner { display: flex; flex-direction: column; align-items: center; gap: 4px; }
    .th-inner .col-label { font-size: .68rem; font-weight: 600; }

    .empty-state { padding: 80px 20px; text-align: center; color: #adb5bd; }
    .empty-state i { font-size: 2.5rem; display: block; margin-bottom: 8px; }

    .user-list-group { padding: 16px; }
    .user-item-row {
        display: flex; align-items: center; justify-content: space-between;
        padding: 10px 14px; border: 1px solid #dee2e6; border-radius: 8px; margin-bottom: 8px;
    }

    .user-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 16px 16px 16px;
    }

    .user-pagination button {
        width: 32px;
        height: 32px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endpush

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm">
    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show shadow-sm">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-1">
    <h2 class="fw-bold mb-0" style="color: #1b5e20;">
        <i class="bi bi-shield-lock me-2"></i>Master Role & Permission
    </h2>
</div>

<div class="role-container">

    {{-- ═══ SISI KIRI: DAFTAR ROLE ═══ --}}
    <div class="role-sidebar">

        {{-- Header sidebar --}}
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="role-sidebar-title mb-0">Daftar Role</span>
            <button class="btn btn-sm btn-success d-flex align-items-center justify-content-center p-1 rounded-circle"
                    style="width: 24px; height: 24px;" title="Tambah Role Baru"
                    data-bs-toggle="modal" data-bs-target="#modalTambahRole">
                <i class="bi bi-plus-lg"></i>
            </button>
        </div>

        {{-- Search + Autocomplete Dropdown --}}
        <div class="mb-2 position-relative">
            <input type="text" id="roleSearch" class="form-control form-control-sm"
                   placeholder="Cari role" style="border-radius: 8px;"
                   autocomplete="off">
            <ul id="roleSuggestList"
                style="display:none; position:absolute; top:100%; left:0; right:0;
                       background:#fff; border:1px solid #dee2e6; border-radius:8px;
                       box-shadow:0 4px 12px rgba(0,0,0,.1); z-index:999;
                       max-height:200px; overflow-y:auto; padding:4px 0; margin:2px 0 0 0;
                       list-style:none; font-size:.85rem;">
            </ul>
        </div>

                {{-- Role list dirender oleh JS --}}
        <div class="role-list" id="roleListContainer"></div>

        {{-- Pagination Role --}}
        <div class="role-pagination" id="rolePagination" style="display:none;">
            <button class="btn btn-sm btn-outline-secondary" id="rolePrevBtn" onclick="changeRolePage(-1)">
                <i class="bi bi-chevron-left"></i>
            </button>
            <small class="text-muted" id="rolePageInfo"></small>
            <button class="btn btn-sm btn-outline-secondary" id="roleNextBtn" onclick="changeRolePage(1)">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>

    {{-- ═══ SISI KANAN: PANEL UTAMA ═══ --}}
    <div class="flex-1 w-100">
        <div class="perm-wrapper">

            {{-- Header Status Role Aktif & Tombol Hapus --}}
            <div class="perm-header" id="permHeader">
                <div>
                    <i class="bi bi-info-circle-fill me-1"></i> Silakan pilih role di sebelah kiri terlebih dahulu.
                </div>
                <button type="button" class="btn btn-sm btn-danger d-none" id="btnHapusRole">
                    <i class="bi bi-trash me-1"></i> Hapus Role
                </button>
            </div>

            {{-- Sub-Tabs (Permission vs User) --}}
            <div class="sub-tabs d-none" id="subTabsRow">
                <button type="button" class="sub-tab-btn active" id="tabPermLink">
                    <i class="bi bi-lock-fill"></i> Permission
                </button>
                <button type="button" class="sub-tab-btn" id="tabUserLink">
                    <i class="bi bi-person-fill"></i> User
                    <span class="badge bg-secondary ms-1" id="tabUserBadge">0</span>
                </button>
            </div>

            {{-- KONTEN PANEL 1: PERMISSION --}}
            <div id="contentPermission" class="d-none">
                <form id="formPermission" method="POST" action="">
                    @csrf
                    @method('PUT')

                    {{-- Tabs Menu Modul --}}
                    <div class="perm-tabs" id="permTabsRow">
                        @foreach($menuGroups as $group)
                        <button type="button" class="tab-btn" data-gid="{{ $group->id }}">
                            @if(strtoupper($group->nama) == 'MASTER')
                                <i class="bi bi-database-fill"></i>
                            @elseif(strtoupper($group->nama) == 'KEGIATAN')
                                <i class="bi bi-send-fill"></i>
                            @else
                                <i class="bi bi-gear-fill"></i>
                            @endif
                            {{ ucfirst(strtolower($group->nama)) }}
                        </button>
                        @endforeach
                    </div>

                    {{-- Tabel Permission --}}
                    <div class="perm-main">
                        <table class="table table-bordered perm-table">
                            <thead>
                                <tr>
                                    <th class="text-start ps-3">Nama Form</th>
                                    @foreach(['akses'=>'Akses','tambah'=>'Tambah','edit'=>'Edit','hapus'=>'Hapus','view'=>'View','export'=>'Export','cetak'=>'Cetak','stop'=>'Stop','reopen'=>'Reopen'] as $key => $label)
                                    <th>
                                        <div class="th-inner">
                                            <input type="checkbox" class="cb-all-col" id="checkAllCol_{{ $key }}" data-col="{{ $key }}" title="Check semua {{ $label }}" disabled>
                                            <span class="col-label">{{ $label }}</span>
                                        </div>
                                    </th>
                                    @endforeach
                                    <th>
                                        <div class="th-inner">
                                            <input type="checkbox" class="cb-all-col" id="checkAllEverything" title="Check / uncheck semua" disabled>
                                            <span class="col-label">Semua</span>
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="permTbody">
                                <tr>
                                    <td colspan="11">
                                        <div class="empty-state">
                                            <i class="bi bi-arrow-left-circle text-success"></i>
                                            Pilih menu modul di atas
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>

            {{-- KONTEN PANEL 2: DAFTAR USER --}}
            <div id="contentUser" class="d-none">
                {{-- Search User --}}
                <div class="px-3 pt-3">
                    <div class="position-relative">
                        <input type="text" id="userSearch" class="form-control form-control-sm"
                               placeholder="Cari user" style="border-radius: 8px;"
                               autocomplete="off" oninput="filterUser(this.value)">
                    </div>
                </div>
                <div class="user-list-group" id="userInsideRoleContainer"></div>

                {{-- Pagination User --}}
                <div class="user-pagination" id="userPagination" style="display:none!important">
                    <button class="btn btn-sm btn-outline-secondary" onclick="changeUserPage(-1)" id="userPrevBtn">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <small class="text-muted" id="userPageInfo"></small>
                    <button class="btn btn-sm btn-outline-secondary" onclick="changeUserPage(1)" id="userNextBtn">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
            </div>

        </div>

        {{-- Footer Aksi --}}
        <div class="d-flex justify-content-between align-items-center mt-3 d-none" id="panelFooter">
            <small class="text-muted" id="infoActive"></small>
            <button type="button" class="btn btn-success px-4" id="btnSimpan" disabled>
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH ROLE --}}
<div class="modal fade" id="modalTambahRole" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('role.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold" style="color: #1b5e20;">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Role Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Nama Role</label>
                    <input type="text" name="nama_role" class="form-control"
                           placeholder="Masukkan Nama Role" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i> Simpan Role
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
const COLS      = ['akses','tambah','edit','hapus','view','export','cetak','stop','reopen'];
const GROUPS    = @json($menuGroups->load('forms'));
const ALL_PERMS = @json($allPermissions);
const ALLOWED   = @json($allowedCols);
const ALL_USERS = @json($users);
const ALL_ROLES = @json($roles);

// ── State ──
let activeRole      = null;
let activeGid       = null;
let activeRoleId    = null;
let tempPermissions = {};
let roleSearchQuery = '';

// ── Pagination state ──
const ROLES_PER_PAGE = 5;
const USERS_PER_PAGE = 5;
let roleCurrentPage  = 1;
let userCurrentPage  = 1;
let filteredUsers    = [];
let userSearchQuery  = '';

/* ══════════════════════════════════════
   PAGINATION ROLE
══════════════════════════════════════ */
function renderRoleList() {
    // Filter berdasarkan search query
    const filtered = ALL_ROLES.filter(r =>
        r.nama_role.toLowerCase().includes(roleSearchQuery.toLowerCase())
    );

    const total = Math.ceil(filtered.length / ROLES_PER_PAGE);
    const start = (roleCurrentPage - 1) * ROLES_PER_PAGE;
    const paged = filtered.slice(start, start + ROLES_PER_PAGE);

    let html = '';
    if (paged.length === 0) {
        html = `<div class="text-center text-muted py-3" style="font-size:.85rem;">
                    <i class="bi bi-search me-1"></i>Role tidak ditemukan
                </div>`;
    } else {
        paged.forEach(role => {
            const countUser = ALL_USERS.filter(u => u.role.toLowerCase() === role.nama_role.toLowerCase()).length;
            const isActive  = activeRole === role.nama_role ? 'active' : '';
            html += `
                <div class="role-item ${isActive}" data-role="${role.nama_role}" data-id="${role.id}" data-count="${countUser}">
                    <span><i class="bi bi-people-fill me-2 opacity-70"></i>${ucFirst(role.nama_role)}</span>
                    <span class="role-badge">${countUser} user</span>
                </div>`;
        });
    }

    document.getElementById('roleListContainer').innerHTML = html;
    document.getElementById('rolePageInfo').textContent    = total > 1 ? `${roleCurrentPage} / ${total}` : '';
    document.getElementById('rolePrevBtn').disabled        = roleCurrentPage <= 1;
    document.getElementById('roleNextBtn').disabled        = roleCurrentPage >= total;

    // Tampilkan pagination hanya jika lebih dari 1 halaman
    document.getElementById('rolePagination').style.display = filtered.length > ROLES_PER_PAGE ? 'flex' : 'none';

    // Bind click events
    document.querySelectorAll('.role-item').forEach(item => {
        item.addEventListener('click', function () {
            document.querySelectorAll('.role-item').forEach(r => r.classList.remove('active'));
            this.classList.add('active');
            selectRole(this.dataset.role, this.dataset.id, this.dataset.count);
        });
    });
}

function changeRolePage(dir) {
    const filtered = ALL_ROLES.filter(r =>
        r.nama_role.toLowerCase().includes(roleSearchQuery.toLowerCase())
    );
    const total = Math.ceil(filtered.length / ROLES_PER_PAGE);
    roleCurrentPage = Math.min(Math.max(roleCurrentPage + dir, 1), total);
    renderRoleList();
}

/* ══════════════════════════════════════
   LOGIK SELEKSI ROLE
══════════════════════════════════════ */
function selectRole(roleName, roleId, countUser) {
    activeRole   = roleName;
    activeRoleId = roleId;

    document.getElementById('subTabsRow').classList.remove('d-none');
    document.getElementById('panelFooter').classList.remove('d-none');
    document.getElementById('tabUserBadge').textContent = countUser;

    document.getElementById('permHeader').innerHTML = `
        <div><i class="bi bi-person-check-fill me-1"></i> Mengatur Hak Akses untuk Role: <strong>${roleName.toUpperCase()}</strong></div>
        <button type="button" class="btn btn-sm btn-danger" id="btnHapusRole"><i class="bi bi-trash"></i> Hapus Role</button>`;
    document.getElementById('infoActive').textContent = `Role Aktif: ${roleName.toUpperCase()}`;
    document.getElementById('formPermission').action  = `/master/role/permission/${roleName}`;

    // Setup temp permissions
    tempPermissions = {};
    GROUPS.forEach(group => {
        group.forms.forEach(form => {
            const existing = (ALL_PERMS[roleName] && ALL_PERMS[roleName][form.id]) ? ALL_PERMS[roleName][form.id] : {};
            tempPermissions[form.id] = {};
            const allowed = ALLOWED[form.id] || ['akses'];
            allowed.forEach(col => {
                tempPermissions[form.id][col] = existing[col] ? 1 : 0;
            });
        });
    });

    setControlsDisabled(false);
    document.getElementById('tabPermLink').click();

    if (!activeGid) {
        const firstTab = document.querySelector('.tab-btn');
        if (firstTab) firstTab.click();
    } else {
        renderTable(activeGid);
    }

    userCurrentPage = 1;
    renderUserList(roleName);
}

/* ══════════════════════════════════════
   PAGINATION USER
══════════════════════════════════════ */
function renderUserList(roleName) {
    userSearchQuery = '';
    const searchEl = document.getElementById('userSearch');
    if (searchEl) searchEl.value = '';
    filteredUsers   = ALL_USERS.filter(u => u.role.toLowerCase() === roleName.toLowerCase());
    userCurrentPage = 1;
    renderUserPage();
}

function filterUser(query) {
    userSearchQuery = query.toLowerCase();
    userCurrentPage = 1;
    const base = ALL_USERS.filter(u => u.role.toLowerCase() === activeRole.toLowerCase());
    filteredUsers = userSearchQuery === ''
        ? base
        : base.filter(u =>
            u.nama.toLowerCase().includes(userSearchQuery) ||
            (u.username && u.username.toLowerCase().includes(userSearchQuery))
          );
    renderUserPage();
}

function renderUserPage() {
    const container = document.getElementById('userInsideRoleContainer');
    const pagEl     = document.getElementById('userPagination');
    const total     = Math.ceil(filteredUsers.length / USERS_PER_PAGE);
    const start     = (userCurrentPage - 1) * USERS_PER_PAGE;
    const paged     = filteredUsers.slice(start, start + USERS_PER_PAGE);

    if (filteredUsers.length === 0) {
        container.innerHTML = `
            <div class="text-center p-5 text-muted">
                <i class="bi bi-people fs-2 d-block mb-2"></i>
                Belum ada user terdaftar di role ini.
            </div>`;
        pagEl.style.setProperty('display', 'none', 'important');
        return;
    }

    let html = '';
    paged.forEach(u => {
        html += `
            <div class="user-item-row shadow-sm bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-light p-2 rounded text-success"><i class="bi bi-person-circle fs-5"></i></div>
                    <div>
                        <div class="fw-bold text-dark">${u.nama}</div>
                        <small class="text-muted">Username: ${u.username || '-'}</small>
                    </div>
                </div>

            </div>`;
    });

    container.innerHTML = html;

    document.getElementById('userPageInfo').textContent = `${userCurrentPage} / ${total}`;
    document.getElementById('userPrevBtn').disabled     = userCurrentPage <= 1;
    document.getElementById('userNextBtn').disabled     = userCurrentPage >= total;

    if (total > 1) {
        pagEl.style.setProperty('display', 'flex', 'important');
    } else {
        pagEl.style.setProperty('display', 'none', 'important');
    }
}

function changeUserPage(dir) {
    const total = Math.ceil(filteredUsers.length / USERS_PER_PAGE);
    userCurrentPage = Math.min(Math.max(userCurrentPage + dir, 1), total);
    renderUserPage();
}

/* ══════════════════════════════════════
   HELPER
══════════════════════════════════════ */
function ucFirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function setControlsDisabled(disabled) {
    document.getElementById('btnSimpan').disabled = disabled;
    document.querySelectorAll('.cb-all-col').forEach(cb => cb.disabled = disabled);
}

/* ══════════════════════════════════════
   SUB-TABS (Permission vs User)
══════════════════════════════════════ */
document.getElementById('tabPermLink').addEventListener('click', function () {
    this.classList.add('active');
    document.getElementById('tabUserLink').classList.remove('active');
    document.getElementById('contentPermission').classList.remove('d-none');
    document.getElementById('contentUser').classList.add('d-none');
    document.getElementById('panelFooter').classList.remove('d-none');
});

document.getElementById('tabUserLink').addEventListener('click', function () {
    this.classList.add('active');
    document.getElementById('tabPermLink').classList.remove('active');
    document.getElementById('contentUser').classList.remove('d-none');
    document.getElementById('contentPermission').classList.add('d-none');
    document.getElementById('panelFooter').classList.add('d-none');
});

/* ══════════════════════════════════════
   TABS MODUL ATAS
══════════════════════════════════════ */
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        activeGid = this.dataset.gid;
        renderTable(activeGid);
    });
});

/* ══════════════════════════════════════
   RENDER TABEL PERMISSION
══════════════════════════════════════ */
function renderTable(gid) {
    const group = GROUPS.find(g => g.id == gid);
    if (!group || !activeRole) return;

    let html = '';
    group.forms.forEach(form => {
        const p       = tempPermissions[form.id] || {};
        const allowed = ALLOWED[form.id] || ['akses'];
        const allChk  = allowed.every(col => p[col]);

        html += `<tr><td class="form-name">${form.nama_form}</td>`;
        COLS.forEach(col => {
            if (allowed.includes(col)) {
                html += `<td>
                    <input type="checkbox" class="cb-perm cb-row-${form.id}"
                        name="permissions[${form.id}][${col}]"
                        data-col="${col}" data-fid="${form.id}"
                        value="1" ${p[col] ? 'checked' : ''}>
                </td>`;
            } else {
                html += `<td class="cell-disabled"></td>`;
            }
        });
        html += `<td>
            <input type="checkbox" class="cb-all-row" data-fid="${form.id}"
                data-allowed='${JSON.stringify(allowed)}'
                ${allChk ? 'checked' : ''}
                title="Check semua kolom baris ini">
        </td></tr>`;
    });

    document.getElementById('permTbody').innerHTML = html ||
        '<tr><td colspan="11"><div class="empty-state"><i class="bi bi-inbox"></i>Tidak ada form</div></td></tr>';

    bindRowEvents();
    syncAll();
}

function bindRowEvents() {
    document.querySelectorAll('.cb-perm').forEach(cb => {
        cb.addEventListener('change', function () {
            if (!tempPermissions[this.dataset.fid]) tempPermissions[this.dataset.fid] = {};
            tempPermissions[this.dataset.fid][this.dataset.col] = this.checked ? 1 : 0;
            syncRowAll(this.dataset.fid);
            syncAll();
        });
    });

    document.querySelectorAll('.cb-all-row').forEach(cb => {
        cb.addEventListener('change', function () {
            const allowed = JSON.parse(this.dataset.allowed || '[]');
            document.querySelectorAll(`.cb-row-${this.dataset.fid}`).forEach(r => {
                if (allowed.includes(r.dataset.col)) {
                    r.checked = this.checked;
                    if (!tempPermissions[r.dataset.fid]) tempPermissions[r.dataset.fid] = {};
                    tempPermissions[r.dataset.fid][r.dataset.col] = this.checked ? 1 : 0;
                }
            });
            syncAll();
        });
    });
}

document.querySelectorAll('.cb-all-col[data-col]').forEach(cb => {
    cb.addEventListener('change', function () {
        document.querySelectorAll(`.cb-perm[data-col="${this.dataset.col}"]`).forEach(r => {
            r.checked = this.checked;
            if (!tempPermissions[r.dataset.fid]) tempPermissions[r.dataset.fid] = {};
            tempPermissions[r.dataset.fid][r.dataset.col] = this.checked ? 1 : 0;
        });
        document.querySelectorAll('.cb-all-row').forEach(ra => syncRowAll(ra.dataset.fid));
        syncAll();
    });
});

document.getElementById('checkAllEverything').addEventListener('change', function () {
    const v = this.checked;
    document.querySelectorAll('.cb-perm').forEach(cb => {
        cb.checked = v;
        if (!tempPermissions[cb.dataset.fid]) tempPermissions[cb.dataset.fid] = {};
        tempPermissions[cb.dataset.fid][cb.dataset.col] = v ? 1 : 0;
    });
    document.querySelectorAll('.cb-all-row').forEach(cb => cb.checked = v);
    document.querySelectorAll('.cb-all-col[data-col]').forEach(cb => cb.checked = v);
});

function syncRowAll(fid) {
    const rowCb  = document.querySelectorAll(`.cb-row-${fid}`);
    const rowAll = document.querySelector(`.cb-all-row[data-fid="${fid}"]`);
    if (!rowAll || !rowCb.length) return;
    rowAll.checked = [...rowCb].every(cb => cb.checked);
}

function syncAll() {
    COLS.forEach(col => {
        const cbs = document.querySelectorAll(`.cb-perm[data-col="${col}"]`);
        const hdr = document.getElementById(`checkAllCol_${col}`);
        if (!hdr || !cbs.length) return;
        const n = [...cbs].filter(cb => cb.checked).length;
        hdr.checked = n === cbs.length;
        hdr.indeterminate = n > 0 && n < cbs.length;
    });

    const all = document.querySelectorAll('.cb-perm');
    const hdr = document.getElementById('checkAllEverything');
    if (hdr && all.length) {
        const n = [...all].filter(cb => cb.checked).length;
        hdr.checked = n === all.length;
        hdr.indeterminate = n > 0 && n < all.length;
    }
}

/* ══════════════════════════════════════
   SIMPAN PERMISSION
══════════════════════════════════════ */
document.getElementById('btnSimpan').addEventListener('click', function () {
    const form = document.getElementById('formPermission');
    form.querySelectorAll('input.temp-perm').forEach(el => el.remove());

    Object.entries(tempPermissions).forEach(([formId, cols]) => {
        Object.entries(cols).forEach(([col, val]) => {
            const input = document.createElement('input');
            input.type  = 'hidden';
            input.name  = `permissions[${formId}][${col}]`;
            input.value = val ? '1' : '0';
            input.classList.add('temp-perm');
            form.appendChild(input);
        });
    });

    form.submit();
});

/* ══════════════════════════════════════
   HAPUS ROLE
══════════════════════════════════════ */
document.addEventListener('click', function (e) {
    if (e.target.closest('#btnHapusRole')) {
        if (!activeRoleId) return;
        Swal.fire({
            title: 'Hapus Role?',
            text: `Role "${activeRole}" akan dihapus permanen.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
        }).then(result => {
            if (result.isConfirmed) {
                const form   = document.createElement('form');
                form.method  = 'POST';
                form.action  = `/master/role/${activeRoleId}`;

                const csrf   = document.createElement('input');
                csrf.type    = 'hidden';
                csrf.name    = '_token';
                csrf.value   = document.querySelector('meta[name="csrf-token"]').content;

                const method = document.createElement('input');
                method.type  = 'hidden';
                method.name  = '_method';
                method.value = 'DELETE';

                form.appendChild(csrf);
                form.appendChild(method);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
});

/* ══════════════════════════════════════
   INIT
══════════════════════════════════════ */
// ── Search + Autocomplete ──
const roleSearchInput  = document.getElementById('roleSearch');
const roleSuggestList  = document.getElementById('roleSuggestList');

function renderSuggestions(query) {
    const q = query.toLowerCase().trim();
    const matches = q === ''
        ? ALL_ROLES
        : ALL_ROLES.filter(r => r.nama_role.toLowerCase().includes(q));

    if (matches.length === 0 || (matches.length === ALL_ROLES.length && q === '')) {
        roleSuggestList.style.display = 'none';
        return;
    }

    let html = '';
    matches.forEach(r => {
        html += `<li style="padding:7px 14px; cursor:pointer; border-radius:6px; margin:0 4px;"
                     onmousedown="pilihSuggestion('${r.nama_role}')"
                     onmouseover="this.style.background='#e8f5e9'"
                     onmouseout="this.style.background=''">
                    <i class="bi bi-people-fill me-2 text-success" style="font-size:.75rem;"></i>${r.nama_role.charAt(0).toUpperCase() + r.nama_role.slice(1)}
                 </li>`;
    });

    roleSuggestList.innerHTML = html;
    roleSuggestList.style.display = 'block';
}

function pilihSuggestion(value) {
    roleSearchInput.value  = value;
    roleSearchQuery        = value;
    roleCurrentPage        = 1;
    roleSuggestList.style.display = 'none';
    renderRoleList();
}

roleSearchInput.addEventListener('input', function () {
    roleSearchQuery = this.value;
    roleCurrentPage = 1;
    renderSuggestions(this.value);
    renderRoleList();
});

roleSearchInput.addEventListener('focus', function () {
    if (this.value === '') renderSuggestions('');
});

roleSearchInput.addEventListener('blur', function () {
    // Delay agar onmousedown suggestion sempat jalan dulu
    setTimeout(() => { roleSuggestList.style.display = 'none'; }, 150);
});

// Tutup suggestion saat klik di luar
document.addEventListener('click', function (e) {
    if (!roleSearchInput.contains(e.target) && !roleSuggestList.contains(e.target)) {
        roleSuggestList.style.display = 'none';
    }
});

renderRoleList();
</script>
@endpush
