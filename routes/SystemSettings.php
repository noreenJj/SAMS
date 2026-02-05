<?php

use App\Http\Controllers\settings\DefaultSettingsController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth'])->group(function () {
    Route::resource('default_settings', DefaultSettingsController::class);
    // ================= SYSTEM SETTINGS =================
    Route::patch(
        '/settings/default',
        [DefaultSettingsController::class, 'update']
    )->name('default_settings.update');

    Route::get(
        '/settings/default',
        [DefaultSettingsController::class, 'index']
    )->name('default_settings.index');

    // ================= SYSTEM COMMANDS =================
    Route::post(
        '/settings/system/command',
        [DefaultSettingsController::class, 'runSystemCommand']
    )->name('settings.runCommand');

});
