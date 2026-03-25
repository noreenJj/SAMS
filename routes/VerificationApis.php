<?php
use App\Http\Controllers\APIs\ValidationApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('gateCollection')->group(function () {
    Route::resource('verification',ValidationApiController::class);
    Route::post('gate_verification',[ValidationApiController::class,'eGateVerification']);
    Route::post('open_gate',[ValidationApiController::class,'openGate']);
    Route::get('load-test-tickets',[ValidationApiController::class,'loadTestTickets']);
});
