@php
    $layout = 'layouts.pelanggan';
    $isInternal = false;
    if(auth()->check()) {
        if(auth()->user()->role === 'admin') { $layout = 'layouts.admin'; $isInternal = true; }
        elseif(auth()->user()->role === 'kurir') { $layout = 'layouts.kurir'; $isInternal = true; }
    }
@endphp
@extends($layout)

@section('title', 'Profil Saya - ROASTRA')

@section('styles')
<style>
    .profile-container {
        max-width: 960px;
        margin: 0 auto;
    }

    /* Profile Header — pelanggan (large) */
    .profile-header-card {
        text-align: center;
        background: linear-gradient(135deg, rgba(180, 120, 60, 0.1) 0%, rgba(20, 16, 12, 0.8) 50%, rgba(10, 10, 10, 0.95) 100%);
        border: 1px solid rgba(180, 120, 60, 0.15);
        border-radius: 28px;
        padding: 48px;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 16px 36px rgba(0,0,0,0.4);
    }

    .profile-avatar {
        width: 108px;
        height: 108px;
        background: linear-gradient(135deg, #b47a3c, #6b4420);
        border: 4px solid rgba(180, 120, 60, 0.25);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        font-weight: 800;
        color: #fff;
        margin: 0 auto 24px;
        box-shadow: 0 8px 24px rgba(180, 120, 60, 0.3);
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        transition: all 0.4s ease;
    }

    .profile-header-card:hover .profile-avatar {
        transform: scale(1.04);
        border-color: rgba(180, 120, 60, 0.5);
        box-shadow: 0 12px 30px rgba(180, 120, 60, 0.4);
    }

    .profile-name {
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -0.5px;
        color: #fff;
        margin-bottom: 8px;
    }

    .profile-member-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(180, 120, 60, 0.08);
        border: 1px solid rgba(180, 120, 60, 0.15);
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        color: #e8c496;
    }

    /* Grid layout for Forms */
    .profile-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 32px;
        align-items: start;
    }

    .profile-card-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 24px;
        color: #fff;
        border-bottom: 1px solid rgba(180, 120, 60, 0.1);
        padding-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .profile-card-title svg {
        color: #b47a3c;
    }

    /* Form Icons helper */
    .input-wrapper {
        position: relative;
    }

    .input-wrapper input,
    .input-wrapper textarea {
        padding-left: 44px !important;
    }

    .input-icon {
        position: absolute;
        left: 16px;
        top: 14px;
        color: rgba(255,255,255,0.25);
        pointer-events: none;
        transition: color 0.3s ease;
    }

    .input-wrapper textarea ~ .input-icon {
        top: 16px;
    }

    .form-group input:focus ~ .input-icon,
    .form-group textarea:focus ~ .input-icon {
        color: #e8c496;
    }

    /* ── Compact mode for Admin / Kurir ── */
    .compact-profile .profile-header-card {
        display: flex;
        align-items: center;
        gap: 20px;
        text-align: left;
        padding: 20px 28px;
        margin-bottom: 24px;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.25);
    }

    .compact-profile .profile-avatar {
        width: 56px;
        height: 56px;
        font-size: 22px;
        margin: 0;
        border-width: 3px;
        box-shadow: 0 4px 12px rgba(180, 120, 60, 0.25);
        flex-shrink: 0;
    }

    .compact-profile .profile-header-info {
        flex: 1;
        min-width: 0;
    }

    .compact-profile .profile-name {
        font-size: 20px;
        margin-bottom: 4px;
    }

    .compact-profile .profile-member-badge {
        font-size: 10px;
        padding: 3px 10px;
    }

    .compact-profile .profile-grid {
        gap: 20px;
    }

    .compact-profile .profile-card-title {
        font-size: 15px;
        margin-bottom: 16px;
        padding-bottom: 10px;
    }

    .compact-profile .form-group {
        margin-bottom: 14px;
    }

    .compact-profile .form-group label {
        margin-bottom: 4px;
        font-size: 11.5px;
    }

    .compact-profile .form-group input,
    .compact-profile .form-group textarea {
        padding: 9px 14px 9px 40px !important;
        font-size: 13px;
    }

    .compact-profile .input-icon {
        top: 11px;
        left: 14px;
    }

    .compact-profile .form-group textarea {
        min-height: 60px;
        resize: none;
    }

    .compact-profile .card {
        padding: 20px;
    }

    @media (max-width: 992px) {
        .profile-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="profile-container {{ $isInternal ? 'compact-profile' : '' }}">
    
    <!-- Header Profil -->
    <div class="profile-header-card">
        <div class="profile-avatar">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div class="profile-header-info">
            <h1 class="profile-name">{{ $user->name }}</h1>
            <div class="profile-member-badge">
                ☕ {{ $isInternal ? ucfirst($user->role) . ' · ' : 'Anggota ' }}Sejak {{ $user->created_at->format('F Y') }}
            </div>
        </div>
    </div>

    <div class="profile-grid">
        <!-- Kolom Kiri: Form Data Diri -->
        <div class="card">
            <h3 class="profile-card-title">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Informasi Data Diri
            </h3>
            
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <div class="input-wrapper">
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required placeholder="Masukkan nama lengkap">
                            <span class="input-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Alamat Email</label>
                        <div class="input-wrapper">
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required placeholder="nama@email.com">
                            <span class="input-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Nomor Handphone</label>
                    <div class="input-wrapper">
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 08123456789">
                        <span class="input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        </span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap Pengiriman</label>
                    <div class="input-wrapper">
                        <textarea name="address" rows="{{ $isInternal ? '2' : '4' }}" placeholder="Masukkan alamat lengkap pengiriman untuk mempercepat pesanan">{{ old('address', $user->address) }}</textarea>
                        <span class="input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </span>
                    </div>
                </div>

                <div style="text-align: right; margin-top: {{ $isInternal ? '12px' : '24px' }};">
                    <button type="submit" class="btn btn-primary" style="padding: {{ $isInternal ? '10px 20px' : '12px 24px' }};">Simpan Perubahan</button>
                </div>
            </form>
        </div>

        <!-- Kolom Kanan: Form Ubah Password -->
        <div class="card">
            <h3 class="profile-card-title">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Ubah Kata Sandi
            </h3>
            
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Kata Sandi Saat Ini</label>
                    <div class="input-wrapper">
                        <input type="password" name="current_password" required placeholder="Masukkan kata sandi saat ini">
                        <span class="input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Kata Sandi Baru</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter">
                        <span class="input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Ulangi Kata Sandi Baru</label>
                    <div class="input-wrapper">
                        <input type="password" name="password_confirmation" required minlength="8" placeholder="Konfirmasi kata sandi baru">
                        <span class="input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </span>
                    </div>
                </div>

                <div style="text-align: right; margin-top: {{ $isInternal ? '12px' : '32px' }};">
                    <button type="submit" class="btn btn-secondary" style="padding: {{ $isInternal ? '10px 20px' : '12px 24px' }};">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
