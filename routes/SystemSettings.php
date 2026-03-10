<?php

use App\Http\Controllers\settings\DefaultSettingsController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth'])->group(function () {
    Route::resource('default_settings', DefaultSettingsController::class);

    // ================= SYSTEM COMMANDS =================
    Route::post(
        '/settings/system/command',
        [DefaultSettingsController::class, 'runSystemCommand']
    )->name('settings.runCommand');

});
