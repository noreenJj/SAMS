<?php

use Illuminate\Support\Facades\Route;

// ============================================================
// Advertisements (legacy resource routes)
// ============================================================
use App\Http\Controllers\Advertisements\AdvertisementsController;
use App\Http\Controllers\Advertisements\TextAdvertisementController;

Route::resource('advertisements', AdvertisementsController::class);
Route::resource('text_advertisements', TextAdvertisementController::class);

// ============================================================
// PHASE 2 - Ad submission (exhibitor) + Admin approval
// ============================================================
use App\Http\Controllers\Ads\AdSubmissionController;
use App\Http\Controllers\Ads\AdminAdController;

Route::middleware(['auth'])->group(function () {
    Route::get('ads/create', [AdSubmissionController::class, 'create'])->name('ads.create');
    Route::post('ads', [AdSubmissionController::class, 'store'])->name('ads.store');
    Route::get('ads/my', [AdSubmissionController::class, 'my'])->name('ads.my');
    Route::get('ads/{id}', [AdSubmissionController::class, 'show'])
        ->where('id', '[A-Za-z0-9\-]+')
        ->name('ads.show');
    Route::post('ads/{id}/upload-proof', [AdSubmissionController::class, 'uploadProof'])
        ->where('id', '[A-Za-z0-9\-]+')
        ->name('ads.upload-proof');
});

Route::middleware(['auth', 'role:admin|Super Admin'])->prefix('admin')->group(function () {
    Route::get('ads', [AdminAdController::class, 'index'])->name('admin.ads.index');
    Route::get('ads/{id}', [AdminAdController::class, 'show'])
        ->where('id', '[A-Za-z0-9\-]+')
        ->name('admin.ads.show');
    Route::post('ads/{id}/verify-payment', [AdminAdController::class, 'verifyPayment'])
        ->where('id', '[A-Za-z0-9\-]+')
        ->name('admin.ads.verify-payment');
    Route::post('ads/{id}/approve', [AdminAdController::class, 'approve'])
        ->where('id', '[A-Za-z0-9\-]+')
        ->name('admin.ads.approve');
    Route::post('ads/{id}/reject', [AdminAdController::class, 'reject'])
        ->where('id', '[A-Za-z0-9\-]+')
        ->name('admin.ads.reject');
});

// ============================================================
// PHASE 3 - Analytics (view + click tracking)
// ============================================================
use App\Http\Controllers\Ads\AnalyticsController;

Route::post('ads/{id}/impression', [AnalyticsController::class, 'trackView'])
    ->where('id', '[A-Za-z0-9\-]+')
    ->name('ads.impression');

Route::get('ads/{id}/go', [AnalyticsController::class, 'trackClick'])
    ->where('id', '[A-Za-z0-9\-]+')
    ->name('ads.go');

// ============================================================
// PHASE 3 - Payments (mobile money gateways - kept for backward compat)
// ============================================================
use App\Http\Controllers\Ads\PaymentsController;

Route::middleware(['auth'])->group(function () {
    Route::post('ads/{id}/pay/{provider}', [PaymentsController::class, 'initiate'])
        ->where('id', '[A-Za-z0-9\-]+')
        ->name('ads.pay');
});

Route::post('payments/{provider}/callback', [PaymentsController::class, 'callback'])
    ->withoutMiddleware(['web'])
    ->name('payments.callback');

// ============================================================
// PHASE 3 - GePG Control Number Payments
// ============================================================
use App\Http\Controllers\Ads\GePGController;

Route::middleware(['auth'])->group(function () {
    Route::post('ads/{id}/gepg/generate', [GePGController::class, 'generate'])
        ->where('id', '[A-Za-z0-9\-]+')
        ->name('ads.gepg.generate');

    Route::get('ads/{id}/gepg/status', [GePGController::class, 'status'])
        ->where('id', '[A-Za-z0-9\-]+')
        ->name('ads.gepg.status');

    Route::post('admin/ads/{id}/gepg/mark-paid', [GePGController::class, 'manualMark'])
        ->where('id', '[A-Za-z0-9\-]+')
        ->middleware('role:admin|Super Admin')->name('admin.ads.gepg.mark-paid');
});

Route::post('gepg/callback', [GePGController::class, 'callback'])
    ->withoutMiddleware(['web'])
    ->name('gepg.callback');