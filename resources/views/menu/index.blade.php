@extends('layouts.pelanggan')

@section('title', 'Menu Kopi - ROASTRA')

@section('styles')
<style>
    .page-hero {
        text-align: center;
        margin-bottom: 48px;
        max-width: 640px;
        margin-left: auto;
        margin-right: auto;
    }

    .page-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 16px;
        background: rgba(180, 120, 60, 0.1);
        border: 1px solid rgba(180, 120, 60, 0.15);
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        color: #e8c496;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 18px;
    }

    .page-hero h1 {
        font-size: 38px;
        font-weight: 800;
        margin-bottom: 14px;
        letter-spacing: -0.5px;
        line-height: 1.15;
    }

    .page-hero h1 span {
        background: linear-gradient(135deg, #e8c496, #b47a3c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-hero p {
        color: rgba(255,255,255,0.45);
        line-height: 1.7;
        font-size: 15px;
    }

    /* Search Bar */
    .search-wrapper {
        max-width: 560px;
        margin: 0 auto 36px;
    }

    .search-box {
        display: flex;
        gap: 10px;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(180, 120, 60, 0.15);
        border-radius: 16px;
        padding: 6px 6px 6px 22px;
        transition: all 0.3s ease;
    }

    .search-box:focus-within {
        border-color: rgba(180, 120, 60, 0.4);
        background: rgba(255,255,255,0.06);
        box-shadow: 0 0 0 3px rgba(180, 120, 60, 0.08);
    }

    .search-box input {
        flex: 1;
        background: transparent;
        border: none;
        color: #fff;
        font-size: 14px;
        font-family: 'Inter', sans-serif;
        outline: none;
    }

    .search-box input::placeholder {
        color: rgba(255,255,255,0.25);
    }

    .search-box button {
        padding: 10px 24px;
        background: linear-gradient(135deg, #b47a3c, #8b5e2f);
        border: none;
        border-radius: 12px;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .search-box button:hover {
        box-shadow: 0 4px 14px rgba(180, 120, 60, 0.3);
    }

    .search-box button svg {
        width: 15px;
        height: 15px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* Filter buttons */
    .filter-scroll {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding-bottom: 12px;
        margin-bottom: 32px;
        scrollbar-width: none;
        justify-content: center;
        flex-wrap: wrap;
    }

    .filter-scroll::-webkit-scrollbar { display: none; }

    .filter-btn {
        padding: 10px 22px;
        border-radius: 12px;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.08);
        color: rgba(255,255,255,0.5);
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        text-decoration: none;
        transition: all 0.3s ease;
        font-family: 'Inter', sans-serif;
    }

    .filter-btn:hover {
        background: rgba(180, 120, 60, 0.08);
        border-color: rgba(180, 120, 60, 0.15);
        color: #e8c496;
    }

    .filter-btn.active {
        background: linear-gradient(135deg, #b47a3c, #8b5e2f);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 4px 14px rgba(180, 120, 60, 0.25);
    }

    /* Menu Grid */
    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 24px;
    }

    .menu-card {
        background: rgba(20, 16, 12, 0.8);
        border: 1px solid rgba(180, 120, 60, 0.1);
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: #fff;
        position: relative;
    }

    .menu-card:hover {
        border-color: rgba(180, 120, 60, 0.25);
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(0,0,0,0.4), 0 0 20px rgba(180, 120, 60, 0.06);
    }

    .menu-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, rgba(180, 120, 60, 0.4), transparent);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .menu-card:hover::before {
        opacity: 1;
    }

    .menu-image {
        height: 220px;
        background: linear-gradient(145deg, rgba(180, 120, 60, 0.06), rgba(0,0,0,0.2));
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .menu-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .menu-card:hover .menu-image img {
        transform: scale(1.06);
    }

    .menu-image svg {
        width: 48px;
        height: 48px;
        stroke: rgba(180, 120, 60, 0.25);
        fill: none;
        stroke-width: 1;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .menu-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        background: rgba(10, 10, 10, 0.85);
        backdrop-filter: blur(8px);
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        border: 1px solid rgba(180, 120, 60, 0.15);
        color: #e8c496;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .menu-content {
        padding: 22px 24px 24px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .menu-title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 8px;
        line-height: 1.3;
    }

    .menu-desc {
        font-size: 13px;
        color: rgba(255,255,255,0.4);
        line-height: 1.6;
        margin-bottom: 20px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex: 1;
    }

    .menu-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: auto;
    }

    .menu-price {
        font-size: 20px;
        font-weight: 800;
        background: linear-gradient(135deg, #e8c496, #b47a3c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .menu-detail-btn {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        color: rgba(255,255,255,0.6);
        transition: all 0.3s ease;
    }

    .menu-card:hover .menu-detail-btn {
        background: rgba(180, 120, 60, 0.12);
        border-color: rgba(180, 120, 60, 0.2);
        color: #e8c496;
    }

    .menu-detail-btn svg {
        width: 14px;
        height: 14px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* Empty state */
    .empty-search {
        text-align: center;
        padding: 80px 20px;
    }

    .empty-search-icon {
        width: 72px;
        height: 72px;
        background: rgba(180, 120, 60, 0.06);
        border: 1px solid rgba(180, 120, 60, 0.1);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .empty-search-icon svg {
        width: 32px;
        height: 32px;
        stroke: rgba(180, 120, 60, 0.3);
        fill: none;
        stroke-width: 1.5;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .empty-search h3 {
        font-size: 20px;
        font-weight: 700;
        color: rgba(255,255,255,0.5);
        margin-bottom: 10px;
    }

    .empty-search p {
        font-size: 14px;
        color: rgba(255,255,255,0.3);
        margin-bottom: 24px;
    }
</style>
@endsection

@section('content')
<div class="page-hero">
    <div class="page-hero-badge">☕ Buku Menu</div>
    <h1>Eksplorasi <span>Rasa</span></h1>
    <p>Temukan biji kopi pilihan dan seduhan terbaik dari barista kami. Pilih kategori favorit Anda dan nikmati pengalaman ROASTRA.</p>
</div>

<div class="search-wrapper">
    <form action="{{ route('menu.index') }}" method="GET" class="search-box">
        <input type="text" name="search" placeholder="Cari nama kopi favorit..." value="{{ request('search') }}">
        @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        <button type="submit">
            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            Cari
        </button>
    </form>
</div>

<div class="filter-scroll">
    <a href="{{ route('menu.index', ['search' => request('search')]) }}" class="filter-btn {{ !request('category') ? 'active' : '' }}">Semua</a>
    @foreach($categories as $key => $label)
        <a href="{{ route('menu.index', ['category' => $key, 'search' => request('search')]) }}" class="filter-btn {{ request('category') == $key ? 'active' : '' }}">{{ $label }}</a>
    @endforeach
</div>

@if($products->count() > 0)
    <div class="menu-grid">
        @foreach($products as $product)
            <a href="{{ route('menu.show', $product) }}" class="menu-card">
                <div class="menu-image">
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
                    @else
                        <svg viewBox="0 0 24 24"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
                    @endif
                    <div class="menu-badge">{{ $product->category_label }}</div>
                </div>
                <div class="menu-content">
                    <h3 class="menu-title">{{ $product->name }}</h3>
                    <p class="menu-desc">{{ $product->description }}</p>
                    <div class="menu-footer">
                        <div class="menu-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        <div class="menu-detail-btn">
                            Lihat
                            <svg viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <div class="pagination" style="margin-top: 48px;">
        {{ $products->links('pagination::bootstrap-4') }}
    </div>
@else
    <div class="empty-search">
        <div class="empty-search-icon">
            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </div>
        <h3>Tidak ada kopi ditemukan</h3>
        <p>Coba gunakan kata kunci atau filter kategori yang berbeda.</p>
        <a href="{{ route('menu.index') }}" class="btn btn-secondary">Lihat Semua Menu</a>
    </div>
@endif
@endsection
