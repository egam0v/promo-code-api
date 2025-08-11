<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCodeUsage extends Model
{
    protected $fillable = [
        'promo_code_id',
        'customer_id',
        'usage_count',
    ];

    protected $casts = [
        'usage_count' => 'integer',
    ];

    public function promoCode()
    {
        return $this->belongsTo(PromoCode::class);
    }
}
