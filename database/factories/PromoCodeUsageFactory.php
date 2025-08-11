<?php

namespace Database\Factories;

use App\Models\PromoCodeUsage;
use App\Models\PromoCode;
use Illuminate\Database\Eloquent\Factories\Factory;

class PromoCodeUsageFactory extends Factory
{
    protected $model = PromoCodeUsage::class;

    public function definition()
    {
        return [
            'promo_code_id' => PromoCode::factory(),
            'customer_id' => $this->faker->numberBetween(1, 1000),
            'usage_count' => 1,
        ];
    }
}
