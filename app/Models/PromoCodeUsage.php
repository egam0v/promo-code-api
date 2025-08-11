<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCodeUsage extends Model
{
    protected $fillable = ['promo_code_id', 'customer_id', 'order_id', 'used_at'];

    public $timestamps = false;

    public function promoCode()
    {
        return $this->belongsTo(PromoCode::class);
    }
}
