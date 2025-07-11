<?php

use App\Http\Controllers\controls\userAuditController;
use App\Http\Controllers\settings\accountSettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('systemSettings')->middleware('auth')->group(function () {
    
    

});
