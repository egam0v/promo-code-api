<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            Promotion::create([
            'name' => 'Summer Sale',
            'type' => 'percentage',
            'value' => 15,
            'start_date' => now()->subDays(10),
            'end_date' => now()->addDays(10),
            'is_active' => true,
        ]);
    }
}
