<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContractsManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:view-contracts')->except(['myContract', 'contractSigning', 'contractSigningFullpage']);
    }

    public function index(Request $request)
    {
        try {
            $contracts = DB::table('signed_contracts')
                ->leftJoin('companies', 'signed_contracts.registration_id', '=', 'companies.registrationID')
                ->select(
                    'signed_contracts.registration_id',
                    'companies.companyName',
                    'companies.companyEmail',
                    'companies.companyPhone',
                    DB::raw("MAX(CASE WHEN signer_type = 'exhibitor' THEN CONCAT(signed_contracts.first_name, ' ', signed_contracts.middle_name, ' ', signed_contracts.last_name) END) as exhibitor_name"),
                    DB::raw("MAX(CASE WHEN signer_type = 'witness' THEN CONCAT(signed_contracts.first_name, ' ', signed_contracts.middle_name, ' ', signed_contracts.last_name) END) as witness_name"),
                    DB::raw("MAX(signed_contracts.updated_at) as last_updated"),
                    DB::raw("COUNT(DISTINCT signed_contracts.signer_type) as signature_count")
                )
                ->groupBy(
                    'signed_contracts.registration_id',
                    'companies.companyName',
                    'companies.companyEmail',
                    'companies.companyPhone'
                )
                ->orderBy('last_updated', 'desc')
                ->paginate(15);

            return view('Contracts.index', compact('contracts'));
        } catch (\Throwable $th) {
            return back()->with('fail', 'Error loading contracts: ' . $th->getMessage());
        }
    }

    public function contractSigning(Request $request)
    {
        $flutterAppPath = 'cs_467807b523254a24356771dd94c810b552de5bacee1ef7ebb27b0de1461d1c81';
        return view('Contracts.signing', compact('flutterAppPath'));
    }

    public function contractSigningFullpage(Request $request)
    {
        $flutterAppPath = 'cs_467807b523254a24356771dd94c810b552de5bacee1ef7ebb27b0de1461d1c81';
        return view('Contracts.signing-fullpage', compact('flutterAppPath'));
    }

    public function myContract(Request $request)
    {
        try {
            $user = auth()->user();

            // Get user's company registration ID (TSRN)
            if (!$user->myCompany) {
                return back()->with('fail', 'No company associated with your account. Please contact support.');
            }

            $company = DB::table('companies')
                ->where('companyID', $user->myCompany)
                ->first();

            if (!$company || !$company->registrationID) {
                return back()->with('fail', 'Company registration ID not found. Please contact support.');
            }

            // Redirect to the contract signing app with the user's registration ID
            $flutterAppPath = 'cs_467807b523254a24356771dd94c810b552de5bacee1ef7ebb27b0de1461d1c81';
            $registrationID = $company->registrationID;

            return redirect("/{$flutterAppPath}/?registrationID={$registrationID}");
        } catch (\Throwable $th) {
            return back()->with('fail', 'Error loading your contract: ' . $th->getMessage());
        }
    }
}
