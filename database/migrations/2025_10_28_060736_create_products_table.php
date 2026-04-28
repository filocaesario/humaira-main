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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Ini adalah 'foreign key' yang menyambung ke tabel 'categories'
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');

            $table->string('name'); // Nama menu
            $table->text('description')->nullable(); // Deskripsi singkat
            $table->unsignedBigInteger('price'); // Harga (kita pakai integer, misal: 25000)
            $table->string('image')->nullable(); // Untuk menyimpan path/nama file foto
            $table->enum('stock_status', ['available', 'sold_out'])->default('available'); // Status ketersediaan
            $table->timestamps();
        });
    }  

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
