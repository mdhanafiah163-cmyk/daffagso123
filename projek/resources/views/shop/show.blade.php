@extends('layouts.public')

@section('content')
<link rel="stylesheet" href="{{ asset('css/shop.css') }}">

<div class="shop">
    <a href="{{ route('produk') }}" class="back">← Kembali ke produk</a>

    @if(session('success')) <div class="flash">{{ session('success') }}</div> @endif

    <div class="detail">
        <div class="pthumb">{{ strtoupper(mb_substr($product->nama, 0, 1)) }}</div>

        <div>
            <h1>{{ $product->nama }}</h1>

            <div class="meta">
                <span class="sku">SKU: {{ $product->sku }}</span>
                @if($product->stok <= 0)
                    <span class="stock stock-out">Stok habis</span>
                @elseif($product->stok <= 5)
                    <span class="stock stock-low">Sisa {{ $product->stok }}</span>
                @else
                    <span class="stock">Stok {{ $product->stok }}</span>
                @endif
            </div>

            <div class="pprice">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
            <p class="ddesc">{{ $product->deskripsi ?: 'Belum ada deskripsi untuk produk ini.' }}</p>

            @guest
                <a href="{{ route('login') }}" class="btn btn-ghost btn-block">🔒 Login untuk membeli</a>
            @else
                @if($product->stok <= 0)
                    <span class="btn btn-disabled btn-block">Stok habis</span>
                @elseif(auth()->user()->role === 'pembeli')
                    <a href="{{ route('checkout.create', $product) }}" class="btn btn-primary btn-block">🛒 Beli Sekarang</a>
                @else
                    <span class="btn btn-disabled btn-block">Akun admin tidak bisa membeli</span>
                @endif
            @endguest
        </div>
    </div>
</div>
@endsection