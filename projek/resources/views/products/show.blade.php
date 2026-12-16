@extends('layouts.public')
@section('title', $product->nama . ' — PurpleSpace')

@section('content')
<div class="container">
    <a class="secondary" href="{{ route('produk') }}">← Kembali ke Produk</a>

    <div class="detail-box">
        <span class="sku">SKU: {{ $product->sku }}</span>
        <h1>{{ $product->nama }}</h1>
        <div class="price" style="font-size:28px">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>

        @if ($product->stok > 0)
            <span class="badge">Stok tersedia: {{ $product->stok }}</span>
        @else
            <span class="badge habis">Stok habis</span>
        @endif

        <h3 style="margin-top:24px">Deskripsi</h3>
        <p>{!! nl2br(e($product->deskripsi ?: 'Belum ada deskripsi.')) !!}</p>

        {{-- Pengunjung yang belum login: tombol Beli menuju halaman login --}}
       @guest
    <a href="{{ route('login') }}">Login untuk membeli</a>
@endguest
@auth
    @if(auth()->user()->role === 'pembeli')
        <a href="{{ route('checkout.create', $product) }}">Beli Sekarang</a>
    @endif
@endauth

        {{-- Pengguna yang sudah login --}}
        @auth
            <div class="actions" style="margin-top:24px">
                <form action="{{ route('products.destroy', $product) }}" method="POST"
                      onsubmit="return confirm('Hapus produk ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="secondary danger">Hapus</button>
                </form>
            </div>
        @endauth
    </div>
</div>
@endsection