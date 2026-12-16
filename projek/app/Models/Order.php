<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'product_id', 'order_code', 'product_name', 'price', 'quantity',
        'subtotal', 'shipping_cost', 'total_amount', 'status', 'snap_token',
        'payment_type', 'payment_method', 'paid_at',
        'courier', 'courier_service', 'shipping_etd',
        'recipient_name', 'recipient_phone', 'shipping_address',
        'destination_id', 'destination_label',
    ];

    protected $casts = ['paid_at' => 'datetime'];

    public function getRouteKeyName(): string
    {
        return 'order_code';
    }

    public function getStatusLabelAttribute(): string
    {
        return [
            'pending'   => 'Menunggu Pembayaran',
            'cod'       => 'COD (Bayar di Tempat)',
            'paid'      => 'Lunas',
            'failed'    => 'Gagal',
            'expired'   => 'Kedaluwarsa',
            'cancelled' => 'Dibatalkan',
        ][$this->status] ?? $this->status;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}