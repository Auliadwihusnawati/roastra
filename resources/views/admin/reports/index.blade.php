@extends('layouts.admin')

@section('title', 'Laporan Penjualan - Admin ROASTRA')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-end;">
    <div>
        <h1>Laporan Penjualan</h1>
        <p>Ringkasan kinerja dan transaksi toko.</p>
    </div>
    
    <form action="{{ route('admin.reports.index') }}" method="GET" style="display: flex; gap: 8px;">
        <select name="period" class="form-control" style="width: auto; padding: 10px 16px; background: #1c1917; border: 1px solid rgba(255,255,255,0.08); border-radius: 10px; color: #e7e5e4; font-family: 'Inter', sans-serif; font-size: 13px; cursor: pointer; outline: none;" onchange="this.form.submit()">
            <option value="hari_ini" {{ $period == 'hari_ini' ? 'selected' : '' }}>Hari Ini</option>
            <option value="minggu_ini" {{ $period == 'minggu_ini' ? 'selected' : '' }}>Minggu Ini</option>
            <option value="bulan_ini" {{ $period == 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
        </select>
    </form>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon-wrap violet">
                <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
        </div>
        <div class="stat-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        <div class="stat-label">Total Pendapatan (Pesanan Selesai)</div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon-wrap blue">
                <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </div>
        </div>
        <div class="stat-value">{{ $totalPesanan }}</div>
        <div class="stat-label">Total Pesanan Dibuat</div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon-wrap emerald">
                <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
        </div>
        <div class="stat-value">{{ $pesananSelesai }}</div>
        <div class="stat-label">Pesanan Berhasil Diselesaikan</div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon-wrap amber">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
        </div>
        <div class="stat-value">{{ $totalPelanggan }}</div>
        <div class="stat-label">Pelanggan Baru Mendaftar</div>
    </div>
</div>

<div class="form-row">
    {{-- Top Products --}}
    <div class="card">
        <h3 style="margin-bottom: 20px; font-size: 15px; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 12px; color: #d6d3d1;">Kopi Terlaris</h3>
        
        @if($produkTerlaris->count() > 0)
            <div style="display: flex; flex-direction: column; gap: 14px;">
                @foreach($produkTerlaris as $index => $produk)
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div style="width: 24px; font-weight: 700; font-size: 13px; color: {{ $index === 0 ? '#d4a76a' : ($index === 1 ? '#a8a29e' : '#78716c') }}; text-align: center;">#{{ $index + 1 }}</div>
                        <div class="product-img" style="width: 38px; height: 38px; border-radius: 8px;">
                            @if($produk->image)
                                <img src="{{ Storage::url($produk->image) }}" alt="" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                            @else
                                <svg viewBox="0 0 24 24" style="width:18px;height:18px;"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"/></svg>
                            @endif
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; font-size: 13.5px; color: #e7e5e4;">{{ $produk->name }}</div>
                            <div style="font-size: 11.5px; color: #78716c;">{{ $produk->category_label }}</div>
                        </div>
                        <div style="font-weight: 700; font-size: 13px; color: #d4a76a;">
                            {{ $produk->total_terjual }} terjual
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="padding: 24px; text-align: center; color: #57534e; font-size: 13px;">
                Belum ada data penjualan.
            </div>
        @endif
    </div>

    {{-- Recent Transactions --}}
    <div class="card">
        <h3 style="margin-bottom: 20px; font-size: 15px; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 12px; color: #d6d3d1;">Transaksi Terbaru</h3>
        
        @if($transaksi->count() > 0)
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @foreach($transaksi->take(5) as $trx)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: rgba(255,255,255,0.02); border-radius: 10px; border: 1px solid rgba(255,255,255,0.04);">
                        <div>
                            <div style="font-weight: 600; font-size: 13.5px; color: #e7e5e4;">{{ $trx->order_number }}</div>
                            <div style="font-size: 11.5px; color: #78716c; margin-top: 2px;">{{ $trx->user->name }} · {{ $trx->created_at->diffForHumans() }}</div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-weight: 700; font-size: 13.5px; color: #d4a76a; margin-bottom: 4px;">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</div>
                            <span class="badge badge-{{ $trx->status }}" style="font-size: 10px;">{{ $trx->status_label }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($transaksi->total() > 5)
                <div style="margin-top: 16px; text-align: center;">
                    <a href="{{ route('admin.orders.index') }}" style="color: #c4893e; font-size: 13px; text-decoration: none; font-weight: 500; transition: color 0.2s;">Lihat Semua Pesanan &rarr;</a>
                </div>
            @endif
        @else
            <div style="padding: 24px; text-align: center; color: #57534e; font-size: 13px;">
                Belum ada transaksi di periode ini.
            </div>
        @endif
    </div>
</div>
@endsection
