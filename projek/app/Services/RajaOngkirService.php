<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class RajaOngkirService
{
    private function client(): PendingRequest
    {
        return Http::baseUrl(rtrim(config('rajaongkir.base_url'), '/') . '/')
            ->withHeaders(['key' => config('rajaongkir.api_key')])
            ->acceptJson()
            ->timeout(15);
    }

    /** Cari kecamatan/kelurahan tujuan berdasarkan kata kunci. */
    public function searchDestination(string $keyword): array
    {
        $res = $this->client()->get('destination/domestic-destination', [
            'search' => $keyword,
            'limit'  => 10,
            'offset' => 0,
        ]);

        if (! $res->successful()) {
            throw new \RuntimeException('RajaOngkir ' . $res->status() . ': ' . $res->body());
        }

        return $res->json('data') ?? [];
    }

    /** Hitung ongkir dari toko ke tujuan. $weight dalam gram. */
    public function cost(int $destinationId, int $weight): array
    {
        $res = $this->client()->asForm()->post('calculate/domestic-cost', [
            'origin'      => config('rajaongkir.origin'),
            'destination' => $destinationId,
            'weight'      => max(1, $weight),
            'courier'     => config('rajaongkir.couriers'),
        ]);

        if (! $res->successful()) {
            throw new \RuntimeException('RajaOngkir ' . $res->status() . ': ' . $res->body());
        }

        return $res->json('data') ?? [];
    }
}