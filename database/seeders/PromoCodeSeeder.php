<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PromoCode;
use App\Models\Promotion;

class PromoCodeSeeder extends Seeder
{
    public function run()
    {
        $promo = Promotion::first();
        if ($promo) {
            PromoCode::factory()->count(5)->create(['promotion_id' => $promo->id]);
        }
    }
}
