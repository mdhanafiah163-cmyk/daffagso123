@php $cls = ($block ?? false) ? 'btn-block' : ''; @endphp

@guest
    <a href="{{ route('login') }}" class="btn btn-ghost {{ $cls }}">🔒 Login untuk membeli</a>
@else
    @if($product->stok <= 0)
        <span class="btn btn-disabled {{ $cls }}">Stok habis</span>
    @elseif(auth()->user()->role === 'pembeli')
        <a href="{{ route('checkout.create', $product) }}" class="btn btn-primary {{ $cls }}">🛒 Beli Sekarang</a>
    @else
        <span class="btn btn-disabled {{ $cls }}">Akun admin tidak bisa membeli</span>
    @endif
@endguest