@extends('layouts.kurir')

@section('title', 'Dashboard Kurir - ROASTRA')

@section('content')
<div class="page-header">
    <h1>Dashboard Pengiriman</h1>
    <p>Selamat bekerja! Kelola dan antarkan pesanan kopi pelanggan ROASTRA.</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-label" style="margin-top:0;">Pengiriman Aktif</span>
            <div class="stat-icon-wrap amber">
                <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
        </div>
        <div class="stat-value">{{ $activeDeliveriesCount }}</div>
        <div class="stat-label">Menunggu & sedang diantar</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-label" style="margin-top:0;">Terkirim Hari Ini</span>
            <div class="stat-icon-wrap emerald">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
        </div>
        <div class="stat-value">{{ $todayDeliveriesCount }}</div>
        <div class="stat-label">Berhasil diantar hari ini</div>
    </div>
</div>

<!-- Main Table Card -->
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <h3 style="font-size: 16px; font-weight: 700; color: #fff;">Daftar Tugas Pengantaran</h3>
        
        <form action="{{ route('courier.dashboard') }}" method="GET" class="search-bar" style="margin-bottom: 0;">
            <select name="delivery_status" onchange="this.form.submit()" style="background-color: rgba(255,255,255,0.04); color: #fff; border: 1px solid rgba(255,255,255,0.08); padding: 8px 16px; border-radius: 8px; font-size: 13px;">
                <option value="">Semua Status Pengiriman</option>
                <option value="menunggu_kurir" {{ request('delivery_status') == 'menunggu_kurir' ? 'selected' : '' }}>Menunggu Kurir</option>
                <option value="sedang_diantar" {{ request('delivery_status') == 'sedang_diantar' ? 'selected' : '' }}>Sedang Diantar</option>
                <option value="terkirim" {{ request('delivery_status') == 'terkirim' ? 'selected' : '' }}>Terkirim</option>
            </select>
            @if(request()->filled('delivery_status'))
                <a href="{{ route('courier.dashboard') }}" class="btn btn-secondary btn-sm" style="height: 34px;">Reset</a>
            @endif
        </form>
    </div>

    @if($orders->count() > 0)
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No Pesanan</th>
                        <th>Pelanggan / HP</th>
                        <th>Alamat Pengiriman</th>
                        <th>Detail Item</th>
                        <th>Status</th>
                        <th>Aksi Pengantaran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>
                                <strong style="color: #f5f5f4; display: block;">{{ $order->order_number }}</strong>
                                <span style="font-size: 11px; color: #78716c;">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #e7e5e4;">{{ $order->user->name }}</div>
                                @if($order->user->phone)
                                    <a href="tel:{{ $order->user->phone }}" style="font-size: 12px; color: #d4a76a; text-decoration: underline;">
                                        {{ $order->user->phone }}
                                    </a>
                                @else
                                    <span style="font-size: 11px; color: #78716c;">Tidak ada No. HP</span>
                                @endif
                            </td>
                            <td style="max-width: 250px; line-height: 1.4;">
                                <span style="font-size: 13px;">{{ $order->delivery_address ?? $order->user->address ?? '-' }}</span>
                            </td>
                            <td style="font-size: 12px; line-height: 1.4;">
                                <ul style="list-style: none; padding: 0; margin: 0; color: #a8a29e;">
                                    @foreach($order->items as $item)
                                        <li>{{ $item->product->name }} (×{{ $item->quantity }})</li>
                                    @endforeach
                                </ul>
                                @if($order->notes)
                                    <div style="margin-top: 6px; padding: 4px 8px; background: rgba(180,120,60,0.05); border-left: 2px solid #b47a3c; font-style: italic; font-size: 11px; color: #e8c496;">
                                        Note: {{ $order->notes }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($order->delivery_status === 'menunggu_kurir')
                                    <span class="badge badge-pending">Menunggu Kurir</span>
                                @elseif($order->delivery_status === 'sedang_diantar')
                                    <span class="badge" style="background: rgba(167, 139, 250, 0.1); color: #c4b5fd;">Sedang Diantar</span>
                                @elseif($order->delivery_status === 'terkirim')
                                    <span class="badge badge-selesai">Terkirim</span>
                                @else
                                    <span class="badge badge-belum_bayar">{{ $order->delivery_status ?? '-' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($order->delivery_status === 'menunggu_kurir')
                                    <form action="{{ route('courier.orders.updateDeliveryStatus', $order) }}" method="POST" onsubmit="return confirm('Mulai proses pengantaran pesanan {{ $order->order_number }}?');">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="delivery_status" value="sedang_diantar">
                                        <button type="submit" class="btn btn-sm btn-primary" style="background: linear-gradient(135deg, #b47a3c, #8b5e2f); display: inline-flex; align-items: center; gap: 6px; justify-content: center;">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="6" cy="18" r="3"></circle>
                                                <circle cx="18" cy="18" r="3"></circle>
                                                <rect x="4" y="9" width="4" height="4" rx="0.5"></rect>
                                                <path d="M6 18l4-5h7l1 5"></path>
                                                <path d="M10 13h-3"></path>
                                                <path d="M17 13l-1-7h3"></path>
                                            </svg>
                                            Ambil & Antar
                                        </button>
                                    </form>
                                @elseif($order->delivery_status === 'sedang_diantar')
                                    <form action="{{ route('courier.orders.updateDeliveryStatus', $order) }}" method="POST" onsubmit="return confirm('Selesaikan pengantaran pesanan {{ $order->order_number }}?');">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="delivery_status" value="terkirim">
                                        <button type="submit" class="btn btn-sm btn-success" style="display: inline-flex; align-items: center; gap: 6px; justify-content: center;">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                            Selesai Diantar
                                        </button>
                                    </form>
                                @elseif($order->delivery_status === 'terkirim')
                                    <span style="font-size: 12px; color: #78716c; font-weight: 500;">
                                        Selesai pada: <br> {{ $order->delivered_at ? $order->delivered_at->format('d M, H:i') : '-' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination" style="margin-top: 24px;">
            {{ $orders->links('pagination::bootstrap-4') }}
        </div>
    @else
        <div class="empty-state" style="padding: 60px 20px;">
            <div class="empty-icon" style="width: 60px; height: 60px; background: rgba(255,255,255,0.03); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#57534e" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <h3>Tidak ada tugas pengiriman</h3>
            <p>Belum ada pesanan yang di-assign ke Anda saat ini.</p>
        </div>
    @endif
</div>
@endsection
