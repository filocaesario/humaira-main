<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Tambahkan ini
    protected $guarded = [];

    // Tambahkan relasi ini: Satu Order dimiliki oleh SATU Meja
    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    // Tambahkan relasi ini: Satu Order punya BANYAK OrderItem
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}