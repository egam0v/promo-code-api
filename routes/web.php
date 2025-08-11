<?php

use App\Http\Controllers\PromoCodeController;
use App\Http\Controllers\PromoCodeImportController;
use Illuminate\Support\Facades\Route;

Route::get('/promo-codes/check', [PromoCodeController::class, 'showValidateForm'])->name('promo-codes.validate.form');
Route::post('/promo-codes/check', [PromoCodeController::class, 'validateForm'])->name('promo-codes.validate.form');
Route::get('/promo-codes/import', [PromoCodeImportController::class, 'showImportForm'])->name('promo-codes.import.form');
Route::post('/promo-codes/import', [PromoCodeImportController::class, 'import'])->name('promo-codes.import');
