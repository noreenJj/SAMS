<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

/**
 * Contracts Management: the list of exhibitor contracts signed in the
 * contract-signing app (signed_contracts). "View" opens the app for that
 * company through ContractSigningController::open.
 *
 * Restored after PR #14 (3ebd0fc2) removed it.
 */
class ContractsManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'can:view-contracts']);
    }

    public function index()
    {
        try {
            $contracts = DB::table('signed_contracts')
                ->leftJoin('companies', 'signed_contracts.registration_id', '=', 'companies.registrationID')
                ->leftJoin('events', 'signed_contracts.event_id', '=', 'events.event_id')
                ->select(
                    'signed_contracts.registration_id',
                    'signed_contracts.event_id',
                    'events.event_name',
                    'companies.companyName',
                    'companies.companyEmail',
                    'companies.companyPhone',
                    DB::raw("MAX(CASE WHEN signer_type = 'exhibitor' THEN CONCAT_WS(' ', signed_contracts.first_name, NULLIF(signed_contracts.middle_name, ''), signed_contracts.last_name) END) as exhibitor_name"),
                    DB::raw("MAX(CASE WHEN signer_type = 'witness' THEN CONCAT_WS(' ', signed_contracts.first_name, NULLIF(signed_contracts.middle_name, ''), signed_contracts.last_name) END) as witness_name"),
                    DB::raw('MAX(signed_contracts.updated_at) as last_updated'),
                    DB::raw('COUNT(DISTINCT signed_contracts.signer_type) as signature_count')
                )
                ->groupBy(
                    'signed_contracts.registration_id',
                    'signed_contracts.event_id',
                    'events.event_name',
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
}
