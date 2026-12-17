<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubExhibitorController extends Controller
{
    /**
     * Pata companyID ya exhibitor aliye-login
     */
    private function getMyCompanyId()
    {
        $userId = Auth::user()->user_uuid;

        $companyAdmin = DB::table('company_admins')
            ->where('adminId', $userId)
            ->first();

        return $companyAdmin ? $companyAdmin->companyId : null;
    }

    /**
     * Orodha ya sub-exhibitors za kampuni yangu au zote kwa admin
     */
    public function index(Request $request)
    {
        if (!in_array(Auth::user()->account_type, [1, 2])) {
            abort(403, 'Unauthorized');
        }

        $query = DB::table('associate_companies as ac')
            ->join('companies as c', 'ac.company_id', '=', 'c.companyID')
            ->select(
                'ac.*',
                'c.companyName as main_company_name',
                'c.companyEmail as main_company_email'
            );

        // Exhibitor anaona sub-exhibitors wake tu
        if (Auth::user()->account_type == 2) {
            $myCompanyId = $this->getMyCompanyId();

            if (!$myCompanyId) {
                abort(403, 'Company profile not found.');
            }

            $query->where('ac.company_id', $myCompanyId);
        }

        // Search filters
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('ac.company_name', 'LIKE', "%{$search}%")
                    ->orWhere('ac.company_email', 'LIKE', "%{$search}%")
                    ->orWhere('ac.company_phone', 'LIKE', "%{$search}%")
                    ->orWhere('ac.asscompany_location', 'LIKE', "%{$search}%");
            });
        }

        // Admin filter by main company
        if ($request->filled('company_id') && Auth::user()->account_type == 1) {
            $query->where('ac.company_id', $request->company_id);
        }

        $subExhibitors = $query
            ->orderByDesc('ac.company_registered_at')
            ->paginate(30)
            ->withQueryString();

        // Statistics
        $totalSubExhibitors = DB::table('associate_companies')->count();

        $mySubExhibitors = Auth::user()->account_type == 2
            ? DB::table('associate_companies')
                ->where('company_id', $this->getMyCompanyId())
                ->count()
            : null;

        // Admin company list
        $companies = Auth::user()->account_type == 1
            ? DB::table('companies')
                ->where('status', 1)
                ->orderBy('companyName')
                ->get(['companyID', 'companyName'])
            : collect();

        return view('SAC.sub-exhibitors.index', compact(
            'subExhibitors',
            'totalSubExhibitors',
            'mySubExhibitors',
            'companies'
        ));
    }

    /**
     * Fomu ya kuongeza sub-exhibitor
     */
    public function create(Request $request)
    {
        if (!in_array(Auth::user()->account_type, [1, 2])) {
            abort(403, 'Unauthorized');
        }

        $myCompanyId = $this->getMyCompanyId();
        $company = null;

        if (Auth::user()->account_type == 2) {
            if (!$myCompanyId) {
                abort(403, 'Company profile not found.');
            }

            $company = DB::table('companies')
                ->where('companyID', $myCompanyId)
                ->first();
        }

        $companies = Auth::user()->account_type == 1
            ? DB::table('companies')
                ->where('status', 1)
                ->orderBy('companyName')
                ->get(['companyID', 'companyName'])
            : collect();

        return view('SAC.sub-exhibitors.create', compact(
            'company',
            'companies'
        ));
    }

    /**
     * Hifadhi sub-exhibitor mpya
     */
    public function store(Request $request)
    {
        if (!in_array(Auth::user()->account_type, [1, 2])) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'company_name' => 'required|string|max:255',
            'company_phone' => 'required|string|max:50',
            'company_email' => 'nullable|email|max:255',
            'asscompany_location' => 'nullable|string|max:255',

            'company_id' => Auth::user()->account_type == 1
                ? 'required|exists:companies,companyID'
                : 'nullable',
        ]);

        $companyId = Auth::user()->account_type == 1
            ? $request->company_id
            : $this->getMyCompanyId();

        if (!$companyId) {
            return back()
                ->withInput()
                ->with('fail', 'Company profile not found.');
        }

        DB::table('associate_companies')->insert([
            'ass_company_id' => (string) Str::uuid(),
            'company_id' => $companyId,
            'company_name' => $request->company_name,
            'company_phone' => $request->company_phone,
            'company_email' => $request->company_email,
            'asscompany_location' => $request->asscompany_location,
            'company_registered_at' => now(),
        ]);

        return redirect()
            ->route('sub-exhibitors.index')
            ->with('success', "Sub-exhibitor '{$request->company_name}' ameongezwa kikamilifu.");
    }

    /**
     * Fomu ya ku-edit sub-exhibitor
     */
    public function edit($id)
    {
        if (!in_array(Auth::user()->account_type, [1, 2])) {
            abort(403, 'Unauthorized');
        }

        $subExhibitor = DB::table('associate_companies')
            ->where('ass_company_id', $id)
            ->first();

        if (!$subExhibitor) {
            return back()->with('fail', 'Sub-exhibitor not found.');
        }

        // Check ownership
        if (Auth::user()->account_type == 2) {
            $myCompanyId = $this->getMyCompanyId();

            if (!$myCompanyId || $subExhibitor->company_id !== $myCompanyId) {
                abort(403, 'Unauthorized — Not your sub-exhibitor');
            }
        }

        $companies = Auth::user()->account_type == 1
            ? DB::table('companies')
                ->where('status', 1)
                ->orderBy('companyName')
                ->get(['companyID', 'companyName'])
            : collect();

        return view('SAC.sub-exhibitors.edit', compact(
            'subExhibitor',
            'companies'
        ));
    }

    /**
     * Update sub-exhibitor
     */
    public function update(Request $request, $id)
    {
        if (!in_array(Auth::user()->account_type, [1, 2])) {
            abort(403, 'Unauthorized');
        }

        $subExhibitor = DB::table('associate_companies')
            ->where('ass_company_id', $id)
            ->first();

        if (!$subExhibitor) {
            return back()->with('fail', 'Sub-exhibitor not found.');
        }

        // Check ownership
        if (Auth::user()->account_type == 2) {
            $myCompanyId = $this->getMyCompanyId();

            if (!$myCompanyId || $subExhibitor->company_id !== $myCompanyId) {
                abort(403, 'Unauthorized');
            }
        }

        $request->validate([
            'company_name' => 'required|string|max:255',
            'company_phone' => 'required|string|max:50',
            'company_email' => 'nullable|email|max:255',
            'asscompany_location' => 'nullable|string|max:255',

            'company_id' => Auth::user()->account_type == 1
                ? 'required|exists:companies,companyID'
                : 'nullable',
        ]);

        $updateData = [
            'company_name' => $request->company_name,
            'company_phone' => $request->company_phone,
            'company_email' => $request->company_email,
            'asscompany_location' => $request->asscompany_location,
            'company_updated_at' => now(),
        ];

        // Admin can change the parent company
        if (Auth::user()->account_type == 1 && $request->filled('company_id')) {
            $updateData['company_id'] = $request->company_id;
        }

        DB::table('associate_companies')
            ->where('ass_company_id', $id)
            ->update($updateData);

        return redirect()
            ->route('sub-exhibitors.index')
            ->with('success', "Sub-exhibitor '{$request->company_name}' imebadilishwa kikamilifu.");
    }

    /**
     * Futa sub-exhibitor
     */
    public function destroy($id)
    {
        if (!in_array(Auth::user()->account_type, [1, 2])) {
            abort(403, 'Unauthorized');
        }

        $subExhibitor = DB::table('associate_companies')
            ->where('ass_company_id', $id)
            ->first();

        if (!$subExhibitor) {
            return back()->with('fail', 'Sub-exhibitor not found.');
        }

        // Check ownership
        if (Auth::user()->account_type == 2) {
            $myCompanyId = $this->getMyCompanyId();

            if (!$myCompanyId || $subExhibitor->company_id !== $myCompanyId) {
                abort(403, 'Unauthorized');
            }
        }

        DB::table('associate_companies')
            ->where('ass_company_id', $id)
            ->delete();

        return back()->with('success', 'Sub-exhibitor imefutwa kikamilifu.');
    }
}