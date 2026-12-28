<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Legacy exhibitor URLs
|--------------------------------------------------------------------------
| These paths now reuse the existing booking, invoice, badge, sticker,
| service, and contract pages instead of separate exhibitor screens.
*/

Route::middleware(['web', 'auth'])->group(function () {
    Route::redirect('/my-bookings', '/spaceAllocation/booking')->name('exhibitor.my-bookings');
    Route::redirect('/my-pavilions', '/spaceAllocation/booking')->name('exhibitor.my-pavilions');
    Route::redirect('/my-invoices', '/accountingManagement/adviceNotes/create')->name('exhibitor.my-invoices');
    Route::redirect('/my-services', '/spaceAllocation/book-services')->name('exhibitor.my-services');
    Route::redirect('/my-badges', '/badgesManagement/exhibitors_list')->name('exhibitor.my-badges');
    Route::redirect('/my-stickers', '/badgesManagement/stickers')->name('exhibitor.my-stickers');
});
