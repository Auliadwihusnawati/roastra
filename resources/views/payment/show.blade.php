@extends('layouts.pelanggan')

@section('title', 'Pembayaran - ROASTRA')

@section('styles')
<style>
    .payment-container {
        max-width: 960px;
        margin: 0 auto;
    }

    .page-hero {
        text-align: center;
        margin-bottom: 40px;
    }

    .page-hero h1 {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .page-hero h1 span {
        background: linear-gradient(135deg, #e8c496, #b47a3c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-hero p {
        color: rgba(255,255,255,0.5);
        font-size: 15px;
    }

    /* Split Grid */
    .payment-grid {
        display: grid;
        grid-template-columns: 1fr 1.1fr;
        gap: 32px;
        align-items: start;
    }

    /* Card Details */
    .bill-card {
        text-align: center;
        background: linear-gradient(145deg, rgba(180, 120, 60, 0.12), rgba(20, 16, 12, 0.95));
        border-color: rgba(180, 120, 60, 0.25);
        padding: 36px 28px;
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        margin-bottom: 24px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    .bill-label {
        font-size: 12px;
        color: rgba(255,255,255,0.4);
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-weight: 600;
    }

    .bill-amount {
        font-size: 40px;
        font-weight: 800;
        background: linear-gradient(135deg, #e8c496, #b47a3c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 12px;
        text-shadow: 0 4px 20px rgba(180, 120, 60, 0.15);
    }

    .bill-order-id {
        font-size: 13px;
        color: rgba(255,255,255,0.5);
    }

    .bill-order-id span {
        color: #fff;
        font-family: monospace;
        font-weight: 600;
        background: rgba(255,255,255,0.06);
        padding: 3px 8px;
        border-radius: 6px;
    }

    /* Bank Account Cards */
    .bank-card {
        background: rgba(255,255,255,0.02);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 18px;
        padding: 20px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        margin-bottom: 16px;
    }

    .bank-card:hover {
        background: rgba(180, 120, 60, 0.04);
        border-color: rgba(180, 120, 60, 0.2);
    }

    .bank-card:last-child {
        margin-bottom: 0;
    }

    .bank-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .bank-logo-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .bank-logo {
        height: 34px;
        background: #ffffff;
        border-radius: 8px;
        padding: 4px 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .bank-logo img {
        height: 100%;
        max-width: 85px;
        object-fit: contain;
    }

    .bank-name-label {
        font-size: 12px;
        color: rgba(255,255,255,0.4);
    }

    .bank-body {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
    }

    .bank-acc-num-label {
        font-size: 11px;
        color: rgba(255,255,255,0.4);
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .bank-acc-num-val {
        font-family: monospace;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: 1px;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-copy {
        background: rgba(180, 120, 60, 0.1);
        border: 1px solid rgba(180, 120, 60, 0.2);
        color: #e8c496;
        cursor: pointer;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s ease;
    }

    .btn-copy:hover {
        background: rgba(180, 120, 60, 0.2);
        color: #fff;
    }

    .bank-owner {
        text-align: right;
    }

    .bank-owner-label {
        font-size: 11px;
        color: rgba(255,255,255,0.4);
        margin-bottom: 2px;
    }

    .bank-owner-name {
        font-size: 13.5px;
        font-weight: 600;
        color: #fff;
    }

    /* Drag & Drop Upload Zone */
    .upload-card {
        border-radius: 24px;
        padding: 32px;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .upload-zone-wrapper {
        position: relative;
        border: 2px dashed rgba(180, 120, 60, 0.3);
        border-radius: 20px;
        padding: 48px 24px;
        text-align: center;
        background: rgba(0,0,0,0.2);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        margin-bottom: 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .upload-zone-wrapper:hover {
        border-color: rgba(180, 120, 60, 0.6);
        background: rgba(180, 120, 60, 0.03);
    }

    .upload-icon-circle {
        width: 64px;
        height: 64px;
        background: rgba(180, 120, 60, 0.08);
        border: 1px solid rgba(180, 120, 60, 0.15);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
        transition: all 0.3s ease;
    }

    .upload-zone-wrapper:hover .upload-icon-circle {
        background: rgba(180, 120, 60, 0.15);
        border-color: rgba(180, 120, 60, 0.3);
        transform: scale(1.05);
    }

    .upload-icon-circle svg {
        width: 28px;
        height: 28px;
        stroke: #d4a76a;
        fill: none;
        stroke-width: 1.8;
    }

    .upload-title {
        font-weight: 700;
        font-size: 15px;
        color: #fff;
        margin-bottom: 8px;
    }

    .upload-desc {
        font-size: 12px;
        color: rgba(255,255,255,0.4);
        line-height: 1.5;
        max-width: 260px;
    }

    .file-input {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 10;
    }

    /* File Display Name */
    .file-preview {
        display: none;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .file-preview-icon {
        width: 52px;
        height: 52px;
        background: rgba(34, 197, 94, 0.1);
        border: 1px solid rgba(34, 197, 94, 0.2);
        color: #86efac;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .file-preview-icon svg {
        width: 24px;
        height: 24px;
        stroke: currentColor;
        fill: none;
        stroke-width: 1.8;
    }

    .file-name-text {
        font-size: 14px;
        font-weight: 600;
        color: #86efac;
        max-width: 240px;
        word-break: break-all;
    }

    /* Toast Notification */
    .toast-container {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 9999;
        pointer-events: none;
    }

    .toast-msg {
        background: #14100c;
        border: 1px solid rgba(180, 120, 60, 0.3);
        border-left: 4px solid #b47a3c;
        color: #e8c496;
        padding: 14px 20px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 600;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        gap: 10px;
        transform: translateY(20px);
        opacity: 0;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .toast-msg.show {
        transform: translateY(0);
        opacity: 1;
    }

    .toast-msg svg {
        width: 16px;
        height: 16px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
    }

    /* Verification Status Card */
    .verification-status-wrap {
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-color: rgba(180, 120, 60, 0.25);
        background: linear-gradient(180deg, rgba(180, 120, 60, 0.03) 0%, rgba(0,0,0,0) 100%);
        text-align: center;
        padding: 48px 32px;
        border-radius: 24px;
    }

    .pulse-outer {
        width: 80px;
        height: 80px;
        background: rgba(180, 120, 60, 0.08);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 24px;
        position: relative;
    }

    .pulse-outer::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        border: 2px solid rgba(180, 120, 60, 0.3);
        animation: pulseAnimation 2s infinite;
    }

    @keyframes pulseAnimation {
        0% { transform: scale(0.95); opacity: 0.8; }
        50% { transform: scale(1.2); opacity: 0; }
        100% { transform: scale(0.95); opacity: 0; }
    }

    .pulse-outer svg {
        width: 36px;
        height: 36px;
        stroke: #e8c496;
        fill: none;
        stroke-width: 2;
    }

    .status-badge-title {
        color: #e8c496;
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .status-badge-desc {
        font-size: 14px;
        color: rgba(255,255,255,0.5);
        line-height: 1.6;
        max-width: 280px;
        margin-bottom: 32px;
    }

    @media (max-width: 768px) {
        .payment-grid { grid-template-columns: 1fr; }
        .bill-amount { font-size: 34px; }
        .bank-body { flex-direction: column; align-items: flex-start; gap: 16px; }
        .bank-owner { text-align: left; }
    }
</style>
@endsection

@section('content')
<div class="payment-container">
    <div class="page-hero">
        <h1>Selesaikan <span>Pembayaran</span></h1>
        <p>Silakan lakukan transfer dan unggah bukti transaksi Anda agar pesanan dapat segera kami proses.</p>
    </div>

    @if($order->payment_status === 'belum_bayar' || $order->payment_status === 'ditolak')
        <div class="payment-grid">
            <!-- Kolom Kiri: Total Tagihan & Rekening Bank -->
            <div>
                <!-- Total Tagihan Card -->
                <div class="card bill-card">
                    <div class="bill-label">Total Tagihan</div>
                    <div class="bill-amount">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                    <div class="bill-order-id">Kode Pesanan: <span>#{{ $order->order_number }}</span></div>
                </div>

                <!-- Rekening Bank Card -->
                <div class="card" style="margin-bottom: 24px;">
                    <h3 class="card-subtitle" style="margin-bottom: 24px; font-size: 16px; border-bottom: 1px solid rgba(180, 120, 60, 0.1); padding-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#b47a3c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        Pilihan Rekening Bank
                    </h3>

                    <!-- BCA -->
                    <div class="bank-card">
                        <div class="bank-header">
                            <div class="bank-logo-wrap">
                                <div class="bank-logo bca">
                                    <img src="{{ asset('images/bca.svg') }}" alt="BCA">
                                </div>
                                <span class="bank-name-label">Bank Central Asia</span>
                            </div>
                        </div>
                        <div class="bank-body">
                            <div>
                                <div class="bank-acc-num-label">Nomor Rekening</div>
                                <div class="bank-acc-num-val">
                                    <span id="num-bca">1234567890</span>
                                    <button type="button" class="btn-copy" onclick="copyText('num-bca')">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                        Salin
                                    </button>
                                </div>
                            </div>
                            <div class="bank-owner">
                                <div class="bank-owner-label">Atas Nama</div>
                                <div class="bank-owner-name">ROASTRA Coffee</div>
                            </div>
                        </div>
                    </div>

                    <!-- Mandiri -->
                    <div class="bank-card">
                        <div class="bank-header">
                            <div class="bank-logo-wrap">
                                <div class="bank-logo mandiri">
                                    <img src="{{ asset('images/mandiri.svg') }}" alt="Mandiri">
                                </div>
                                <span class="bank-name-label">Bank Mandiri</span>
                            </div>
                        </div>
                        <div class="bank-body">
                            <div>
                                <div class="bank-acc-num-label">Nomor Rekening</div>
                                <div class="bank-acc-num-val">
                                    <span id="num-mandiri">0987654321</span>
                                    <button type="button" class="btn-copy" onclick="copyText('num-mandiri')">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                        Salin
                                    </button>
                                </div>
                            </div>
                            <div class="bank-owner">
                                <div class="bank-owner-label">Atas Nama</div>
                                <div class="bank-owner-name">ROASTRA Coffee</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Upload Bukti -->
            <div>
                <!-- Upload Bukti Manual Form -->
                <div class="card upload-card">
                    <h3 class="card-subtitle" style="margin-bottom: 16px; font-size: 16px; border-bottom: 1px solid rgba(180, 120, 60, 0.1); padding-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#b47a3c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        Upload Bukti Transfer
                    </h3>
                    
                    <p style="font-size: 13px; color: rgba(255,255,255,0.4); margin-bottom: 20px; line-height: 1.6;">
                        Silakan transfer sesuai nominal di samping ke salah satu rekening bank ROASTRA, kemudian unggah struk atau bukti transfer di bawah ini.
                    </p>

                    @if($order->payment_status === 'ditolak')
                        <div style="background: rgba(239, 68, 68, 0.08); border-left: 4px solid #ef4444; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; font-size: 13px; color: #fca5a5;">
                            <strong>Bukti Pembayaran Ditolak!</strong> Silakan unggah bukti transfer yang valid.
                        </div>
                    @endif

                    <form action="{{ route('payment.upload', $order) }}" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column;">
                        @csrf
                        <div class="upload-zone-wrapper" id="upload-box" style="padding: 24px 16px;">
                            <input type="file" name="payment_proof" id="file-input" accept="image/png, image/jpeg, image/jpg, image/webp" required class="file-input" onchange="updateFileName(this)">
                            
                            <div id="upload-content">
                                <div class="upload-icon-circle" style="width: 48px; height: 48px; margin-bottom: 12px;">
                                    <svg viewBox="0 0 24 24" style="width: 20px; height: 20px;"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                </div>
                                <div class="upload-title" style="font-size: 14px;">Pilih Gambar Bukti Transfer</div>
                            </div>

                            <div id="file-name-display" class="file-preview">
                                <div class="file-preview-icon" style="width: 40px; height: 40px;">
                                    <svg viewBox="0 0 24 24" style="width: 20px; height: 20px;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                </div>
                                <span id="filename-text" class="file-name-text" style="font-size: 12px;"></span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; height: 44px; text-transform: uppercase;">
                            Kirim Bukti Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @elseif($order->payment_status === 'menunggu_konfirmasi')
        <div style="max-width: 600px; margin: 0 auto;">
            <!-- Total Tagihan Card -->
            <div class="card bill-card">
                <div class="bill-label">Total Tagihan</div>
                <div class="bill-amount">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                <div class="bill-order-id">Kode Pesanan: <span>#{{ $order->order_number }}</span></div>
            </div>

            <!-- Verification Status Card -->
            <div class="card verification-status-wrap">
                <div class="pulse-outer">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8h1a4 4 0 0 1 0 8h-1"/>
                        <path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/>
                        <line x1="6" y1="1" x2="6" y2="4"/>
                        <line x1="10" y1="1" x2="10" y2="4"/>
                        <line x1="14" y1="1" x2="14" y2="4"/>
                    </svg>
                </div>
                <h3 class="status-badge-title">Menunggu Verifikasi</h3>
                <p class="status-badge-desc">
                    Bukti pembayaran Anda berhasil dikirim dan sedang dalam antrean verifikasi oleh tim administrasi ROASTRA.
                </p>
                <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary" style="padding: 10px 24px;">Lihat Detail Pesanan</a>
            </div>
        </div>
    @endif
</div>

<!-- Toast element -->
<div class="toast-container">
    <div id="copy-toast" class="toast-msg">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        Nomor rekening berhasil disalin!
    </div>
</div>
@endsection

@section('scripts')
<script>
    function copyText(elementId) {
        const text = document.getElementById(elementId).innerText;
        navigator.clipboard.writeText(text).then(() => {
            const toast = document.getElementById('copy-toast');
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        });
    }

    function updateFileName(input) {
        const uploadContent = document.getElementById('upload-content');
        const fileNameDisplay = document.getElementById('file-name-display');
        const fileNameText = document.getElementById('filename-text');
        const uploadBox = document.getElementById('upload-box');
        
        if (input.files && input.files[0]) {
            uploadContent.style.display = 'none';
            fileNameDisplay.style.display = 'flex';
            fileNameText.textContent = input.files[0].name;
            uploadBox.style.borderColor = '#22c55e';
            uploadBox.style.background = 'rgba(34, 197, 94, 0.02)';
        } else {
            uploadContent.style.display = 'block';
            fileNameDisplay.style.display = 'none';
            uploadBox.style.borderColor = 'rgba(180, 120, 60, 0.3)';
            uploadBox.style.background = 'rgba(0,0,0,0.2)';
        }
    }

    // Drag and Drop functionality
    document.addEventListener('DOMContentLoaded', function() {
        const dropZone = document.getElementById('upload-box');
        const fileInput = document.getElementById('file-input');

        if(dropZone && fileInput) {
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, () => {
                    dropZone.style.borderColor = '#b47a3c';
                    dropZone.style.background = 'rgba(180, 120, 60, 0.12)';
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, () => {
                    if(!fileInput.files || !fileInput.files.length) {
                        dropZone.style.borderColor = 'rgba(180, 120, 60, 0.3)';
                        dropZone.style.background = 'rgba(0,0,0,0.2)';
                    } else {
                        dropZone.style.borderColor = '#22c55e';
                        dropZone.style.background = 'rgba(34, 197, 94, 0.02)';
                    }
                }, false);
            });

            dropZone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                const files = dt.files;

                if (files && files.length) {
                    fileInput.files = files;
                    updateFileName(fileInput);
                }
            }, false);
        }
    });
</script>
@endsection
