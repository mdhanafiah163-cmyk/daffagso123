
<div class="form-group">
    <label>Nama Produk</label>

    <input type="text"
           name="nama"
           class="form-control"
           value="{{ old('nama', $product->nama ?? '') }}"
           placeholder="Masukkan nama produk">

    @error('nama')
        <div class="form-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Kode SKU</label>

    <input type="text"
           name="sku"
           class="form-control"
           value="{{ old('sku', $product->sku ?? '') }}"
           placeholder="Contoh: PRD001">

    @error('sku')
        <div class="form-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Deskripsi Produk</label>

    <textarea name="deskripsi"
              class="form-control"
              rows="4"
              placeholder="Tuliskan deskripsi produk">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>

    @error('deskripsi')
        <div class="form-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Harga Produk (Rp)</label>

    <input type="number"
           name="harga"
           class="form-control"
           value="{{ old('harga', $product->harga ?? '') }}"
           min="0"
           step="0.01"
           placeholder="Contoh: 50000">

    @error('harga')
        <div class="form-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Stok Produk</label>

    <input type="number"
           name="stok"
           class="form-control"
           value="{{ old('stok', $product->stok ?? 0) }}"
           min="0"
           placeholder="Masukkan jumlah stok">

    @error('stok')
        <div class="form-error">{{ $message }}</div>
    @enderror
</div>
