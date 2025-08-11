<?php

namespace Tests\Feature;

use App\Models\PromoCode;
use App\Models\Promotion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromoCodeTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_validates_a_promo_code_successfully()
    {
        $promoCode = PromoCode::factory()->create([
            'usage_limit' => 2,
            'used_count' => 0,
            'is_active' => true,
        ]);

        $response = $this->post(route('promo-codes.validate.form'), [
            'code' => $promoCode->code,
            'customer_id' => 1,
            'order_total' => 100,
        ]);

        $response->assertSessionHas('valid', true);
    }

    /** @test */
    public function it_rejects_expired_promo_code()
    {
        $promoCode = PromoCode::factory()->create([
            'is_active' => false,
        ]);

        $response = $this->post(route('promo-codes.validate.form'), [
            'code' => $promoCode->code,
            'customer_id' => 1,
            'order_total' => 100,
        ]);

        $response->assertSessionHas('valid', false);
    }
}
