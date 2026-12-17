<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SAC\DiscountRequestController;
use App\Http\Controllers\SAC\SuspensionController;
use App\Http\Controllers\SAC\CertificateController;
use App\Http\Controllers\SAC\EventDateController;
use App\Http\Controllers\SAC\SubExhibitorController;
use App\Http\Controllers\SAC\ParticipationRulesController;
use App\Http\Controllers\SAC\AwardController;
use App\Http\Controllers\SAC\WithholdingTaxController;
use App\Http\Controllers\SAC\ExpiredInvoiceReportController;
use App\Http\Controllers\SAC\ContractVersionController;
use App\Http\Controllers\SAC\BookingMovementController;
use App\Http\Controllers\SAC\PenaltyController;
use App\Http\Controllers\SAC\PavilionSponsorshipController;
use App\Http\Controllers\SAC\CompanyCategoryController;
use App\Http\Controllers\SAC\B2BController;
use App\Http\Controllers\SAC\ExhibitorB2BController;
use App\Http\Controllers\SAC\B2BSubscriptionController;
use App\Http\Controllers\SAC\AdminB2BController;
use App\Http\Controllers\SAC\SACReportController;
use App\Http\Controllers\SAC\SACMapController;
use App\Http\Controllers\SAC\PublicSACMapController;
use App\Http\Controllers\SAC\AwardCategoryController;

/*
|--------------------------------------------------------------------------
| SAC Features Routes
|--------------------------------------------------------------------------
| Routes for SAC requested features:
| - Discount Documents (1.1.1.7)
| - Suspension Management (1.1.4.1.1)
| - Certificate Management (1.1.5.2)
| - Award Management (1.1.5.2.3)
| - Withholding Tax (1.1.1.5)
|
*/

// Discount Requests
Route::prefix('sac/discount')->name('discount.')->group(function () {
    Route::get('/', [DiscountRequestController::class, 'index'])->name('index');
    Route::get('/create', [DiscountRequestController::class, 'create'])->name('create');
    Route::post('/', [DiscountRequestController::class, 'store'])->name('store');
    Route::get('/{id}', [DiscountRequestController::class, 'show'])->name('show');
    Route::post('/{id}/approve', [DiscountRequestController::class, 'approve'])->name('approve');
});

// Suspensions
Route::prefix('sac/suspension')->name('suspension.')->group(function () {
    Route::get('/', [SuspensionController::class, 'index'])->name('index');
    Route::get('/create', [SuspensionController::class, 'create'])->name('create');
    Route::post('/', [SuspensionController::class, 'store'])->name('store');
    Route::get('/{id}', [SuspensionController::class, 'show'])->name('show');
    Route::post('/{id}/upload', [SuspensionController::class, 'uploadDocuments'])->name('upload');
    Route::post('/{id}/review', [SuspensionController::class, 'review'])->name('review');
});

// Certificates
Route::prefix('sac/certificate')->name('certificate.')->group(function () {
    Route::get('/templates', [CertificateController::class, 'templates'])->name('templates');
    Route::get('/templates/{id}/preview',  [CertificateController::class, 'preview'])->name('preview');
    Route::get('/templates/{id}/download', [CertificateController::class, 'downloadTemplate'])->name('downloadTemplate');
    Route::post('/templates/upload', [CertificateController::class, 'uploadTemplate'])->name('upload');
    Route::get('/my-certificates', [CertificateController::class, 'myCertificates'])->name('my-certificates');
    Route::post('/issue', [CertificateController::class, 'issue'])->name('issue');
});

// Public certificate verification
Route::get('/sac/certificate/verify/{code}', [CertificateController::class, 'verify'])->name('certificate.verify');

// Certificate download (exhibitor)
Route::get('/sac/certificate/download/{certificateId}', [CertificateController::class, 'download'])->name('certificate.download');

// Award download (exhibitor)
Route::get('/sac/award/download/{awardId}', [CertificateController::class, 'downloadAward'])->name('award.download');

// My Awards (exhibitor)
Route::get('/sac/my-awards', [CertificateController::class, 'myAwards'])->name('my-awards');

//AWARD Categories
Route::prefix('sac')->name('sac.')->group(function () {
    Route::resource('award-categories', AwardCategoryController::class)
        ->except(['show']);
});


// Awards
Route::prefix('sac/award')->name('award.')->group(function () {
    Route::get('/', [AwardController::class, 'index'])->name('index');
    Route::get('/create', [AwardController::class, 'create'])->name('create');
    Route::post('/', [AwardController::class, 'store'])->name('store');
    Route::get('/{id}', [AwardController::class, 'show'])->name('show');
});

