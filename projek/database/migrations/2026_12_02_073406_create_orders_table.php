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
        Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
        $table->string('order_code')->unique();
        $table->string('product_name');          // snapshot, aman kalau produk dihapus admin
        $table->unsignedBigInteger('price');     // snapshot harga satuan
        $table->unsignedInteger('quantity');
        $table->unsignedBigInteger('total_amount');
        $table->string('status')->default('pending'); // pending|paid|failed|expired|cancelled
        $table->string('snap_token')->nullable();
        $table->string('payment_type')->nullable();
        $table->timestamp('paid_at')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
