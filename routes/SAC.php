<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SAC\B2BSubscriptionController;
use App\Http\Controllers\SAC\ExhibitorB2BController;
use App\Http\Controllers\SAC\SACReportController;

/*
|--------------------------------------------------------------------------
| SAC Reports and B2B Networking Routes
|--------------------------------------------------------------------------
*/

// SAC Reports
Route::prefix('sac/reports')->name('reports.')->group(function () {
    Route::get('/', function () { return view('SAC.reports.index'); })->name('index');
    Route::get('/participating-countries', [SACReportController::class, 'participatingCountries'])->name('participating-countries');
    Route::get('/regions-councils', [SACReportController::class, 'regionsCouncils'])->name('regions-councils');
    Route::get('/year-on-year', [SACReportController::class, 'yearOnYear'])->name('year-on-year');
    Route::get('/main-sub-exhibitors', [SACReportController::class, 'mainSubExhibitors'])->name('main-sub-exhibitors');
    Route::get('/main-sub-exhibitors/export-main', [SACReportController::class,'exportMainExhibitors'])->name('sac.reports.export-main');
    Route::get('/main-sub-exhibitors/export-sub', [SACReportController::class,'exportSubExhibitors'])->name('sac.reports.export-sub');
    Route::get('/registered-spaces', [SACReportController::class, 'registeredSpaces'])->name('registered-spaces');
    Route::get('/applicants-by-group', [SACReportController::class, 'applicantsByGroup'])->name('applicants-by-group');
    Route::get('/unrented-spaces', [SACReportController::class, 'unrentedSpaces'])->name('unrented-spaces');
});

// Exhibitor B2B Networking
Route::prefix('exhibitor/b2b')->name('exhibitor.b2b.')->group(function () {
    Route::get('/', [ExhibitorB2BController::class, 'dashboard'])->name('dashboard');
    Route::get('/edit', [ExhibitorB2BController::class, 'edit'])->name('edit');
    Route::post('/update', [ExhibitorB2BController::class, 'update'])->name('update');
    Route::get('/matches', [ExhibitorB2BController::class, 'matches'])->name('matches');
    Route::get('/export-matches', [ExhibitorB2BController::class, 'exportMatches'])->name('export-matches');
    Route::post('/request-meeting', [ExhibitorB2BController::class, 'requestMeeting'])->name('request-meeting');
    Route::get('/analytics', [ExhibitorB2BController::class, 'analytics'])->name('analytics');

    Route::get('/meetings', [ExhibitorB2BController::class, 'meetingInbox'])->name('meeting-inbox');
    Route::post('/meetings/{requestId}/respond', [ExhibitorB2BController::class, 'respondMeeting'])->name('respond-meeting');
    Route::get('/meetings/{requestId}', [ExhibitorB2BController::class, 'viewMeeting'])->name('view-meeting');

    Route::get('/notifications', [ExhibitorB2BController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{notificationId}/read', [ExhibitorB2BController::class, 'markNotificationRead'])->name('mark-notification-read');
    Route::post('/notifications/mark-all-read', [ExhibitorB2BController::class, 'markAllNotificationsRead'])->name('mark-all-notifications-read');

    Route::get('/pricing', [B2BSubscriptionController::class, 'pricing'])->name('pricing');
    Route::post('/subscribe', [B2BSubscriptionController::class, 'subscribe'])->name('subscribe');
    Route::get('/payment/{subscriptionId}', [B2BSubscriptionController::class, 'payment'])->name('payment');
    Route::post('/payment/{subscriptionId}/verify', [B2BSubscriptionController::class, 'verifyPayment'])->name('verify-payment');
    Route::get('/subscription', [B2BSubscriptionController::class, 'subscription'])->name('subscription');
});
