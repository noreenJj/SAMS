<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicSACMapController extends Controller
{
    /**
     * Public map — bila login
     * Mtembeleaji anaweza kuona booths na pavilions
     */
    public function map(Request $request)
    {
        $booths = DB::table('booths')
            ->leftJoin('booked_booths', 'booths.boothID', '=', 'booked_booths.boothID')
            ->leftJoin('companies', 'booked_booths.companyID', '=', 'companies.companyID')
            ->leftJoin('booth_categories', 'booths.booth_category', '=', 'booth_categories.booth_category_id')
            ->select(
                'booths.boothID',
                'booths.boothNo',
                'booths.boothSize',
                'booth_categories.category_name',
                'booths.bookingStatus',
                'booths.latitude',
                'booths.longitude',
                'booths.location',
                'companies.companyName'
            )
            ->whereNotNull('booths.latitude')
            ->whereNotNull('booths.longitude')
            ->get();

        $pavilions = DB::table('pavilions')
            ->select('pavilionID', 'pavilionName', 'latitude', 'longitude')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $totalBooths = DB::table('booths')->count();
        $boothsWithCoords = $booths->count();

        return view('SAC.public.map', compact('booths', 'pavilions', 'totalBooths', 'boothsWithCoords'));
    }

    /**
     * Public search — bila login
     * Mtembeleaji anaweza ku-search exhibitors
     */
    public function search(Request $request)
    {
        $query = $request->input('q', '');
        $results = collect();

        if (strlen($query) >= 2) {
            $booths = DB::table('booths')
                ->leftJoin('booked_booths', 'booths.boothID', '=', 'booked_booths.boothID')
                ->leftJoin('companies', 'booked_booths.companyID', '=', 'companies.companyID')
                ->select(
                    'booths.boothID as id',
                    'booths.boothNo as name',
                    'companies.companyName as company',
                    'booths.bookingStatus as status',
                    DB::raw("'BOOTH' as type")
                )
                ->where(function ($q) use ($query) {
                    $q->where('booths.boothNo', 'LIKE', "%{$query}%")
                      ->orWhere('companies.companyName', 'LIKE', "%{$query}%");
                })
                ->limit(30)
                ->get();

            $companies = DB::table('companies')
                ->select(
                    'companyID as id',
                    'companyName as name',
                    'region as company',
                    DB::raw("NULL as status"),
                    DB::raw("'COMPANY' as type")
                )
                ->where('companyName', 'LIKE', "%{$query}%")
                ->where('status', 1)
                ->limit(30)
                ->get();

            $results = $booths->concat($companies);
        }

        return view('SAC.public.search', compact('query', 'results'));
    }
}