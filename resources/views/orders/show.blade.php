@extends('layouts.pelanggan')

@section('title', 'Detail Pesanan - ROASTRA')

@section('styles')
<style>
    .page-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 36px;
    }

    /* Status Timeline Progress Bar */
    .timeline-card {
        background: rgba(20, 16, 12, 0.6);
        border: 1px solid rgba(180, 120, 60, 0.1);
        border-radius: 24px;
        padding: 32px;
        margin-bottom: 32px;
    }

    .timeline-steps {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        max-width: 700px;
        margin: 0 auto;
    }

    .timeline-steps::before {
        content: '';
        position: absolute;
        top: 24px;
        left: 0;
        right: 0;
        height: 3px;
        background: rgba(255, 255, 255, 0.08);
        z-index: 1;
    }

    .timeline-progress-bar {
        position: absolute;
        top: 24px;
        left: 0;
        height: 3px;
        background: linear-gradient(90deg, #b47a3c, #e8c496);
        z-index: 2;
        transition: width 0.5s ease;
    }

    .timeline-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 3;
        flex: 1;
        text-align: center;
    }

    .timeline-node {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #14100c;
        border: 2px solid rgba(180, 120, 60, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        color: rgba(255,255,255,0.3);
        font-weight: 700;
        font-size: 14px;
        transition: all 0.4s ease;
    }

    .timeline-step.active .timeline-node {
        background: linear-gradient(135deg, #b47a3c, #8b5e2f);
        border-color: #e8c496;
        color: #fff;
        box-shadow: 0 0 16px rgba(180, 120, 60, 0.4);
    }

    .timeline-step.completed .timeline-node {
        background: #e8c496;
        border-color: #e8c496;
        color: #14100c;
        box-shadow: 0 0 12px rgba(232, 196, 150, 0.3);
    }

    .timeline-label {
        font-size: 12px;
        font-weight: 600;
        color: rgba(255,255,255,0.4);
        transition: color 0.4s ease;
    }

    .timeline-step.active .timeline-label,
    .timeline-step.completed .timeline-label {
        color: #e8c496;
    }

    /* Grid Layout */
    .detail-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 32px;
        align-items: start;
    }

    /* Left Side: Order details & Products */
    .order-info-card {
        padding: 0;
        overflow: hidden;
    }

    .order-info-header {
        padding: 24px 28px;
        background: rgba(180, 120, 60, 0.03);
        border-bottom: 1px solid rgba(180, 120, 60, 0.08);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .order-info-title {
        font-size: 12px;
        color: rgba(255,255,255,0.4);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 4px;
        font-weight: 600;
    }

    .order-info-val {
        font-size: 18px;
        font-weight: 800;
        color: #fff;
    }

    .order-info-body {
        padding: 28px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255,255,255,0.04);
        font-size: 14px;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        color: rgba(255,255,255,0.5);
    }

    .info-value {
        font-weight: 500;
        color: #fff;
    }

    /* Product Item Table/Row */
    .product-list-card {
        padding: 28px;
    }

    .card-subtitle {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 24px;
        color: #fff;
        border-bottom: 1px solid rgba(180, 120, 60, 0.1);
        padding-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .product-row {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px 0;
        border-bottom: 1px solid rgba(255,255,255,0.04);
    }

    .product-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .product-thumbnail {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        overflow: hidden;
        background: rgba(180, 120, 60, 0.05);
        border: 1px solid rgba(180, 120, 60, 0.12);
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-thumbnail svg {
        width: 24px;
        height: 24px;
        stroke: rgba(180, 120, 60, 0.3);
        fill: none;
        stroke-width: 1.5;
    }

    .product-info {
        flex: 1;
    }

    .product-name {
        font-weight: 600;
        font-size: 15px;
        color: #fff;
        margin-bottom: 4px;
    }

    .product-qty-tag {
        font-size: 12px;
        color: rgba(255,255,255,0.4);
    }

    .product-subtotal {
        font-weight: 700;
        font-size: 15px;
        color: #e8c496;
    }

    .total-summary {
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid rgba(180, 120, 60, 0.15);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .total-summary-label {
        font-weight: 700;
        font-size: 16px;
    }

    .total-summary-val {
        font-weight: 800;
        font-size: 24px;
        background: linear-gradient(135deg, #e8c496, #b47a3c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Right Column: Status Banner & Delivery Address */
    .delivery-card {
        padding: 28px;
    }

    .delivery-info-group {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .delivery-info-row {
        display: flex;
        gap: 16px;
        align-items: flex-start;
    }

    .delivery-info-icon {
        width: 38px;
        height: 38px;
        background: rgba(180, 120, 60, 0.08);
        border: 1px solid rgba(180, 120, 60, 0.15);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e8c496;
        flex-shrink: 0;
    }

    .delivery-info-icon svg {
        width: 18px;
        height: 18px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
    }

    .delivery-info-text {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .delivery-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        color: rgba(255,255,255,0.4);
        letter-spacing: 0.5px;
    }

    .delivery-val {
        font-size: 14px;
        color: #fff;
        line-height: 1.5;
    }

    /* Status Alert Boxes */
    .status-alert-box {
        border-radius: 20px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 24px;
    }

    .status-alert-box.pending {
        border: 1px solid rgba(234, 179, 8, 0.25);
        background: rgba(234, 179, 8, 0.04);
    }

    .status-alert-box.processing {
        border: 1px solid rgba(180, 120, 60, 0.25);
        background: rgba(180, 120, 60, 0.04);
    }

    .status-alert-box.completed {
        border: 1px solid rgba(34, 197, 94, 0.25);
        background: rgba(34, 197, 94, 0.04);
    }

    .status-alert-box.cancelled {
        border: 1px solid rgba(220, 38, 38, 0.25);
        background: rgba(220, 38, 38, 0.04);
    }

    .status-alert-title {
        font-size: 16px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .status-alert-title.pending { color: #fde047; }
    .status-alert-title.processing { color: #e8c496; }
    .status-alert-title.completed { color: #86efac; }
    .status-alert-title.cancelled { color: #fca5a5; }

    .status-alert-desc {
        font-size: 13px;
        color: rgba(255,255,255,0.7);
        line-height: 1.6;
    }

    .note-box {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 12px;
        padding: 16px;
        font-size: 13px;
        margin-top: 16px;
        color: rgba(255,255,255,0.7);
        line-height: 1.5;
    }

    .note-box strong {
        color: rgba(255,255,255,0.4);
        font-size: 11px;
        text-transform: uppercase;
        display: block;
        margin-bottom: 4px;
        font-weight: 600;
    }

    @media (max-width: 992px) {
        .detail-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 600px) {
        .timeline-card {
            padding: 24px 16px;
        }
        .timeline-steps::before {
            top: 18px;
        }
        .timeline-progress-bar {
            top: 18px;
        }
        .timeline-node {
            width: 36px;
            height: 36px;
            font-size: 11px;
            margin-bottom: 8px;
        }
        .timeline-label {
            font-size: 9px;
            line-height: 1.3;
        }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Kembali
    </a>
    <h1 style="font-size: 26px; font-weight: 700;">Detail Pesanan</h1>
</div>

@php
    // Timeline steps calculations
    $steps = [
        ['label' => 'Pesanan Dibuat', 'completed' => true, 'active' => false],
        ['label' => 'Menunggu Pembayaran', 'completed' => false, 'active' => false],
        ['label' => 'Sedang Diproses', 'completed' => false, 'active' => false],
        ['label' => 'Pesanan Selesai', 'completed' => false, 'active' => false],
    ];

    if ($order->payment_status === 'menunggu_konfirmasi') {
        $steps[1]['label'] = 'Menunggu Verifikasi';
    } elseif ($order->payment_status === 'dikonfirmasi') {
        $steps[1]['label'] = 'Pembayaran Diterima';
    }

    $progressWidth = '0%';

    if ($order->status === 'pending') {
        $steps[1]['active'] = true;
        $progressWidth = '33.3%';
    } elseif ($order->status === 'dibayar') {
        $steps[0]['completed'] = true;
        $steps[1]['completed'] = true;
        $steps[2]['active'] = true;
        $progressWidth = '66.6%';
    } elseif ($order->status === 'diproses') {
        $steps[0]['completed'] = true;
        $steps[1]['completed'] = true;
        $steps[2]['completed'] = true;
        $steps[3]['active'] = true;
        $progressWidth = '80%';
    } elseif ($order->status === 'selesai') {
        $steps[0]['completed'] = true;
        $steps[1]['completed'] = true;
        $steps[2]['completed'] = true;
        $steps[3]['completed'] = true;
        $progressWidth = '100%';
    } elseif ($order->status === 'dibatalkan') {
        // Show flat red bar for cancelled
        $steps = [
            ['label' => 'Pesanan Dibuat', 'completed' => true, 'active' => false],
            ['label' => 'Dibatalkan', 'completed' => false, 'active' => true],
        ];
        $progressWidth = '100%';
    }
@endphp

<!-- Visual Timeline Tracker -->
<div class="timeline-card">
    <div class="timeline-steps">
        <div class="timeline-progress-bar" style="width: {{ $progressWidth }}; {{ $order->status === 'dibatalkan' ? 'background: #ef4444;' : '' }}"></div>
        @foreach($steps as $index => $step)
            <div class="timeline-step {{ $step['completed'] ? 'completed' : '' }} {{ $step['active'] ? 'active' : '' }}">
                <div class="timeline-node">
                    @if($step['completed'] && $order->status !== 'dibatalkan')
                        ✔
                    @elseif($order->status === 'dibatalkan' && $index === 1)
                        ✘
                    @else
                        {{ $index + 1 }}
                    @endif
                </div>
                <span class="timeline-label">{{ $step['label'] }}</span>
            </div>
        @endforeach
    </div>
</div>

<div class="detail-grid">
    <!-- Kolom Kiri: Info Ringkasan & Produk -->
    <div style="display: flex; flex-direction: column; gap: 28px;">
        <div class="card order-info-card">
            <div class="order-info-header">
                <div>
                    <div class="order-info-title">Nomor Pesanan</div>
                    <div class="order-info-val">{{ $order->order_number }}</div>
                </div>
                <div style="text-align: right;">
                    <div class="order-info-title">Status Transaksi</div>
                    <span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span>
                </div>
            </div>
            
            <div class="order-info-body">
                <div class="info-row">
                    <span class="info-label">Tanggal Transaksi</span>
                    <span class="info-value">{{ $order->created_at->format('d F Y, H:i') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status Pembayaran</span>
                    <span class="badge badge-{{ str_replace('_', '-', $order->payment_status) }}">{{ $order->payment_status_label }}</span>
                </div>
            </div>
        </div>

        <div class="card product-list-card">
            <h3 class="card-subtitle">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#b47a3c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                Daftar Kopi Yang Dipesan
            </h3>
            
            <div style="display: flex; flex-direction: column;">
                @foreach($order->items as $item)
                    <div class="product-row">
                        <div class="product-thumbnail">
                            @if($item->product->image)
                                <img src="{{ Storage::url($item->product->image) }}" alt="">
                            @else
                                <svg viewBox="0 0 24 24"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"/></svg>
                            @endif
                        </div>
                        <div class="product-info">
                            <div class="product-name">{{ $item->product->name }}</div>
                            <div class="product-qty-tag">
                                {{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="product-subtotal">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="total-summary">
                <span class="total-summary-label">Total Belanja</span>
                <span class="total-summary-val">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Status Action & Alamat Pengiriman -->
    <div style="display: flex; flex-direction: column; gap: 28px;">
        
        <!-- Status Action Box -->
        @if($order->status === 'pending')
            @if($order->payment_status === 'menunggu_konfirmasi')
                <div class="status-alert-box processing">
                    <h3 class="status-alert-title processing">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
                        Menunggu Verifikasi
                    </h3>
                    <p class="status-alert-desc">
                        Bukti transfer Anda sudah dikirim dan sedang dalam antrean verifikasi oleh tim administrasi ROASTRA. Kami akan segera memproses pesanan Anda setelah pembayaran terkonfirmasi.
                    </p>
                    <form action="{{ route('orders.cancel', $order) }}" method="POST" style="margin-top: 8px;" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?');">
                        @csrf
                        <button type="submit" class="btn btn-danger" style="width: 100%; justify-content: center; background: transparent;">Batalkan Pesanan</button>
                    </form>
                </div>
            @else
                <div class="status-alert-box pending">
                    <h3 class="status-alert-title pending">
                        ⚠️ Menunggu Pembayaran
                    </h3>
                    <p class="status-alert-desc">
                        Silakan lakukan transfer manual ke salah satu rekening kami yang tertera pada halaman pembayaran, lalu upload bukti transfer untuk memproses pesanan Anda.
                    </p>
                    <a href="{{ route('payment.show', $order) }}" class="btn btn-primary" style="justify-content: center; height: 44px; margin-top: 8px;">Bayar Sekarang</a>
                    
                    <form action="{{ route('orders.cancel', $order) }}" method="POST" style="margin-top: 4px;" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?');">
                        @csrf
                        <button type="submit" class="btn btn-danger" style="width: 100%; justify-content: center; background: transparent;">Batalkan Pesanan</button>
                    </form>
                </div>
            @endif
        @elseif($order->status === 'dibayar' || $order->status === 'diproses')
            <div class="status-alert-box processing">
                <h3 class="status-alert-title processing">
                    ☕ Sedang Disiapkan
                </h3>
                <p class="status-alert-desc">
                    Terima kasih! Pembayaran Anda sudah diterima/diverifikasi. Barista kami sedang menyeduh pesanan kopi terbaik Anda dengan teliti. Mohon tunggu informasi pengiriman berikutnya.
                </p>
            </div>
        @elseif($order->status === 'selesai')
            <div class="status-alert-box completed">
                <h3 class="status-alert-title completed">
                    ✨ Pesanan Selesai
                </h3>
                <p class="status-alert-desc">
                    Pesanan Anda telah berhasil dikirim dan diselesaikan. Semoga Anda menikmati cita rasa kopi ROASTRA. Bagikan momen kopi Anda dan sampai jumpa di pesanan berikutnya!
                </p>
            </div>
        @elseif($order->status === 'dibatalkan')
            <div class="status-alert-box cancelled">
                <h3 class="status-alert-title cancelled">
                    ❌ Pesanan Dibatalkan
                </h3>
                <p class="status-alert-desc">
                    Pesanan ini telah dibatalkan. Jika Anda merasa ini merupakan kesalahan atau ingin melakukan pemesanan baru, silakan kunjungi menu katalog kami kembali.
                </p>
            </div>
        @endif

        <!-- Alamat Pengiriman -->
        <div class="card delivery-card">
            <h3 class="card-subtitle" style="margin-bottom: 20px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#b47a3c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Informasi Pengiriman
            </h3>
            
            <div class="delivery-info-group">
                <div class="delivery-info-row">
                    <div class="delivery-info-icon">
                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <div class="delivery-info-text">
                        <span class="delivery-label">Penerima</span>
                        <span class="delivery-val" style="font-weight: 600;">{{ $order->user->name }}</span>
                    </div>
                </div>

                <div class="delivery-info-row">
                    <div class="delivery-info-icon">
                        <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </div>
                    <div class="delivery-info-text">
                        <span class="delivery-label">No. Telepon</span>
                        <span class="delivery-val">{{ $order->user->phone ?? 'Tidak ada nomor telepon' }}</span>
                    </div>
                </div>

                <div class="delivery-info-row">
                    <div class="delivery-info-icon">
                        <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div class="delivery-info-text">
                        <span class="delivery-label">Alamat Pengiriman</span>
                        <span class="delivery-val">{{ $order->user->address ?? 'Alamat belum diatur di profil' }}</span>
                    </div>
                </div>
            </div>

            @if($order->notes)
                <div class="note-box">
                    <strong>Catatan Pemesanan:</strong>
                    {{ $order->notes }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
