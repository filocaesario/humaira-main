<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Promotion extends Model
{
    protected $guarded = [];

    protected $dates = ['start_date', 'end_date'];

    // Relations
    public function discount()
    {
        return $this->belongsTo(Discount::class);
    }

    // Scope for active promotions
    public function scopeActive($query)
    {
        return $query->where('active', true)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now());
    }
}
