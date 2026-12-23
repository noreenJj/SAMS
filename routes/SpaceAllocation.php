<?php
use App\Http\Controllers\booking\bookingController;
use App\Http\Controllers\booking\BookingReportsController;
use App\Http\Controllers\booking\BookingSuspensionController;
use App\Http\Controllers\booking\BookingTransferController;
use App\Http\Controllers\booking\eventBookingController;
use App\Http\Controllers\booking\serviceBookingController;
use App\Http\Controllers\booking\SpaceOccupancyController;
use App\Http\Controllers\Catalogy\CatalogueSettingController;
use App\Http\Controllers\Permits\PermitsController;
use Illuminate\Support\Facades\Route;

Route::prefix('spaceAllocation')->middleware('auth')->group(function() {
    Route::resource('booking',bookingController::class);
    Route::resource('event-booking-spaces',eventBookingController::class);
    Route::resource('book-services',serviceBookingController::class)->middleware('contract.signed');
    Route::resource('booking_transfer',BookingTransferController::class);
    Route::get('space_occupancy',[SpaceOccupancyController::class,'index'])->name('space_occupancy');
    Route::get('space_occupancy/export',[SpaceOccupancyController::class,'export'])->name('space_occupancy.export');
    Route::get('booking_reports/suspended',[BookingReportsController::class,'suspended'])->name('booking_reports.suspended');
    Route::get('booking_reports/relocated',[BookingReportsController::class,'relocated'])->name('booking_reports.relocated');
    Route::post('booking/{bookingId}/hold',[BookingSuspensionController::class,'hold'])->name('booking.hold');
    Route::post('booking/{bookingId}/reinstate',[BookingSuspensionController::class,'reinstate'])->name('booking.reinstate');
    Route::post('booking/{bookingId}/release',[BookingSuspensionController::class,'release'])->name('booking.release');
    Route::resource('iopermits',PermitsController::class);
    Route::get('search_permit',[PermitsController::class,'seachPermit'])->name('search_permit');
    Route::post('exhibited_product_changes',[PermitsController::class,'UpdateProductExhibited'])->name('exhibited_product_changes');
    
    Route::get('confirm_participation',[CatalogueSettingController::class,'confirmParticipation'])->name('confirm_participation');
    Route::get('participation_form/{participationId}',[CatalogueSettingController::class,'getParticipationForm'])->name('participation_form');
    Route::put('submit_form/{participationId}',[CatalogueSettingController::class,'uploadParticipationForm'])->name('submit_form');
    Route::get('upload_form/{participationId}',[CatalogueSettingController::class,'goToUploadForm'])->name('upload_form');
    Route::get('pending_bookings',[bookingController::class,'pendingBooking'])->name('pending_bookings');
});