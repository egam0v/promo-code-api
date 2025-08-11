<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $fillable = ['code', 'promotion_id', 'usage_limit', 'used_count', 'min_order_sum', 'is_active'];

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function usages()
    {
        return $this->hasMany(PromoCodeUsage::class);
    }

    protected static function booted()
{
    static::updated(function ($promoCode) {
        if ($promoCode->used_count >= $promoCode->usage_limit && $promoCode->is_active) {
            $promoCode->updateQuietly(['is_active' => false]);
        }
    });
}

}
