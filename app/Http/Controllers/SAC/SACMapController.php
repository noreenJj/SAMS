<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SACMapController extends Controller
{
    /**
     * Ramani ya booths na pavilions
     * Wote walio-login (Admin, Exhibitor, Visitor) wanaweza kuona
     */
    public function map(Request $request)
    {
        if (!Auth::check()) {
            abort(403, 'Unauthorized');
        }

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

        return view('SAC.map.index', compact('booths', 'pavilions', 'totalBooths', 'boothsWithCoords'));
    }

    /**
     * Search — tafuta exhibitor, booth, pavilion
     * Wote walio-login wanaweza ku-search
     */
    public function search(Request $request)
    {
        if (!Auth::check()) {
            abort(403, 'Unauthorized');
        }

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
                ->limit(20)
                ->get();

            $pavilions = DB::table('pavilions')
                ->leftJoin('booked_pavilions', 'pavilions.pavilionID', '=', 'booked_pavilions.pavilionID')
                ->leftJoin('companies', 'booked_pavilions.companyID', '=', 'companies.companyID')
                ->select(
                    'pavilions.pavilionID as id',
                    'pavilions.pavilionName as name',
                    'companies.companyName as company',
                    DB::raw("NULL as status"),
                    DB::raw("'PAVILION' as type")
                )
                ->where(function ($q) use ($query) {
                    $q->where('pavilions.pavilionName', 'LIKE', "%{$query}%")
                      ->orWhere('companies.companyName', 'LIKE', "%{$query}%");
                })
                ->limit(20)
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
                ->limit(20)
                ->get();

            $results = $booths->concat($pavilions)->concat($companies);
        }

        return view('SAC.map.search', compact('query', 'results'));
    }

    /**
     * Admin UI — kuweka lat/lng kwa booth
     * Admin PEKEE
     */
    public function editBooth($boothId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $booth = DB::table('booths')->where('boothID', $boothId)->first();

        if (!$booth) {
            return back()->with('fail', 'Booth not found');
        }

        return view('SAC.map.edit-booth', compact('booth'));
    }

    /**
     * Update lat/lng kwa booth
     * Admin PEKEE
     */
    public function updateBooth(Request $request, $boothId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'location' => 'nullable|string|max:255',
        ]);

        DB::table('booths')->where('boothID', $boothId)->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'location' => $request->location,
            'updated_at' => now(),
        ]);

        return redirect()->route('map.index')->with('success', 'Booth coordinates updated successfully');
    }

    /**
     * Bulk import — upload CSV
     * Admin PEKEE
     */
    public function bulkImport(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        if ($request->isMethod('post')) {
            $request->validate([
                'csv_file' => 'required|file|mimes:csv,txt|max:5120',
            ]);

            $file = $request->file('csv_file');
            $handle = fopen($file->getRealPath(), 'r');
            $header = fgetcsv($handle);

            $updated = 0;
            $notFound = 0;

            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) < 3) continue;

                $boothNo = trim($row[0]);
                $latitude = trim($row[1]);
                $longitude = trim($row[2]);
                $location = isset($row[3]) ? trim($row[3]) : null;

                $booth = DB::table('booths')->where('boothNo', $boothNo)->first();
                if ($booth) {
                    DB::table('booths')->where('boothID', $booth->boothID)->update([
                        'latitude' => $latitude ?: null,
                        'longitude' => $longitude ?: null,
                        'location' => $location,
                        'updated_at' => now(),
                    ]);
                    $updated++;
                } else {
                    $notFound++;
                }
            }

            fclose($handle);

            return redirect()->route('map.import')->with('success', "Updated: {$updated} booths. Not found: {$notFound} booths.");
        }

        $totalBooths = DB::table('booths')->count();
        $boothsWithCoords = DB::table('booths')->whereNotNull('latitude')->whereNotNull('longitude')->count();

        return view('SAC.map.bulk-import', compact('totalBooths', 'boothsWithCoords'));
    }
}