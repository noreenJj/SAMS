<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContractsManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:view-contracts')->except(['myContract', 'contractSigning', 'contractSigningFullpage', 'serveFlutterApp', 'serveFlutterAsset']);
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
        return view('Contracts.signing');
    }

    public function contractSigningFullpage(Request $request)
    {
        // Get registrationID from request
        $registrationID = $request->query('registrationID');

        // Verify user has access to this contract if registrationID provided
        if ($registrationID) {
            $user = auth()->user();

            // Admins with view-contracts permission can view any contract
            if (!$user->can('view-contracts')) {
                // Regular users can only view their own company's contract
                $company = DB::table('companies')
                    ->where('companyID', $user->myCompany)
                    ->first();

                // Security check: user can only view their own company's contract
                if (!$company || $company->registrationID !== $registrationID) {
                    abort(403, 'Unauthorized access to this contract');
                }
            }
        }

        return view('Contracts.signing-fullpage', compact('registrationID'));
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

            // Redirect to the protected contract signing route with registration ID
            $registrationID = $company->registrationID;
            return redirect()->route('contract.signing', ['registrationID' => $registrationID]);
        } catch (\Throwable $th) {
            return back()->with('fail', 'Error loading your contract: ' . $th->getMessage());
        }
    }

    /**
     * Serve Flutter app HTML (protected by auth middleware in routes)
     */
    public function serveFlutterApp(Request $request)
    {
        $htmlPath = resource_path('flutter/contract-signing/index.html');

        if (!file_exists($htmlPath)) {
            abort(404, 'Contract signing app not found');
        }

        return response()->file($htmlPath);
    }

    /**
     * Serve Flutter app assets (JS, CSS, images, etc.)
     */
    public function serveFlutterAsset(Request $request, $path)
    {
        // Security: prevent directory traversal
        $path = str_replace(['../', '..\\'], '', $path);

        $assetPath = resource_path('flutter/contract-signing/' . $path);

        if (!file_exists($assetPath) || is_dir($assetPath)) {
            abort(404);
        }

        // Determine MIME type
        $extension = pathinfo($assetPath, PATHINFO_EXTENSION);
        $mimeTypes = [
            'js' => 'application/javascript',
            'json' => 'application/json',
            'wasm' => 'application/wasm',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'css' => 'text/css',
            'html' => 'text/html',
            'ttf' => 'font/ttf',
            'otf' => 'font/otf',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
        ];

        $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';

        return response()->file($assetPath, [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
}
