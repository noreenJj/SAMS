<?php

use App\Http\Controllers\Downloads\DownloadController;
use App\Http\Controllers\ePermit\permitReportController;
use App\Http\Controllers\ExpoControllers\ExpoBackEndController;
use App\Http\Controllers\reports\adviceNoteReports;
use App\Http\Controllers\reports\bookedUnbookedReportController;
use App\Http\Controllers\reports\exhibitionCollectionController;
use App\Http\Controllers\reports\ExhibitorBadgesController;
use App\Http\Controllers\reports\exhibitorsReports;
use App\Http\Controllers\reports\invoiceReportController;
use App\Http\Controllers\reports\pavilionReportController;
use App\Http\Controllers\reports\ProductReportController;
use App\Http\Controllers\reports\reportController;
use App\Http\Controllers\reports\SponsorShipReportController;
use App\Http\Controllers\specialWorkController;
use App\Http\Controllers\Vistors\GroundVisitorsCountController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth']], function() {
// Route::get('export_companies', [DownloadController::class, 'ExportCompanies']);
Route::get('export_companies',[DownloadController::class,'ExportCompanies'])->name('export_companies');
Route::get('download_invoice', [DownloadController::class, 'DownloadInvoice'])->name('download_invoice'); // download invoice
Route::get('collection_report', [DownloadController::class, 'ExportCollectionReport'])->name('collection_report'); // download invoice
Route::get('space_report', [DownloadController::class, 'ExportSpaceReport'])->name('space_report'); // download invoice
Route::resource('reports',reportController::class);
Route::resource('pavilionReports',pavilionReportController::class);
Route::resource('invoice-reports',invoiceReportController::class);
Route::resource('space-booking-report',bookedUnbookedReportController::class);
Route::resource('exhibitors',exhibitorsReports::class);
Route::resource('adviceNote-reports',adviceNoteReports::class);
Route::resource('collection_reports',exhibitionCollectionController::class);
Route::resource('exhibition_products',ProductReportController::class);
Route::get('downloadoffFairInvoice',[DownloadController::class,'DownloadOffFairInvoice'])->name('downloadOffFairInvoice');

#---TEST FUNCTION ------#
Route::get('test_function',[bookedUnbookedReportController::class,'testFunction'])->name('test_funtion');
Route::resource('ground_visitors',GroundVisitorsCountController::class);

Route::get('collectionReport',[invoiceReportController::class,'collectionReport'])->name('collectionReport');
Route::post('exportCollectionReport',[invoiceReportController::class,'ExportCollectionReport'])->name('exportCollectionReport');

Route::get('general-report',[invoiceReportController::class,'generalReport'])->name('general-report');
Route::get('export-general-report',[invoiceReportController::class,'ExportGeneralReport'])->name('export-general-report');

Route::get('sponsorship_report',[SponsorShipReportController::class,'loadSponsorshipData'])->name('sponsorship_report');
Route::post('exportSponsoshipReport',[SponsorShipReportController::class,'ExportSponsorshipReport'])->name('exportSponsoshipReport');

Route::get('permit_reports',[permitReportController::class,'getPermitReports'])->name('permit_reports');
Route::post('export_permit_reports',[permitReportController::class,'ExportPermitReport'])->name('export_permit_reports');

// =========added ePermit reports=============
Route::get('permit-reports/submitted', [permitReportController::class,'getSubmittedReports'])->name('permit_reports.submitted');

Route::get('permit-reports/not-submitted', [permitReportController::class,'getNotSubmittedReports'])->name('permit_reports.not_submitted');

Route::get('permit-reports/reviewed', [permitReportController::class,'getReviewedReports'])->name('permit_reports.reviewed');

Route::get('permit-reports/issued-certificates', [permitReportController::class,'getIssuedCertificateReports'])->name('permit_reports.issued');

Route::get('permit-reports/all', [permitReportController::class,'getAllReports'])->name('permit_reports.all');
Route::get('permit-invoice-reports/paid',[permitReportController::class, 'getPaidInvoiceReports'])->name('permit_invoice_reports.paid');

Route::get('permit-invoice-reports/not-paid',[permitReportController::class, 'getNotPaidInvoiceReports'])->name('permit_invoice_reports.not_paid');

Route::get('permit-invoice-reports/{type}/export',[permitReportController::class, 'exportInvoiceReport'])->name('permit_invoice_reports.export');

Route::get('permit-reports/expired',[permitReportController::class, 'getExpiredPermitReports'])->name('permit_reports.expired');

Route::get('permit-reports/revenue',[permitReportController::class, 'getPermitRevenueReport'])->name('permit_reports.revenue');
Route::get('permit-reports/expired/export',[permitReportController::class, 'exportExpiredPermitReports'])->name('permit_reports.expired.export');

Route::get('permit-reports/revenue/export',[permitReportController::class, 'exportPermitRevenueReport'])->name('permit_reports.revenue.export');
//==============end of ePermit reports=================

Route::resource('generate',ExhibitorBadgesController::class);

Route::get('tnblc_report',[specialWorkController::class,'getAllApplication'])->name('tnblc_report');

});

//
