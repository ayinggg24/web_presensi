<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Web Presensi')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />



<meta name="csrf-token" content="{{ csrf_token() }}">
    <style>


        * { font-family: 'Poppins', sans-serif; }

        body {
            background: linear-gradient(135deg, #e8f5e9, #f1f8e9);
            min-height: 100vh;
            display: flex;
        }

        /* ================= SIDEBAR ================= */
        #sidebar {
            width: 240px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1b5e20 0%, #2e7d32 60%, #388e3c 100%);
            box-shadow: 4px 0 20px rgba(27,94,32,0.18);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            transition: width 0.25s;
            overflow: hidden;
        }

        #sidebar.collapsed { width: 60px; }

        /* LOGO */
        .sidebar-logo {
            display: flex;
            align-items: center;
            padding: 20px 16px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
            gap: 10px;
            min-height: 72px;
        }

.sidebar-logo img {
    height: 38px;
    width: auto;
    border-radius: 8px;
    background: white;
    padding: 3px;
    flex-shrink: 0;
    object-fit: contain;
    display: block;
}

        .sidebar-logo span {
            color: white;
            font-weight: 700;
            font-size: 15px;
            white-space: nowrap;
            overflow: hidden;
            opacity: 1;
            transition: opacity 0.2s;
        }

        #sidebar.collapsed .sidebar-logo span { opacity: 0; width: 0; }

        /* PROFILE */
        .sidebar-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
            background: rgba(0,0,0,0.15);
        }

        .profile-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #69f0ae;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 15px;
            color: #1b5e20;
            flex-shrink: 0;
        }

        .profile-info {
            overflow: hidden;
            opacity: 1;
            transition: opacity 0.2s;
        }

        .profile-name {
            color: white;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .profile-badge {
            background: #69f0ae;
            color: #1b5e20;
            padding: 1px 8px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 11px;
        }

        #sidebar.collapsed .profile-info { opacity: 0; width: 0; }

        /* NAV */
        .sidebar-nav { padding: 12px 0; flex: 1; }

        .nav-section-label {
            color: rgba(255,255,255,0.5);
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 10px 20px 4px;
            white-space: nowrap;
            overflow: hidden;
            transition: opacity 0.2s;
        }

        #sidebar.collapsed .nav-section-label { opacity: 0; }

        /* LINK */
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: 0.15s;
            white-space: nowrap;
            border-left: 3px solid transparent;
        }

        .sidebar-link i {
            font-size: 18px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-link span {
            overflow: hidden;
            opacity: 1;
            transition: opacity 0.2s;
        }

        #sidebar.collapsed .sidebar-link span { opacity: 0; width: 0; }

        .sidebar-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: #a5d6a7;
        }

        .sidebar-link.active {
            background: rgba(255,255,255,0.15);
            color: white;
            border-left-color: #69f0ae;
        }

        /* SUBMENU */
        .sidebar-submenu {
            overflow: hidden;
            max-height: 0;
            transition: max-height 0.25s ease;
        }

        .sidebar-submenu.open { max-height: 200px; }

        .sidebar-submenu .sidebar-link {
            padding-left: 48px;
            font-size: 13px;
        }

        /* TOGGLE BUTTON */
        .sidebar-toggle-btn {
            position: fixed;
            top: 22px;
            left: 205px;
            z-index: 200;
            background: white;
            border: none;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: left 0.25s;
            color: #2e7d32;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        #sidebar.collapsed + .sidebar-toggle-btn { left: 38px; }

        /* ================= MAIN ================= */
        #mainWrap {
            margin-left: 240px;
            flex: 1;
            transition: margin-left .25s;
            min-height: 100vh;
        }

        #mainWrap.expanded { margin-left: 60px; }

        .main-content { padding: 24px 28px; }

        .header-section {
            background: linear-gradient(135deg, #2e7d32, #43a047);
            border-radius: 16px;
            padding: 20px 24px;
            color: white;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(46,125,50,0.3);
        }


    </style>

    @stack('styles')
</head>

<body>

<!-- SIDEBAR -->
<nav id="sidebar">


    {{-- LOGO --}}
    <div class="sidebar-logo">
        <img src="{{ asset('assets/img/logo.png') }}">
        <span>Presensi App</span>
    </div>

    {{-- PROFILE USER --}}
    <div class="sidebar-profile">
        <div class="profile-avatar">
            {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
        </div>
        <div class="profile-info">
            <div class="profile-name">{{ auth()->user()->nama }}</div>
            <div>
              <span class="profile-badge">
    {{ ucfirst(auth()->user()->role) }}
</span>
            </div>
        </div>
    </div>

    {{-- NAV --}}
<div class="sidebar-nav">

    <div class="nav-section-label">Menu Utama</div>

    {{-- Dashboard --}}
    @if(cekAkses(1, 'akses') || auth()->user()->role === 'superadmin')
    <a href="/" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i><span>Dashboard</span>
    </a>
    @endif

    {{-- Presensi --}}
    @if(cekAkses(2, 'akses') || auth()->user()->role === 'superadmin')
    <a href="/kegiatan" class="sidebar-link {{ request()->routeIs('kegiatan.index') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i><span>Presensi</span>
    </a>
    @endif

    @if(cekAkses(4, 'akses') || auth()->user()->role === 'superadmin')
<div class="nav-section-label">Master Data</div>

<a href="#" class="sidebar-link {{ request()->is('master*') ? 'active' : '' }}"
   onclick="toggleMaster(event)">
    <i class="bi bi-database"></i>
    <span>Master Data
        <i class="ms-auto {{ request()->is('master*') ? 'bi bi-chevron-up' : 'bi bi-chevron-down' }}"
           id="iconMaster" style="font-size:12px;"></i>
    </span>
</a>

<div class="sidebar-submenu {{ request()->is('master*') ? 'open' : '' }}" id="submenuMaster">
    @if(cekAkses(4, 'akses') || auth()->user()->role === 'superadmin')
    <a href="/master/user" class="sidebar-link {{ request()->is('master/user*') ? 'active' : '' }}">
        <i class="bi bi-people"></i><span>User</span>
    </a>
    @endif

    @if(auth()->user()->role === 'superadmin')
    <a href="/master/role/permission" class="sidebar-link {{ request()->is('master/role*') ? 'active' : '' }}">
        <i class="bi bi-shield-lock"></i><span>Role</span>
    </a>
    @endif
</div>
@endif
    </div>

    {{-- LOGOUT --}}
    <div style="padding: 12px 0; border-top: 1px solid rgba(255,255,255,0.12); margin-top: auto;">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-link w-100 text-start border-0 bg-transparent">
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>

</div>
</nav>

<button class="sidebar-toggle-btn" onclick="toggleSidebar()">
    <i class="bi bi-chevron-left" id="toggleIcon"></i>
</button>

<!-- MAIN -->
<div id="mainWrap">
    <div class="main-content">
        @yield('content')
    </div>
</div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainWrap = document.getElementById('mainWrap');
    const icon = document.getElementById('toggleIcon');

    sidebar.classList.toggle('collapsed');
    mainWrap.classList.toggle('expanded');

    icon.className = sidebar.classList.contains('collapsed')
        ? 'bi bi-chevron-right'
        : 'bi bi-chevron-left';
}
function toggleMaster(e) {
    e.preventDefault();

    const sub  = document.getElementById('submenuMaster');
    const icon = document.getElementById('iconMaster');

    sub.classList.toggle('open');

    if (sub.classList.contains('open')) {
        icon.className = 'bi bi-chevron-up ms-auto';
    } else {
        icon.className = 'bi bi-chevron-down ms-auto';
    }
}


</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@stack('scripts')
</body>
</html>
