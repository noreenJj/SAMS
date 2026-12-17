<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PavilionSponsorshipController extends Controller
{
    /**
     * Orodha ya pavilions na sponsorship type
     */
    public function index(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $query = DB::table('pavilions')
            ->leftJoin('booked_pavilions', 'pavilions.pavilionID', '=', 'booked_pavilions.pavilionID')
            ->leftJoin('companies', 'booked_pavilions.companyID', '=', 'companies.companyID')
            ->select(
                'pavilions.pavilionID',
                'pavilions.pavilionName',
                'pavilions.pavilion_size as pavilionSize',
                'pavilions.bookingStatus',
                'pavilions.sponsorship_type',
                'companies.companyName'
            );

        if ($request->filled('sponsorship_type')) {
            $query->where('pavilions.sponsorship_type', $request->sponsorship_type);
        }

        $pavilions = $query->orderBy('pavilions.pavilionName')->get();

        $totalPavilions = $pavilions->count();
        $sponsoredPavilions = $pavilions->where('sponsorship_type', 'SPONSORED')->count();
        $normalPavilions = $pavilions->where('sponsorship_type', 'NORMAL')->count();

        return view('SAC.pavilion-sponsorship.index', compact(
            'pavilions', 'totalPavilions', 'sponsoredPavilions', 'normalPavilions'
        ));
    }

    /**
     * Toggle sponsorship type (NORMAL <-> SPONSORED)
     */
    public function toggle(Request $request, $pavilionId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $pavilion = DB::table('pavilions')->where('pavilionID', $pavilionId)->first();

        if (!$pavilion) {
            return back()->with('fail', 'Pavilion not found');
        }

        $newType = $pavilion->sponsorship_type === 'SPONSORED' ? 'NORMAL' : 'SPONSORED';

        DB::table('pavilions')->where('pavilionID', $pavilionId)->update([
            'sponsorship_type' => $newType,
            'updated_at' => now(),
        ]);

        return back()->with('success', "Pavilion '{$pavilion->pavilionName}' imebadilishwa kuwa " . ucfirst(strtolower($newType)));
    }

    /**
     * Bulk update — badilisha pavilions nyingi kwa pamoja
     */
    public function bulkUpdate(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'pavilion_ids' => 'required|array',
            'pavilion_ids.*' => 'string',
            'sponsorship_type' => 'required|in:NORMAL,SPONSORED',
        ]);

        $updated = DB::table('pavilions')
            ->whereIn('pavilionID', $request->pavilion_ids)
            ->update([
                'sponsorship_type' => $request->sponsorship_type,
                'updated_at' => now(),
            ]);

        return back()->with('success', "Pavilions {$updated} zimebadilishwa kuwa {$request->sponsorship_type}");
    }
}