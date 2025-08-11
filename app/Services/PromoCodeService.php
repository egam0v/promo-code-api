<?php

namespace App\Services;

use App\Models\PromoCode;
use App\Models\PromoCodeUsage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PromoCodeService
{
    public function validateAndUse(string $code, int $customerId, float $orderTotal): array
    {
        return DB::transaction(function () use ($code, $customerId, $orderTotal) {
            // Lock promo code row to avoid race condition
            $promo = PromoCode::where('code', $code)
                ->lockForUpdate()
                ->first();

            if (! $promo) {
                throw ValidationException::withMessages(['code' => 'Promo code not found.']);
            }

            if ($promo->status !== 'active') {
                throw ValidationException::withMessages(['code' => 'Promo code is not active.']);
            }

            $promotion = $promo->promotion;
            $today = now()->toDateString();
            if (! $promotion || ! $promotion->is_active || $promotion->start_date > $today || $promotion->end_date < $today) {
                throw ValidationException::withMessages(['code' => 'Promotion is not active.']);
            }

            if ($promo->min_order_sum !== null && $orderTotal < $promo->min_order_sum) {
                throw ValidationException::withMessages(['order_total' => 'Order total is less than minimum required.']);
            }

            $usage = PromoCodeUsage::where('promo_code_id', $promo->id)
                ->where('customer_id', $customerId)
                ->lockForUpdate()
                ->first();

            if ($usage && $usage->usage_count >= $promo->usage_limit) {
                $promo->update(['status' => 'inactive']);
                throw ValidationException::withMessages(['code' => 'You have already used this promo code the maximum number of times.']);
            }

            if (!$usage) {
                $usage = PromoCodeUsage::create([
                    'promo_code_id' => $promo->id,
                    'customer_id' => $customerId,
                    'usage_count' => 0,
                ]);
            }

            $usage->increment('usage_count');

            $promo->increment('used_count');

            $totalUsage = PromoCodeUsage::where('promo_code_id', $promo->id)->sum('usage_count');

            if ($totalUsage >= $promo->usage_limit) {
                $promo->update(['status' => 'inactive']);
            }

            return [
                'valid' => true,
                'message' => 'Promo code applied successfully.',
                'promo_code' => $promo->code,
            ];
        }, 5);
    }

    public function createPromoCodes(int $promotionId, array $codes, int $usageLimit, ?float $minOrderSum, bool $isActive = true): array
    {
        $created = [];

        DB::transaction(function () use ($promotionId, $codes, $usageLimit, $minOrderSum, $isActive, &$created) {
            foreach ($codes as $raw) {
                $code = strtoupper(trim($raw));
                if (empty($code)) continue;
                if (PromoCode::where('code', $code)->exists()) continue;

                $promo = PromoCode::create([
                    'code' => $code,
                    'promotion_id' => $promotionId,
                    'usage_limit' => $usageLimit,
                    'used_count' => 0,
                    'min_order_sum' => $minOrderSum,
                    'status' => $isActive ? 'active' : 'inactive',
                ]);

                $created[] = $promo;
            }
        });

        return $created;
    }
}
