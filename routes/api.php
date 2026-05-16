<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GiftCardController;

Route::post('/giftcards', [GiftCardController::class, 'create']);

Route::get('/giftcards', [GiftCardController::class, 'index']);

Route::get('/giftcards/{code}', [GiftCardController::class, 'show']);

Route::post('/giftcards/redeem/{code}', [GiftCardController::class, 'redeem']);