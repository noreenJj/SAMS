<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CompanyCategoryController extends Controller
{
    /**
     * Orodha ya companies na category (DOMESTIC/FOREIGN/JOINT_VENTURE)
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
                'region',
                'originality',
                'status'
            );

        // Filter by category
        if ($request->filled('originality')) {
            if ($request->originality === 'NULL') {
                $query->whereNull('originality');
            } else {
                $query->where('originality', $request->originality);
            }
        }

        // Filter by region
        if ($request->filled('region')) {
            $query->where('region', 'LIKE', '%' . $request->region . '%');
        }

        // Search
        if ($request->filled('search')) {
            $query->where('companyName', 'LIKE', '%' . $request->search . '%');
        }

        $companies = $query->orderBy('companyName')->paginate(30);

        // Statistics
        $totalCompanies = DB::table('companies')->count();
        $domesticCount = DB::table('companies')->where('originality', 'DOMESTIC')->count();
        $foreignCount = DB::table('companies')->where('originality', 'FOREIGN')->count();
        $jvCount = DB::table('companies')->where('originality', 'JOINT_VENTURE')->count();
        $nullCount = DB::table('companies')->whereNull('originality')->count();

        return view('SAC.company-category.index', compact(
            'companies', 'totalCompanies', 'domesticCount',
            'foreignCount', 'jvCount', 'nullCount'
        ));
    }

    /**
     * Update category ya company moja
     */
    public function update(Request $request, $companyId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'originality' => 'required|in:DOMESTIC,FOREIGN,JOINT_VENTURE,',
        ]);

        $company = DB::table('companies')->where('companyID', $companyId)->first();

        if (!$company) {
            return back()->with('fail', 'Company not found');
        }

        DB::table('companies')->where('companyID', $companyId)->update([
            'originality' => $request->originality ?: null,
            'updated_at' => now(),
        ]);

        return back()->with('success', "Company '{$company->companyName}' category imebadilishwa kuwa " . ($request->originality ?: 'Not Set'));
    }

    /**
     * Bulk update — badilisha companies nyingi kwa pamoja
     */
    public function bulkUpdate(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'company_ids' => 'required|array',
            'company_ids.*' => 'string',
            'originality' => 'required|in:DOMESTIC,FOREIGN,JOINT_VENTURE,',
        ]);

        $updated = DB::table('companies')
            ->whereIn('companyID', $request->company_ids)
            ->update([
                'originality' => $request->originality ?: null,
                'updated_at' => now(),
            ]);

        return back()->with('success', "Companies {$updated} zimebadilishwa kuwa " . ($request->originality ?: 'Not Set'));
    }
}