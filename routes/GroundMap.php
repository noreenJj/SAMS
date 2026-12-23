<?php

use App\Http\Controllers\GroundMapController;
use Illuminate\Support\Facades\Route;

/*
| Sabasaba ground map, a Next.js app (public/ground-map, source next/ground-map).
| The page itself is /live-map in SAC.php. Looking needs no login; the
| controller checks the role and the typed phrase for every change.
*/
Route::prefix('ground-map-api')->name('ground-map.')->group(function () {
    Route::get('map', [GroundMapController::class, 'map'])->name('map');

    Route::middleware('auth')->group(function () {
        Route::post('unlock', [GroundMapController::class, 'unlock'])->middleware('throttle:10,1')->name('unlock');
        Route::post('lock', [GroundMapController::class, 'lock'])->name('lock');
        Route::match(['get', 'post', 'put', 'delete'], 'admin/{path}', [GroundMapController::class, 'forward'])
            ->where('path', '.*')->name('forward');
    });
});
