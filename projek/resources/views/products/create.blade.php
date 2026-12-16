@extends('layouts.dashboard')

@section('title', 'Tambah Produk')
@section('heading', 'Tambah Produk')

@section('content')
<section class="content-panel">
    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="nama">Nama Produk</label>
            <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama') }}" required>
            @error('nama') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="sku">SKU</label>
            <input type="text" id="sku" name="sku" class="form-control" value="{{ old('sku') }}" required>
            @error('sku') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="harga">Harga (Rp), angka saja tanpa titik</label>
            <input type="number" id="harga" name="harga" class="form-control" min="0" step="1" value="{{ old('harga') }}" required>
            @error('harga') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" class="form-control" min="0" step="1" value="{{ old('stok', 0) }}" required>
            @error('stok') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="berat">Berat (gram)</label>
            <input type="number" id="berat" name="berat" class="form-control" min="1" step="1" value="{{ old('berat', 500) }}" required>
            @error('berat') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn-submit">Simpan Produk</button>
        <a href="{{ route('products.index') }}" class="btn-cancel">Batal</a>
    </form>
</section>
@endsection