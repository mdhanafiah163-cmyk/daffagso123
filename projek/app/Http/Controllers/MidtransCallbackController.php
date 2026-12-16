<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class MidtransCallbackController extends Controller
{
    public function __invoke(Request $request, MidtransService $midtrans)
    {
        $p = $request->all();

        $expected = hash('sha512',
            ($p['order_id'] ?? '') . ($p['status_code'] ?? '') .
            ($p['gross_amount'] ?? '') . config('midtrans.server_key')
        );

        if (! hash_equals($expected, $p['signature_key'] ?? '')) {
            abort(403, 'Signature tidak valid');
        }

        $order = Order::where('order_code', $p['order_id'])->first();

        if ($order) {
            $midtrans->applyStatus($order, $p);
        }

        return response()->json(['ok' => true]);
    }
}