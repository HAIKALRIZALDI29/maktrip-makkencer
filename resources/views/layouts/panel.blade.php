<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') — Maktrip MakKencer</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico?v=3') }}">
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">


    <style>
        /* Alpine Editorial Lookbook — Panel Overrides */
        * { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #F5F4EF; }

        /* Sidebar */
        #panel-sidebar {
            background: #263322;
            color: #F5F4EF;
            width: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #1a2518;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 50;
            transition: transform 0.25s ease;
        }
        #panel-sidebar.sidebar-hidden { transform: translateX(-100%); }

        /* Sidebar nav links */
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #b8c5b2;
            text-decoration: none;
            border-left: 2px solid transparent;
            transition: color 0.15s, border-color 0.15s, background 0.15s;
        }
        .sidebar-link:hover { color: #F5F4EF; background: rgba(255,255,255,0.05); border-left-color: #6D7F63; }
        .sidebar-link.active { color: #F5F4EF; background: rgba(75,96,67,0.35); border-left-color: #4B6043; }
        .sidebar-link.disabled { color: #5a6b55; cursor: default; pointer-events: none; }
        .sidebar-link .material-symbols-outlined { font-size: 18px; }

        /* Sidebar separator */
        .sidebar-sep { border: none; border-top: 1px solid #344830; margin: 8px 0; }

        /* Main content area */
        #panel-main {
            margin-left: 260px;
            min-height: 100vh;
            background: #F5F4EF;
            transition: margin-left 0.25s ease;
        }

        /* Top bar */
        #panel-topbar {
            background: #FFFFFF;
            border-bottom: 1px solid #D6D5CE;
            height: 56px;
            display: flex;
            align-items: center;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        /* Flash messages */
        .flash-success { background: #4B6043; color: #F5F4EF; border-left: 4px solid #263322; }
        .flash-error   { background: #ba1a1a; color: #fff; border-left: 4px solid #93000a; }

        /* Typography — Playfair for headings */
        .font-editorial { font-family: 'Playfair Display', serif; }

        /* KPI numbers */
        .kpi-number {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 600;
            color: #263322;
            text-shadow: 0 2px 12px rgba(75, 96, 67, 0.25);
            line-height: 1;
        }

        /* Table */
        .panel-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .panel-table th {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #6D7F63;
            background: #EFECE4;
            padding: 10px 14px;
            border-bottom: 1px solid #D6D5CE;
            text-align: left;
        }
        .panel-table td {
            padding: 11px 14px;
            border-bottom: 1px solid #D6D5CE;
            color: #5A6356;
            vertical-align: top;
        }
        .panel-table tr:last-child td { border-bottom: none; }
        .panel-table tr:hover td { background: #FAF9F4; }

        /* Status badge */
        .badge {
            display: inline-block;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 2px 8px;
            border: 1px solid #D6D5CE;
            border-radius: 0;
            white-space: nowrap;
        }
        .badge-confirmed { background: #d5e9c7; color: #263322; border-color: #6D7F63; }
        .badge-completed { background: #4B6043; color: #F5F4EF; border-color: #263322; }
        .badge-cancelled { background: #ffdad6; color: #93000a; border-color: #ba1a1a; }

        .badge-pending  { background: #ffddb5; color: #573e1d; border-color: #B5946B; }
        .badge-approved { background: #d5e9c7; color: #263322; border-color: #6D7F63; }
        .badge-rejected { background: #ffdad6; color: #93000a; border-color: #ba1a1a; }

        .badge-belum_dicek { background: #EFECE4; color: #5A6356; border-color: #D6D5CE; }
        .badge-baik        { background: #d5e9c7; color: #263322; border-color: #6D7F63; }
        .badge-rusak       { background: #ffddb5; color: #573e1d; border-color: #B5946B; }
        .badge-hilang      { background: #ffdad6; color: #93000a; border-color: #ba1a1a; }

        .badge-admin { background: #263322; color: #F5F4EF; border-color: #263322; }
        .badge-staff { background: #4B6043; color: #F5F4EF; border-color: #34482d; }
        .badge-user  { background: #EFECE4; color: #5A6356; border-color: #D6D5CE; }

        /* Filter tabs & toolbar */
        .filter-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 0;
            border: 1px solid #D6D5CE;
            background: #FFFFFF;
        }
        .filter-tab {
            padding: 9px 16px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #5A6356;
            text-decoration: none;
            border-right: 1px solid #D6D5CE;
            background: #FFFFFF;
            transition: background 0.15s, color 0.15s;
        }
        .filter-tab:last-child { border-right: none; }
        .filter-tab:hover { background: #FAF9F4; color: #263322; }
        .filter-tab.active { background: #4B6043; color: #F5F4EF; }

        /* Responsive Layout Grids */
        .grid-2-1 { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start; }
        .grid-2col { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .grid-4col { display: grid; grid-template-columns: repeat(4, 1fr); }

        @media (max-width: 900px) {
            .grid-2-1, .grid-2col { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .grid-4col { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 480px) {
            .grid-4col { grid-template-columns: 1fr; }
        }

        /* Editorial Pagination (Laravel default tailwind markup without Tailwind CDN) */
        nav[aria-label="Pagination Navigation"] {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px;
            color: #5A6356;
        }
        nav[aria-label="Pagination Navigation"] svg {
            width: 16px;
            height: 16px;
            display: block;
        }
        nav[aria-label="Pagination Navigation"] .hidden.sm\:flex-1 {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        nav[aria-label="Pagination Navigation"] .sm\:hidden {
            display: none;
        }
        nav[aria-label="Pagination Navigation"] span.inline-flex.shadow-sm {
            display: inline-flex;
            box-shadow: none !important;
            border-radius: 0 !important;
        }
        nav[aria-label="Pagination Navigation"] a,
        nav[aria-label="Pagination Navigation"] span[aria-current="page"] > span,
        nav[aria-label="Pagination Navigation"] span[aria-disabled="true"] > span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 11px;
            border: 1px solid #D6D5CE;
            margin-left: -1px;
            border-radius: 0 !important;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
            background: #FFFFFF;
            color: #263322;
        }
        nav[aria-label="Pagination Navigation"] a:hover {
            background: #EFECE4;
        }
        nav[aria-label="Pagination Navigation"] span[aria-current="page"] > span {
            background: #4B6043;
            color: #F5F4EF;
            border-color: #4B6043;
        }
        nav[aria-label="Pagination Navigation"] span[aria-disabled="true"] > span {
            color: #a6aba3;
            background: #FAF9F4;
            cursor: not-allowed;
        }
        @media (max-width: 640px) {
            nav[aria-label="Pagination Navigation"] .hidden.sm\:flex-1 { display: none; }
            nav[aria-label="Pagination Navigation"] .sm\:hidden {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
            }
        }

        /* Buttons */
        .btn-primary {
            background: #4B6043;
            color: #F5F4EF;
            border: none;
            padding: 9px 20px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 0;
            transition: background 0.15s;
        }
        .btn-primary:hover { background: #3C4D35; color: #F5F4EF; }

        .btn-secondary {
            background: transparent;
            color: #4B6043;
            border: 1px solid #4B6043;
            padding: 8px 20px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 0;
            transition: background 0.15s, color 0.15s;
        }
        .btn-secondary:hover { background: #F5F4EF; }

        .btn-danger {
            background: transparent;
            color: #ba1a1a;
            border: 1px solid #ba1a1a;
            padding: 8px 16px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 0;
            transition: background 0.15s, color 0.15s;
        }
        .btn-danger:hover { background: #ffdad6; }

        /* Form controls */
        .form-label {
            display: block;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #6D7F63;
            margin-bottom: 6px;
        }
        .form-input, .form-select, .form-textarea {
            width: 100%;
            background: #FFFFFF;
            border: 1px solid #D6D5CE;
            padding: 10px 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            color: #263322;
            border-radius: 0;
            outline: none;
            transition: border-color 0.15s;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus { border-color: #4B6043; }
        .form-textarea { resize: vertical; min-height: 120px; }

        /* Section card */
        .panel-card {
            background: #FFFFFF;
            border: 1px solid #D6D5CE;
            padding: 24px;
        }

        /* Mobile overlay */
        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(38,51,34,0.5);
            z-index: 45;
        }

        @media (max-width: 1023px) {
            #panel-sidebar { transform: translateX(-100%); }
            #panel-sidebar.sidebar-open { transform: translateX(0); }
            #panel-main { margin-left: 0; }
            #sidebar-overlay.overlay-active { display: block; }
        }
    </style>
</head>
<body>

{{-- Sidebar --}}
<aside id="panel-sidebar">
    {{-- Logo --}}
    <div style="padding: 20px 20px 16px; border-bottom: 1px solid #344830;">
        <a href="{{ route('panel.dashboard') }}" style="display:flex; align-items:center; gap:10px; text-decoration:none;">
            <img src="{{ asset('images/maktrip-logo.png') }}" alt="Maktrip Logo" style="height:36px; width:auto; object-fit:contain;">
            <span style="font-family:'Playfair Display',serif; font-size:13px; font-weight:600; color:#F5F4EF; letter-spacing:0.05em; line-height:1.3;">Maktrip<br><span style="font-family:'Plus Jakarta Sans',sans-serif;font-size:10px;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:#8daa85;">Panel Staff</span></span>
        </a>
    </div>

    {{-- User Info --}}
    <div style="padding: 14px 20px; border-bottom: 1px solid #344830;">
        <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:4px;">Pengguna Aktif</div>
        <div style="font-size:14px; font-weight:600; color:#F5F4EF;">{{ Auth::user()->name }}</div>
        <div style="font-size:10px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#8daa85; margin-top:2px;">{{ ucfirst(Auth::user()->role) }}</div>
    </div>

    {{-- Navigation --}}
    <nav style="flex:1; padding: 12px 0; overflow-y:auto;">
        {{-- Tahap 1 Menus --}}
        <div style="padding: 6px 20px 4px; font-size:10px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#4a5e46;">Utama</div>

        <a href="{{ route('panel.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('panel.dashboard*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">dashboard</span>
            Ringkasan Dashboard
        </a>

        <a href="{{ route('panel.items.index') }}"
           class="sidebar-link {{ request()->routeIs('panel.items.*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">inventory_2</span>
            Kelola Alat
        </a>

        <a href="{{ route('panel.articles.index') }}"
           class="sidebar-link {{ request()->routeIs('panel.articles.*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">article</span>
            Kelola Artikel
        </a>

        <hr class="sidebar-sep">

        {{-- Operasional Transaksi & Pembatalan --}}
        <div style="padding: 6px 20px 4px; font-size:10px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#4a5e46;">Operasional</div>

        <a href="{{ route('panel.bookings.index') }}"
           class="sidebar-link {{ request()->routeIs('panel.bookings.*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">content_paste_search</span>
            Transaksi &amp; Kondisi Alat
        </a>

        <a href="{{ route('panel.cancellations.index') }}"
           class="sidebar-link {{ request()->routeIs('panel.cancellations.*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">cancel</span>
            Pengajuan Pembatalan
        </a>

        @if(Auth::user()->isAdmin())
        <hr class="sidebar-sep">
        <div style="padding: 6px 20px 4px; font-size:10px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#4a5e46;">Administrasi</div>

        <a href="{{ route('panel.users.index') }}"
           class="sidebar-link {{ request()->routeIs('panel.users.*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">manage_accounts</span>
            Manajemen Akun
        </a>

        <a href="{{ route('panel.logs.index') }}"
           class="sidebar-link {{ request()->routeIs('panel.logs.*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">history</span>
            Catatan Tindakan Staff
        </a>
        @endif
    </nav>

    {{-- Logout --}}
    <div style="padding: 16px 20px; border-top: 1px solid #344830;">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link" style="width:100%; background:none; border:none; cursor:pointer; text-align:left; padding:10px 0;">
                <span class="material-symbols-outlined">logout</span>
                Keluar
            </button>
        </form>
    </div>
</aside>

{{-- Mobile Overlay --}}
<div id="sidebar-overlay" onclick="closeSidebar()"></div>

{{-- Main Content --}}
<div id="panel-main">

    {{-- Top Bar --}}
    <div id="panel-topbar">
        {{-- Mobile hamburger --}}
        <button id="sidebar-toggle" onclick="toggleSidebar()" style="display:none; background:none; border:none; cursor:pointer; color:#263322; margin-right:12px;" class="lg-hidden">
            <span class="material-symbols-outlined" style="font-size:24px;">menu</span>
        </button>

        <span style="font-family:'Plus Jakarta Sans',sans-serif; font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63;">
            @yield('page-label', 'Panel')
        </span>

        <div style="margin-left:auto; display:flex; align-items:center; gap:12px;">
            <span style="font-size:12px; color:#5A6356;">{{ now()->isoFormat('dddd, D MMMM YYYY') }}</span>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div style="margin:16px 24px 0; font-size:13px; font-weight:500;" class="flash-success">
        <div style="padding:12px 16px; display:flex; align-items:center; gap:8px;">
            <span class="material-symbols-outlined" style="font-size:18px;">check_circle</span>
            {{ session('success') }}
        </div>
    </div>
    @endif
    @if(session('error'))
    <div style="margin:16px 24px 0;" class="flash-error">
        <div style="padding:12px 16px; display:flex; align-items:center; gap:8px;">
            <span class="material-symbols-outlined" style="font-size:18px;">error</span>
            {{ session('error') }}
        </div>
    </div>
    @endif

    {{-- Page Content --}}
    <main style="padding: 24px;">
        @yield('content')
    </main>
</div>

<style>
    @media (max-width: 1023px) {
        #sidebar-toggle { display: flex !important; }
    }
</style>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('panel-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sidebar.classList.toggle('sidebar-open');
        overlay.classList.toggle('overlay-active');
    }
    function closeSidebar() {
        document.getElementById('panel-sidebar').classList.remove('sidebar-open');
        document.getElementById('sidebar-overlay').classList.remove('overlay-active');
    }
</script>

@stack('scripts')
</body>
</html>
