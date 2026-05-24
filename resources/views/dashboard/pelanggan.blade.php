@extends('layouts.pelanggan')

@section('title', 'Dashboard - ROASTRA')

@section('styles')
<style>
    .welcome-banner {
        background: linear-gradient(135deg, rgba(180, 120, 60, 0.15) 0%, rgba(20, 16, 12, 0.8) 50%, rgba(10, 10, 10, 0.95) 100%);
        border: 1px solid rgba(180, 120, 60, 0.18);
        border-radius: 28px;
        padding: 56px 48px;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.5), inset 0 0 30px rgba(180, 120, 60, 0.05);
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(180, 120, 60, 0.04) 0%, transparent 60%);
        pointer-events: none;
    }

    .welcome-icon-bg {
        position: absolute;
        right: 48px;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0.08;
        pointer-events: none;
        transition: all 0.5s ease;
    }

    .welcome-banner:hover .welcome-icon-bg {
        transform: translateY(-50%) scale(1.1) rotate(5deg);
        opacity: 0.12;
    }

    .welcome-title {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.5px;
        margin-bottom: 12px;
        color: #fff;
    }

    .welcome-title span {
        background: linear-gradient(135deg, #e8c496, #b47a3c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .welcome-desc {
        color: rgba(255,255,255,0.5);
        font-size: 16px;
        line-height: 1.6;
        max-width: 540px;
        margin-bottom: 32px;
    }

    /* Stats Row */
    .dashboard-stats {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }

    .stat-badge {
        background: rgba(180, 120, 60, 0.08);
        border: 1px solid rgba(180, 120, 60, 0.15);
        border-radius: 16px;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: #fff;
        transition: all 0.3s ease;
    }

    .stat-badge:hover {
        background: rgba(180, 120, 60, 0.14);
        border-color: rgba(180, 120, 60, 0.3);
        transform: translateY(-2px);
    }

    .stat-badge-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-badge-icon.gold { background: rgba(196,137,62,0.15); color: #d4a76a; }
    .stat-badge-icon.blue { background: rgba(96,165,250,0.15); color: #93c5fd; }
    .stat-badge-icon.green { background: rgba(52,211,153,0.15); color: #6ee7b7; }

    .stat-badge-info {
        display: flex;
        flex-direction: column;
    }

    .stat-badge-val {
        font-size: 16px;
        font-weight: 700;
        color: #fff;
    }

    .stat-badge-label {
        font-size: 11px;
        color: rgba(255,255,255,0.4);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Grid Section */
    .section-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 24px;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title::before {
        content: '';
        display: inline-block;
        width: 4px;
        height: 18px;
        background: #b47a3c;
        border-radius: 2px;
    }

    .nav-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 24px;
    }

    .nav-card {
        background: rgba(20, 16, 12, 0.6);
        border: 1px solid rgba(180, 120, 60, 0.1);
        border-radius: 24px;
        padding: 32px;
        text-decoration: none;
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .nav-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, rgba(180, 120, 60, 0.3), transparent);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .nav-card:hover {
        border-color: rgba(180, 120, 60, 0.25);
        transform: translateY(-6px);
        box-shadow: 0 16px 36px rgba(0,0,0,0.4), 0 0 20px rgba(180, 120, 60, 0.05);
        background: rgba(20, 16, 12, 0.85);
    }

    .nav-card:hover::before {
        opacity: 1;
    }

    .nav-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 24px;
    }

    .nav-card-icon {
        width: 52px;
        height: 52px;
        background: rgba(180, 120, 60, 0.08);
        border: 1px solid rgba(180, 120, 60, 0.15);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .nav-card:hover .nav-card-icon {
        background: rgba(180, 120, 60, 0.15);
        border-color: rgba(180, 120, 60, 0.3);
        transform: scale(1.05);
    }

    .nav-card-icon.menu-icon svg { stroke: #d4a76a; }
    .nav-card-icon.cart-icon svg { stroke: #93c5fd; }
    .nav-card-icon.orders-icon svg { stroke: #6ee7b7; }
    .nav-card-icon.profile-icon svg { stroke: #c4b5fd; }

    .nav-card-arrow {
        color: rgba(255,255,255,0.25);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }

    .nav-card:hover .nav-card-arrow {
        color: #e8c496;
        transform: translateX(4px);
    }

    .nav-card-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 8px;
        transition: color 0.3s ease;
    }

    .nav-card:hover .nav-card-title {
        color: #e8c496;
    }

    .nav-card-desc {
        font-size: 13px;
        color: rgba(255,255,255,0.4);
        line-height: 1.6;
    }

    @media (max-width: 768px) {
        .welcome-banner {
            padding: 40px 24px;
        }
        .welcome-title { font-size: 28px; }
        .welcome-icon-bg { display: none; }
    }
</style>
@endsection

@section('content')
@php
    $activeOrdersCount = auth()->user()->orders()->whereIn('status', ['pending', 'dibayar', 'diproses'])->count();
    $completedOrdersCount = auth()->user()->orders()->where('status', 'selesai')->count();
    $cartItemsCount = count(session('cart', []));
@endphp

<div class="welcome-banner">
    <div class="welcome-icon-bg">
        <svg width="180" height="180" viewBox="0 0 24 24" fill="none" stroke="#c4893e" stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
    </div>
    
    <h1 class="welcome-title">Selamat datang kembali, <span>{{ $user->name }}!</span></h1>
    <p class="welcome-desc">Kopi berkualitas tinggi dan suasana premium menanti Anda. Jelajahi menu kami atau periksa pesanan Anda saat ini langsung dari dasbor Anda.</p>
    
    <div class="dashboard-stats">
        <a href="{{ route('orders.index') }}" class="stat-badge">
            <div class="stat-badge-icon gold">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <div class="stat-badge-info">
                <span class="stat-badge-val">{{ $activeOrdersCount }} Pesanan</span>
                <span class="stat-badge-label">Sedang Berjalan</span>
            </div>
        </a>

        <a href="{{ route('cart.index') }}" class="stat-badge">
            <div class="stat-badge-icon blue">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </div>
            <div class="stat-badge-info">
                <span class="stat-badge-val">{{ $cartItemsCount }} Item</span>
                <span class="stat-badge-label">Di Keranjang</span>
            </div>
        </a>

        <a href="{{ route('orders.index') }}" class="stat-badge">
            <div class="stat-badge-icon green">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div class="stat-badge-info">
                <span class="stat-badge-val">{{ $completedOrdersCount }} Pesanan</span>
                <span class="stat-badge-label">Telah Selesai</span>
            </div>
        </a>
    </div>
</div>

<h2 class="section-title">Eksplorasi Layanan</h2>

<div class="nav-grid">
    <a href="{{ route('menu.index') }}" class="nav-card">
        <div>
            <div class="nav-card-header">
                <div class="nav-card-icon menu-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
                </div>
                <div class="nav-card-arrow">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </div>
            </div>
            <h3 class="nav-card-title">Menu Kopi</h3>
            <p class="nav-card-desc font-size: 13px;">Temukan kopi premium pilihan, espresso yang mantap, manual brew bercita rasa tinggi, atau minuman non-kopi segar kami.</p>
        </div>
    </a>

    <a href="{{ route('cart.index') }}" class="nav-card">
        <div>
            <div class="nav-card-header">
                <div class="nav-card-icon cart-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </div>
                <div class="nav-card-arrow">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </div>
            </div>
            <h3 class="nav-card-title">Keranjang Belanja</h3>
            <p class="nav-card-desc">Lihat kopi yang sudah Anda kumpulkan di keranjang belanja, sesuaikan jumlah pesanan, dan lakukan checkout pembayaran.</p>
        </div>
    </a>

    <a href="{{ route('orders.index') }}" class="nav-card">
        <div>
            <div class="nav-card-header">
                <div class="nav-card-icon orders-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </div>
                <div class="nav-card-arrow">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </div>
            </div>
            <h3 class="nav-card-title">Riwayat Pesanan</h3>
            <p class="nav-card-desc">Lacak status pesanan aktif Anda, lakukan pembayaran manual, atau lihat kembali riwayat pembelian kopi Anda.</p>
        </div>
    </a>

    <a href="{{ route('profile.show') }}" class="nav-card">
        <div>
            <div class="nav-card-header">
                <div class="nav-card-icon profile-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <div class="nav-card-arrow">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </div>
            </div>
            <h3 class="nav-card-title">Profil Saya</h3>
            <p class="nav-card-desc">Kelola data informasi akun Anda seperti alamat pengiriman, nomor handphone, email, serta perbarui password keamanan Anda.</p>
        </div>
    </a>
</div>
@endsection
