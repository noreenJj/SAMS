<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SAC\SACReportController;

/*
|--------------------------------------------------------------------------
| SAC Reports Routes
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
