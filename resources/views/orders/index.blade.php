@extends('layouts.pelanggan')

@section('title', 'Pesanan Saya - ROASTRA')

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
        gap: 6px;
        background: rgba(180, 120, 60, 0.08);
        border: 1px solid rgba(180, 120, 60, 0.2);
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #e8c496;
        margin-bottom: 16px;
    }

    .page-hero h1 {
        font-size: 38px;
        font-weight: 800;
        letter-spacing: -0.5px;
        margin-bottom: 16px;
        line-height: 1.2;
    }

    .page-hero h1 span {
        background: linear-gradient(135deg, #e8c496, #b47a3c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-hero p {
        color: rgba(255,255,255,0.4);
        font-size: 15px;
        line-height: 1.6;
    }

    /* Order List */
    .order-list {
        display: flex;
        flex-direction: column;
        gap: 24px;
        max-width: 900px;
        margin: 0 auto;
    }

    .order-card {
        background: rgba(20, 16, 12, 0.6);
        border: 1px solid rgba(180, 120, 60, 0.1);
        border-radius: 24px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
    }

    .order-card:hover {
        border-color: rgba(180, 120, 60, 0.25);
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.3);
    }

    /* Card Header */
    .order-card-header {
        background: rgba(180, 120, 60, 0.03);
        border-bottom: 1px solid rgba(180, 120, 60, 0.08);
        padding: 20px 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .order-meta {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .order-date {
        font-size: 12px;
        color: rgba(255,255,255,0.4);
        font-weight: 500;
    }

    .order-number {
        font-size: 16px;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #fff;
    }

    .order-status-wrap {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 4px;
    }

    /* Glowing Badge Statuses */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-badge-pending {
        background: rgba(234, 179, 8, 0.08);
        border: 1px solid rgba(234, 179, 8, 0.2);
        color: #fde047;
        box-shadow: 0 0 12px rgba(234, 179, 8, 0.05);
    }

    .status-badge-dibayar {
        background: rgba(59, 130, 246, 0.08);
        border: 1px solid rgba(59, 130, 246, 0.2);
        color: #93c5fd;
        box-shadow: 0 0 12px rgba(59, 130, 246, 0.05);
    }

    .status-badge-diproses {
        background: rgba(168, 85, 247, 0.08);
        border: 1px solid rgba(168, 85, 247, 0.2);
        color: #d8b4fe;
        box-shadow: 0 0 12px rgba(168, 85, 247, 0.05);
    }

    .status-badge-selesai {
        background: rgba(34, 197, 94, 0.08);
        border: 1px solid rgba(34, 197, 94, 0.2);
        color: #86efac;
        box-shadow: 0 0 12px rgba(34, 197, 94, 0.05);
    }

    .status-badge-dibatalkan {
        background: rgba(220, 38, 38, 0.08);
        border: 1px solid rgba(220, 38, 38, 0.2);
        color: #fca5a5;
        box-shadow: 0 0 12px rgba(220, 38, 38, 0.05);
    }

    .action-notice {
        font-size: 11px;
        color: #fca5a5;
        font-weight: 600;
        animation: pulseText 2s infinite;
    }

    @keyframes pulseText {
        0%, 100% { opacity: 0.7; }
        50% { opacity: 1; }
    }

    /* Card Body */
    .order-card-body {
        padding: 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 24px;
    }

    .order-details-group {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .order-product-image {
        width: 72px;
        height: 72px;
        border-radius: 16px;
        flex-shrink: 0;
        background: rgba(180, 120, 60, 0.05);
        border: 1px solid rgba(180, 120, 60, 0.15);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .order-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .order-product-image svg {
        width: 28px;
        height: 28px;
        stroke: rgba(180, 120, 60, 0.3);
        fill: none;
        stroke-width: 1.5;
    }

    .order-info {
        display: flex;
        flex-direction: column;
    }

    .order-first-name {
        font-weight: 700;
        font-size: 17px;
        color: #fff;
        margin-bottom: 4px;
    }

    .order-qty-price {
        font-size: 13px;
        color: rgba(255,255,255,0.4);
    }

    .order-more-tag {
        display: inline-flex;
        margin-top: 6px;
        font-size: 11px;
        color: #e8c496;
        background: rgba(180, 120, 60, 0.08);
        padding: 3px 10px;
        border-radius: 20px;
        font-weight: 600;
        border: 1px solid rgba(180, 120, 60, 0.15);
        align-self: flex-start;
    }

    .order-summary-group {
        text-align: right;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 14px;
    }

    .order-total-price {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
    }

    .order-total-label {
        font-size: 12px;
        color: rgba(255,255,255,0.4);
        margin-bottom: 2px;
    }

    .order-total-val {
        font-weight: 800;
        font-size: 20px;
        background: linear-gradient(135deg, #e8c496, #b47a3c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .order-actions {
        display: flex;
        gap: 8px;
    }

    @media (max-width: 768px) {
        .order-card-header { padding: 16px 20px; }
        .order-card-body { padding: 20px; }
        .order-status-wrap { align-items: flex-start; }
        .order-summary-group { align-items: flex-start; text-align: left; width: 100%; }
        .order-total-price { align-items: flex-start; }
        .order-actions { width: 100%; justify-content: flex-end; }
    }
</style>
@endsection

@section('content')
<div class="page-hero">
    <div class="page-hero-badge">📦 Pesanan Saya</div>
    <h1>Riwayat <span>Transaksi</span></h1>
    <p>Kelola pesanan aktif Anda, lakukan verifikasi pembayaran, atau tinjau kembali daftar kopi premium yang sudah Anda pesan di ROASTRA.</p>
</div>

@if($orders->count() > 0)
    <div class="order-list">
        @foreach($orders as $order)
            <div class="order-card">
                <!-- Header Pesanan -->
                <div class="order-card-header">
                    <div class="order-meta">
                        <span class="order-date">{{ $order->created_at->format('d M Y, H:i') }}</span>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span class="order-number">{{ $order->order_number }}</span>
                            @if($order->status !== 'selesai' && $order->status !== 'dibatalkan')
                                <span class="update-pulse-dot" title="Pesanan sedang diproses/berjalan"></span>
                            @endif
                        </div>
                    </div>
                    <div class="order-status-wrap">
                        <div style="display: flex; gap: 8px; align-items: center; justify-content: flex-end; flex-wrap: wrap;">
                            @if($order->order_type === 'delivery')
                                <span class="status-badge" style="background: rgba(180, 120, 60, 0.15); border: 1px solid rgba(180, 120, 60, 0.25); color: #e8c496; display: inline-flex; align-items: center; gap: 6px;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color: #b47a3c; flex-shrink: 0;">
                                        <circle cx="6" cy="18" r="3"></circle>
                                        <circle cx="18" cy="18" r="3"></circle>
                                        <rect x="4" y="9" width="4" height="4" rx="0.5"></rect>
                                        <path d="M6 18l4-5h7l1 5"></path>
                                        <path d="M10 13h-3"></path>
                                        <path d="M17 13l-1-7h3"></path>
                                    </svg>
                                    Delivery
                                </span>
                            @else
                                <span class="status-badge" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: rgba(255,255,255,0.7); display: inline-flex; align-items: center; gap: 6px;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color: #8c8478; flex-shrink: 0;">
                                        <path d="M17 8h1a4 4 0 1 1 0 8h-1"></path>
                                        <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"></path>
                                        <line x1="6" y1="2" x2="6" y2="4"></line>
                                        <line x1="10" y1="2" x2="10" y2="4"></line>
                                        <line x1="14" y1="2" x2="14" y2="4"></line>
                                    </svg>
                                    Pickup
                                </span>
                            @endif

                            @if($order->status === 'pending' && $order->payment_status === 'menunggu_konfirmasi')
                                <span class="status-badge status-badge-diproses">Verifikasi</span>
                            @else
                                <span class="status-badge status-badge-{{ $order->status }}">{{ $order->status_label }}</span>
                            @endif
                        </div>

                        @if($order->status === 'pending' && $order->payment_status === 'menunggu_konfirmasi')
                            <span class="action-notice" style="color: #d8b4fe;">Menunggu verifikasi admin</span>
                        @elseif($order->status === 'pending')
                            <span class="action-notice">Segera lakukan pembayaran</span>
                        @elseif($order->order_type === 'delivery' && $order->status !== 'selesai' && $order->status !== 'dibatalkan')
                            <span class="action-notice" style="color: #e8c496;">Pengiriman: {{ $order->delivery_status_label ?? 'Menunggu diproses' }}</span>
                        @endif
                    </div>
                </div>

                <!-- Isi Pesanan -->
                <div class="order-card-body">
                    <div class="order-details-group">
                        <div class="order-product-image">
                            @if($order->items->first()->product->image)
                                <img src="{{ Storage::url($order->items->first()->product->image) }}" alt="">
                            @else
                                <svg viewBox="0 0 24 24"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"/></svg>
                            @endif
                        </div>
                        <div class="order-info">
                            <span class="order-first-name">{{ $order->items->first()->product->name }}</span>
                            <span class="order-qty-price">
                                {{ $order->items->first()->quantity }} item × Rp {{ number_format($order->items->first()->price, 0, ',', '.') }}
                            </span>
                            @if($order->items->count() > 1)
                                <span class="order-more-tag">+{{ $order->items->count() - 1 }} produk lainnya</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="order-summary-group">
                        <div class="order-total-price">
                            <span class="order-total-label">Total Pembayaran</span>
                            <span class="order-total-val">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="order-actions">
                            @if($order->status === 'pending')
                                <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Batalkan</button>
                                </form>
                                @if($order->payment_status === 'menunggu_konfirmasi')
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-secondary">Detail Pesanan</a>
                                @else
                                    <a href="{{ route('payment.show', $order) }}" class="btn btn-sm btn-primary">Bayar Sekarang</a>
                                @endif
                            @else
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-secondary">Detail Pesanan</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="pagination">
        {{ $orders->links('pagination::bootstrap-4') }}
    </div>
@else
    <div class="empty-state">
        <div class="empty-icon">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <h3>Belum ada pesanan</h3>
        <p>Anda belum pernah melakukan pemesanan kopi.</p>
        <a href="{{ route('menu.index') }}" class="btn btn-primary" style="margin-top: 24px;">Mulai Belanja</a>
    </div>
@endif
@endsection
