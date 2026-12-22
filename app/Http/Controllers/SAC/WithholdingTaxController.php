<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use App\Models\SAC\WithholdingTaxRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithholdingTaxController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of WHT rules.
     */
    public function index(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $rules = WithholdingTaxRule::orderBy('created_at', 'DESC')->paginate(25);

        return view('SAC.wht.index', compact('rules'));
    }

    /**
     * Show the form for creating a new WHT rule.
     */
    public function create()
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        return view('SAC.wht.create');
    }

    /**
     * Store a newly created WHT rule.
     */
    public function store(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'client_type' => 'nullable|string|max:50',
            'client_category' => 'nullable|string|max:50',
            'wht_rate' => 'required_if:wht_type,PERCENTAGE|numeric|min:0|max:100',
            'wht_type' => 'required|in:PERCENTAGE,FIXED',
            'wht_fixed_amount' => 'required_if:wht_type,FIXED|numeric|min:0',
            'applies_to' => 'required|string|max:50',
            'description' => 'nullable|string|max:2000',
        ]);

        try {
            WithholdingTaxRule::create([
                'name' => $request->name,
                'client_type' => $request->client_type,
                'client_category' => $request->client_category,
                'wht_rate' => $request->wht_type === 'PERCENTAGE' ? $request->wht_rate : 0,
                'wht_type' => $request->wht_type,
                'wht_fixed_amount' => $request->wht_type === 'FIXED' ? $request->wht_fixed_amount : 0,
                'applies_to' => $request->applies_to,
                'is_active' => true,
                'description' => $request->description,
                'created_by' => Auth::user()->id,
            ]);

            return redirect()->route('wht.index')
                ->with('success', 'WHT rule created successfully!');
        } catch (\Throwable $th) {
            return back()->with('fail', 'Error: ' . $th->getMessage())->withInput();
        }
    }

    /**
     * Show the form for editing a WHT rule.
     */
    public function edit($id)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $rule = WithholdingTaxRule::findOrFail($id);

        return view('SAC.wht.edit', compact('rule'));
    }

    /**
     * Update a WHT rule.
     */
    public function update(Request $request, $id)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'client_type' => 'nullable|string|max:50',
            'client_category' => 'nullable|string|max:50',
            'wht_rate' => 'required_if:wht_type,PERCENTAGE|numeric|min:0|max:100',
            'wht_type' => 'required|in:PERCENTAGE,FIXED',
            'wht_fixed_amount' => 'required_if:wht_type,FIXED|numeric|min:0',
            'applies_to' => 'required|string|max:50',
            'description' => 'nullable|string|max:2000',
            'is_active' => 'boolean',
        ]);

        try {
            $rule = WithholdingTaxRule::findOrFail($id);

            $rule->update([
                'name' => $request->name,
                'client_type' => $request->client_type,
                'client_category' => $request->client_category,
                'wht_rate' => $request->wht_type === 'PERCENTAGE' ? $request->wht_rate : 0,
                'wht_type' => $request->wht_type,
                'wht_fixed_amount' => $request->wht_type === 'FIXED' ? $request->wht_fixed_amount : 0,
                'applies_to' => $request->applies_to,
                'is_active' => $request->boolean('is_active', true),
                'description' => $request->description,
            ]);

            return redirect()->route('wht.index')
                ->with('success', 'WHT rule updated successfully!');
        } catch (\Throwable $th) {
            return back()->with('fail', 'Error: ' . $th->getMessage())->withInput();
        }
    }

    /**
     * Delete a WHT rule.
     */
    public function destroy($id)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        try {
            WithholdingTaxRule::findOrFail($id)->delete();

            return redirect()->route('wht.index')
                ->with('success', 'WHT rule deleted successfully!');
        } catch (\Throwable $th) {
            return back()->with('fail', 'Error: ' . $th->getMessage());
        }
    }
}