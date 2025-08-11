<?php
namespace App\Services;

use App\Models\PromoCode;
use App\Models\PromoCodeUsage;
use Illuminate\Support\Facades\DB;
use Exception;

class PromoCodeService
{
    public function validatePromoCode(string $code, int $customerId, float $orderTotal): bool
    {
        $promoCode = PromoCode::with('promotion')->where('code', $code)->where('is_active', true)->first();

        if (!$promoCode) {
            throw new Exception("Promo code not found or inactive.");
        }

        $promotion = $promoCode->promotion;

        $today = now()->toDateString();

        if (!$promotion->is_active || $promotion->start_date > $today || $promotion->end_date < $today) {
            throw new Exception("Promotion is not active.");
        }

        if ($promoCode->used_count >= $promoCode->usage_limit) {
            // Avtomatik deaktivatsiya
            $promoCode->update(['is_active' => false]);
            throw new Exception("Promo code usage limit reached.");
        }

        if ($promoCode->min_order_sum !== null && $orderTotal < $promoCode->min_order_sum) {
            throw new Exception("Order total is less than minimum required for this promo code.");
        }

        $used = PromoCodeUsage::where('promo_code_id', $promoCode->id)
            ->where('customer_id', $customerId)
            ->exists();

        if ($used) {
            throw new Exception("You have already used this promo code.");
        }

        return true;
    }

    public function applyPromoCode(string $code, int $customerId, int $orderId, float $orderTotal, array $cartItems)
    {
        DB::transaction(function () use ($code, $customerId, $orderId, $orderTotal, $cartItems) {
            $this->validatePromoCode($code, $customerId, $orderTotal);

            $promoCode = PromoCode::where('code', $code)->first();

            PromoCodeUsage::create([
                'promo_code_id' => $promoCode->id,
                'customer_id' => $customerId,
                'order_id' => $orderId,
                'used_at' => now(),
            ]);

            $promoCode->increment('used_count');

            if ($promoCode->used_count >= $promoCode->usage_limit) {
                $promoCode->update(['is_active' => false]);
            }
        });
    }
}
