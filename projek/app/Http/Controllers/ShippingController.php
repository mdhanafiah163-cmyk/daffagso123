<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\RajaOngkirService;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function search(Request $request, RajaOngkirService $ro)
    {
        $q = trim((string) $request->query('q', ''));

        if (mb_strlen($q) < 3) {
            return response()->json([]);
        }

        try {
            $data = $ro->searchDestination($q);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['error' => 'Gagal mengambil data lokasi.'], 502);
        }

        return response()->json(
            collect($data)->map(fn ($d) => [
                'id'    => $d['id'],
                'label' => $d['label']
                    ?? trim(($d['subdistrict_name'] ?? '') . ', ' . ($d['district_name'] ?? '') . ', ' . ($d['city_name'] ?? '')),
            ])->values()
        );
    }

    public function cost(Request $request, RajaOngkirService $ro)
    {
        $v = $request->validate([
            'product_id'     => ['required', 'exists:products,id'],
            'quantity'       => ['required', 'integer', 'min:1'],
            'destination_id' => ['required', 'integer'],
        ]);

        $product = Product::findOrFail($v['product_id']);
        $weight  = $product->berat * $v['quantity'];

        try {
            $options = $ro->cost((int) $v['destination_id'], $weight);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['error' => 'Gagal menghitung ongkir.'], 502);
        }

        return response()->json(
            collect($options)->map(fn ($o) => [
                'courier'      => strtolower($o['code']),
                'courier_name' => $o['name'],
                'service'      => $o['service'],
                'description'  => $o['description'] ?? '',
                'cost'         => (int) $o['cost'],
                'etd'          => $o['etd'] ?? '',
            ])->sortBy('cost')->values()
        );
    }
}