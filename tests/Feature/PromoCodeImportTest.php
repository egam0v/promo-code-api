<?php

namespace Tests\Feature;

use App\Models\Promotion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PromoCodeImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_csv()
    {
        $promotion = Promotion::factory()->create();

        $csv = "code\nTEST100\nTEST200\n";
        $file = UploadedFile::fake()->createWithContent('promo.csv', $csv);

        $response = $this->post(route('promo-codes.import'), [
            'promotion_id' => $promotion->id,
            'usage_limit' => 5,
            'csv_file' => $file,
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('promo_codes', ['code' => 'TEST100']);
    }
}
