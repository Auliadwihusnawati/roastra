<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ROASTRA')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}?v=2">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #0a0a0a;
            color: #fff;
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 70px;
            background: rgba(20, 16, 12, 0.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(180, 120, 60, 0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            z-index: 100;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .navbar-brand-icon {
            width: 44px;
            height: 44px;
            background: rgba(180, 120, 60, 0.06);
            border: 1px solid rgba(180, 120, 60, 0.25);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15), inset 0 0 8px rgba(180, 120, 60, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-brand:hover .navbar-brand-icon {
            background: rgba(180, 120, 60, 0.12);
            border-color: rgba(180, 120, 60, 0.4);
            transform: scale(1.05) rotate(4deg);
        }

        .navbar-brand-icon svg {
            width: 36px;
            height: 36px;
        }

        .navbar-brand h2 {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 2px;
            background: linear-gradient(135deg, #e8c496, #b47a3c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-nav {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .navbar-nav a {
            padding: 10px 18px;
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-nav a:hover, .navbar-nav a.active {
            background: rgba(180, 120, 60, 0.12);
            color: #e8c496;
        }

        .cart-badge {
            position: absolute;
            top: 4px;
            right: 4px;
            background: linear-gradient(135deg, #b47a3c, #8b5e2f);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .update-pulse-dot {
            width: 8px;
            height: 8px;
            background: #ef4444;
            border-radius: 50%;
            box-shadow: 0 0 8px rgba(239, 68, 68, 0.8);
            animation: dot-pulse 1.5s infinite;
        }
        @keyframes dot-pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { transform: scale(1.1); box-shadow: 0 0 0 5px rgba(239, 68, 68, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(180, 120, 60, 0.1);
            border: 1px solid rgba(180, 120, 60, 0.15);
            border-radius: 30px;
            padding: 6px 16px 6px 6px;
            text-decoration: none;
        }

        .user-pill-avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #b47a3c, #6b4420);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
        }

        .user-pill span {
            font-size: 13px;
            font-weight: 500;
            color: #e8c496;
        }

        .btn-logout-nav {
            background: rgba(220, 38, 38, 0.1);
            border: 1px solid rgba(220, 38, 38, 0.2);
            border-radius: 10px;
            color: #fca5a5;
            padding: 10px 18px;
            font-size: 13px;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-logout-nav:hover {
            background: rgba(220, 38, 38, 0.2);
        }

        /* Main content */
        .main-content {
            padding-top: 110px;
            padding-left: 40px;
            padding-right: 40px;
            padding-bottom: 60px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            border: none;
            color: #fff;
        }

        .btn-primary {
            background: linear-gradient(135deg, #b47a3c, #8b5e2f);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(180, 120, 60, 0.4);
        }

        .btn-secondary {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.12);
        }

        .btn-danger {
            background: rgba(220, 38, 38, 0.15);
            border: 1px solid rgba(220, 38, 38, 0.3);
            color: #fca5a5;
        }

        .btn-danger:hover {
            background: rgba(220, 38, 38, 0.25);
        }

        .btn-success {
            background: rgba(34, 197, 94, 0.15);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #86efac;
        }

        .btn-lg {
            padding: 14px 28px;
            font-size: 15px;
            border-radius: 14px;
        }

        .btn-sm {
            padding: 6px 14px;
            font-size: 12px;
            border-radius: 8px;
        }

        /* Card */
        .card {
            background: rgba(20, 16, 12, 0.8);
            border: 1px solid rgba(180, 120, 60, 0.12);
            border-radius: 20px;
            padding: 28px;
            transition: all 0.3s ease;
        }

        .card:hover {
            border-color: rgba(180, 120, 60, 0.2);
        }

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(180, 120, 60, 0.15);
            border-radius: 12px;
            color: #fff;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: rgba(255,255,255,0.2);
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: rgba(180, 120, 60, 0.5);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 3px rgba(180, 120, 60, 0.1);
        }

        .form-group select option {
            background: #1a1008;
            color: #fff;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* Alert */
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #86efac;
        }

        .alert-error {
            background: rgba(220, 38, 38, 0.1);
            border: 1px solid rgba(220, 38, 38, 0.3);
            color: #fca5a5;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-pending { background: rgba(234, 179, 8, 0.15); color: #fde047; }
        .badge-dibayar { background: rgba(59, 130, 246, 0.15); color: #93c5fd; }
        .badge-diproses { background: rgba(168, 85, 247, 0.15); color: #d8b4fe; }
        .badge-selesai { background: rgba(34, 197, 94, 0.15); color: #86efac; }
        .badge-dibatalkan { background: rgba(220, 38, 38, 0.15); color: #fca5a5; }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            text-align: left;
            padding: 14px 16px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.4);
            border-bottom: 1px solid rgba(180, 120, 60, 0.1);
        }

        table td {
            padding: 16px;
            font-size: 14px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
        }

        table tbody tr:hover {
            background: rgba(180, 120, 60, 0.05);
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: rgba(255,255,255,0.3);
        }

        .empty-state .empty-icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 16px;
            background: rgba(255,255,255,0.04);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-state .empty-icon svg {
            width: 28px;
            height: 28px;
            stroke: #57534e;
            fill: none;
            stroke-width: 1.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .empty-state h3 {
            font-size: 18px;
            font-weight: 600;
            color: rgba(255,255,255,0.5);
            margin-bottom: 8px;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 6px;
            margin-top: 24px;
        }

        .pagination a, .pagination span {
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
        }

        .pagination a {
            background: rgba(255,255,255,0.05);
            color: rgba(255,255,255,0.5);
            border: 1px solid rgba(255,255,255,0.08);
        }

        .pagination a:hover {
            background: rgba(180, 120, 60, 0.15);
            color: #e8c496;
        }

        .pagination span.current {
            background: linear-gradient(135deg, #b47a3c, #8b5e2f);
            color: #fff;
        }

        /* Bottom Navigation Bar for Mobile */
        .bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 64px;
            background: rgba(20, 16, 12, 0.95);
            backdrop-filter: blur(20px);
            border-top: 1px solid rgba(180, 120, 60, 0.12);
            justify-content: space-around;
            align-items: center;
            z-index: 1000;
            padding: 4px 10px;
        }

        .bottom-nav-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            color: rgba(255, 255, 255, 0.4);
            text-decoration: none;
            font-size: 10px;
            font-weight: 600;
            flex: 1;
            height: 100%;
            transition: all 0.3s ease;
        }

        .bottom-nav-link svg {
            transition: all 0.3s ease;
        }

        .bottom-nav-link:hover, .bottom-nav-link.active {
            color: #e8c496;
        }

        .bottom-nav-link.active svg {
            transform: translateY(-2px);
            color: #e8c496;
        }

        .bottom-cart-badge {
            position: absolute;
            top: -4px;
            right: -8px;
            background: linear-gradient(135deg, #b47a3c, #8b5e2f);
            color: #fff;
            font-size: 9px;
            font-weight: 700;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .navbar { padding: 0 20px; }
            .navbar-nav { display: none; }
            .navbar-right { gap: 8px; }
            .user-pill { padding: 4px 10px 4px 4px; }
            .user-pill span { display: none; }
            .btn-logout-nav { padding: 8px 12px; font-size: 12px; }
            .main-content { padding: 90px 16px 96px; }
            .form-row { grid-template-columns: 1fr; }
            .bottom-nav { display: flex; }
        }
    </style>
    @yield('styles')
</head>
<body>
    @php
        $cartCount = count(session('cart', []));
        $activeOrdersCount = auth()->check() ? \App\Models\Order::where('user_id', auth()->id())
            ->whereNotIn('status', ['selesai', 'dibatalkan'])
            ->count() : 0;
    @endphp

    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="navbar-brand">
            <div class="navbar-brand-icon">
                <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M38 28C40 18 47 16 50 10C53 16 60 18 62 28" stroke="url(#goldGradP)" stroke-width="3" stroke-linecap="round"/>
                    <path d="M46 28C47.5 21 50 19 50 14C50 19 52.5 21 54 28" stroke="url(#goldGradP)" stroke-width="2" stroke-linecap="round" opacity="0.8"/>
                    <circle cx="50" cy="55" r="36" stroke="url(#goldGradP)" stroke-width="2" stroke-dasharray="6 4" opacity="0.5" />
                    <circle cx="50" cy="55" r="32" stroke="url(#goldGradP)" stroke-width="1.5" opacity="0.8" />
                    <path d="M32 46C32 38 38 36 50 36C62 36 68 38 68 46C68 58 60 70 50 70C40 70 32 58 32 46Z" stroke="url(#goldGradP)" stroke-width="3" stroke-linejoin="round"/>
                    <path d="M50 36C43 47 57 58 50 70" stroke="url(#goldGradP)" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M68 50C74 50 77 53 77 57C77 61 74 64 68 64" stroke="url(#goldGradP)" stroke-width="3" stroke-linecap="round"/>
                    <defs>
                        <linearGradient id="goldGradP" x1="20" y1="10" x2="80" y2="70" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#e8c496"/>
                            <stop offset="0.5" stop-color="#b47a3c"/>
                            <stop offset="1" stop-color="#8b5e2f"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <h2>ROASTRA</h2>
        </a>

        <div class="navbar-nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('menu.index') }}" class="{{ request()->routeIs('menu.*') ? 'active' : '' }}">Menu</a>
            <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'active' : '' }}" style="position:relative; display: inline-flex; align-items: center; gap: 6px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                Keranjang
                @if($cartCount > 0)
                    <span class="cart-badge">{{ $cartCount }}</span>
                @endif
            </a>
            <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}" style="position: relative; display: inline-flex; align-items: center; gap: 6px;">
                Pesanan
                @if($activeOrdersCount > 0)
                    <span class="update-pulse-dot" style="margin-left: 2px;"></span>
                @endif
            </a>
        </div>

        <div class="navbar-right">
            <a href="{{ route('profile.show') }}" class="user-pill">
                <div class="user-pill-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <span>{{ auth()->user()->name }}</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout-nav">Keluar</button>
            </form>
        </div>
    </nav>

    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <ul style="list-style:none;padding:0;margin:0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
    <!-- Bottom Navigation Bar for Mobile -->
    <div class="bottom-nav">
        <a href="{{ route('dashboard') }}" class="bottom-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            <span>Beranda</span>
        </a>
        <a href="{{ route('menu.index') }}" class="bottom-nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/></svg>
            <span>Menu</span>
        </a>
        <a href="{{ route('cart.index') }}" class="bottom-nav-link {{ request()->routeIs('cart.*') ? 'active' : '' }}">
            <div style="position: relative; display: flex; align-items: center; justify-content: center; width: 20px; height: 20px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                @if($cartCount > 0)
                    <span class="bottom-cart-badge">{{ $cartCount }}</span>
                @endif
            </div>
            <span>Keranjang</span>
        </a>
        <a href="{{ route('orders.index') }}" class="bottom-nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" style="position: relative;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <span>Pesanan</span>
            @if($activeOrdersCount > 0)
                <span class="update-pulse-dot" style="position: absolute; top: 6px; right: 28px; width: 8px; height: 8px;"></span>
            @endif
        </a>
    </div>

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
