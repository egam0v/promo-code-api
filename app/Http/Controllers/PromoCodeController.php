<?php

namespace App\Http\Controllers;

use App\Http\Resources\PromoCodeResource;
use App\Models\PromoCode;
use App\Services\PromoCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="PromoCodes", description="Promo kodlarni boshqarish")
 */
class PromoCodeController extends Controller
{
    protected $service;

    public function __construct(PromoCodeService $service)
    {
        $this->middleware('auth:sanctum')->except(['showValidateForm', 'validateForm']);
        $this->service = $service;
    }

    /**
     * @OA\Post(
     *     path="/api/promo-codes",
     *     summary="Yangi promo-kodlar yaratish",
     *     tags={"PromoCodes"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"promotion_id","codes","usage_limit","is_active"},
     *             @OA\Property(property="promotion_id", type="integer", example=1),
     *             @OA\Property(
     *                 property="codes",
     *                 type="array",
     *                 @OA\Items(type="string"),
     *                 example={"SUMMER2025", "WELCOME10"}
     *             ),
     *             @OA\Property(property="usage_limit", type="integer", example=100),
     *             @OA\Property(property="min_order_sum", type="number", format="float", nullable=true, example=50),
     *             @OA\Property(property="is_active", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(response=201, description="Promo-kodlar yaratildi"),
     *     @OA\Response(response=422, description="Validatsiya xatosi")
     * )
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'codes' => 'required|array',
            'codes.*' => 'string|distinct',
            'promotion_id' => 'required|exists:promotions,id',
            'usage_limit' => 'required|integer|min:1',
            'min_order_sum' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $promoCodes = [];

        foreach ($data['codes'] as $code) {
            $promoCodes[] = PromoCode::create([
                'code' => $code,
                'promotion_id' => $data['promotion_id'],
                'usage_limit' => $data['usage_limit'],
                'used_count' => 0,
                'min_order_sum' => $data['min_order_sum'] ?? null,
                'is_active' => $data['is_active'] ?? true,
            ]);
        }

        return PromoCodeResource::collection(collect($promoCodes));
    }

    public function show(Request $request)
    {
        $code = $request->query('code');

        $promoCode = PromoCode::where('code', $code)->firstOrFail();

        return new PromoCodeResource($promoCode);
    }

    /**
     * @OA\Post(
     *     path="/api/promo-codes/{code}/validate",
     *     summary="Promo-kodni buyurtma uchun validatsiya qilish",
     *     tags={"PromoCodes"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="code",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"customer_id","order_total"},
     *             @OA\Property(property="customer_id", type="integer", example=123),
     *             @OA\Property(property="order_total", type="number", format="float", example=150.75),
     *             @OA\Property(property="cart_items", type="array", @OA\Items(), nullable=true)
     *         )
     *     ),
     *     @OA\Response(response=200, description="Validatsiya muvaffaqiyatli"),
     *     @OA\Response(response=422, description="Validatsiya xatosi"),
     *     @OA\Response(response=404, description="Promo-kod topilmadi")
     * )
     */
    public function validateCode(Request $request, $code)
    {
        $request->validate([
            'code' => ['required', 'string', new PromoCodeActive],
            'customer_id' => 'required|integer',
            'order_total' => 'required|numeric',
            'cart_items' => 'array',
        ]);

        try {
            $this->service->validatePromoCode($code, $request->customer_id, $request->order_total);
            return response()->json(['valid' => true, 'message' => 'Promo code is valid']);
        } catch (\Exception $e) {
            return response()->json(['valid' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function showValidateForm()
    {
        return view('promo_codes.check');
    }

    public function validateForm(ValidatePromoCodeRequest $request)
    {
        try {
            $res = $this->service->validateAndUse($request->code, $request->customer_id, (float) $request->order_total);
            return back()->with(['message' => $res['message'], 'valid' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->with(['message' => $e->getMessage(), 'valid' => false])->withErrors($e->errors());
        } catch (\Exception $e) {
            return back()->with(['message' => $e->getMessage(), 'valid' => false]);
        }
    }
}
