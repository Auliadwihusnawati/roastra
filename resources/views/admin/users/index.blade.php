@extends('layouts.admin')

@section('title', 'Kelola Pengguna - Admin ROASTRA')

@section('content')
<div class="page-header">
    <h1>Kelola Pengguna</h1>
    <p>Daftar semua pengguna terdaftar di ROASTRA.</p>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <form action="{{ route('admin.users.index') }}" method="GET" class="search-bar" style="margin-bottom: 0; width: 60%;">
            <input type="text" name="search" placeholder="Cari nama atau email..." value="{{ request('search') }}">
            <select name="role">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="pelanggan" {{ request('role') == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                <option value="kurir" {{ request('role') == 'kurir' ? 'selected' : '' }}>Kurir</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if(request()->hasAny(['search', 'role']))
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    @if($users->count() > 0)
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Role</th>
                        <th>Total Pesanan</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 34px; height: 34px; border-radius: 8px; background: linear-gradient(145deg, #c4893e, #6b4420); display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 13px; color: #fff; flex-shrink: 0;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <strong style="color: #f5f5f4;">{{ $user->name }}</strong>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? '-' }}</td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge badge-admin">Admin</span>
                                @elseif($user->role === 'kurir')
                                    <span class="badge badge-kurir" style="background: rgba(180, 120, 60, 0.15); border: 1px solid rgba(180, 120, 60, 0.25); color: #e8c496; font-size: 11px; font-weight: 700; padding: 4px 8px; border-radius: 20px;">Kurir</span>
                                @else
                                    <span class="badge badge-pelanggan">Pelanggan</span>
                                @endif
                            </td>
                            <td>{{ $user->orders_count }} pesanan</td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                @if($user->id !== auth()->id())
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <form action="{{ route('admin.users.updateRole', $user) }}" method="POST" style="margin-bottom: 0;">
                                            @csrf
                                            @method('PUT')
                                            <select name="role" onchange="this.form.submit()" style="font-size: 11.5px; padding: 4px 8px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.08); color: #fff; border-radius: 6px; cursor: pointer; outline: none; font-family: 'Inter', sans-serif;">
                                                <option value="pelanggan" {{ $user->role === 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                                                <option value="kurir" {{ $user->role === 'kurir' ? 'selected' : '' }}>Kurir</option>
                                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                            </select>
                                        </form>

                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengguna ini? Semua data pesanan pengguna ini akan ikut terhapus!');" style="margin-bottom: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" style="padding: 4px 10px; height: auto;">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span style="font-size: 11px; color: #57534e; font-weight: 500;">Anda</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $users->links('pagination::bootstrap-4') }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <h3>Tidak ada pengguna ditemukan</h3>
        </div>
    @endif
</div>
@endsection
