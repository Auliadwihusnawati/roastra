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
                <div style="color: #78716c;">Alamat</div>
                <div style="color: #d6d3d1;">{{ $order->user->address ?? '-' }}</div>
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
                    <td style="padding: 16px 0 0 0; text-align: right; font-size: 14px; color: #78716c;">Total Pesanan</td>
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
