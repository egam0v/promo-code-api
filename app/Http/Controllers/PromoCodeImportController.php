<?php

namespace App\Http\Controllers;

use App\Models\PromoCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Statement;

class PromoCodeImportController extends Controller
{
    public function showImportForm()
    {
        return view('promo_codes.import');
    }

    public function import(ImportPromoCodesRequest $request)
    {
        $filePath = $request->file('csv_file')->getRealPath();
        $csv = Reader::createFromPath($filePath, 'r');
        $csv->setHeaderOffset(0);
        $stmt = Statement::create();
        $records = $stmt->process($csv);

        $codes = [];
        foreach ($records as $record) {
            if (!empty($record['code'])) {
                $codes[] = $record['code'];
            }
        }

        $created = $this->service->createPromoCodes(
            $request->promotion_id,
            $codes,
            $request->usage_limit,
            $request->min_order_sum ?? null,
            true
        );

        return back()->with('success', count($created) . ' promo-kod import qilindi.');
    }
}
