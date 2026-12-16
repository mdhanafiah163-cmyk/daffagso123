<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function createSnapToken(Order $order): string
    {
        $user = $order->user;

        $items = [[
            'id'       => (string) $order->product_id,
            'price'    => (int) $order->price,
            'quantity' => (int) $order->quantity,
            'name'     => Str::limit($order->product_name, 50, ''),
        ]];

        if ($order->shipping_cost > 0) {
            $items[] = [
                'id'       => 'ONGKIR',
                'price'    => (int) $order->shipping_cost,
                'quantity' => 1,
                'name'     => Str::limit('Ongkir ' . strtoupper($order->courier) . ' ' . $order->courier_service, 50, ''),
            ];
        }

        return Snap::getSnapToken([
            'transaction_details' => [
                'order_id'     => $order->order_code,
                'gross_amount' => (int) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email'      => $user->email,
                'phone'      => $order->recipient_phone,
            ],
            'item_details' => $items,
        ]);
    }

    /** Ambil status terbaru langsung dari Midtrans. */
    public function fetchStatus(string $orderCode): array
    {
        return json_decode(json_encode(Transaction::status($orderCode)), true);
    }

    /** Terjemahkan status Midtrans ke status pesanan, kembalikan stok bila gagal, kirim email bila lunas. */
    public function applyStatus(Order $order, array $payload): void
    {
        $t     = $payload['transaction_status'] ?? null;
        $fraud = $payload['fraud_status'] ?? null;

        $new = match ($t) {
            'settlement'      => 'paid',
            'capture'         => $fraud === 'challenge' ? 'pending' : 'paid',
            'deny', 'failure' => 'failed',
            'cancel'          => 'cancelled',
            'expire'          => 'expired',
            default           => 'pending',
        };

        $justPaid = false;

        DB::transaction(function () use ($order, $payload, $new, &$justPaid) {
            $o = Order::lockForUpdate()->find($order->id);

            if ($o->status !== 'pending') {
                return; // status akhir tidak diubah lagi
            }

            $o->payment_type = $payload['payment_type'] ?? $o->payment_type;

            if ($new === 'pending') {
                $o->save();
                return;
            }

            if ($new === 'paid') {
                $o->paid_at = now();
                $justPaid   = true;
            } elseif ($o->product_id) {
                Product::where('id', $o->product_id)->increment('stok', $o->quantity);
            }

            $o->status = $new;
            $o->save();
        });

        if ($justPaid) {
            OrderNotifier::receipt(Order::with('user')->find($order->id));
        }
    }
}