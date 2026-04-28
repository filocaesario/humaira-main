<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Discount extends Model
{
    protected $guarded = [];

    protected $dates = ['start_date', 'end_date'];

    // Relations
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function promotions()
    {
        return $this->hasMany(Promotion::class);
    }

    // Scope for active discounts
    public function scopeActive($query)
    {
        return $query->where('active', true)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now());
    }

    // Calculate discount amount
    public function calculateDiscount($price)
    {
        if ($this->type === 'percentage') {
            return $price * ($this->value / 100);
        } else {
            return min($this->value, $price); // Fixed amount, not exceeding price
        }
    }
}
