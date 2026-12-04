<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Prediksi Peminjaman Perpustakaan')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- CSS utama aplikasi --}}
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        html, body { min-height: 100%; }
        body {
            margin: 0;
            color: #24324b;
            font-family: Arial, Helvetica, sans-serif;
            background: #eef3fb url('{{ asset('images/background-dashboard.png') }}') center/cover fixed no-repeat;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1000;
            width: 260px;
            height: 100vh;
            padding: 25px 18px 20px;
            overflow-y: auto;
            color: #fff;
            background: linear-gradient(180deg, #092b68 0%, #061b45 100%);
            box-shadow: 8px 0 28px rgba(8, 29, 70, .16);
        }
        .logo {
            padding: 5px 10px 22px;
            color: #fff;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: .5px;
        }
        .logo i { color: #8fc0ff; font-size: 23px; vertical-align: middle; }
        .logo small {
            display: block;
            margin: 7px 0 0 34px;
            color: #b8c9e8;
            font-size: 11px;
            font-weight: 400;
            letter-spacing: 0;
        }
        .profile {
            margin: 5px 0 25px;
            padding: 15px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 15px;
            background: rgba(255,255,255,.08);
        }
        .profile h6 { margin: 0 0 7px; color: #fff; font-size: 13px; font-weight: 700; }
        .profile small { color: #d4e1f6; font-size: 12px; }
        .menu-label {
            margin: 18px 10px 9px;
            color: #8faedc;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }
        .menu a {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 46px;
            margin: 4px 0;
            padding: 8px 11px;
            border: 1px solid transparent;
            border-radius: 12px;
            color: #dce8fb;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s ease, color .2s ease, transform .2s ease;
        }
        .menu a:hover {
            color: #fff;
            background: rgba(255,255,255,.11);
            transform: translateX(3px);
        }
        .menu a.active {
            color: #fff;
            border-color: rgba(154,196,255,.2);
            background: linear-gradient(100deg, #2875e8, #1d5fc7);
            box-shadow: 0 7px 18px rgba(16, 86, 190, .28);
        }
        .menu-icon {
            display: inline-flex;
            flex: 0 0 30px;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 9px;
            color: #bcd7ff;
            background: rgba(255,255,255,.09);
            font-size: 15px;
        }
        .menu a.active .menu-icon { color: #fff; background: rgba(255,255,255,.19); }
        .menu-divider { margin: 20px 8px 13px; border-color: rgba(255,255,255,.16); }
        .admin-caption { margin: 0 8px 12px; color: #b8c9e8; font-size: 11px; }
        .admin-caption strong { color: #fff; }
        .logout-button {
            padding: 10px 12px !important;
            border: 0;
            border-radius: 11px !important;
            font-size: 12px;
            font-weight: 700 !important;
            box-shadow: 0 6px 15px rgba(220,53,69,.2);
        }

        .content {
            width: calc(100% - 260px);
            min-width: 0;
            min-height: 100vh;
            margin-left: 260px;
            padding: 25px 30px 35px;
            overflow-x: hidden;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
            padding: 15px 20px;
            border: 1px solid rgba(255,255,255,.8);
            border-radius: 15px;
            color: #24436f;
            background: rgba(255,255,255,.88);
            box-shadow: 0 5px 20px rgba(30,64,175,.06);
            font-size: 13px;
            font-weight: 700;
        }
        .topbar i { color: #2875e8; }
        .content .table-responsive {
            display: block;
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .content .table { width: 100%; max-width: 100%; margin-bottom: 0; font-size: 13px; }
        .content .table thead th {
            padding: 13px;
            color: #173563;
            white-space: nowrap;
            background: #eaf2ff;
            border-bottom: 2px solid #d5e3f8;
        }
        .content .table tbody td { padding: 12px; color: #475569; vertical-align: middle; border-color: #e5edf8; }
        .content .table tbody tr:hover { background: #f0f6ff; }
        .content .table tbody td:nth-child(2) { min-width: 150px; white-space: normal; overflow-wrap: anywhere; }
        .content .table-box, .content .card {
            min-width: 0;
            border: 1px solid rgba(255,255,255,.8);
            border-radius: 18px;
            background: rgba(255,255,255,.9);
            box-shadow: 0 8px 25px rgba(30,64,175,.08);
            backdrop-filter: blur(8px);
        }
        .content .table-box { padding: 22px; }
        .content .card { padding: 20px; }
        .content h2, .content h3 { color: #173563; font-weight: 700; }
        .content .btn { border-radius: 9px; font-weight: 600; }
        .summary-card small { color: #94a3b8; font-size: 12px; }
        .icon { display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; border-radius: 13px; font-size: 23px; }
        .blue { background: #e5efff; }
        .green { background: #dff9e8; }
        .orange { background: #fff1d8; }
        .purple { background: #eee4ff; }
        .section-heading { margin-bottom: 18px; }
        .section-heading h5 { margin-bottom: 5px; color: #172554; font-size: 17px; font-weight: 700; }
        .section-heading p { margin: 0; color: #94a3b8; font-size: 13px; }
        .chart-container { position: relative; width: 100%; max-width: 100%; height: 350px; }

        @media (max-width: 768px) {
            .sidebar { position: relative; width: 100%; height: auto; max-height: none; padding: 18px; }
            .profile { margin-top: 12px; }
            .menu { margin-top: 12px; }
            .content { width: 100%; min-width: 0; margin-left: 0; padding: 18px; }
            .topbar { align-items: flex-start; flex-direction: column; margin-bottom: 20px; }
            .chart-container { height: 280px; }
        }
        @media (max-width: 480px) {
            .content { padding: 12px; }
            .content .card, .content .table-box { padding: 15px; }
            .dashboard-heading h2 { font-size: 21px; }
            .chart-container { height: 240px; }
        }
    </style>
</head>
<body>
    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <div class="logo">
            <i class="bi bi-book-half me-1"></i> PERPUSTAKAAN
            <small>Sistem Prediksi Peminjaman</small>
        </div>

        <div class="profile">
            <h6><i class="bi bi-person-circle me-1"></i> Admin</h6>
            <small>{{ Auth::user()->name }}</small><br>
            <span style="color:#55f0a2; font-size:12px;">● Online</span>
        </div>

        <nav class="menu">
            <div class="menu-label">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-grid-1x2-fill"></i></span><span>Dashboard</span>
            </a>
            <a href="{{ route('buku.index') }}" class="{{ request()->routeIs('buku.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-journal-bookmark-fill"></i></span><span>Data Buku</span>
            </a>
            <a href="{{ route('anggota.index') }}" class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-people-fill"></i></span><span>Data Anggota</span>
            </a>
            <a href="{{ route('peminjaman.index') }}" class="{{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-journal-arrow-up"></i></span><span>Peminjaman</span>
            </a>
            <a href="{{ route('prediksi') }}" class="{{ request()->routeIs('prediksi') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-graph-up-arrow"></i></span><span>Prediksi</span>
            </a>
            <a href="{{ route('prediksi.buku') }}" class="{{ request()->routeIs('prediksi.buku') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-book-half"></i></span><span>Prediksi Buku</span>
            </a>
            <a href="{{ route('import') }}" class="{{ request()->routeIs('import') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-file-earmark-spreadsheet-fill"></i></span><span>Import Excel</span>
            </a>

            <div class="menu-label">Lainnya</div>
            <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-file-earmark-bar-graph-fill"></i></span><span>Laporan</span>
            </a>
            <a href="{{ route('pengaturan.index') }}" class="{{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-gear-fill"></i></span><span>Pengaturan</span>
            </a>

            <hr class="menu-divider">
            <div class="admin-caption">Login sebagai: <strong>{{ Auth::user()->name }}</strong></div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger w-100 logout-button">
                    <i class="bi bi-box-arrow-left me-2"></i>Keluar dari Sistem
                </button>
            </form>
        </nav>
    </aside>

    {{-- KONTEN UTAMA --}}
    <main class="content">
        <div class="topbar">
            <span><i class="bi bi-book-half me-2"></i>Sistem Prediksi Peminjaman Perpustakaan</span>
            <span><i class="bi bi-shield-check me-1"></i>Administrator</span>
        </div>

        @yield('content')
        @stack('scripts')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
