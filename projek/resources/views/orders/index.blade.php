@extends('layouts.public')

@section('content')
<link rel="stylesheet" href="{{ asset('css/shop.css') }}">

<div class="shop">
    <h1>Riwayat Transaksi</h1>
    <p class="sub">Semua pesanan dan status pembayaranmu.</p>

    @if(session('success')) <div class="flash">{{ session('success') }}</div> @endif

    <div class="twrap">
        <table class="otable">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($orders as $order)
                <tr>
                    <td><strong>{{ $order->order_code }}</strong></td>
                    <td>{{ $order->product_name }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td><span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span></td>
                    <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-ghost" style="padding:8px 14px">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:40px;color:#8a829e">Belum ada transaksi.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $orders->links('pagination::bootstrap-4') }}
</div>
@endsection