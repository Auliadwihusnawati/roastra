<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kurir - ROASTRA')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}?v=2">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #0c0a09;
            color: #e7e5e4;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 264px;
            height: 100vh;
            background: #171412;
            border-right: 1px solid rgba(180,120,60,0.08);
            padding: 28px 16px 20px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 36px;
            padding: 0 10px;
            text-decoration: none;
        }

        .sidebar-brand-icon {
            width: 44px;
            height: 44px;
            background: rgba(180, 120, 60, 0.06);
            border: 1px solid rgba(180, 120, 60, 0.25);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15), inset 0 0 8px rgba(180, 120, 60, 0.1);
            transition: all 0.3s ease;
        }

        .sidebar-brand:hover .sidebar-brand-icon {
            background: rgba(180, 120, 60, 0.12);
            border-color: rgba(180, 120, 60, 0.4);
            transform: scale(1.05) rotate(4deg);
        }

        .sidebar-brand-icon svg {
            width: 36px;
            height: 36px;
        }

        .sidebar-brand h2 {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 2.5px;
            color: #d4a76a;
        }

        .sidebar-section-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.2);
            padding: 0 12px;
            margin: 24px 0 8px;
        }

        .sidebar-nav { flex: 1; }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            color: #8c8478;
            text-decoration: none;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 2px;
            position: relative;
        }

        .sidebar-nav a:hover {
            background: rgba(180,120,60,0.08);
            color: #c4a882;
        }

        .sidebar-nav a.active {
            background: rgba(180,120,60,0.1);
            color: #d4a76a;
        }

        .sidebar-nav a.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 20px;
            background: #c4893e;
            border-radius: 0 3px 3px 0;
        }

        .sidebar-nav a .nav-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            opacity: 0.65;
            transition: opacity 0.2s;
        }

        .sidebar-nav a:hover .nav-icon,
        .sidebar-nav a.active .nav-icon {
            opacity: 1;
        }

        .sidebar-nav a .nav-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .sidebar-bottom {
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 16px;
        }

        .sidebar-bottom .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            margin-bottom: 10px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(145deg, #c4893e, #6b4420);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            color: #fff;
            flex-shrink: 0;
        }

        .user-details h4 { font-size: 13px; font-weight: 600; color: #d6d3d1; }
        .user-details p { font-size: 11px; color: #78716c; margin-top: 1px; }

        .btn-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px 14px;
            background: rgba(239,68,68,0.06);
            border: 1px solid rgba(239,68,68,0.12);
            border-radius: 10px;
            color: #f87171;
            font-size: 13px;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-logout svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .btn-logout:hover {
            background: rgba(239,68,68,0.12);
            border-color: rgba(239,68,68,0.25);
        }

        /* ── Main Content ── */
        .main-content {
            margin-left: 264px;
            padding: 36px 40px 48px;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 32px;
        }

        .page-header h1 {
            font-size: 24px;
            font-weight: 700;
            color: #f5f5f4;
            margin-bottom: 4px;
        }

        .page-header p {
            color: #78716c;
            font-size: 14px;
        }

        /* ── Cards ── */
        .card {
            background: #1c1917;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 24px;
            transition: border-color 0.25s;
        }

        .card:hover {
            border-color: rgba(255,255,255,0.1);
        }

        /* ── Stats ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: #1c1917;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 22px 24px;
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            border-color: rgba(180,120,60,0.18);
            transform: translateY(-1px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
        }

        .stat-card .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .stat-card .stat-icon-wrap {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-card .stat-icon-wrap svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .stat-card .stat-icon-wrap.amber { background: rgba(196,137,62,0.12); }
        .stat-card .stat-icon-wrap.amber svg { stroke: #d4a76a; }
        .stat-card .stat-icon-wrap.emerald { background: rgba(52,211,153,0.1); }
        .stat-card .stat-icon-wrap.emerald svg { stroke: #6ee7b7; }
        .stat-card .stat-icon-wrap.blue { background: rgba(96,165,250,0.1); }
        .stat-card .stat-icon-wrap.blue svg { stroke: #93c5fd; }

        .stat-card .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: #f5f5f4;
            line-height: 1;
        }

        .stat-card .stat-label {
            font-size: 12px;
            color: #78716c;
            margin-top: 6px;
            font-weight: 500;
        }

        /* ── Table ── */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            text-align: left;
            padding: 12px 16px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #78716c;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        table td {
            padding: 14px 16px;
            font-size: 13.5px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            vertical-align: middle;
            color: #d6d3d1;
        }

        table tbody tr:hover {
            background: rgba(180,120,60,0.04);
        }

        /* ── Buttons ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            border: none;
            color: #fff;
        }

        .btn svg {
            width: 15px;
            height: 15px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .btn-primary {
            background: linear-gradient(145deg, #c4893e, #8b5c28);
            box-shadow: 0 1px 3px rgba(0,0,0,0.3);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(180,120,60,0.3);
        }

        .btn-secondary {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            color: #a8a29e;
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.1);
            color: #d6d3d1;
        }

        .btn-success {
            background: rgba(52,211,153,0.08);
            border: 1px solid rgba(52,211,153,0.15);
            color: #6ee7b7;
        }

        .btn-success:hover {
            background: rgba(52,211,153,0.15);
        }

        .btn-warning {
            background: rgba(251,191,36,0.08);
            border: 1px solid rgba(251,191,36,0.15);
            color: #fbbf24;
        }

        .btn-warning:hover {
            background: rgba(251,191,36,0.15);
        }

        .btn-sm {
            padding: 6px 14px;
            font-size: 12px;
            border-radius: 8px;
        }

        /* ── Badges ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.2px;
        }

        .badge-pending { background: rgba(251,191,36,0.1); color: #fbbf24; }
        .badge-dibayar { background: rgba(96,165,250,0.1); color: #93c5fd; }
        .badge-diproses { background: rgba(167,139,250,0.1); color: #c4b5fd; }
        .badge-selesai { background: rgba(52,211,153,0.1); color: #6ee7b7; }
        .badge-dibatalkan { background: rgba(239,68,68,0.1); color: #f87171; }

        /* ── Forms ── */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 500;
            color: #a8a29e;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 11px 14px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            color: #e7e5e4;
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s ease;
            outline: none;
        }

        .form-group select {
            width: 100%;
            padding: 11px 36px 11px 14px;
            background-color: rgba(255,255,255,0.04);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='rgba(255,255,255,0.4)' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            color: #e7e5e4;
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s ease;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            cursor: pointer;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: rgba(255,255,255,0.18);
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: rgba(196,137,62,0.4);
            background: rgba(255,255,255,0.06);
            box-shadow: 0 0 0 3px rgba(196,137,62,0.08);
        }

        .form-group select:hover {
            background-color: rgba(255,255,255,0.06);
            border-color: rgba(196,137,62,0.25);
        }

        .form-group select option {
            background: #1c1917;
            color: #e7e5e4;
            padding: 10px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* ── Alerts ── */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: alertSlide 0.3s ease;
        }

        .alert svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .alert-success {
            background: rgba(52,211,153,0.06);
            border: 1px solid rgba(52,211,153,0.15);
            color: #6ee7b7;
        }

        .alert-error {
            background: rgba(239,68,68,0.06);
            border: 1px solid rgba(239,68,68,0.15);
            color: #f87171;
        }

        /* ── Search bar ── */
        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-bar input {
            flex: 1;
            padding: 10px 16px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            color: #e7e5e4;
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: all 0.2s ease;
        }

        .search-bar input:focus {
            border-color: rgba(196,137,62,0.35);
            background: rgba(255,255,255,0.06);
        }

        .search-bar select {
            padding: 10px 36px 10px 14px;
            background-color: rgba(255,255,255,0.04);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='rgba(255,255,255,0.4)' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 14px;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            color: #e7e5e4;
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            outline: none;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            transition: all 0.2s ease;
        }

        .search-bar select option {
            background: #1c1917;
            color: #e7e5e4;
            padding: 10px;
        }

        /* ── Pagination ── */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 4px;
            margin-top: 24px;
        }

        .pagination a, .pagination span {
            padding: 7px 13px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .pagination a {
            background: rgba(255,255,255,0.04);
            color: #78716c;
            border: 1px solid rgba(255,255,255,0.06);
        }

        .pagination a:hover {
            background: rgba(180,120,60,0.1);
            color: #d4a76a;
        }

        .pagination span.current {
            background: linear-gradient(145deg, #c4893e, #8b5c28);
            color: #fff;
        }

        /* ── Mobile Top Bar ── */
        .mobile-admin-header {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 64px;
            background: #171412;
            border-bottom: 1px solid rgba(180,120,60,0.08);
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1001;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .admin-hamburger {
            background: none;
            border: none;
            cursor: pointer;
            color: #d4a76a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
        }

        .admin-hamburger svg {
            width: 24px;
            height: 24px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            z-index: 99;
        }

        @media (max-width: 768px) {
            .mobile-admin-header { display: flex; }
            
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: 10px 0 30px rgba(0,0,0,0.5);
                z-index: 100;
                width: 260px;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar.open + .sidebar-backdrop {
                display: block;
            }

            .main-content {
                margin-left: 0;
                padding: 90px 16px 40px;
            }

            .form-row { grid-template-columns: 1fr; }
            .search-bar { flex-direction: column; }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Mobile Header -->
    <header class="mobile-admin-header">
        <a href="{{ route('courier.dashboard') }}" class="sidebar-brand" style="margin-bottom: 0; padding: 0; display: flex; align-items: center; gap: 8px;">
            <div class="sidebar-brand-icon" style="width: 36px; height: 36px;">
                <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M38 28C40 18 47 16 50 10C53 16 60 18 62 28" stroke="url(#goldGrad)" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="50" cy="55" r="32" stroke="url(#goldGrad)" stroke-width="1.5" opacity="0.8" />
                    <path d="M32 46C32 38 38 36 50 36C62 36 68 38 68 46C68 58 60 70 50 70C40 70 32 58 32 46Z" stroke="url(#goldGrad)" stroke-width="3" stroke-linejoin="round"/>
                    <defs>
                        <linearGradient id="goldGrad" x1="20" y1="10" x2="80" y2="70" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#e8c496"/>
                            <stop offset="0.5" stop-color="#b47a3c"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <h2 style="font-size: 15px; letter-spacing: 1.5px; margin-bottom: 0;">ROASTRA</h2>
        </a>
        <button type="button" class="admin-hamburger" id="admin-hamburger">
            <svg viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
    </header>

    <div class="sidebar-backdrop" id="sidebar-backdrop"></div>

    <aside class="sidebar">
        <a href="{{ route('courier.dashboard') }}" class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M38 28C40 18 47 16 50 10C53 16 60 18 62 28" stroke="url(#goldGradA)" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="50" cy="55" r="32" stroke="url(#goldGradA)" stroke-width="1.5" opacity="0.8" />
                    <path d="M32 46C32 38 38 36 50 36C62 36 68 38 68 46C68 58 60 70 50 70C40 70 32 58 32 46Z" stroke="url(#goldGradA)" stroke-width="3" stroke-linejoin="round"/>
                    <defs>
                        <linearGradient id="goldGradA" x1="20" y1="10" x2="80" y2="70" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#e8c496"/>
                            <stop offset="0.5" stop-color="#b47a3c"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <h2>ROASTRA</h2>
        </a>

        <div class="sidebar-section-label">Menu Kurir</div>

        <nav class="sidebar-nav">
            <a href="{{ route('courier.dashboard') }}" class="active">
                <span class="nav-icon">
                    <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                </span>
                Dashboard Pengiriman
            </a>

        </nav>

        <div class="sidebar-bottom">
            <a href="{{ route('profile.show') }}" class="user-info" style="text-decoration: none; border-radius: 10px; transition: background 0.2s ease; cursor: pointer;" onmouseover="this.style.background='rgba(180,120,60,0.08)'" onmouseout="this.style.background='transparent'">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-details">
                    <h4>{{ auth()->user()->name }}</h4>
                    <p>Kurir Café</p>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success">
                <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hamburger = document.getElementById('admin-hamburger');
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            
            if (hamburger && sidebar && backdrop) {
                hamburger.addEventListener('click', function() {
                    sidebar.classList.toggle('open');
                });
                
                backdrop.addEventListener('click', function() {
                    sidebar.classList.remove('open');
                });
            }
        });
    </script>
    <!-- SweetAlert2 for modern confirmation popups -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Find all forms with confirm in their onsubmit attribute and convert them to SweetAlert2
            document.querySelectorAll('form[onsubmit*="confirm("]').forEach(form => {
                const onsubmitAttr = form.getAttribute('onsubmit');
                const match = onsubmitAttr.match(/confirm\(['"](.*?)['"]\)/);
                const message = match ? match[1] : 'Apakah Anda yakin?';
                
                // Remove inline onsubmit to prevent native browser dialog
                form.removeAttribute('onsubmit');
                
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: 'Konfirmasi Tindakan',
                        text: message,
                        icon: 'warning',
                        iconColor: '#d4a76a',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Lanjutkan',
                        cancelButtonText: 'Batal',
                        background: '#171412',
                        color: '#e7e5e4',
                        customClass: {
                            popup: 'roastra-swal-popup',
                            title: 'roastra-swal-title',
                            htmlContainer: 'roastra-swal-text',
                            confirmButton: 'roastra-swal-confirm-btn',
                            cancelButton: 'roastra-swal-cancel-btn',
                            actions: 'roastra-swal-actions'
                        },
                        buttonsStyling: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
    <style>
        /* SweetAlert2 Roastra Premium Dark/Gold Theme Customization */
        .roastra-swal-popup {
            border: 1px solid rgba(180, 120, 60, 0.2) !important;
            border-radius: 16px !important;
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.8) !important;
            padding: 24px !important;
            font-family: 'Inter', sans-serif !important;
        }
        .roastra-swal-title {
            color: #d4a76a !important;
            font-size: 20px !important;
            font-weight: 700 !important;
            margin-bottom: 8px !important;
        }
        .roastra-swal-text {
            color: #a8a29e !important;
            font-size: 14.5px !important;
            line-height: 1.6 !important;
        }
        .roastra-swal-actions {
            gap: 12px !important;
            margin-top: 20px !important;
        }
        .roastra-swal-confirm-btn {
            background: linear-gradient(135deg, #b47a3c, #8b5e2f) !important;
            color: #fff !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            padding: 10px 24px !important;
            border-radius: 8px !important;
            border: none !important;
            box-shadow: 0 4px 12px rgba(180, 120, 60, 0.2) !important;
            cursor: pointer !important;
            transition: all 0.2s ease !important;
        }
        .roastra-swal-confirm-btn:hover {
            opacity: 0.9 !important;
            transform: translateY(-1px) !important;
        }
        .roastra-swal-cancel-btn {
            background: #292524 !important;
            color: #a8a29e !important;
            font-size: 14px !important;
            font-weight: 500 !important;
            padding: 10px 24px !important;
            border-radius: 8px !important;
            border: 1px solid rgba(255, 255, 255, 0.05) !important;
            cursor: pointer !important;
            transition: all 0.2s ease !important;
        }
        .roastra-swal-cancel-btn:hover {
            background: #3e3a38 !important;
            color: #fff !important;
        }
    </style>
    @yield('scripts')
</body>
</html>