// Withholding Tax Rules
Route::prefix('sac/wht')->name('wht.')->group(function () {
    Route::get('/', [WithholdingTaxController::class, 'index'])->name('index');
    Route::get('/create', [WithholdingTaxController::class, 'create'])->name('create');
    Route::post('/', [WithholdingTaxController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [WithholdingTaxController::class, 'edit'])->name('edit');
    Route::put('/{id}', [WithholdingTaxController::class, 'update'])->name('update');
    Route::delete('/{id}', [WithholdingTaxController::class, 'destroy'])->name('destroy');
});
// Expired Invoices Report
Route::prefix('sac/reports')->name('expired-invoices.')->group(function () {
    Route::get('/expired-invoices', [ExpiredInvoiceReportController::class, 'index'])->name('index');
    Route::get('/expired-invoices/export', [ExpiredInvoiceReportController::class, 'export'])->name('export');
});

// Contract Versions
Route::prefix('sac/contract')->name('contract.')->group(function () {
    Route::get('/', [ContractVersionController::class, 'index'])->name('index');
    Route::get('/create', [ContractVersionController::class, 'create'])->name('create');
    Route::post('/', [ContractVersionController::class, 'store'])->name('store');
    Route::get('/{id}', [ContractVersionController::class, 'show'])->name('show');
    Route::get('/download/{contractId}/{companyId}', [ContractVersionController::class, 'download'])->name('download');
    Route::get('/my/contracts', [ContractVersionController::class, 'myContracts'])->name('my-contracts');
});

// Contract Signing (with scroll-to-bottom requirement)
Route::get('/sac/contract/sign/{contractId}/{companyId}', [ContractVersionController::class, 'sign'])->name('contract.sign');
Route::post('/sac/contract/sign/{contractId}/{companyId}', [ContractVersionController::class, 'signPost'])->name('contract.sign.post');

// Contract PDF Download
Route::get('/sac/contract/download-pdf/{contractId}/{companyId}', [ContractVersionController::class, 'downloadPdf'])->name('contract.download-pdf');

// Contract Admin View (see signed contracts)
Route::get('/sac/contract/admin-view/{contractId}/{companyId}', [ContractVersionController::class, 'adminView'])->name('contract.admin-view');
Route::get('/sac/contract/download-pdf-admin/{contractId}/{companyId}', [ContractVersionController::class, 'downloadPdfAdmin'])->name('contract.download-pdf-admin');

// Booking Movements (Phase 3)
Route::prefix('sac/movements')->name('movements.')->group(function () {
    Route::get('/', [BookingMovementController::class, 'index'])->name('index');
    Route::get('/relocate/{bookingType}/{bookingId}', [BookingMovementController::class, 'relocate'])->name('relocate');
    Route::post('/relocate/{bookingType}/{bookingId}', [BookingMovementController::class, 'relocatePost'])->name('relocate.post');
    Route::post('/suspend/{bookingType}/{bookingId}', [BookingMovementController::class, 'suspend'])->name('suspend');
    Route::post('/release/{bookingType}/{bookingId}', [BookingMovementController::class, 'release'])->name('release');
});

// All Bookings (admin view)
Route::get('/sac/movements/bookings', [BookingMovementController::class, 'bookings'])->name('movements.bookings');

// SAC Phase 4 Ã¢â‚¬â€ Reports
Route::prefix('sac/reports')->name('reports.')->group(function () {
    Route::get('/', function () { return view('SAC.reports.index'); })->name('index');
    Route::get('/participating-countries', [SACReportController::class, 'participatingCountries'])->name('participating-countries');
    Route::get('/regions-councils', [SACReportController::class, 'regionsCouncils'])->name('regions-councils');
    Route::get('/year-on-year', [SACReportController::class, 'yearOnYear'])->name('year-on-year');
    Route::get('/main-sub-exhibitors', [SACReportController::class, 'mainSubExhibitors'])->name('main-sub-exhibitors');
    //Route::get('/main-sub-exhibitors', [SACReportController::class,'mainSubExhibitors'])->name('main-sub-exhibitors');
    Route::get('/main-sub-exhibitors/export-main', [SACReportController::class,'exportMainExhibitors'])->name('sac.reports.export-main');
    Route::get('/main-sub-exhibitors/export-sub', [SACReportController::class,'exportSubExhibitors'])->name('sac.reports.export-sub');
    Route::get('/registered-spaces', [SACReportController::class, 'registeredSpaces'])->name('registered-spaces');
    Route::get('/applicants-by-group', [SACReportController::class, 'applicantsByGroup'])->name('applicants-by-group');
    Route::get('/relocated-exhibitors', [SACReportController::class, 'relocatedExhibitors'])->name('relocated-exhibitors');
    Route::get('/unrented-spaces', [SACReportController::class, 'unrentedSpaces'])->name('unrented-spaces');
});
// SAC Phase 5 Ã¢â‚¬â€ Fair-time (Map, Search)
Route::prefix('sac/map')->name('map.')->group(function () {
    Route::get('/', [SACMapController::class, 'map'])->name('index');
    Route::get('/qrcode', function () { return view('SAC.public.qrcode'); })->name('qrcode');
    Route::get('/search', [SACMapController::class, 'search'])->name('search');
    Route::get('/booth/{boothId}/edit', [SACMapController::class, 'editBooth'])->name('edit-booth');
    Route::post('/booth/{boothId}/update', [SACMapController::class, 'updateBooth'])->name('update-booth');
    Route::get('/import', [SACMapController::class, 'bulkImport'])->name('import');
    Route::post('/import', [SACMapController::class, 'bulkImport'])->name('import.post');
});
// SAC Phase 5 Ã¢â‚¬â€ Public Map & Search (bila login)
Route::prefix('public/sac')->name('public.')->group(function () {
    Route::get('/map', [PublicSACMapController::class, 'map'])->name('map');
    Route::get('/search', [PublicSACMapController::class, 'search'])->name('search');
});
// SAC Phase 1.1.1.4 + 1.1.2.6 Ã¢â‚¬â€ Penalties
Route::prefix('sac/penalties')->name('penalties.')->group(function () {
    Route::get('/', [PenaltyController::class, 'index'])->name('index');
    Route::get('/create', [PenaltyController::class, 'create'])->name('create');
    Route::post('/', [PenaltyController::class, 'store'])->name('store');
    Route::get('/report', [PenaltyController::class, 'report'])->name('report');
    Route::get('/{id}', [PenaltyController::class, 'show'])->name('show');
    Route::post('/{id}/mark-paid', [PenaltyController::class, 'markPaid'])->name('mark-paid');
    Route::post('/{id}/waive', [PenaltyController::class, 'waive'])->name('waive');
});
// SAC 1.1.1.2 Ã¢â‚¬â€ Pavilion Sponsorship (Normal / Sponsored)
Route::prefix('sac/pavilions')->name('pavilions.')->group(function () {
    Route::get('/', [PavilionSponsorshipController::class, 'index'])->name('index');
    Route::post('/{pavilionId}/toggle', [PavilionSponsorshipController::class, 'toggle'])->name('toggle');
    Route::post('/bulk-update', [PavilionSponsorshipController::class, 'bulkUpdate'])->name('bulk-update');
});
// SAC 1.1.1.1 Ã¢â‚¬â€ Company Category (Local/International)
Route::prefix('sac/company-categories')->name('company-categories.')->group(function () {
    Route::get('/', [CompanyCategoryController::class, 'index'])->name('index');
    Route::post('/{companyId}/update', [CompanyCategoryController::class, 'update'])->name('update');
    Route::post('/bulk-update', [CompanyCategoryController::class, 'bulkUpdate'])->name('bulk-update');
});
// SAC 1.1.5.1 Ã¢â‚¬â€ B2B (Company Profile + Sector Choice)
Route::prefix('sac/b2b')->name('b2b.')->group(function () {
    Route::get('/', [B2BController::class, 'index'])->name('index');
    Route::get('/{companyId}/view', [B2BController::class, 'view'])->name('view');
    Route::get('/{companyId}/edit', [B2BController::class, 'edit'])->name('edit');
    Route::post('/{companyId}/update', [B2BController::class, 'update'])->name('update');
});
// SAC 1.1.5.1 Ã¢â‚¬â€ Exhibitor B2B (Self-Service + Matching + Analytics)
Route::prefix('exhibitor/b2b')->name('exhibitor.b2b.')->group(function () {
    Route::get('/', [ExhibitorB2BController::class, 'dashboard'])->name('dashboard');
    Route::get('/edit', [ExhibitorB2BController::class, 'edit'])->name('edit');
    Route::post('/update', [ExhibitorB2BController::class, 'update'])->name('update');
    Route::get('/matches', [ExhibitorB2BController::class, 'matches'])->name('matches');
    Route::get('/export-matches', [ExhibitorB2BController::class, 'exportMatches'])->name('export-matches');
    Route::post('/request-meeting', [ExhibitorB2BController::class, 'requestMeeting'])->name('request-meeting');
    Route::get('/analytics', [ExhibitorB2BController::class, 'analytics'])->name('analytics');
    
    // Meeting inbox & response
    Route::get('/meetings', [ExhibitorB2BController::class, 'meetingInbox'])->name('meeting-inbox');
    Route::post('/meetings/{requestId}/respond', [ExhibitorB2BController::class, 'respondMeeting'])->name('respond-meeting');
    Route::get('/meetings/{requestId}', [ExhibitorB2BController::class, 'viewMeeting'])->name('view-meeting');
    
    // Notifications
    Route::get('/notifications', [ExhibitorB2BController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{notificationId}/read', [ExhibitorB2BController::class, 'markNotificationRead'])->name('mark-notification-read');
    Route::post('/notifications/mark-all-read', [ExhibitorB2BController::class, 'markAllNotificationsRead'])->name('mark-all-notifications-read');
});

// SAC 1.1.5.1 Ã¢â‚¬â€ B2B Subscription (Monetization)
Route::prefix('exhibitor/b2b')->name('exhibitor.b2b.')->group(function () {
    Route::get('/pricing', [B2BSubscriptionController::class, 'pricing'])->name('pricing');
    Route::post('/subscribe', [B2BSubscriptionController::class, 'subscribe'])->name('subscribe');
    Route::get('/payment/{subscriptionId}', [B2BSubscriptionController::class, 'payment'])->name('payment');
    Route::post('/payment/{subscriptionId}/verify', [B2BSubscriptionController::class, 'verifyPayment'])->name('verify-payment');
    Route::get('/subscription', [B2BSubscriptionController::class, 'subscription'])->name('subscription');
});
// SAC 1.1.5.1 Ã¢â‚¬â€ Admin B2B Management (Revenue + Monitoring)
Route::prefix('sac/admin/b2b')->name('admin.b2b.')->group(function () {
    Route::get('/', [AdminB2BController::class, 'dashboard'])->name('dashboard');
    Route::get('/subscriptions', [AdminB2BController::class, 'subscriptions'])->name('subscriptions');
    Route::post('/subscriptions/{subscriptionId}/verify', [AdminB2BController::class, 'verifyPayment'])->name('verify-payment');
    Route::post('/subscriptions/{subscriptionId}/reject', [AdminB2BController::class, 'rejectSubscription'])->name('reject');
    Route::get('/meetings', [AdminB2BController::class, 'meetings'])->name('meetings');
    Route::get('/notifications', [AdminB2BController::class, 'notifications'])->name('notifications');
});
// SAC Ã¢â‚¬â€ Event Date Management (Admin)
Route::prefix('sac/events')->name('sac.events.')->group(function () {
    Route::get('/', [EventDateController::class, 'index'])->name('index');
    Route::get('/{eventId}/edit', [EventDateController::class, 'edit'])->name('edit');
    Route::post('/{eventId}/update', [EventDateController::class, 'update'])->name('update');
});
// SAC 1.1.3.1 Ã¢â‚¬â€ Sub-Exhibitors Management
Route::prefix('sac/sub-exhibitors')->name('sub-exhibitors.')->group(function () {
    Route::get('/', [SubExhibitorController::class, 'index'])->name('index');
    Route::get('/create', [SubExhibitorController::class, 'create'])->name('create');
    Route::post('/', [SubExhibitorController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [SubExhibitorController::class, 'edit'])->name('edit');
    Route::post('/{id}/update', [SubExhibitorController::class, 'update'])->name('update');
    Route::post('/{id}/delete', [SubExhibitorController::class, 'destroy'])->name('destroy');
});
// SAC 1.1.3.2 Ã¢â‚¬â€ Participation Rules
Route::prefix('sac/rules')->name('rules.')->group(function () {
    Route::get('/', [ParticipationRulesController::class, 'index'])->name('index');
    Route::post('/accept', [ParticipationRulesController::class, 'accept'])->name('accept');
});
// ===== Live Navigation (Phase 2) =====
Route::prefix('live-map')->name('live-map.')->group(function () {
    Route::get('/', [\App\Http\Controllers\SAC\LiveNavigationController::class, 'index'])->name('index');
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
