@extends('layouts.public')

@section('content')
<link rel="stylesheet" href="{{ asset('css/shop.css') }}">

<div class="shop">
    <h1>Semua Produk</h1>
    <p class="sub">Pilih produk favoritmu, lalu checkout dengan aman lewat Midtrans.</p>

    @if(session('success')) <div class="flash">{{ session('success') }}</div> @endif

    @if($products->count())
        <div class="grid">
            @foreach($products as $product)
                <article class="pcard">
                    <a href="{{ route('produk.detail', $product) }}" class="pthumb">
                        {{ strtoupper(mb_substr($product->nama, 0, 1)) }}
                    </a>

                    <div class="pbody">
                        @if($product->stok <= 0)
                            <span class="stock stock-out">Habis</span>
                        @elseif($product->stok <= 5)
                            <span class="stock stock-low">Sisa {{ $product->stok }}</span>
                        @else
                            <span class="stock">Stok {{ $product->stok }}</span>
                        @endif

                        <a href="{{ route('produk.detail', $product) }}" class="pname">{{ $product->nama }}</a>
                        <p class="pdesc">{{ \Illuminate\Support\Str::limit($product->deskripsi, 70) ?: 'Belum ada deskripsi.' }}</p>
                        <div class="pprice">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>

                        <div class="pfoot">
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
                </article>
            @endforeach
        </div>

        {{ $products->links('pagination::bootstrap-4') }}
    @else
        <div class="empty">Belum ada produk.</div>
    @endif
</div>
@endsection