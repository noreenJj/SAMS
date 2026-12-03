<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class B2BController extends Controller
{
    /**
     * Orodha ya companies na B2B profile
     */
    public function index(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $query = DB::table('companies')
            ->select(
                'companyID',
                'companyName',
                'companyEmail',
                'country',
                'region',
                'council',
                'institution_type',
                'originality',
                'status'
            );

        if ($request->filled('institution_type')) {
            $query->where('institution_type', $request->institution_type);
        }

        if ($request->filled('country')) {
            $query->where('country', 'LIKE', '%' . $request->country . '%');
        }

        if ($request->filled('search')) {
            $query->where('companyName', 'LIKE', '%' . $request->search . '%');
        }

        // Filter by profile status
        if ($request->filled('profile_status')) {
            if ($request->profile_status === 'complete') {
                $query->whereNotNull('country')
                    ->whereNotNull('council')
                    ->whereNotNull('institution_type')
                    ->whereExists(function ($q) {
                        $q->select(DB::raw(1))
                            ->from('company_sectors')
                            ->whereRaw('company_sectors.companyID = companies.companyID');
                    });
            } elseif ($request->profile_status === 'incomplete') {
                $query->where(function ($q) {
                    $q->whereNull('country')
                        ->orWhereNull('council')
                        ->orWhereNull('institution_type')
                        ->orWhereNotExists(function ($sub) {
                            $sub->select(DB::raw(1))
                                ->from('company_sectors')
                                ->whereRaw('company_sectors.companyID = companies.companyID');
                        });
                });
            }
        }

        $companies = $query->orderBy('companyName')->paginate(30);

        // Kwa kila company, pata sectors zake
        $companyIds = $companies->pluck('companyID')->toArray();
        
        $sectorsByCompany = [];
        if (!empty($companyIds)) {
            $companySectors = DB::table('company_sectors')
                ->join('sectors', 'company_sectors.sectorID', '=', 'sectors.sectorID')
                ->whereIn('company_sectors.companyID', $companyIds)
                ->select('company_sectors.companyID', 'sectors.sectorName', 'company_sectors.is_primary')
                ->get();
            
            foreach ($companySectors as $cs) {
                if (!isset($sectorsByCompany[$cs->companyID])) {
                    $sectorsByCompany[$cs->companyID] = [];
                }
                $sectorsByCompany[$cs->companyID][] = $cs;
            }
        }

        // Statistics
        $totalCompanies = DB::table('companies')->where('status', 1)->count();
        $withCountry = DB::table('companies')->where('status', 1)->whereNotNull('country')->count();
        $withCouncil = DB::table('companies')->where('status', 1)->whereNotNull('council')->count();
        $withSectors = DB::table('company_sectors')->distinct()->count('companyID');
        
        // B2B Profile Completion
        $completeProfiles = DB::table('companies')
            ->where('status', 1)
            ->whereNotNull('country')
            ->whereNotNull('council')
            ->whereNotNull('institution_type')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('company_sectors')
                    ->whereRaw('company_sectors.companyID = companies.companyID');
            })
            ->count();
        
        $incompleteProfiles = $totalCompanies - $completeProfiles;
        $completionRate = $totalCompanies > 0 ? round(($completeProfiles / $totalCompanies) * 100, 1) : 0;

        return view('SAC.b2b.index', compact(
            'companies', 'totalCompanies', 'withCountry',
            'withCouncil', 'withSectors', 'sectorsByCompany',
            'completeProfiles', 'incompleteProfiles', 'completionRate'
        ));
    }

    /**
     * Edit B2B profile ya company moja
     */
    public function edit($companyId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $company = DB::table('companies')->where('companyID', $companyId)->first();

        if (!$company) {
            return back()->with('fail', 'Company not found');
        }

        // Sectors zote
        $sectors = DB::table('sectors')
            ->where('sectorStatus', 1)
            ->orderBy('sectorName')
            ->get(['sectorID', 'sectorName']);

        // Sectors zilizochaguliwa
        $selectedSectors = DB::table('company_sectors')
            ->where('companyID', $companyId)
            ->get(['sectorID', 'is_primary']);

        return view('SAC.b2b.edit', compact('company', 'sectors', 'selectedSectors'));
    }

    /**
     * View B2B profile — full details
     */
    public function view($companyId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $company = DB::table('companies')->where('companyID', $companyId)->first();

        if (!$company) {
            return back()->with('fail', 'Company not found');
        }

        // Sectors zilizochaguliwa
        $selectedSectors = DB::table('company_sectors')
            ->join('sectors', 'company_sectors.sectorID', '=', 'sectors.sectorID')
            ->where('company_sectors.companyID', $companyId)
            ->select('sectors.sectorName', 'sectors.sectorID', 'company_sectors.is_primary')
            ->orderBy('company_sectors.is_primary', 'DESC')
            ->get();

        return view('SAC.b2b.view', compact('company', 'selectedSectors'));
    }

    /**
     * Update B2B profile
     */
    public function update(Request $request, $companyId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'country' => 'nullable|string|max:255',
            'council' => 'nullable|string|max:255',
            'institution_type' => 'nullable|in:PUBLIC,PRIVATE,JOINT_VENTURE',
            'sector_ids' => 'nullable|array',
            'sector_ids.*' => 'string',
        ]);

        // Update company profile
        DB::table('companies')->where('companyID', $companyId)->update([
            'country' => $request->country,
            'council' => $request->council,
            'institution_type' => $request->institution_type,
            'updated_at' => now(),
        ]);

        // Update sectors — delete old, insert new
        DB::table('company_sectors')->where('companyID', $companyId)->delete();

        if ($request->filled('sector_ids')) {
            foreach ($request->sector_ids as $index => $sectorId) {
                DB::table('company_sectors')->insert([
                    'id' => (string) Str::uuid(),
                    'companyID' => $companyId,
                    'sectorID' => $sectorId,
                    'is_primary' => $index === 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return redirect()->route('b2b.index')->with('success', 'B2B profile updated successfully.');
    }
}