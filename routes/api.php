<?php

use App\Http\Controllers\PromotionController;
use App\Http\Controllers\PromoCodeController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
        
    Route::post('/promotions', [PromotionController::class, 'store']);
    Route::patch('/promotions/{id}/activate', [PromotionController::class, 'activate']);

    Route::post('/promo-codes', [PromoCodeController::class, 'store']);
    Route::get('/promo-codes', [PromoCodeController::class, 'show']);
    Route::post('/promo-codes/{code}/validate', [PromoCodeController::class, 'validateCode']);

    Route::get('/promo-codes/usage-statistics', [ReportController::class, 'usageStatistics']);
});