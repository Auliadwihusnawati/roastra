@extends('layouts.admin')

@section('title', 'Kelola Produk - Admin ROASTRA')

@section('content')
<div class="page-header">
    <h1>Kelola Produk</h1>
    <p>Daftar semua produk kopi yang tersedia di ROASTRA.</p>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <form action="{{ route('admin.products.index') }}" method="GET" class="search-bar" style="margin-bottom: 0; width: 60%;">
            <input type="text" name="search" placeholder="Cari nama produk..." value="{{ request('search') }}">
            <select name="category">
                <option value="">Semua Kategori</option>
                <option value="espresso" {{ request('category') == 'espresso' ? 'selected' : '' }}>Espresso</option>
                <option value="manual_brew" {{ request('category') == 'manual_brew' ? 'selected' : '' }}>Manual Brew</option>
                <option value="milk_based" {{ request('category') == 'milk_based' ? 'selected' : '' }}>Milk Based</option>
                <option value="non_coffee" {{ request('category') == 'non_coffee' ? 'selected' : '' }}>Non Coffee</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if(request()->hasAny(['search', 'category']))
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Produk
        </a>
    </div>

    @if($products->count() > 0)
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="product-img">
                                @else
                                    <div class="product-img">
                                        <svg viewBox="0 0 24 24"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"/></svg>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong style="color: #f5f5f4;">{{ $product->name }}</strong>
                            </td>
                            <td>
                                <span class="badge badge-pelanggan">{{ $product->category_label }}</span>
                            </td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                @if($product->is_available)
                                    <span class="badge badge-selesai">Tersedia</span>
                                @else
                                    <span class="badge badge-dibatalkan">Kosong</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px;">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-secondary">
                                        <svg viewBox="0 0 24 24" style="width:13px;height:13px;"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <svg viewBox="0 0 24 24" style="width:13px;height:13px;"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $products->links('pagination::bootstrap-4') }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">
                <svg viewBox="0 0 24 24"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"/></svg>
            </div>
            <h3>Belum ada produk</h3>
            <p>Silakan tambah produk baru ke katalog menu.</p>
        </div>
    @endif
</div>
@endsection
