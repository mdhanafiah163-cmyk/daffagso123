@extends('layouts.public')
@section('title', 'Produk — PurpleSpace')

@section('content')
<div class="container">
    <div class="top-bar">
        <div>
            <h1>Produk Kami</h1>
            <p>Pilih produk yang kamu butuhkan.</p>
        </div>

        @auth
            <a class="btn" href="{{ route('products.create') }}">+ Tambah Produk</a>
        @endauth
    </div>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if ($products->count())
        <div class="grid">
            @foreach ($products as $product)
                <div class="card">
                    <span class="sku">{{ $product->sku }}</span>
                    <h3>{{ $product->nama }}</h3>
                    <div class="price">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                    <p class="desc">{{ \Illuminate\Support\Str::limit($product->deskripsi, 80) }}</p>

                    <div style="margin-bottom:14px">
                        @if ($product->stok > 0)
                            <span class="badge">Stok: {{ $product->stok }}</span>
                        @else
                            <span class="badge habis">Stok habis</span>
                        @endif
                    </div>

                    <div class="actions">
                        <a class="btn sm" href="{{ route('produk.detail', $product) }}">Lihat Detail</a>

                        @auth
                            <form action="{{ route('products.destroy', $product) }}" method="POST"
                                  onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="secondary sm danger">Hapus</button>
                            </form>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination">{{ $products->links() }}</div>
    @else
        <div class="empty">
            <p>Belum ada produk.</p>
            @auth
                <a class="btn" href="{{ route('products.create') }}">+ Tambah Produk Pertama</a>
            @endauth
        </div>
    @endif
</div>
@endsection