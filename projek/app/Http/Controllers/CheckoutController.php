<?php

namespace App\Http\Controllers;


use App\Models\Order;
use App\Models\Product;
use App\Services\MidtransService;
use App\Services\RajaOngkirService;
use App\Services\OrderNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create(Product $product)
    {
        return view('checkout.create', compact('product'));
    }

    public function store(
        Request $request,
        Product $product,
        MidtransService $midtrans,
        RajaOngkirService $rajaongkir
    ) {
        $data = $request->validate([
            'quantity'          => ['required', 'integer', 'min:1'],
            'payment_method'    => ['required', 'in:cod,midtrans'],
            'recipient_name'    => ['required', 'string', 'max:100'],
            'recipient_phone'   => ['required', 'string', 'max:20'],
            'shipping_address'  => ['required', 'string', 'max:500'],
            'destination_id'    => ['required', 'integer'],
            'destination_label' => ['required', 'string', 'max:255'],
            'courier'           => ['required', 'string'],
            'courier_service'   => ['required', 'string'],
        ]);

        // 1. Hitung ulang ongkir di server (angka dari browser tidak dipercaya)
        try {
            $options = collect($rajaongkir->cost(
                (int) $data['destination_id'],
                $product->berat * $data['quantity']
            ));
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()
                ->withErrors(['courier' => 'Gagal menghitung ongkir, coba lagi.']);
        }

        $chosen = $options->first(fn ($o) =>
            strtolower($o['code']) === strtolower($data['courier'])
            && $o['service'] === $data['courier_service']
        );

        if (! $chosen) {
            return back()->withInput()
                ->withErrors(['courier' => 'Layanan kurir tidak tersedia, pilih ulang.']);
        }

        $shipping = (int) $chosen['cost'];

        // 2. Buat pesanan dan kurangi stok
        $order = DB::transaction(function () use ($data, $product, $request, $chosen, $shipping) {
            $p = Product::lockForUpdate()->findOrFail($product->id);

            if ($p->stok < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok tidak mencukupi (sisa ' . $p->stok . ').',
                ]);
            }

            $p->decrement('stok', $data['quantity']);

            $subtotal = (int) $p->harga * $data['quantity'];

            return Order::create([
                'user_id'           => $request->user()->id,
                'product_id'        => $p->id,
                'order_code'        => 'INV-' . now()->format('ymdHis') . '-' . Str::upper(Str::random(4)),
                'product_name'      => $p->nama,
                'price'             => (int) $p->harga,
                'quantity'          => $data['quantity'],
                'subtotal'          => $subtotal,
                'shipping_cost'     => $shipping,
                'total_amount'      => $subtotal + $shipping,
                'status'            => $data['payment_method'] === 'cod' ? 'cod' : 'pending',
                'payment_method'    => $data['payment_method'],
                'courier'           => strtolower($chosen['code']),
                'courier_service'   => $chosen['service'],
                'shipping_etd'      => $chosen['etd'] ?? null,
                'recipient_name'    => $data['recipient_name'],
                'recipient_phone'   => $data['recipient_phone'],
                'shipping_address'  => $data['shipping_address'],
                'destination_id'    => $data['destination_id'],
                'destination_label' => $data['destination_label'],
            ]);
        });

        // 3. COD selesai di sini
       // 3. COD selesai di sini
if ($order->payment_method === 'cod') {
    OrderNotifier::receipt($order);

    return redirect()->route('orders.show', $order)
        ->with('success', 'Pesanan COD berhasil dibuat. Siapkan uang tunai saat paket tiba.');
}

        // 4. Bayar online: minta Snap token
        try {
            $order->update(['snap_token' => $midtrans->createSnapToken($order)]);
        } catch (\Throwable $e) {
            report($e);
            $midtrans->applyStatus($order, ['transaction_status' => 'cancel']);

            $pesan = config('app.debug')
                ? 'Midtrans error: ' . $e->getMessage()
                : 'Gagal terhubung ke Midtrans, coba lagi.';

            return back()->withInput()->withErrors(['quantity' => $pesan]);
        }

        return redirect()->route('orders.show', $order);
    }
}