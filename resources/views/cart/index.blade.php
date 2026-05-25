@extends('layouts.pelanggan')

@section('title', 'Keranjang Saya - ROASTRA')

@section('styles')
<style>
    .page-hero {
        text-align: center;
        margin-bottom: 48px;
        max-width: 600px;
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
        margin-bottom: 16px;
    }

    .page-hero h1 {
        font-size: 34px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .page-hero p {
        color: rgba(255,255,255,0.4);
        font-size: 15px;
    }

    /* Cart Layout */
    .cart-layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 28px;
        align-items: start;
    }

    /* Cart Items Card */
    .cart-items-card {
        background: rgba(20, 16, 12, 0.8);
        border: 1px solid rgba(180, 120, 60, 0.1);
        border-radius: 20px;
        overflow: hidden;
    }

    .cart-item {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 24px 28px;
        border-bottom: 1px solid rgba(255,255,255,0.04);
        transition: background 0.2s ease;
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .cart-item:hover {
        background: rgba(180, 120, 60, 0.03);
    }

    .cart-item-img {
        width: 72px;
        height: 72px;
        border-radius: 14px;
        overflow: hidden;
        flex-shrink: 0;
        background: rgba(180, 120, 60, 0.06);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,0.05);
    }

    .cart-item-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cart-item-img svg {
        width: 28px;
        height: 28px;
        stroke: rgba(180, 120, 60, 0.3);
        fill: none;
        stroke-width: 1.5;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .cart-item-info {
        flex: 1;
        min-width: 0;
    }

    .cart-item-name {
        font-weight: 700;
        font-size: 15px;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cart-item-price {
        font-size: 13px;
        color: #e8c496;
        font-weight: 500;
    }

    .cart-item-remove {
        background: none;
        border: none;
        color: rgba(239, 68, 68, 0.6);
        font-size: 12px;
        cursor: pointer;
        padding: 4px 0;
        margin-top: 6px;
        font-family: 'Inter', sans-serif;
        font-weight: 500;
        transition: color 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .cart-item-remove:hover {
        color: #ef4444;
    }

    .cart-item-remove svg {
        width: 13px;
        height: 13px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* Quantity control */
    .qty-control {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .qty-control input {
        width: 48px;
        height: 36px;
        text-align: center;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(180, 120, 60, 0.15);
        color: #fff;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        outline: none;
        -moz-appearance: textfield;
    }

    .qty-control input::-webkit-outer-spin-button,
    .qty-control input::-webkit-inner-spin-button {
        -webkit-appearance: none;
    }

    .qty-control input:focus {
        border-color: rgba(180, 120, 60, 0.4);
    }

    .qty-btn {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(180, 120, 60, 0.1);
        border: 1px solid rgba(180, 120, 60, 0.15);
        border-radius: 8px;
        color: #e8c496;
        cursor: pointer;
        transition: all 0.2s ease;
        font-family: 'Inter', sans-serif;
        font-size: 18px;
        font-weight: 600;
        padding: 0;
    }

    .qty-btn:hover {
        background: rgba(180, 120, 60, 0.2);
    }

    .cart-item-subtotal {
        font-weight: 700;
        font-size: 16px;
        white-space: nowrap;
        min-width: 120px;
        text-align: right;
    }

    /* Summary Card */
    .summary-card {
        background: rgba(20, 16, 12, 0.8);
        border: 1px solid rgba(180, 120, 60, 0.12);
        border-radius: 20px;
        padding: 32px;
        position: sticky;
        top: 100px;
    }

    .summary-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .summary-title svg {
        width: 20px;
        height: 20px;
        fill: none;
        stroke: #b47a3c;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
        font-size: 14px;
    }

    .summary-row .label {
        color: rgba(255,255,255,0.5);
    }

    .summary-row .value {
        font-weight: 600;
    }

    .summary-divider {
        height: 1px;
        background: linear-gradient(90deg, rgba(180,120,60,0.2), transparent);
        margin: 18px 0;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
    }

    .summary-total .label {
        font-size: 16px;
        font-weight: 700;
    }

    .summary-total .value {
        font-size: 22px;
        font-weight: 800;
        background: linear-gradient(135deg, #e8c496, #b47a3c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .summary-notes textarea {
        width: 100%;
        padding: 14px 16px;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(180, 120, 60, 0.12);
        border-radius: 12px;
        color: #fff;
        font-size: 13px;
        font-family: 'Inter', sans-serif;
        outline: none;
        resize: vertical;
        min-height: 80px;
        transition: all 0.3s ease;
        margin-bottom: 20px;
    }

    .summary-notes textarea::placeholder {
        color: rgba(255,255,255,0.2);
    }

    .summary-notes textarea:focus {
        border-color: rgba(180, 120, 60, 0.4);
        background: rgba(255,255,255,0.06);
    }

    .summary-notes label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: rgba(255,255,255,0.4);
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-checkout {
        width: 100%;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: linear-gradient(135deg, #b47a3c, #8b5e2f);
        color: #fff;
        border: none;
        border-radius: 14px;
        font-size: 15px;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-checkout::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.12), transparent);
        transition: left 0.5s ease;
    }

    .btn-checkout:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(180, 120, 60, 0.4);
    }

    .btn-checkout:hover::before {
        left: 100%;
    }

    .btn-checkout svg {
        width: 18px;
        height: 18px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .continue-link {
        display: block;
        text-align: center;
        margin-top: 16px;
        color: rgba(255,255,255,0.4);
        font-size: 13px;
        text-decoration: none;
        transition: color 0.3s ease;
        font-weight: 500;
    }

    .continue-link:hover {
        color: #e8c496;
    }

    /* Empty State */
    .empty-cart {
        text-align: center;
        padding: 80px 20px;
    }

    .empty-cart-icon {
        width: 80px;
        height: 80px;
        background: rgba(180, 120, 60, 0.06);
        border: 1px solid rgba(180, 120, 60, 0.1);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
    }

    .empty-cart-icon svg {
        width: 36px;
        height: 36px;
        stroke: rgba(180, 120, 60, 0.3);
        fill: none;
        stroke-width: 1.5;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .empty-cart h3 {
        font-size: 22px;
        font-weight: 700;
        color: rgba(255,255,255,0.5);
        margin-bottom: 10px;
    }

    .empty-cart p {
        font-size: 14px;
        color: rgba(255,255,255,0.3);
        margin-bottom: 28px;
    }

    @media (max-width: 900px) {
        .cart-layout {
            grid-template-columns: 1fr;
        }

        .summary-card {
            position: static;
        }

        .cart-item {
            flex-wrap: wrap;
            gap: 16px;
        }

        .cart-item-subtotal {
            text-align: left;
            min-width: auto;
        }
    }

    /* Order Type Selector */
    .order-type-group {
        margin-bottom: 24px;
    }
    
    .order-type-group label.group-title {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: rgba(255,255,255,0.4);
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .order-type-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 16px;
    }
    
    .order-type-card {
        border: 1px solid rgba(180, 120, 60, 0.15);
        background: rgba(255, 255, 255, 0.02);
        border-radius: 12px;
        padding: 14px 16px;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        gap: 6px;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .order-type-card:hover {
        border-color: rgba(180, 120, 60, 0.4);
        background: rgba(180, 120, 60, 0.03);
    }
    
    .order-type-card.active {
        border-color: #e8c496;
        background: rgba(180, 120, 60, 0.08);
        box-shadow: 0 0 12px rgba(180, 120, 60, 0.1);
    }
    
    .order-type-card input[type="radio"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }
    
    .order-type-name {
        font-size: 14px;
        font-weight: 700;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .order-type-name svg {
        width: 16px;
        height: 16px;
        stroke: #e8c496;
        fill: none;
        stroke-width: 2;
    }
    
    .order-type-desc {
        font-size: 11px;
        color: rgba(255,255,255,0.4);
    }

    .delivery-info-box {
        background: rgba(180, 120, 60, 0.05);
        border: 1px dashed rgba(180, 120, 60, 0.2);
        border-radius: 12px;
        padding: 14px;
        font-size: 12px;
        color: rgba(255,255,255,0.7);
        margin-bottom: 20px;
    }

    .delivery-info-box p {
        margin: 0;
        line-height: 1.5;
    }
    
    .delivery-info-box .address-title {
        font-weight: 700;
        color: #e8c496;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .delivery-info-box .address-title svg {
        width: 14px;
        height: 14px;
        stroke: currentColor;
        fill: none;
    }
</style>
@endsection

@section('content')
<div class="page-hero">
    <div class="page-hero-badge">🛒 Keranjang</div>
    <h1>Keranjang Belanja</h1>
    <p>Periksa kembali pesanan Anda sebelum checkout.</p>
</div>

@if(count($cartItems) > 0)
    <div class="cart-layout">
        <!-- Cart Items -->
        <div class="cart-items-card">
            @foreach($cartItems as $item)
                <div class="cart-item">
                    <div class="cart-item-img">
                        @if($item['product']->image)
                            <img src="{{ Storage::url($item['product']->image) }}" alt="{{ $item['product']->name }}">
                        @else
                            <svg viewBox="0 0 24 24"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"/></svg>
                        @endif
                    </div>

                    <div class="cart-item-info">
                        <div class="cart-item-name">{{ $item['product']->name }}</div>
                        <div class="cart-item-price">Rp {{ number_format($item['product']->price, 0, ',', '.') }}</div>
                        <form action="{{ route('cart.remove', $item['product']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cart-item-remove">
                                <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                Hapus
                            </button>
                        </form>
                    </div>

                    <form action="{{ route('cart.update', $item['product']) }}" method="POST" class="qty-control">
                        @csrf
                        @method('PUT')
                        <button type="button" class="qty-btn" onclick="this.nextElementSibling.stepDown(); this.form.submit();">−</button>
                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock }}" onchange="this.form.submit()">
                        <button type="button" class="qty-btn" onclick="this.previousElementSibling.stepUp(); this.form.submit();">+</button>
                    </form>

                    <div class="cart-item-subtotal">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
                </div>
            @endforeach
        </div>

        <!-- Order Summary -->
        <div class="summary-card">
            <h3 class="summary-title">
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                Ringkasan Pesanan
            </h3>

            <div class="summary-row">
                <span class="label">Total Item</span>
                <span class="value">{{ count($cartItems) }} produk</span>
            </div>

            @foreach($cartItems as $item)
                <div class="summary-row">
                    <span class="label" style="font-size: 12px;">{{ Str::limit($item['product']->name, 20) }} × {{ $item['quantity'] }}</span>
                    <span class="value" style="font-size: 13px; color: rgba(255,255,255,0.6);">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                </div>
            @endforeach

            <div class="summary-divider"></div>

            <div class="summary-row" id="delivery-fee-row" style="display: none;">
                <span class="label">Ongkos Kirim</span>
                <span class="value" style="color: #e8c496;">Rp 10.000</span>
            </div>

            <div class="summary-total">
                <span class="label">Total Harga</span>
                <span class="value" id="summary-total-val">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <form action="{{ route('cart.checkout') }}" method="POST">
                @csrf
                
                <!-- Order Type Selection -->
                <div class="order-type-group">
                    <label class="group-title">Tipe Pesanan</label>
                    <div class="order-type-options">
                        <div class="order-type-card active" data-type="pickup">
                            <input type="radio" name="order_type" value="pickup" checked>
                            <span class="order-type-name">
                                <svg viewBox="0 0 24 24"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/></svg>
                                Ambil Sendiri
                            </span>
                            <span class="order-type-desc">Ambil di outlet Roastra</span>
                        </div>
                        <div class="order-type-card" data-type="delivery">
                            <input type="radio" name="order_type" value="delivery">
                            <span class="order-type-name">
                                <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                                Delivery
                            </span>
                            <span class="order-type-desc">Antar ke alamat Anda</span>
                        </div>
                    </div>
                </div>

                <!-- Delivery Address Info Box -->
                <div class="delivery-info-box" id="delivery-info-box" style="display: none;">
                    <div class="address-title">
                        <svg viewBox="0 0 24 24"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"/><circle cx="12" cy="10" r="3"/></svg>
                        Alamat Pengiriman
                    </div>
                    @if(auth()->user()->address)
                        <p>{{ auth()->user()->address }}</p>
                    @else
                        <p style="color: #ff6b6b; font-weight: 500;">
                            Alamat belum diatur! 
                            <a href="{{ route('profile.show') }}" style="color: #e8c496; text-decoration: underline;">Atur Alamat Sekarang</a>
                        </p>
                    @endif
                </div>

                <div class="summary-notes">
                    <label>Catatan Pesanan</label>
                    <textarea name="notes" placeholder="Contoh: Less sugar, extra ice, tanpa whipped cream..."></textarea>
                </div>
                <button type="submit" class="btn-checkout">
                    <svg viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    Buat Pesanan
                </button>
            </form>

            <a href="{{ route('menu.index') }}" class="continue-link">← Lanjut Belanja</a>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const orderTypeCards = document.querySelectorAll('.order-type-card');
                    const deliveryFeeRow = document.getElementById('delivery-fee-row');
                    const deliveryInfoBox = document.getElementById('delivery-info-box');
                    const totalValElement = document.getElementById('summary-total-val');
                    const baseTotal = {{ $total }};

                    orderTypeCards.forEach(card => {
                        card.addEventListener('click', function() {
                            // Remove active class from all
                            orderTypeCards.forEach(c => c.classList.remove('active'));
                            
                            // Add to clicked
                            this.classList.add('active');
                            
                            // Check radio button
                            const radio = this.querySelector('input[type="radio"]');
                            radio.checked = true;

                            // Toggle visibility and update total
                            if (radio.value === 'delivery') {
                                deliveryFeeRow.style.display = 'flex';
                                deliveryInfoBox.style.display = 'block';
                                const newTotal = baseTotal + 10000;
                                totalValElement.textContent = 'Rp ' + newTotal.toLocaleString('id-ID');
                            } else {
                                deliveryFeeRow.style.display = 'none';
                                deliveryInfoBox.style.display = 'none';
                                totalValElement.textContent = 'Rp ' + baseTotal.toLocaleString('id-ID');
                            }
                        });
                    });
                });
            </script>
        </div>
    </div>
@else
    <div class="empty-cart">
        <div class="empty-cart-icon">
            <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        </div>
        <h3>Keranjang Anda kosong</h3>
        <p>Belum ada produk kopi yang Anda tambahkan. Mulai jelajahi menu kami!</p>
        <a href="{{ route('menu.index') }}" class="btn btn-primary" style="padding: 14px 32px; border-radius: 14px; font-size: 15px;">Lihat Menu Kopi</a>
    </div>
@endif
@endsection
