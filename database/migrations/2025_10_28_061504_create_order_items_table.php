<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade'); // Terhubung ke Order mana
            $table->foreignId('product_id')->constrained('products'); // Menu apa yang dibeli
            $table->integer('quantity'); // Berapa banyak

            // PENTING: Menyimpan harga saat itu, jaga-jaga jika harga menu di masa depan berubah
            $table->unsignedBigInteger('price_at_purchase');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
