<?php

namespace Tests\Feature;

use App\Models\Promotion;
use App\Models\PromoCode;
use App\Models\PromoCodeUsage;
use App\Services\PromoCodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromoCodeValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_promo_code_validation_success()
    {
        $promotion = Promotion::factory()->create([
            'is_active' => true,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDay(),
            'type' => 'fixed',
            'value' => 10,
        ]);

        $promoCode = PromoCode::factory()->create([
            'promotion_id' => $promotion->id,
            'usage_limit' => 5,
            'used_count' => 0,
            'is_active' => true,
        ]);

        $service = new PromoCodeService();

        $this->assertTrue($service->validatePromoCode($promoCode->code, 1, 100));
    }
}
