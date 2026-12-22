<?php

use App\Http\Controllers\ContractSigningController;
use App\Http\Controllers\ContractsManagementController;
use Illuminate\Support\Facades\Route;

/*
| Flutter contract-signing web app (public/flutter/contract-signing).
| Source: flutter/contract_signing in this repository.
| All routes need a SAMS login; the controller checks who may open which contract.
*/
Route::middleware('auth')->group(function () {
    // Contracts Management (admin list, needs the view-contracts permission).
    Route::get('contracts-management', [ContractsManagementController::class, 'index'])->name('contracts.index');
    // Old address of the signing app, kept so existing links still work.
    Route::get('contract_signing', fn () => redirect()->route('contract.signing', request()->query()));

    Route::get('contract-signing', [ContractSigningController::class, 'open'])->name('contract.signing');
    Route::get('my-contract', [ContractSigningController::class, 'myContract'])->name('contracts.my-contract');

    Route::get('contract-api/status', [ContractSigningController::class, 'status'])->name('contract.api.status');
    Route::post('contract-api/sign', [ContractSigningController::class, 'sign'])->name('contract.api.sign');
    Route::get('contract-api/signature/{id}', [ContractSigningController::class, 'signatureImage'])
        ->whereNumber('id')->name('contract.api.signature');
    Route::get('contract-api/organiser-signature', [ContractSigningController::class, 'organiserSignature'])
        ->name('contract.api.organiser-signature');
});
