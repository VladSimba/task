<?php

use App\Http\Controllers\GiftController;
use Illuminate\Support\Facades\Route;


Route::get('/', [GiftController::class, 'index']);
Route::post('/get-gift', [GiftController::class, 'getGift']);
Route::post('/send-email', [GiftController::class, 'sendEmail']);
