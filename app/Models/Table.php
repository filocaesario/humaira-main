<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    protected $guarded = [];
    // Tambahkan relasi ini: Satu Meja punya BANYAK Order
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
