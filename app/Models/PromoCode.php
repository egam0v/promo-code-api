<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromoCode extends Model
{
    protected $fillable = [
        'code',
        'promotion_id',
        'usage_limit',
        'used_count',
        'min_order_sum',
        'status',
    ];

    protected $casts = [
        'usage_limit' => 'integer',
        'used_count' => 'integer',
        'min_order_sum' => 'decimal:2',
    ];

    public function promotion(): BelongsTo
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
            if ($promoCode->used_count >= $promoCode->usage_limit && $promoCode->status === 'active') {
                $promoCode->updateQuietly(['status' => 'inactive']);
            }
        });
    }
}
