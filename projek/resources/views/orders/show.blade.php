@extends('layouts.public')

@section('content')
<link rel="stylesheet" href="{{ asset('css/shop.css') }}">

<div class="shop">
    <a href="{{ route('orders.index') }}" class="back">← Riwayat transaksi</a>
    <h1>Pesanan {{ $order->order_code }}</h1>
    <p class="sub">
        <span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span>
    </p>

    @if(session('success')) <div class="flash">{{ session('success') }}</div> @endif

    <div class="panel" style="max-width:560px">
        <h3>Rincian</h3>

        <div class="row"><span>Produk</span><strong>{{ $order->product_name }}</strong></div>
        <div class="row"><span>Harga satuan</span><span>Rp {{ number_format($order->price, 0, ',', '.') }}</span></div>
        <div class="row"><span>Jumlah</span><span>{{ $order->quantity }}</span></div>

        @if($order->payment_type)
            <div class="row">
                <span>Metode bayar</span>
                <span>{{ strtoupper(str_replace('_', ' ', $order->payment_type)) }}</span>
            </div>
        @endif

        @if($order->paid_at)
            <div class="row">
                <span>Dibayar</span>
                <span>{{ $order->paid_at->format('d M Y, H:i') }}</span>
            </div>
        @endif

        <div class="row row-total">
            <span>Total</span>
            <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>

        <div class="actions">
            @if($order->status === 'pending' && $order->snap_token)
                <button type="button" id="pay-button" class="btn btn-primary">💳 Bayar Sekarang</button>
            @endif

            <form id="sync-form" action="{{ route('orders.sync', $order) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-ghost">🔄 Cek Status Pembayaran</button>
            </form>
        </div>
    </div>
</div>

@if($order->status === 'pending' && $order->snap_token)
<script src="{{ config('midtrans.is_production')
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    const syncForm = document.getElementById('sync-form');

    document.getElementById('pay-button').addEventListener('click', function () {
        window.snap.pay(@json($order->snap_token), {
            onSuccess: function () { syncForm.submit(); },
            onPending: function () { syncForm.submit(); },
            onError:   function () { syncForm.submit(); },
            onClose:   function () {}
        });
    });
</script>
@endif
@endsection