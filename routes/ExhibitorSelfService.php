<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Exhibitor Self-Service Routes
|--------------------------------------------------------------------------
| Routes hizi zinaruhusu exhibitor kujifanyia mwenyewe:
| - Book space/booth
| - View/manage bookings
| - Order services
| - View/pay invoices
| - Manage sub-exhibitors, products
| - View contracts, badges, stickers
*/

Route::middleware(['web', 'auth'])->group(function () {

    // MY BOOKINGS (Space)
    Route::get('/my-bookings', function () {
        $user = Auth::user();
        $myCompany = DB::table('company_admins')
            ->join('companies', 'companies.companyID', '=', 'company_admins.companyId')
            ->where('company_admins.adminId', $user->user_uuid)
            ->first();
        
        $bookings = $myCompany ? DB::table('booked_booths')
            ->leftJoin('booths', 'booked_booths.boothID', '=', 'booths.boothID')
            ->leftJoin('pavilions', 'booths.pavilionID', '=', 'pavilions.pavilionID')
            ->where('booked_booths.companyID', $myCompany->companyID)
            ->select('booked_booths.*', 'booths.boothNo', 'booths.boothSize', 'pavilions.pavilionName')
            ->get() : collect();
        
        return view('exhibitor.my-bookings', compact('bookings', 'myCompany'));
    })->name('exhibitor.my-bookings');

    // MY PAVILIONS
    Route::get('/my-pavilions', function () {
        $user = Auth::user();
        $myCompany = DB::table('company_admins')
            ->join('companies', 'companies.companyID', '=', 'company_admins.companyId')
            ->where('company_admins.adminId', $user->user_uuid)
            ->first();
        
        $pavilions = $myCompany ? DB::table('booked_pavilions')
            ->leftJoin('pavilions', 'booked_pavilions.pavilionID', '=', 'pavilions.pavilionID')
            ->where('booked_pavilions.companyID', $myCompany->companyID)
            ->select('booked_pavilions.*', 'pavilions.pavilionName')
            ->get() : collect();
        
        return view('exhibitor.my-pavilions', compact('pavilions', 'myCompany'));
    })->name('exhibitor.my-pavilions');

    // MY INVOICES
    Route::get('/my-invoices', function () {
        $user = Auth::user();
        $myCompany = DB::table('company_admins')
            ->join('companies', 'companies.companyID', '=', 'company_admins.companyId')
            ->where('company_admins.adminId', $user->user_uuid)
            ->first();
        
        $invoices = $myCompany ? DB::table('advice_notes')
            ->where('companyID', $myCompany->companyID)
            ->where('advice_note_status', '!=', 'CANCELED')
            ->orderByDesc('created_at')
            ->get() : collect();
        
        $totalOutstanding = $invoices->sum(function ($inv) {
            return ($inv->total_amount ?? 0) - ($inv->amount_paid ?? 0);
        });
        
        return view('exhibitor.my-invoices', compact('invoices', 'myCompany', 'totalOutstanding'));
    })->name('exhibitor.my-invoices');

    // MY SERVICES / ORDERS
    Route::get('/my-services', function () {
        $user = Auth::user();
        $myCompany = DB::table('company_admins')
            ->join('companies', 'companies.companyID', '=', 'company_admins.companyId')
            ->where('company_admins.adminId', $user->user_uuid)
            ->first();
        
        return view('exhibitor.my-services', compact('myCompany'));
    })->name('exhibitor.my-services');

    // MY BADGES
    Route::get('/my-badges', function () {
        $user = Auth::user();
        $myCompany = DB::table('company_admins')
            ->join('companies', 'companies.companyID', '=', 'company_admins.companyId')
            ->where('company_admins.adminId', $user->user_uuid)
            ->first();
        
        return view('exhibitor.my-badges', compact('myCompany'));
    })->name('exhibitor.my-badges');

    // MY STICKERS
    Route::get('/my-stickers', function () {
        $user = Auth::user();
        $myCompany = DB::table('company_admins')
            ->join('companies', 'companies.companyID', '=', 'company_admins.companyId')
            ->where('company_admins.adminId', $user->user_uuid)
            ->first();
        
        return view('exhibitor.my-stickers', compact('myCompany'));
    })->name('exhibitor.my-stickers');
});