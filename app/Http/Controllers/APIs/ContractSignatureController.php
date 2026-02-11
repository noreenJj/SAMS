<?php

namespace App\Http\Controllers\APIs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ContractSignatureController extends Controller
{
    /**
     * Get company information by registration ID
     * Endpoint: GET /api/contract/get-company?registrationID=xxx
     */
    public function getCompany(Request $request)
    {
        $registrationID = $request->query('registrationID');

        if (!$registrationID) {
            return response()->json([
                'status' => 0,
                'message' => 'Registration ID is required'
            ], 400);
        }

        $company = DB::table('companies')
            ->where('registrationID', $registrationID)
            ->first();

        if (!$company) {
            return response()->json([
                'status' => 0,
                'message' => 'Company not found with this Registration ID'
            ], 404);
        }

        return response()->json([
            'status' => 1,
            'message' => 'Company found',
            'data' => [
                'company_name' => $company->companyName,
                'address' => $company->companyAddress ?? '',
                'email' => $company->companyEmail ?? '',
                'phone' => $company->companyPhone ?? $company->companyTel ?? '',
            ]
        ]);
    }

    /**
     * Check if signature exists for this registration ID
     * Endpoint: GET /api/contract/check-signature?registrationID=xxx
     */
    public function checkSignature(Request $request)
    {
        $registrationID = $request->query('registrationID');

        if (!$registrationID) {
            return response()->json([
                'status' => 0,
                'message' => 'Registration ID is required'
            ], 400);
        }

        $signatures = DB::table('signed_contracts')
            ->where('registration_id', $registrationID)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($signatures->isEmpty()) {
            return response()->json([
                'status' => 1,
                'has_signature' => false,
                'is_complete' => false,
                'message' => 'No signatures found'
            ]);
        }

        $isComplete = $signatures->count() >= 2;
        $latestSignature = $signatures->first();

        return response()->json([
            'status' => 1,
            'has_signature' => true,
            'is_complete' => $isComplete,
            'data' => [
                'id' => $latestSignature->id,
                'signer_type' => $latestSignature->signer_type,
                'first_name' => $latestSignature->first_name,
                'middle_name' => $latestSignature->middle_name,
                'last_name' => $latestSignature->last_name,
                'qualification' => $latestSignature->qualification,
                'address' => $latestSignature->address,
                'signature_path' => $latestSignature->signature_path,
                'created_at' => $latestSignature->created_at,
            ],
            'signatures' => $signatures,
            'pdf_path' => $latestSignature->pdf_path,
        ]);
    }

    /**
     * Upload signed contract (PDF + signature image + data)
     * Endpoint: POST /api/contract/upload
     */
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'registration_id' => 'required|string',
            'first_name' => 'required|string|max:100',
            'middle_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'qualification' => 'nullable|string|max:200',
            'address' => 'nullable|string',
            'signer_type' => 'required|in:exhibitor,witness',
            'pdf_file' => 'required|file|mimes:pdf|max:10240',
            'signature_image' => 'required|file|mimes:png,jpg,jpeg|max:2048',
            'existing_signature_id' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $pdfFile = $request->file('pdf_file');
            $pdfFileName = $request->registration_id . '_' . time() . '.pdf';
            $pdfPath = $pdfFile->storeAs('signed_contracts', $pdfFileName, 'public');

            $signatureFile = $request->file('signature_image');
            $signatureFileName = 'signature_' . time() . '.png';
            $signaturePath = $signatureFile->storeAs('signatures', $signatureFileName, 'public');

            $signatureId = DB::table('signed_contracts')->insertGetId([
                'registration_id' => $request->registration_id,
                'signer_type' => $request->signer_type,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'qualification' => $request->qualification,
                'address' => $request->address,
                'pdf_path' => $pdfPath,
                'signature_path' => $signaturePath,
                'related_signature_id' => $request->existing_signature_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($request->existing_signature_id) {
                DB::table('signed_contracts')
                    ->where('id', $request->existing_signature_id)
                    ->update([
                        'related_signature_id' => $signatureId,
                        'pdf_path' => $pdfPath,
                        'updated_at' => now(),
                    ]);
            }

            $signatureCount = DB::table('signed_contracts')
                ->where('registration_id', $request->registration_id)
                ->count();

            return response()->json([
                'status' => 1,
                'message' => 'Contract uploaded successfully',
                'signature_id' => $signatureId,
                'both_signatures_complete' => $signatureCount >= 2,
                'pdf_path' => $pdfPath,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 0,
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
