@extends('layouts.admin')

@section('title', 'Kelola Pesanan - Admin ROASTRA')

@section('content')
<div class="page-header">
    <h1>Kelola Pesanan</h1>
    <p>Daftar semua pesanan dari pelanggan.</p>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="search-bar" style="margin-bottom: 0; width: 100%; display: flex; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="search" placeholder="Cari No Pesanan atau Nama Pelanggan..." value="{{ request('search') }}" style="flex: 1; min-width: 200px;">
            <select name="status">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                <option value="dibayar" {{ request('status') == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
            <select name="order_type">
                <option value="">Semua Tipe</option>
                <option value="pickup" {{ request('order_type') == 'pickup' ? 'selected' : '' }}>Pickup (Ambil Sendiri)</option>
                <option value="delivery" {{ request('order_type') == 'delivery' ? 'selected' : '' }}>Delivery (Kurir)</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if(request()->hasAny(['search', 'status', 'order_type']))
                <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    @if($orders->count() > 0)
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No Pesanan</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Tipe</th>
                        <th>Total</th>
                        <th>Status Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><strong style="color: #f5f5f4;">{{ $order->order_number }}</strong></td>
                            <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>
                                @if($order->order_type === 'delivery')
                                    <span style="color: #e8c496; font-size: 13.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color: #b47a3c; flex-shrink: 0;">
                                            <circle cx="6" cy="18" r="3"></circle>
                                            <circle cx="18" cy="18" r="3"></circle>
                                            <rect x="4" y="9" width="4" height="4" rx="0.5"></rect>
                                            <path d="M6 18l4-5h7l1 5"></path>
                                            <path d="M10 13h-3"></path>
                                            <path d="M17 13l-1-7h3"></path>
                                        </svg>
                                        Delivery
                                    </span>
                                    @if($order->courier)
                                        <div style="font-size: 11px; color: #a8a29e; margin-top: 2px;">Kurir: {{ $order->courier->name }}</div>
                                    @else
                                        <div style="font-size: 11px; color: #ef4444; margin-top: 2px; font-weight: 500;">Belum ada kurir</div>
                                    @endif
                                @else
                                    <span style="color: #a8a29e; font-size: 13.5px; display: inline-flex; align-items: center; gap: 6px;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color: #8c8478; flex-shrink: 0;">
                                            <path d="M17 8h1a4 4 0 1 1 0 8h-1"></path>
                                            <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"></path>
                                            <line x1="6" y1="2" x2="6" y2="4"></line>
                                            <line x1="10" y1="2" x2="10" y2="4"></line>
                                            <line x1="14" y1="2" x2="14" y2="4"></line>
                                        </svg>
                                        Pickup
                                    </span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge badge-{{ str_replace('_', '-', $order->payment_status) }}">
                                    {{ $order->payment_status_label }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $order->status }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-secondary">
                                    <svg viewBox="0 0 24 24" style="width:13px;height:13px;"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $orders->links('pagination::bootstrap-4') }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">
                <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </div>
            <h3>Belum ada pesanan</h3>
            <p>Daftar pesanan akan muncul di sini saat pelanggan membuat pesanan baru.</p>
        </div>
    @endif
</div>
@endsection
