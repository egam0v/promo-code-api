<?php
namespace App\Rules;

use App\Models\PromoCode;
use Illuminate\Contracts\Validation\Rule;
use Carbon\Carbon;

class PromoCodeActive implements Rule
{
    protected $promoCode;

    public function __construct()
    {
        //
    }

    public function passes($attribute, $value)
    {
        $this->promoCode = PromoCode::with('promotion')->where('code', $value)->first();

        if (!$this->promoCode) {
            return false;
        }

        $promotion = $this->promoCode->promotion;
        $today = Carbon::today();

        return $this->promoCode->is_active
            && $promotion
            && $promotion->is_active
            && $promotion->start_date <= $today
            && $promotion->end_date >= $today
            && $this->promoCode->used_count < $this->promoCode->usage_limit;
    }

    public function message()
    {
        return 'The promo code is invalid or inactive.';
    }
}
