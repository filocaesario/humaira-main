<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    // Tambahkan ini
    protected $guarded = [];

    // Tambahkan relasi ini: Satu OrderItem dimiliki oleh SATU Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Tambahkan relasi ini: Satu OrderItem merujuk ke SATU Produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}