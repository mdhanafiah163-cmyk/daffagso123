<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('orders', function (Blueprint $table) {
        $table->string('payment_method')->default('midtrans'); // midtrans | cod
        $table->unsignedBigInteger('subtotal')->default(0);
        $table->unsignedBigInteger('shipping_cost')->default(0);
        $table->string('courier')->nullable();
        $table->string('courier_service')->nullable();
        $table->string('shipping_etd')->nullable();
        $table->string('recipient_name')->nullable();
        $table->string('recipient_phone')->nullable();
        $table->text('shipping_address')->nullable();
        $table->unsignedBigInteger('destination_id')->nullable();
        $table->string('destination_label')->nullable();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropColumn([
            'payment_method', 'subtotal', 'shipping_cost', 'courier', 'courier_service',
            'shipping_etd', 'recipient_name', 'recipient_phone', 'shipping_address',
            'destination_id', 'destination_label',
        ]);
    });
}
};
