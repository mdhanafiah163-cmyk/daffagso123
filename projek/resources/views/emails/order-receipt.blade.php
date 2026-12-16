<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#f7f5fc;font-family:'Segoe UI',Arial,sans-serif;color:#30284a">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f7f5fc;padding:28px 12px">
<tr><td align="center">

    <table width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%;background:#ffffff;border-radius:18px;overflow:hidden">

        <tr>
            <td style="background:#7653d6;padding:26px 30px;color:#ffffff">
                <div style="font-size:22px;font-weight:800">✦ PurpleSpace</div>
                <div style="margin-top:6px;font-size:14px;color:#eee8ff">
                    @if($order->payment_method === 'cod')
                        Konfirmasi pesanan COD
                    @else
                        Bukti transaksi pembayaran
                    @endif
                </div>
            </td>
        </tr>

        <tr>
            <td style="padding:28px 30px">
                <p style="margin:0 0 6px;font-size:16px">Halo, <strong>{{ $order->user->name }}</strong>!</p>

                @if($order->payment_method === 'cod')
                    <p style="margin:0 0 20px;color:#6d6588;line-height:1.7">
                        Pesananmu sudah kami terima. Siapkan uang tunai sebesar
                        <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                        saat paket tiba.
                    </p>
                @else
                    <p style="margin:0 0 20px;color:#6d6588;line-height:1.7">
                        Terima kasih, pembayaranmu sudah kami terima. Berikut bukti transaksimu.
                    </p>
                @endif

                <table width="100%" cellpadding="0" cellspacing="0" style="font-size:14px">
                    <tr>
                        <td style="padding:10px 0;color:#8a829e;border-bottom:1px solid #eeeaf5">Kode pesanan</td>
                        <td align="right" style="padding:10px 0;border-bottom:1px solid #eeeaf5"><strong>{{ $order->order_code }}</strong></td>
                    </tr>
                    <tr>
                        <td style="padding:10px 0;color:#8a829e;border-bottom:1px solid #eeeaf5">Tanggal pesanan</td>
                        <td align="right" style="padding:10px 0;border-bottom:1px solid #eeeaf5">{{ $order->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                    @if($order->paid_at)
                    <tr>
                        <td style="padding:10px 0;color:#8a829e;border-bottom:1px solid #eeeaf5">Dibayar pada</td>
                        <td align="right" style="padding:10px 0;border-bottom:1px solid #eeeaf5">{{ $order->paid_at->format('d M Y, H:i') }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding:10px 0;color:#8a829e;border-bottom:1px solid #eeeaf5">Metode pembayaran</td>
                        <td align="right" style="padding:10px 0;border-bottom:1px solid #eeeaf5">
                            @if($order->payment_method === 'cod') COD (bayar di tempat)
                            @elseif($order->payment_type) {{ strtoupper(str_replace('_', ' ', $order->payment_type)) }}
                            @else Online (Midtrans) @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:10px 0;color:#8a829e;border-bottom:1px solid #eeeaf5">Status</td>
                        <td align="right" style="padding:10px 0;border-bottom:1px solid #eeeaf5"><strong>{{ $order->status_label }}</strong></td>
                    </tr>
                </table>

                <h3 style="margin:26px 0 8px;font-size:15px">Rincian pesanan</h3>
                <table width="100%" cellpadding="0" cellspacing="0" style="font-size:14px">
                    <tr>
                        <td style="padding:10px 0;border-bottom:1px solid #eeeaf5">
                            {{ $order->product_name }}
                            <div style="color:#8a829e;font-size:12px">{{ $order->quantity }} × Rp {{ number_format($order->price, 0, ',', '.') }}</div>
                        </td>
                        <td align="right" style="padding:10px 0;border-bottom:1px solid #eeeaf5">
                            Rp {{ number_format($order->subtotal ?: $order->price * $order->quantity, 0, ',', '.') }}
                        </td>
                    </tr>
                    @if($order->courier)
                    <tr>
                        <td style="padding:10px 0;border-bottom:1px solid #eeeaf5">
                            Ongkir {{ strtoupper($order->courier) }} {{ $order->courier_service }}
                            @if($order->shipping_etd)
                                <div style="color:#8a829e;font-size:12px">Estimasi {{ $order->shipping_etd }}</div>
                            @endif
                        </td>
                        <td align="right" style="padding:10px 0;border-bottom:1px solid #eeeaf5">
                            Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding:14px 0;font-size:16px"><strong>Total</strong></td>
                        <td align="right" style="padding:14px 0;font-size:18px;color:#7653d6"><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                    </tr>
                </table>

                @if($order->recipient_name)
                <h3 style="margin:22px 0 8px;font-size:15px">Dikirim ke</h3>
                <p style="margin:0;font-size:14px;line-height:1.7;color:#6d6588">
                    <strong style="color:#30284a">{{ $order->recipient_name }}</strong> · {{ $order->recipient_phone }}<br>
                    {{ $order->shipping_address }}<br>
                    {{ $order->destination_label }}
                </p>
                @endif

                <p style="text-align:center;margin:30px 0 6px">
                    <a href="{{ route('orders.show', $order) }}"
                       style="display:inline-block;background:#7653d6;color:#ffffff;text-decoration:none;padding:13px 26px;border-radius:12px;font-size:14px">
                        Lihat detail pesanan
                    </a>
                </p>
            </td>
        </tr>

        <tr>
            <td style="padding:18px 30px;background:#faf8ff;color:#8a829e;font-size:12px;text-align:center">
                Email ini dikirim otomatis, mohon tidak membalas.<br>
                © {{ date('Y') }} PurpleSpace
            </td>
        </tr>
    </table>

</td></tr>
</table>
</body>
</html>