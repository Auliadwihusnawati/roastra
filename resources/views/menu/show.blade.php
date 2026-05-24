@extends('layouts.pelanggan')

@section('title', $product->name . ' - ROASTRA')

@section('styles')
<style>
    .detail-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0;
        background: rgba(20, 16, 12, 0.8);
        border: 1px solid rgba(180, 120, 60, 0.12);
        border-radius: 24px;
        overflow: hidden;
        min-height: 520px;
    }

    .detail-image {
        position: relative;
        background: linear-gradient(145deg, rgba(180, 120, 60, 0.08), rgba(0,0,0,0.3));
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .detail-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .detail-image:hover img {
        transform: scale(1.04);
    }

    .detail-image .placeholder-icon {
        width: 120px;
        height: 120px;
        background: rgba(180, 120, 60, 0.08);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .detail-image .placeholder-icon svg {
        width: 56px;
        height: 56px;
        stroke: rgba(180, 120, 60, 0.3);
        fill: none;
        stroke-width: 1;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .detail-body {
        padding: 48px 44px;
        display: flex;
        flex-direction: column;
    }

    .detail-category {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 14px;
        background: rgba(180, 120, 60, 0.1);
        border: 1px solid rgba(180, 120, 60, 0.15);
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        color: #e8c496;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        width: fit-content;
        margin-bottom: 16px;
    }

    .detail-name {
        font-size: 32px;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 8px;
        letter-spacing: -0.3px;
    }

    .detail-price {
        font-size: 30px;
        font-weight: 800;
        background: linear-gradient(135deg, #e8c496, #b47a3c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 24px;
    }

    .detail-divider {
        height: 1px;
        background: linear-gradient(90deg, rgba(180,120,60,0.2), rgba(180,120,60,0.05), transparent);
        margin-bottom: 24px;
    }

    .detail-desc-label {
        font-size: 12px;
        font-weight: 600;
        color: rgba(255,255,255,0.35);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 10px;
    }

    .detail-desc {
        font-size: 15px;
        color: rgba(255,255,255,0.65);
        line-height: 1.8;
        margin-bottom: 28px;
    }

    .detail-meta {
        display: flex;
        gap: 20px;
        margin-bottom: 36px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 18px;
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 14px;
        font-size: 13px;
        color: rgba(255,255,255,0.6);
    }

    .meta-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .meta-dot.available {
        background: #22c55e;
        box-shadow: 0 0 8px rgba(34, 197, 94, 0.5);
    }

    .meta-dot.unavailable {
        background: #ef4444;
        box-shadow: 0 0 8px rgba(239, 68, 68, 0.5);
    }

    .meta-icon {
        width: 18px;
        height: 18px;
        stroke: #b47a3c;
        fill: none;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .detail-actions {
        margin-top: auto;
    }

    .add-form {
        display: flex;
        gap: 12px;
    }

    .qty-wrapper {
        position: relative;
        width: 120px;
    }

    .qty-input {
        width: 100%;
        height: 54px;
        text-align: center;
        font-size: 17px;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
        color: #fff;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(180, 120, 60, 0.2);
        border-radius: 14px;
        outline: none;
        transition: all 0.3s ease;
        -moz-appearance: textfield;
    }

    .qty-input::-webkit-outer-spin-button,
    .qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .qty-input:focus {
        border-color: rgba(180, 120, 60, 0.5);
        background: rgba(255,255,255,0.08);
        box-shadow: 0 0 0 3px rgba(180, 120, 60, 0.1);
    }

    .qty-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 28px;
        height: 28px;
        background: rgba(180, 120, 60, 0.15);
        border: none;
        border-radius: 8px;
        color: #e8c496;
        font-size: 18px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .qty-btn:hover {
        background: rgba(180, 120, 60, 0.3);
    }

    .qty-btn.minus { left: 8px; }
    .qty-btn.plus { right: 8px; }

    .btn-add-cart {
        flex: 1;
        height: 54px;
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
        letter-spacing: 0.3px;
    }

    .btn-add-cart::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.12), transparent);
        transition: left 0.5s ease;
    }

    .btn-add-cart:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(180, 120, 60, 0.4);
    }

    .btn-add-cart:hover::before {
        left: 100%;
    }

    .btn-add-cart svg {
        width: 20px;
        height: 20px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .btn-sold-out {
        width: 100%;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 14px;
        color: rgba(255,255,255,0.3);
        font-size: 15px;
        font-weight: 600;
        cursor: not-allowed;
        font-family: 'Inter', sans-serif;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 12px;
        color: rgba(255,255,255,0.6);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        margin-bottom: 28px;
    }

    .back-link:hover {
        background: rgba(180, 120, 60, 0.1);
        border-color: rgba(180, 120, 60, 0.2);
        color: #e8c496;
    }

    .back-link svg {
        width: 16px;
        height: 16px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    @media (max-width: 768px) {
        .detail-wrapper {
            grid-template-columns: 1fr;
        }

        .detail-image {
            min-height: 300px;
        }

        .detail-body {
            padding: 32px 24px;
        }

        .detail-name { font-size: 26px; }
        .detail-price { font-size: 24px; }
        .detail-meta { flex-direction: column; gap: 12px; }
        .add-form { flex-direction: column; }
        .qty-wrapper { width: 100%; }
    }
</style>
@endsection

@section('content')
<a href="{{ route('menu.index') }}" class="back-link">
    <svg viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
    Kembali ke Menu
</a>

<div class="detail-wrapper">
    <!-- Image Section -->
    <div class="detail-image">
        @if($product->image)
            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
        @else
            <div class="placeholder-icon">
                <svg viewBox="0 0 24 24"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
            </div>
        @endif
    </div>

    <!-- Detail Section -->
    <div class="detail-body">
        <div class="detail-category">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"/></svg>
            {{ $product->category_label }}
        </div>

        <h1 class="detail-name">{{ $product->name }}</h1>
        <div class="detail-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>

        <div class="detail-divider"></div>

        <div class="detail-desc-label">Deskripsi</div>
        <p class="detail-desc">{{ $product->description ?: 'Nikmati racikan premium dari barista ROASTRA. Dibuat dengan bahan pilihan untuk pengalaman rasa yang tak terlupakan.' }}</p>

        <div class="detail-meta">
            <div class="meta-item">
                <span class="meta-dot {{ $product->stock > 0 ? 'available' : 'unavailable' }}"></span>
                @if($product->stock > 0)
                    Stok tersedia: <strong style="color: #fff;">{{ $product->stock }}</strong>
                @else
                    Stok habis
                @endif
            </div>
            <div class="meta-item">
                <svg class="meta-icon" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Kualitas terjamin
            </div>
        </div>

        <div class="detail-actions">
            @if($product->stock > 0 && $product->is_available)
                <form action="{{ route('cart.add', $product) }}" method="POST" class="add-form">
                    @csrf
                    <div class="qty-wrapper">
                        <button type="button" class="qty-btn minus" onclick="changeQty(-1)">−</button>
                        <input type="number" name="quantity" id="qtyInput" value="1" min="1" max="{{ $product->stock }}" class="qty-input">
                        <button type="button" class="qty-btn plus" onclick="changeQty(1)">+</button>
                    </div>
                    <button type="submit" class="btn-add-cart">
                        <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        Tambah ke Keranjang
                    </button>
                </form>
            @else
                <button class="btn-sold-out" disabled>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                    &nbsp;Produk Tidak Tersedia
                </button>
            @endif
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function changeQty(delta) {
        const input = document.getElementById('qtyInput');
        let val = parseInt(input.value) || 1;
        val += delta;
        if (val < 1) val = 1;
        if (val > parseInt(input.max)) val = parseInt(input.max);
        input.value = val;
    }
</script>
@endsection
