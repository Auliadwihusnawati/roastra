@extends('layouts.admin')

@section('title', 'Admin Dashboard - ROASTRA')

@section('content')
<div class="page-header">
    <h1>Dashboard</h1>
    <p>Ringkasan aktivitas toko Anda hari ini.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon-wrap amber">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
        </div>
        <div class="stat-value">{{ $totalPengguna }}</div>
        <div class="stat-label">Total Pelanggan</div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon-wrap emerald">
                <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            </div>
        </div>
        <div class="stat-value">{{ $totalProduk }}</div>
        <div class="stat-label">Total Produk</div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon-wrap blue">
                <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </div>
        </div>
        <div class="stat-value">{{ $pesananBaru }}</div>
        <div class="stat-label">Pesanan Baru (Pending)</div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon-wrap violet">
                <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
        </div>
        <div class="stat-value">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
        <div class="stat-label">Pendapatan</div>
    </div>
</div>

<div class="card" style="border: 1px solid rgba(196,137,62,0.12); background: linear-gradient(135deg, rgba(196,137,62,0.06) 0%, rgba(28,25,23,1) 100%);">
    <div style="display: flex; align-items: flex-start; gap: 16px;">
        <div style="width: 44px; height: 44px; background: rgba(196,137,62,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#d4a76a" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <div>
            <h2 style="font-size: 18px; font-weight: 700; color: #f5f5f4; margin-bottom: 6px;">Selamat datang, {{ $user->name }}</h2>
            <p style="color: #78716c; font-size: 13.5px; line-height: 1.6;">Anda login sebagai Administrator. Gunakan menu di sebelah kiri untuk mengelola aplikasi ROASTRA.</p>
            <span class="badge badge-admin" style="margin-top: 10px; display: inline-flex;">Admin</span>
        </div>
    </div>
</div>
@endsection
