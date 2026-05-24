@extends('layouts.admin')

@section('title', 'Tambah Produk - Admin ROASTRA')

@section('content')
<div class="page-header">
    <h1>Tambah Produk Baru</h1>
    <p>Masukkan informasi detail untuk produk kopi baru.</p>
</div>

<div class="card" style="max-width: 800px;">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">Nama Produk <span style="color: #ef4444;">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category">Kategori <span style="color: #ef4444;">*</span></label>
                <select id="category" name="category" required>
                    <option value="">Pilih Kategori</option>
                    <option value="espresso" {{ old('category') == 'espresso' ? 'selected' : '' }}>Espresso</option>
                    <option value="manual_brew" {{ old('category') == 'manual_brew' ? 'selected' : '' }}>Manual Brew</option>
                    <option value="milk_based" {{ old('category') == 'milk_based' ? 'selected' : '' }}>Milk Based</option>
                    <option value="non_coffee" {{ old('category') == 'non_coffee' ? 'selected' : '' }}>Non Coffee</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="price">Harga (Rp) <span style="color: #ef4444;">*</span></label>
                <input type="number" id="price" name="price" value="{{ old('price') }}" required min="0">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="stock">Stok Awal <span style="color: #ef4444;">*</span></label>
                <input type="number" id="stock" name="stock" value="{{ old('stock', 0) }}" required min="0">
            </div>
            
            <div class="form-group">
                <label for="image">Gambar Produk</label>
                <input type="file" id="image" name="image" accept="image/*">
                <small style="color: #57534e; margin-top: 4px; display: block;">Format: JPG, PNG, WEBP (Max 2MB)</small>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
            <input type="checkbox" id="is_available" name="is_available" value="1" {{ old('is_available', true) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: #c4893e;">
            <label for="is_available" style="margin-bottom: 0;">Tersedia (Bisa dipesan)</label>
        </div>

        <div style="margin-top: 32px; display: flex; gap: 12px;">
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Simpan Produk
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
