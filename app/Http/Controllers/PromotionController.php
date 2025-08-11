<?php

namespace App\Http\Controllers;

use App\Http\Resources\PromotionResource;
use App\Models\Promotion;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Promotions", description="Promo aksiyalarni boshqarish")
 */
class PromotionController extends Controller
{
     /**
     * @OA\Post(
     *     path="/api/promotions",
     *     summary="Yangi promo-aksiya yaratish",
     *     tags={"Promotions"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","type","start_date","end_date","is_active"},
     *             @OA\Property(property="name", type="string", example="Summer Sale"),
     *             @OA\Property(property="type", type="string", enum={"percentage","fixed","free_delivery"}, example="percentage"),
     *             @OA\Property(property="value", type="number", format="float", nullable=true, example=10.5),
     *             @OA\Property(property="start_date", type="string", format="date", example="2025-06-01"),
     *             @OA\Property(property="end_date", type="string", format="date", example="2025-06-30"),
     *             @OA\Property(property="is_active", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(response=201, description="Promo aksiya yaratildi"),
     *     @OA\Response(response=422, description="Validatsiya xatosi")
     * )
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'type' => 'required|in:percentage,fixed,free_delivery',
            'value' => 'nullable|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ]);

        $promotion = Promotion::create($data);

        return new PromotionResource($promotion);
    }
     /**
     * @OA\Patch(
     *     path="/api/promotions/{id}/activate",
     *     summary="Promo aksiyani faollashtirish yoki to‘xtatish",
     *     tags={"Promotions"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"is_active"},
     *             @OA\Property(property="is_active", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(response=200, description="Status yangilandi"),
     *     @OA\Response(response=404, description="Promo aksiya topilmadi")
     * )
     */
    public function activate($id)
    {
        $promotion = Promotion::findOrFail($id);
        $promotion->is_active = !$promotion->is_active;
        $promotion->save();

        return response()->json([
            'message' => 'Promotion status updated',
            'is_active' => $promotion->is_active
        ]);
    }
}
