<?php

namespace App\Http\Controllers;

use App\Models\PromoCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;

class PromoCodeImportController extends Controller
{
    public function showImportForm()
    {
        return view('promo_codes.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'promotion_id' => 'required|exists:promotions,id',
            'usage_limit' => 'required|integer|min:1',
            'csv_file' => 'required|file|mimes:csv,txt',
            'min_order_sum' => 'nullable|numeric|min:0',
        ]);

        $path = $request->file('csv_file')->getRealPath();

        $csv = Reader::createFromPath($path, 'r');
        $csv->setHeaderOffset(0);

        $records = $csv->getRecords();

        $promoCodes = [];

        DB::transaction(function () use ($records, $request, &$promoCodes) {
            foreach ($records as $record) {
                if (!isset($record['code']) || empty(trim($record['code']))) {
                    continue;
                }

                $code = trim($record['code']);

                if (PromoCode::where('code', $code)->exists()) {
                    continue;
                }

                $promoCodes[] = PromoCode::create([
                    'code' => $code,
                    'promotion_id' => $request->promotion_id,
                    'usage_limit' => $request->usage_limit,
                    'used_count' => 0,
                    'min_order_sum' => $request->min_order_sum ?? null,
                    'is_active' => true,
                ]);
            }
        });

        return redirect()->back()->with('success', count($promoCodes) . " promo-kod import qilindi.");
    }
}
