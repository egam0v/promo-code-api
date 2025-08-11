<?php

namespace Tests\Feature;

use App\Models\PromoCode;
use App\Models\Promotion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromoCodeValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_validate_and_use_promo_code_success()
    {
        $promotion = Promotion::factory()->create();
        $promo = PromoCode::factory()->create(['promotion_id' => $promotion->id, 'usage_limit' => 2]);

        $response = $this->post(route('promo-codes.validate.form'), [
            'code' => $promo->code,
            'customer_id' => 1,
            'order_total' => 0
        ]);

        $response->assertSessionHas('valid', true);
        $this->assertDatabaseHas('promo_code_usages', ['promo_code_id' => $promo->id, 'customer_id' => 1]);
    }

    public function test_cannot_use_more_than_limit()
    {
        $promotion = Promotion::factory()->create();
        $promo = PromoCode::factory()->create(['promotion_id' => $promotion->id, 'usage_limit' => 1]);

        // first use
        $this->post(route('promo-codes.validate.form'), ['code' => $promo->code, 'customer_id' => 1, 'order_total' => 0]);

        // second use should fail
        $response = $this->post(route('promo-codes.validate.form'), ['code' => $promo->code, 'customer_id' => 1, 'order_total' => 0]);
        $response->assertSessionHas('valid', false);
    }
}
