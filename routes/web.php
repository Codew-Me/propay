<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Merchant\DashboardController as MerchantDashboardController;
use App\Http\Controllers\Merchant\KycController;
use App\Http\Controllers\Merchant\ApiKeyController;
use App\Http\Controllers\Merchant\RefundController;
use App\Http\Controllers\Merchant\ReportController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/features', [PageController::class, 'features'])->name('features');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/api-docs', [PageController::class, 'apiDocs'])->name('api-docs');

// Authentication Routes
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/email/verify/{token}', [AuthController::class, 'verifyEmail'])->name('email.verify');

// Password Reset Routes
Route::get('/password/forgot', [AuthController::class, 'showForgotPasswordForm'])->name('password.forgot');
Route::post('/password/email', [AuthController::class, 'sendPasswordResetEmail'])->name('password.email');
Route::get('/password/reset/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/password/reset', [AuthController::class, 'resetPassword'])->name('password.update');

// Payment Checkout (Public)
Route::get('/checkout/{token}', [PaymentController::class, 'checkout'])->name('checkout');
Route::post('/checkout/{token}', [PaymentController::class, 'processPayment'])->name('checkout.process');
Route::get('/payment/success/{token}', [PaymentController::class, 'success'])->name('payment.success');

// Package Purchase
Route::post('/packages/{packageSlug}/purchase', [\App\Http\Controllers\PackageController::class, 'purchase'])->name('packages.purchase')->middleware('auth');

// Merchant Routes
Route::middleware(['auth', 'merchant'])->prefix('merchant')->name('merchant.')->group(function () {
    Route::get('/dashboard', [MerchantDashboardController::class, 'index'])->name('dashboard');
    Route::get('/kyc', [KycController::class, 'showUploadForm'])->name('kyc.upload');
    Route::post('/kyc', [KycController::class, 'upload'])->name('kyc.upload');
    Route::get('/api-keys', [ApiKeyController::class, 'index'])->name('api-keys');
    Route::post('/api-keys/generate', [ApiKeyController::class, 'generate'])->name('api-keys.generate');
    Route::post('/api-keys/regenerate-secret', [ApiKeyController::class, 'regenerateSecret'])->name('api-keys.regenerate-secret');
    Route::post('/api-keys/webhook', [ApiKeyController::class, 'updateWebhook'])->name('api-keys.webhook');
    Route::post('/transactions/{transaction}/refund', [RefundController::class, 'requestRefund'])->name('transactions.refund');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/settlements', [\App\Http\Controllers\Merchant\SettlementController::class, 'index'])->name('settlements');
    Route::post('/settlements/request', [\App\Http\Controllers\Merchant\SettlementController::class, 'request'])->name('settlements.request');
});

// KYC Upload (accessible to pending merchants)
Route::middleware('auth')->prefix('kyc')->name('kyc.')->group(function () {
    Route::get('/upload', [KycController::class, 'showUploadForm'])->name('upload');
    Route::post('/upload', [KycController::class, 'upload'])->name('upload');
});


// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
});

// Protected Routes (Legacy)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->isMerchant()) {
            return redirect()->route('merchant.dashboard');
        }
        return redirect()->route('home');
    })->name('dashboard');
});

