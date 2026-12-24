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
// ===== Live Navigation (Phase 2) =====
Route::prefix('live-map')->name('live-map.')->group(function () {
    Route::get('/', [\App\Http\Controllers\GroundMapController::class, 'index'])->name('index');
    Route::get('/data', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'data'])->name('data');
    Route::get('/route', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'route'])->name('route');
    Route::get('/search', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'search'])->name('search');
    Route::get('/qr/{code}', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'qr'])->name('qr');
});
// ===== Live Navigation — Admin =====
Route::prefix('admin/live-map')->name('live-map.admin.')->middleware(['auth'])->group(function () {
    Route::get('/', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'adminIndex'])->name('index');
    Route::post('/waypoints', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'adminStore'])->name('waypoint.store');
    Route::put('/waypoints/{id}', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'adminUpdate'])->name('waypoint.update');
    Route::patch('/waypoints/{id}/position', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'adminUpdatePosition'])->name('waypoint.position');
    Route::delete('/waypoints/{id}', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'adminDestroy'])->name('waypoint.destroy');
    Route::get('/routes', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'adminRoutes'])->name('routes');
    Route::post('/routes', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'adminStoreRoute'])->name('route.store');
    Route::delete('/routes/{id}', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'adminDestroyRoute'])->name('route.destroy');
    Route::post('/assign-booths', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'adminAssignBooths'])->name('assign-booths');
    Route::get('/qr-batch', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'adminQrBatch'])->name('qr-batch');
});
