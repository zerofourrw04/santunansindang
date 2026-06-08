<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Santunan Anak Yatim</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Vite (Breeze assets) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary:   #1e6f5c;
            --primary-d: #155447;
            --primary-l: #e8f5f1;
            --accent:    #f59e0b;
            --accent-l:  #fef3c7;
            --danger:    #dc2626;
            --sidebar-w: 260px;
            --sidebar-collapsed-w: 0px;
            --header-h:  64px;
            --radius:    10px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,.08);
            --shadow:    0 4px 16px rgba(0,0,0,.10);
            --transition: .25s ease;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f4f2;
            color: #1a2e26;
            min-height: 100vh;
        }

        /* ── Sidebar ─────────────────────────────────── */
        #sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: #fff;
            border-right: 1px solid #e2ece8;
            display: flex; flex-direction: column;
            z-index: 200;
            transition: transform var(--transition), width var(--transition);
            overflow: hidden;
        }

        /* Collapsed state (desktop) */
        body.sidebar-collapsed #sidebar {
            transform: translateX(-100%);
        }
        body.sidebar-collapsed #header {
            left: 0;
        }
        body.sidebar-collapsed #main {
            margin-left: 0;
        }

        .sidebar-logo {
            height: var(--header-h);
            padding: 0 20px;
            display: flex; align-items: center; gap: 12px;
            border-bottom: 1px solid #e2ece8;
            flex-shrink: 0;
        }
        .sidebar-logo .icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: var(--primary);
            display: grid; place-items: center;
            font-size: 18px; color: #fff; flex-shrink: 0;
        }
        .sidebar-logo .brand { line-height: 1.2; }
        .sidebar-logo .brand strong { font-size: 13px; font-weight: 700; color: var(--primary); display: block; }
        .sidebar-logo .brand span  { font-size: 11px; color: #6b8f7e; }

        .sidebar-nav {
            flex: 1; overflow-y: auto; padding: 16px 12px;
            display: flex; flex-direction: column; gap: 2px;
        }
        .nav-section-label {
            font-size: 10px; font-weight: 700; letter-spacing: .08em;
            color: #9db8ac; text-transform: uppercase;
            padding: 12px 8px 4px;
            white-space: nowrap;
        }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px;
            font-size: 13.5px; font-weight: 500; color: #3d6657;
            text-decoration: none; transition: background .15s, color .15s;
            white-space: nowrap;
        }
        .nav-item i { width: 18px; text-align: center; font-size: 15px; color: #7aaa94; transition: color .15s; flex-shrink: 0; }
        .nav-item:hover { background: var(--primary-l); color: var(--primary); }
        .nav-item:hover i { color: var(--primary); }
        .nav-item.active { background: var(--primary); color: #fff; font-weight: 600; }
        .nav-item.active i { color: #a8f0d8; }

        .nav-badge {
            margin-left: auto; padding: 1px 7px;
            background: var(--accent-l); color: #92400e;
            font-size: 11px; font-weight: 600; border-radius: 20px;
        }
        .nav-item.active .nav-badge { background: rgba(255,255,255,.25); color: #fff; }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid #e2ece8;
            flex-shrink: 0;
        }
        .sidebar-user {
            display: flex; align-items: center; gap: 10px;
            padding: 8px 10px; border-radius: 8px;
        }
        .sidebar-user .avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--primary-l);
            display: grid; place-items: center;
            font-size: 14px; color: var(--primary); font-weight: 700; flex-shrink: 0;
        }
        .sidebar-user .info { flex: 1; min-width: 0; }
        .sidebar-user .info strong { font-size: 13px; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .sidebar-user .info span { font-size: 11px; color: #6b8f7e; }
        .sidebar-user .logout { color: #9db8ac; font-size: 15px; transition: color .15s; }
        .sidebar-user .logout:hover { color: var(--danger); }

        /* ── Header ──────────────────────────────────── */
        #header {
            position: fixed; top: 0; left: var(--sidebar-w); right: 0;
            height: var(--header-h);
            background: #fff;
            border-bottom: 1px solid #e2ece8;
            display: flex; align-items: center; gap: 16px;
            padding: 0 28px;
            z-index: 100;
            transition: left var(--transition);
        }

        /* Hamburger — always visible */
        #menu-toggle {
            background: none; border: none;
            width: 38px; height: 38px; border-radius: 9px;
            display: grid; place-items: center;
            font-size: 18px; color: #3d6657; cursor: pointer;
            transition: background .15s, color .15s;
            flex-shrink: 0;
        }
        #menu-toggle:hover {
            background: var(--primary-l);
            color: var(--primary);
        }

        .header-breadcrumb { flex: 1; }
        .header-breadcrumb .page-title { font-size: 15px; font-weight: 700; color: #1a2e26; }
        .header-breadcrumb .breadcrumb { font-size: 12px; color: #7aaa94; }

        .header-actions { display: flex; align-items: center; gap: 12px; }

        .btn-icon {
            width: 38px; height: 38px; border-radius: 9px;
            background: #f0f4f2; border: 1px solid #dde8e3;
            display: grid; place-items: center;
            font-size: 16px; color: #4d8070; cursor: pointer;
            transition: background .15s;
            text-decoration: none;
        }
        .btn-icon:hover { background: var(--primary-l); color: var(--primary); }

        /* ── Main content ────────────────────────────── */
        #main {
            margin-left: var(--sidebar-w);
            margin-top: var(--header-h);
            padding: 28px;
            min-height: calc(100vh - var(--header-h));
            transition: margin-left var(--transition);
        }

        /* ── Cards ───────────────────────────────────── */
        .card {
            background: #fff;
            border: 1px solid #e2ece8;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }
        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #e8f0ec;
            display: flex; align-items: center; gap: 12px;
        }
        .card-title { font-size: 15px; font-weight: 700; color: #1a2e26; flex: 1; }
        .card-body  { padding: 22px; }

        /* ── Tables ──────────────────────────────────── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        thead th {
            background: #f5faf7;
            padding: 11px 14px;
            text-align: left; font-weight: 600; font-size: 12px;
            color: #4d8070; text-transform: uppercase; letter-spacing: .04em;
            border-bottom: 1px solid #dde8e3;
        }
        tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #f0f5f2;
            color: #2d4a3e;
            vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #fafcfb; }

        /* ── Buttons ─────────────────────────────────── */
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 8px 16px; border-radius: 8px;
            font-size: 13px; font-weight: 600; cursor: pointer;
            text-decoration: none; border: none; transition: all .15s;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-d); color: #fff; }
        .btn-danger  { background: #fef2f2; color: var(--danger); border: 1px solid #fca5a5; }
        .btn-danger:hover { background: var(--danger); color: #fff; }
        .btn-outline { background: #fff; color: #3d6657; border: 1px solid #dde8e3; }
        .btn-outline:hover { background: var(--primary-l); }
        .btn-sm { padding: 5px 11px; font-size: 12px; gap: 5px; }
        .btn-accent { background: var(--accent); color: #fff; }
        .btn-accent:hover { background: #d97706; }

        /* ── Badges ──────────────────────────────────── */
        .badge {
            display: inline-block; padding: 3px 9px;
            border-radius: 20px; font-size: 11px; font-weight: 600;
        }
        .badge-green  { background: #d1fae5; color: #065f46; }
        .badge-red    { background: #fee2e2; color: #991b1b; }
        .badge-yellow { background: #fef9c3; color: #854d0e; }
        .badge-blue   { background: #dbeafe; color: #1e40af; }
        .badge-gray   { background: #f3f4f6; color: #4b5563; }

        /* ── Forms ───────────────────────────────────── */
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #2d4a3e; margin-bottom: 6px; }
        .form-control {
            width: 100%; padding: 9px 13px;
            border: 1.5px solid #dde8e3; border-radius: 8px;
            font-size: 13.5px; font-family: inherit; color: #1a2e26;
            background: #fff; transition: border-color .15s;
            outline: none;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(30,111,92,.12); }
        .form-control.is-invalid { border-color: var(--danger); }
        .invalid-feedback { font-size: 12px; color: var(--danger); margin-top: 4px; }
        select.form-control { cursor: pointer; }
        textarea.form-control { resize: vertical; min-height: 90px; }

        /* ── Alert ───────────────────────────────────── */
        .alert {
            padding: 12px 16px; border-radius: 9px;
            font-size: 13.5px; margin-bottom: 20px;
            display: flex; align-items: flex-start; gap: 10px;
        }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
        .alert-danger  { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .alert-info    { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }

        /* ── Stat cards ──────────────────────────────── */
        .stat-card {
            background: #fff;
            border: 1px solid #e2ece8;
            border-radius: var(--radius);
            padding: 20px 22px;
            display: flex; align-items: center; gap: 16px;
        }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 13px;
            display: grid; place-items: center;
            font-size: 22px; flex-shrink: 0;
        }
        .stat-info { min-width: 0; overflow: hidden; }
        .stat-info .label { font-size: 12px; color: #6b8f7e; font-weight: 500; }
        .stat-info .value {
            font-size: 20px; font-weight: 700; color: #1a2e26; line-height: 1.2;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .stat-info .sub   { font-size: 12px; color: #7aaa94; margin-top: 2px; }

        /* ── Overlay for mobile/collapsed sidebar ────── */
        #overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.4); z-index: 150;
        }
        #overlay.show { display: block; }

        /* ── Responsive ──────────────────────────────── */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0) !important; }
            #header { left: 0; }
            #main { margin-left: 0; padding: 20px 16px; }
        }

        /* ── Pagination ──────────────────────────────── */
        .pagination { display: flex; gap: 4px; align-items: center; justify-content: flex-end; }
        .pagination a, .pagination span {
            padding: 6px 12px; border-radius: 7px;
            font-size: 13px; text-decoration: none;
            border: 1px solid #dde8e3; color: #3d6657;
        }
        .pagination .active span { background: var(--primary); color: #fff; border-color: var(--primary); }
        .pagination a:hover { background: var(--primary-l); }
        .pagination .disabled span { color: #9db8ac; cursor: not-allowed; }

        /* ── Modal ───────────────────────────────────── */
        .modal-backdrop {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.45); z-index: 500;
            align-items: center; justify-content: center;
        }
        .modal-backdrop.open { display: flex; }
        .modal {
            background: #fff; border-radius: 14px;
            width: min(500px, 94vw); max-height: 90vh;
            overflow-y: auto; box-shadow: var(--shadow);
        }
        .modal-header {
            padding: 18px 22px; border-bottom: 1px solid #e2ece8;
            display: flex; align-items: center; justify-content: space-between;
        }
        .modal-title { font-size: 15px; font-weight: 700; }
        .modal-body { padding: 22px; }
        .modal-footer { padding: 14px 22px; border-top: 1px solid #e2ece8; display: flex; justify-content: flex-end; gap: 10px; }
    </style>
    @stack('styles')
</head>
<body>

{{-- Overlay (mobile & collapsed) --}}
<div id="overlay" onclick="closeSidebar()"></div>

{{-- Sidebar --}}
<aside id="sidebar">
    <div class="sidebar-logo">
        <div class="icon">🕌</div>
        <div class="brand">
            <strong>Santunan Yatim</strong>
            <span>Panel Admin</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <span class="nav-section-label">Utama</span>
        <a href="{{ route('dashboard') }}" class="nav-item @active('dashboard')">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>

        <span class="nav-section-label">Data Pokok</span>
        <a href="{{ route('anak-yatim.index') }}" class="nav-item @active('anak-yatim.*')">
            <i class="fa-solid fa-child-reaching"></i> Anak Yatim Piatu
            <span class="nav-badge">{{ \App\Models\AnakYatim::count() }}</span>
        </a>
        <a href="{{ route('panitia.index') }}" class="nav-item @active('panitia.*')">
            <i class="fa-solid fa-users"></i> Panitia
        </a>

        <span class="nav-section-label">Kehadiran</span>
        <a href="{{ route('scan-log.index') }}" class="nav-item @active('scan-log.*')">
            <i class="fa-solid fa-qrcode"></i> Log Scan QR
            <span class="nav-badge">{{ \App\Models\ScanLog::whereDate('scanned_at', today())->count() }}</span>
        </a>
        <a href="{{ route('qrcode.index') }}" class="nav-item @active('qrcode.*')">
            <i class="fa-solid fa-print"></i> Cetak QR Code
        </a>

        <span class="nav-section-label">Keuangan</span>
        <a href="{{ route('donatur.index') }}" class="nav-item @active('donatur.*')">
            <i class="fa-solid fa-hand-holding-heart"></i> Donatur
        </a>
        <a href="{{ route('pemasukan.index') }}" class="nav-item @active('pemasukan.*')">
            <i class="fa-solid fa-arrow-trend-up"></i> Pemasukan
        </a>
        <a href="{{ route('pengeluaran.index') }}" class="nav-item @active('pengeluaran.*')">
            <i class="fa-solid fa-arrow-trend-down"></i> Pengeluaran
        </a>

        <span class="nav-section-label">Laporan</span>
        <a href="{{ route('laporan.index') }}" class="nav-item @active('laporan.*')">
            <i class="fa-solid fa-file-invoice-dollar"></i> Laporan Keuangan
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
            <div class="info">
                <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                <span>Administrator</span>
            </div>
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="logout" title="Keluar">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>
        </div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">
            @csrf
        </form>
    </div>
</aside>

{{-- Header --}}
<header id="header">
    {{-- Hamburger: selalu tampil di semua ukuran layar --}}
    <button id="menu-toggle" onclick="toggleSidebar()" title="Toggle Sidebar">
        <i class="fa-solid fa-bars"></i>
    </button>

    <div class="header-breadcrumb">
        <div class="page-title">@yield('page-title', 'Dashboard')</div>
        <div class="breadcrumb">@yield('breadcrumb', 'Beranda')</div>
    </div>

    <div class="header-actions">
        <a href="{{ route('qrcode.index') }}" class="btn-icon" title="Cetak QR">
            <i class="fa-solid fa-qrcode"></i>
        </a>
        <a href="{{ route('scan-log.index') }}" class="btn-icon" title="Scan Hari Ini">
            <i class="fa-solid fa-bell"></i>
        </a>
    </div>
</header>

{{-- Main Content --}}
<main id="main">
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</main>

<script>
    const isMobile = () => window.innerWidth <= 768;

    function toggleSidebar() {
        if (isMobile()) {
            // Mobile: slide in/out dengan overlay
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('overlay').classList.toggle('show');
        } else {
            // Desktop: collapse/expand sidebar + geser header & main
            document.body.classList.toggle('sidebar-collapsed');

            // Simpan state ke localStorage agar persist saat pindah halaman
            const isCollapsed = document.body.classList.contains('sidebar-collapsed');
            localStorage.setItem('sidebarCollapsed', isCollapsed);
        }
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('overlay').classList.remove('show');
    }

    // Restore state sidebar saat halaman load
    document.addEventListener('DOMContentLoaded', () => {
        const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (isCollapsed && !isMobile()) {
            document.body.classList.add('sidebar-collapsed');
        }
    });

    function confirmDelete(formId) {
        if (confirm('Yakin ingin menghapus data ini?')) {
            document.getElementById(formId).submit();
        }
    }
</script>
@stack('scripts')
</body>
</html>         