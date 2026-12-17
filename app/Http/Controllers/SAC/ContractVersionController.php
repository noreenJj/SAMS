<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use App\Models\SAC\ContractVersion;
use App\Models\SAC\ContractSignature;
use App\Models\companies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ContractVersionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of contract versions.
     */
    public function index(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $query = ContractVersion::query();

        if ($request->has('year') && $request->year != '') {
            $query->where('exhibition_year', $request->year);
        }

        if ($request->has('document_type') && $request->document_type != '') {
            $query->where('document_type', $request->document_type);
        }

        $contracts = $query->orderBy('created_at', 'DESC')->paginate(25);

        return view('SAC.contract.index', compact('contracts'));
    }

    /**
     * Show the form for creating a new contract version.
     */
    public function create()
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        return view('SAC.contract.create');
    }

    /**
     * Store a newly created contract version.
     */
    public function store(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'exhibition_year' => 'required|string|max:10',
            'document_type' => 'required|in:RULES,CONTRACT,TERMS',
            'version_number' => 'required|string|max:50',
            'content' => 'nullable|string',
            'template_content' => 'required|string',
            'contract_file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'tantrade_signer_name' => 'required|string|max:255',
            'tantrade_signer_position' => 'required|string|max:255',
            'tantrade_signature_data' => 'required|string',
        ]);

        try {
            $filePath = null;
            if ($request->hasFile('contract_file')) {
                $filePath = $request->file('contract_file')->store('contracts/' . date('Y/m'), 'public');
            }

            // ========== SAVE TANTRADE SIGNATURE DATA (BASE64) ==========
            $tantradeSignatureData = $request->tantrade_signature_data;

            ContractVersion::create([
                'exhibition_year' => $request->exhibition_year,
                'document_type' => $request->document_type,
                'version_number' => $request->version_number,
                'content' => $request->content,
                'template_content' => $request->template_content,
                'file_path' => $filePath,
                'is_active' => true,
                'effective_from' => now(),
                'tantrade_signer_name' => $request->tantrade_signer_name,
                'tantrade_signer_position' => $request->tantrade_signer_position,
                'tantrade_signature_data' => $tantradeSignatureData,
                'tantrade_signed_at' => now(),
            ]);

            return redirect()->route('contract.index')
                ->with('success', 'Contract version created and signed by TanTrade successfully!');
        } catch (\Throwable $th) {
            return back()->with('fail', 'Error: ' . $th->getMessage())->withInput();
        }
    }

    /**
     * Display the specified contract version.
     */
    public function show($id)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $contract = ContractVersion::findOrFail($id);

        return view('SAC.contract.show', compact('contract'));
    }

    /**
     * Download a contract for a company (after payment).
     */
    public function download($contractId, $companyId)
    {
        $contract = ContractVersion::findOrFail($contractId);
        $company = companies::findOrFail($companyId);

        if (!$contract->is_active) {
            abort(403, 'Contract is not active');
        }

        if ($contract->file_path && Storage::disk('public')->exists($contract->file_path)) {
            return Storage::disk('public')->download($contract->file_path);
        }

        return response()->make(
            $contract->content ?? 'Contract content not available',
            200,
            [
                'Content-Type' => 'text/plain',
                'Content-Disposition' => 'attachment; filename="contract-' . $contract->version_number . '.txt"',
            ]
        );
    }

    /**
     * My contracts (for exhibitors).
     */
    public function myContracts(Request $request)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized');
        }

        $companyId = Auth::user()->myCompany;

        if (!$companyId) {
            return view('SAC.contract.my-contracts', [
                'contracts' => collect(),
                'signedContracts' => collect(),
                'message' => 'You are not associated with any company.',
            ]);
        }

        $contracts = ContractVersion::where('is_active', true)
            ->orderBy('created_at', 'DESC')
            ->get();

        $signedContracts = ContractSignature::with('version')
            ->where('companyID', $companyId)
            ->orderBy('accepted_at', 'DESC')
            ->get();

        return view('SAC.contract.my-contracts', compact('contracts', 'signedContracts'));
    }

    /**
     * Show the sign page for a contract.
     */
    public function sign($contractId, $companyId)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized');
        }

        $contract = ContractVersion::findOrFail($contractId);

        if (!$contract->is_active) {
            abort(403, 'Contract is not active');
        }

        if (Auth::user()->myCompany != $companyId) {
            abort(403, 'Unauthorized');
        }

        $signature = ContractSignature::where('version_id', $contractId)
            ->where('companyID', $companyId)
            ->first();

        if ($signature) {
            return view('SAC.contract.view', compact('contract', 'signature'));
        }

        return view('SAC.contract.sign', compact('contract', 'companyId'));
    }

    /**
     * Record contract signature.
     */
    public function signPost(Request $request, $contractId, $companyId)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'accept_terms' => 'required|accepted',
            'signer_name' => 'required|string|max:255',
            'signer_position' => 'required|string|max:255',
            'signature_data' => 'required|string',
        ]);

        if (Auth::user()->myCompany != $companyId) {
            abort(403, 'Unauthorized');
        }

        $contract = ContractVersion::findOrFail($contractId);

        if (!$contract->is_active) {
            abort(403, 'Contract is not active');
        }

        $alreadySigned = ContractSignature::where('version_id', $contractId)
            ->where('companyID', $companyId)
            ->first();

        if ($alreadySigned) {
            return redirect()->route('contract.my-contracts')
                ->with('fail', 'You have already signed this contract.');
        }

        // ========== SAVE SIGNATURE DATA (BASE64) ==========
        $signatureData = $request->signature_data;

        // ========== CREATE SIGNATURE RECORD ==========
        ContractSignature::create([
            'version_id' => $contract->version_id,
            'companyID' => $companyId,
            'userID' => Auth::id(),
            'signer_name' => $request->signer_name,
            'signer_position' => $request->signer_position,
            'ip_address' => $request->ip(),
            'signature_data' => $signatureData,
            'accepted_at' => now(),
        ]);

        return redirect()->route('contract.my-contracts')
            ->with('success', 'Contract signed successfully!');
    }

    /**
     * Download contract as PDF (with signatures).
     */
    public function downloadPdf($contractId, $companyId)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized');
        }

        if (Auth::user()->myCompany != $companyId) {
            abort(403, 'Unauthorized');
        }

        $contract = ContractVersion::findOrFail($contractId);

        $signature = ContractSignature::where('version_id', $contractId)
            ->where('companyID', $companyId)
            ->first();

        if (!$signature) {
            return redirect()->route('contract.my-contracts')
                ->with('fail', 'You must sign the contract before downloading.');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('SAC.contract.pdf', compact('contract', 'signature'));

        $filename = 'contract-' . $contract->version_number . '-' . $contract->exhibition_year . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Admin view — see signed contract.
     */
    public function adminView($contractId, $companyId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $contract = ContractVersion::findOrFail($contractId);

        $signature = ContractSignature::where('version_id', $contractId)
            ->where('companyID', $companyId)
            ->first();

        if (!$signature) {
            return redirect()->route('contract.index')
                ->with('fail', 'This contract has not been signed by the exhibitor yet.');
        }

        return view('SAC.contract.admin-view', compact('contract', 'signature'));
    }

    /**
     * Download contract as PDF for admin.
     */
    public function downloadPdfAdmin($contractId, $companyId)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $contract = ContractVersion::findOrFail($contractId);

        $signature = ContractSignature::where('version_id', $contractId)
            ->where('companyID', $companyId)
            ->first();

        if (!$signature) {
            return redirect()->route('contract.index')
                ->with('fail', 'This contract has not been signed by the exhibitor yet.');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('SAC.contract.pdf', compact('contract', 'signature'));

        $filename = 'contract-' . $contract->version_number . '-' . $contract->exhibition_year . '.pdf';

        return $pdf->download($filename);
    }
}