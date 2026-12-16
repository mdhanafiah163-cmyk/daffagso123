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
            @include('shop._buy', ['product' => $product, 'block' => true])
        </div>
    </div>
</article>