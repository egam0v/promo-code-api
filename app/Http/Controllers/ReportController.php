<?php
namespace App\Http\Controllers;

use App\Models\PromoCodeUsage;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Reports", description="Promo-kodlar bo‘yicha statistikalar")
 */
class ReportController extends Controller
{
    
    /**
     * @OA\Get(
     *     path="/api/promo-codes/usage-statistics",
     *     summary="Promo-kodlar bo‘yicha foydalanish statistikasi",
     *     tags={"Reports"},
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Foydalanish statistikasi",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 @OA\Property(property="promo_code", type="string"),
     *                 @OA\Property(property="used_count", type="integer"),
     *                 @OA\Property(property="users", type="array", @OA\Items(type="integer")),
     *                 @OA\Property(property="dates", type="array", @OA\Items(type="string", format="date"))
     *             )
     *         )
     *     )
     * )
     */
    public function usageStatistics()
    {
        $stats = PromoCodeUsage::with('promoCode')
            ->get()
            ->groupBy('promo_code_id')
            ->map(function ($usages, $promoCodeId) {
                return [
                    'promo_code_id' => $promoCodeId,
                    'used_count' => $usages->count(),
                    'customers' => $usages->pluck('customer_id')->unique()->values(),
                    'used_dates' => $usages->pluck('used_at')->unique()->values(),
                ];
            });

        return response()->json($stats);
    }
}
