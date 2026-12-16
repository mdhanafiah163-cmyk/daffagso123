<?php

namespace App\Services;

use App\Mail\OrderReceipt;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

class OrderNotifier
{
    /** Kirim bukti transaksi ke email pembeli. Gagal kirim tidak menghentikan proses lain. */
    public static function receipt(Order $order): void
    {
        try {
            $order->loadMissing('user');

            if (! $order->user || ! $order->user->email) {
                return;
            }

            Mail::to($order->user->email)->send(new OrderReceipt($order));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}