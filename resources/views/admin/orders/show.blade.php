@extends('layouts.admin')

@section('title', 'Detail Pesanan - Admin ROASTRA')

@section('content')
<div class="page-header">
    <div style="display: flex; align-items: center; gap: 16px;">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
            <svg viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Kembali
        </a>
        <h1>Detail Pesanan #{{ $order->order_number }}</h1>
    </div>
</div>

<div class="form-row">
    {{-- Kolom Kiri: Detail Pesanan & Item --}}
    <div style="display: flex; flex-direction: column; gap: 20px;">
        <div class="card">
            <h3 style="margin-bottom: 16px; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 12px; font-size: 15px; color: #d6d3d1;">Informasi Pelanggan</h3>
            <div style="display: grid; grid-template-columns: 110px 1fr; gap: 10px; font-size: 13.5px;">
                <div style="color: #78716c;">Nama</div>
                <div style="color: #d6d3d1;">{{ $order->user->name }}</div>
                <div style="color: #78716c;">Email</div>
                <div style="color: #d6d3d1;">{{ $order->user->email }}</div>
                <div style="color: #78716c;">No. HP</div>
                <div style="color: #d6d3d1;">{{ $order->user->phone ?? '-' }}</div>
                <div style="color: #78716c;">Tipe Pesanan</div>
                <div style="color: #e8c496; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                    @if($order->order_type === 'delivery')
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color: #b47a3c; flex-shrink: 0;">
                            <circle cx="6" cy="18" r="3"></circle>
                            <circle cx="18" cy="18" r="3"></circle>
                            <rect x="4" y="9" width="4" height="4" rx="0.5"></rect>
                            <path d="M6 18l4-5h7l1 5"></path>
                            <path d="M10 13h-3"></path>
                            <path d="M17 13l-1-7h3"></path>
                        </svg>
                        Delivery (Antar Kurir)
                    @else
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color: #8c8478; flex-shrink: 0;">
                            <path d="M17 8h1a4 4 0 1 1 0 8h-1"></path>
                            <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"></path>
                            <line x1="6" y1="2" x2="6" y2="4"></line>
                            <line x1="10" y1="2" x2="10" y2="4"></line>
                            <line x1="14" y1="2" x2="14" y2="4"></line>
                        </svg>
                        Ambil Sendiri (Pickup)
                    @endif
                </div>
                <div style="color: #78716c;">Alamat Profil</div>
                <div style="color: #d6d3d1;">{{ $order->user->address ?? '-' }}</div>
                @if($order->order_type === 'delivery')
                    <div style="color: #78716c; font-weight: 600;">Alamat Kirim</div>
                    <div style="color: #e8c496; font-weight: 600; line-height: 1.4;">{{ $order->delivery_address ?? $order->user->address ?? '-' }}</div>
                @endif
            </div>
            
            @if($order->notes)
            <div style="margin-top: 16px; padding: 12px; background: rgba(255,255,255,0.03); border-radius: 10px; border: 1px solid rgba(255,255,255,0.05);">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #78716c; margin-bottom: 6px;">Catatan Pesanan</div>
                <div style="font-size: 13.5px; color: #d6d3d1;">{{ $order->notes }}</div>
            </div>
            @endif
        </div>

        <div class="card">
            <h3 style="margin-bottom: 16px; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 12px; font-size: 15px; color: #d6d3d1;">Item Pesanan</h3>
            <table style="width: 100%; border-collapse: collapse;">
                @foreach($order->items as $item)
                <tr>
                    <td style="padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.04);">
                        <div style="font-weight: 500; color: #e7e5e4;">{{ $item->product->name }}</div>
                        <div style="font-size: 12px; color: #78716c; margin-top: 2px;">Rp {{ number_format($item->price, 0, ',', '.') }} × {{ $item->quantity }}</div>
                    </td>
                    <td style="padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.04); text-align: right; font-weight: 600; color: #d6d3d1;">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
                <tr>
                    <td style="padding: 12px 0 0 0; text-align: right; font-size: 13.5px; color: #78716c;">Subtotal Produk</td>
                    <td style="padding: 12px 0 0 0; text-align: right; font-size: 14.5px; font-weight: 600; color: #e7e5e4;">
                        Rp {{ number_format($order->total_price - $order->delivery_fee, 0, ',', '.') }}
                    </td>
                </tr>
                @if($order->order_type === 'delivery')
                <tr>
                    <td style="padding: 6px 0 0 0; text-align: right; font-size: 13.5px; color: #78716c;">Ongkos Kirim</td>
                    <td style="padding: 6px 0 0 0; text-align: right; font-size: 14.5px; font-weight: 600; color: #e7e5e4;">
                        Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}
                    </td>
                </tr>
                @endif
                <tr>
                    <td style="padding: 16px 0 0 0; text-align: right; font-size: 14px; color: #78716c; font-weight: 700;">Total Pembayaran</td>
                    <td style="padding: 16px 0 0 0; text-align: right; font-size: 20px; font-weight: 800; color: #d4a76a;">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- Kolom Kanan: Status & Pembayaran --}}
    <div style="display: flex; flex-direction: column; gap: 20px;">
        {{-- Card Update Status Pesanan --}}
        <div class="card">
            <h3 style="margin-bottom: 16px; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 12px; font-size: 15px; color: #d6d3d1;">Update Status Pesanan</h3>
            
            <div style="margin-bottom: 20px;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #78716c; margin-bottom: 6px;">Status Saat Ini</div>
                <span class="badge badge-{{ $order->status }}" style="font-size: 12px; padding: 5px 12px;">{{ $order->status_label }}</span>
            </div>

            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Ubah Status Menjadi</label>
                    <select name="status" class="form-control" required>
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                        <option value="dibayar" {{ $order->status == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                        <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ $order->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    Update Status
                </button>
            </form>
        </div>

        @if($order->order_type === 'delivery')
        {{-- Card Penugasan Kurir --}}
        <div class="card">
            <h3 style="margin-bottom: 16px; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 12px; font-size: 15px; color: #d6d3d1;">Penugasan Kurir Café</h3>
            
            <div style="margin-bottom: 16px; font-size: 13.5px;">
                <div style="color: #78716c; margin-bottom: 4px;">Kurir Saat Ini</div>
                @if($order->courier)
                    <div style="color: #e8c496; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color: #b47a3c; flex-shrink: 0;">
                            <circle cx="6" cy="18" r="3"></circle>
                            <circle cx="18" cy="18" r="3"></circle>
                            <rect x="4" y="9" width="4" height="4" rx="0.5"></rect>
                            <path d="M6 18l4-5h7l1 5"></path>
                            <path d="M10 13h-3"></path>
                            <path d="M17 13l-1-7h3"></path>
                        </svg>
                        {{ $order->courier->name }}
                    </div>
                    <div style="font-size: 12px; color: #78716c;">HP: {{ $order->courier->phone ?? '-' }}</div>
                @else
                    <span style="color: #ef4444; font-style: italic;">Belum Ditugaskan</span>
                @endif
            </div>

            <div style="margin-bottom: 20px; font-size: 13.5px;">
                <div style="color: #78716c; margin-bottom: 4px;">Status Pengiriman</div>
                <span class="badge" style="font-size: 11.5px; padding: 4px 10px; background: rgba(180, 120, 60, 0.15); border: 1px solid rgba(180, 120, 60, 0.25); color: #e8c496;">{{ $order->delivery_status_label ?? 'Menunggu Kurir' }}</span>
            </div>

            <form action="{{ route('admin.orders.assignCourier', $order) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Pilih Kurir Café</label>
                    <select name="courier_id" class="form-control" required>
                        <option value="" disabled selected>-- Pilih Kurir --</option>
                        @foreach($couriers as $courier)
                            <option value="{{ $courier->id }}" {{ ($order->courier_id == $courier->id) ? 'selected' : '' }}>
                                {{ $courier->name }} ({{ $courier->phone ?? 'Belum ada No. HP' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; background: linear-gradient(135deg, #b47a3c, #8b5e2f); border-color: #8b5e2f; margin-top: 10px;">
                    <svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke-width:2;"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                    Tugaskan Kurir
                </button>
            </form>
        </div>
        @endif

        {{-- Card Konfirmasi Pembayaran --}}
        <div class="card">
            <h3 style="margin-bottom: 16px; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 12px; font-size: 15px; color: #d6d3d1;">Bukti Pembayaran</h3>
            
            <div style="margin-bottom: 20px;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #78716c; margin-bottom: 6px;">Status Pembayaran</div>
                <span class="badge badge-{{ str_replace('_', '-', $order->payment_status) }}">{{ $order->payment_status_label }}</span>
            </div>

            @if($order->payment_proof)
                <div style="margin-bottom: 20px; border-radius: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,0.08);">
                    <a href="{{ Storage::url($order->payment_proof) }}" target="_blank">
                        <img src="{{ Storage::url($order->payment_proof) }}" alt="Bukti Pembayaran" style="width: 100%; display: block;">
                    </a>
                </div>

                @if($order->payment_status === 'menunggu_konfirmasi')
                    <form action="{{ route('admin.orders.confirmPayment', $order) }}" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        @csrf
                        @method('PUT')
                        <button type="submit" name="payment_action" value="confirm" class="btn btn-success" style="justify-content: center;">
                            <svg viewBox="0 0 24 24" style="width:14px;height:14px;"><polyline points="20 6 9 17 4 12"/></svg>
                            Konfirmasi
                        </button>
                        <button type="submit" name="payment_action" value="reject" class="btn btn-danger" style="justify-content: center;">
                            <svg viewBox="0 0 24 24" style="width:14px;height:14px;"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            Tolak
                        </button>
                    </form>
                @endif
            @else
                <div style="padding: 28px; text-align: center; background: rgba(255,255,255,0.02); border-radius: 12px; border: 1px solid rgba(255,255,255,0.04);">
                    <div style="width: 44px; height: 44px; margin: 0 auto 12px; background: rgba(255,255,255,0.04); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#57534e" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <div style="color: #57534e; font-size: 13px;">Belum ada bukti pembayaran yang diunggah.</div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
