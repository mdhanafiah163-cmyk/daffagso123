<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        return view('orders.show', compact('order'));
    }

    public function sync(Request $request, Order $order, MidtransService $midtrans)
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        try {
            $midtrans->applyStatus($order, $midtrans->fetchStatus($order->order_code));
        } catch (\Throwable $e) {
            return back()->with('success', 'Belum ada data pembayaran dari Midtrans.');
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Status pesanan diperbarui.');
    }
}