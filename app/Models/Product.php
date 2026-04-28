<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    // Relations
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function discounts()
    {
        return $this->hasMany(Discount::class);
    }

    // Accessor for average rating
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    // Get active discount for this product
    public function getActiveDiscount()
    {
        return $this->discounts()->active()->first();
    }

    // Calculate discounted price
    public function getDiscountedPriceAttribute()
    {
        $discount = $this->getActiveDiscount();
        if ($discount) {
            return $this->price - $discount->calculateDiscount($this->price);
        }
        return $this->price;
    }
}
