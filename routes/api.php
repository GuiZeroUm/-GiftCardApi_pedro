<?php

use App\Http\Controllers\GiftCardController;
use Illuminate\Support\Facades\Route;

Route::middleware('jwt.auth')->group(function () {
    Route::get('/giftcards', [GiftCardController::class, 'index']);
    Route::post('/giftcards', [GiftCardController::class, 'create']);
    Route::post('/giftcards/redeem/{code}', [GiftCardController::class, 'redeem']);
    Route::get('/giftcards/{code}', [GiftCardController::class, 'show']);
});
