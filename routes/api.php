<?php

use App\Http\Controllers\Api\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Payment API Routes
Route::post('/create-payment', [PaymentController::class, 'createPayment'])->name('api.create-payment');

