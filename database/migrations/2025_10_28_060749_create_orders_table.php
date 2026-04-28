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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('table_id')->constrained('tables'); // Meja mana yang pesan
            $table->string('order_code')->unique()->nullable(); // Kode unik pesanan (misal: KAFE-101)
            $table->unsignedBigInteger('total_price'); // Total harga final
            // Status pembayaran (sesuai alur kita)
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            // Status pesanan di dapur
            $table->enum('order_status', ['new', 'processing', 'completed', 'cancelled'])->default('new');
            $table->enum('payment_method', ['cash', 'online', 'unpaid'])->default('unpaid'); // Metode bayarnya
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
