<?php

use App\Http\Controllers\BusinessSettingsController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicCampaignClickController;
use App\Http\Controllers\PublicQrController;
use App\Http\Controllers\PublicReviewController;
use App\Http\Controllers\PublicUnsubscribeController;
use App\Http\Controllers\QrCodeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding.show');
    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');
});

Route::middleware(['auth', 'verified', 'onboarded'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'overview'])->name('dashboard');
    Route::get('/dashboard/qr-codes', [QrCodeController::class, 'index'])->name('dashboard.qr-codes');
    Route::get('/dashboard/qr-codes/create', [QrCodeController::class, 'create'])->name('qr-codes.create');
    Route::post('/dashboard/qr-codes', [QrCodeController::class, 'store'])->name('qr-codes.store');
    Route::get('/dashboard/qr-codes/{qrCode}/edit', [QrCodeController::class, 'edit'])->name('qr-codes.edit');
    Route::put('/dashboard/qr-codes/{qrCode}', [QrCodeController::class, 'update'])->name('qr-codes.update');
    Route::patch('/dashboard/qr-codes/{qrCode}/toggle', [QrCodeController::class, 'toggle'])->name('qr-codes.toggle');
    Route::delete('/dashboard/qr-codes/{qrCode}', [QrCodeController::class, 'destroy'])->name('qr-codes.destroy');
    Route::get('/dashboard/qr-codes/{qrCode}/download/png', [QrCodeController::class, 'downloadPng'])->name('qr-codes.download.png');
    Route::get('/dashboard/qr-codes/{qrCode}/download/svg', [QrCodeController::class, 'downloadSvg'])->name('qr-codes.download.svg');
    Route::get('/dashboard/customers', [CustomerController::class, 'index'])->name('dashboard.customers');
    Route::get('/dashboard/customers/manage', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/dashboard/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/dashboard/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/dashboard/customers/import', [CustomerController::class, 'importForm'])->name('customers.import.form');
    Route::post('/dashboard/customers/import', [CustomerController::class, 'import'])->name('customers.import');
    Route::get('/dashboard/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/dashboard/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/dashboard/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::middleware('email-campaigns')->group(function () {
        Route::get('/dashboard/campaigns', [CampaignController::class, 'index'])->name('dashboard.campaigns');
        Route::get('/dashboard/campaigns/manage', [CampaignController::class, 'index'])->name('campaigns.index');
        Route::get('/dashboard/campaigns/create', [CampaignController::class, 'create'])->name('campaigns.create');
        Route::post('/dashboard/campaigns', [CampaignController::class, 'store'])->name('campaigns.store');
        Route::get('/dashboard/campaigns/{campaign}', [CampaignController::class, 'show'])->name('campaigns.show');
        Route::get('/dashboard/campaigns/{campaign}/edit', [CampaignController::class, 'edit'])->name('campaigns.edit');
        Route::put('/dashboard/campaigns/{campaign}', [CampaignController::class, 'update'])->name('campaigns.update');
        Route::post('/dashboard/campaigns/{campaign}/send', [CampaignController::class, 'send'])->name('campaigns.send');
        Route::delete('/dashboard/campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');
    });
    Route::get('/dashboard/feedback', [FeedbackController::class, 'index'])->name('dashboard.feedback');
    Route::get('/dashboard/feedback/{feedback}', [FeedbackController::class, 'show'])->name('feedback.show');
    Route::put('/dashboard/feedback/{feedback}', [FeedbackController::class, 'update'])->name('feedback.update');
    Route::get('/dashboard/settings', [BusinessSettingsController::class, 'edit'])->name('dashboard.settings');
    Route::put('/dashboard/settings', [BusinessSettingsController::class, 'update'])->name('dashboard.settings.update');
    Route::get('/dashboard/billing', [DashboardController::class, 'billing'])->name('dashboard.billing');
    Route::post('/dashboard/billing/checkout', [BillingController::class, 'checkout'])->name('dashboard.billing.checkout');
    Route::post('/dashboard/billing/portal', [BillingController::class, 'portal'])->name('dashboard.billing.portal');
    Route::post('/dashboard/billing/cancel', [BillingController::class, 'cancel'])->name('dashboard.billing.cancel');
    Route::post('/dashboard/billing/resume', [BillingController::class, 'resume'])->name('dashboard.billing.resume');
    Route::get('/businesses/{business}', [DashboardController::class, 'showBusiness'])->name('businesses.show');
});

Route::middleware('throttle:public-qr')->group(function () {
    Route::get('/r/{token}', [PublicQrController::class, 'show'])->name('public.qr.show');
    Route::post('/r/{token}/rating', [PublicQrController::class, 'submitRating'])->name('public.qr.rating');
    Route::get('/r/{token}/feedback/{ratingEvent}', [PublicQrController::class, 'feedbackForm'])->name('public.qr.feedback.create');
    Route::post('/r/{token}/feedback/{ratingEvent}', [PublicQrController::class, 'submitFeedback'])->name('public.qr.feedback.store');
    Route::get('/r/{token}/thank-you', [PublicQrController::class, 'thankYou'])->name('public.qr.thank-you');
});

Route::middleware('throttle:public-review')->group(function () {
    Route::get('/review/{token}', [PublicReviewController::class, 'show'])->name('public.review.show');
    Route::post('/review/{token}/rating', [PublicReviewController::class, 'submitRating'])->name('public.review.rating');
    Route::get('/review/{token}/feedback/{ratingEvent}', [PublicReviewController::class, 'feedbackForm'])->name('public.review.feedback.create');
    Route::post('/review/{token}/feedback/{ratingEvent}', [PublicReviewController::class, 'submitFeedback'])->name('public.review.feedback.store');
    Route::get('/review/{token}/thank-you', [PublicReviewController::class, 'thankYou'])->name('public.review.thank-you');
});

Route::middleware('throttle:public-click')->group(function () {
    Route::get('/c/{token}', [PublicCampaignClickController::class, 'show'])->name('public.campaign.click');
});

Route::middleware('throttle:public-unsubscribe')->group(function () {
    Route::get('/unsubscribe/{customer}/{campaignMessage}', [PublicUnsubscribeController::class, 'show'])->name('public.unsubscribe');
});

require __DIR__.'/auth.php';
