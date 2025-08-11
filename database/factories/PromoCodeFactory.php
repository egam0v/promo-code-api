<?php

namespace Database\Factories;

use App\Models\PromoCode;
use App\Models\Promotion;
use Illuminate\Database\Eloquent\Factories\Factory;

class PromoCodeFactory extends Factory
{
    protected $model = PromoCode::class;

    public function definition()
    {
        return [
            'promotion_id' => Promotion::factory(),
            'code' => strtoupper($this->faker->bothify('PROMO###')),
            'usage_limit' => $this->faker->numberBetween(1, 10),
            'used_count' => 0,
            'min_order_sum' => $this->faker->randomFloat(2, 0, 100),
            'status' => 'active',
        ];
    }
}
