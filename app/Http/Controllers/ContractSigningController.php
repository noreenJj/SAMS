<?php

namespace App\Http\Controllers;

use App\Services\ContractGate;
use App\Services\ContractOrganiser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

/**
 * Backend for the Flutter contract-signing web app (public/flutter/contract-signing).
 *
 * The app is opened from SAMS on the same site, so every call carries the
 * user's SAMS login. There is no API key: admins (roles 20, 21, 34) can open
 * any contract, an exhibitor only those of companies they manage.
 *
 * Each fair has its own contract. The current fair's is shown unless
 * Contracts Management opens an earlier one with &event=.
 *
 * Only signer details and signature images are stored (signed_contracts);
 * the PDF is built in the browser whenever someone downloads it.
 */
class ContractSigningController extends Controller
{
    private const ADMIN_ROLES = [20, 21, 34];
    private const APP_PATH = '/flutter/contract-signing/index.html';

    public function __construct()
    {
        $this->middleware('auth');
    }

    /** GET /contract-signing?registrationID=X : opens the Flutter app. */
    public function open(Request $request)
    {
        $registrationID = trim((string) $request->query('registrationID'));
        if ($registrationID === '') {
            abort(404);
        }
        $this->authorizeContract($registrationID);
        // The app only passes the registration ID on, so remember which fair's contract was opened.
        session(['contract_event.' . md5($registrationID) => $request->query('event')]);

        return redirect(self::APP_PATH . '?registrationID=' . urlencode($registrationID));
    }

    /** GET /my-contract : an exhibitor's own contract. */
    public function myContract()
    {
        $company = $this->ownCompany();
        if (!$company || !$company->registrationID) {
            return back()->with('fail', 'No company with a registration ID is linked to your account. Please contact support.');
        }

        return redirect()->route('contract.signing', ['registrationID' => $company->registrationID]);
    }

    /** GET /contract-api/status?registrationID=X */
    public function status(Request $request)
    {
        $registrationID = trim((string) $request->query('registrationID'));
        if ($registrationID === '') {
            return response()->json(['message' => 'Registration ID is required.'], 422);
        }
        $company = $this->authorizeContract($registrationID);

        return response()->json($this->statusPayload($company));
    }

    /** POST /contract-api/sign (multipart) */
    public function sign(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'registration_id' => 'required|string|max:100',
            'signer_type' => 'required|in:exhibitor,witness',
            'first_name' => 'required|string|max:100',
            'middle_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'qualification' => 'required|string|max:200',
            'address' => 'required|string|max:255',
            'signature_image' => 'required|file|mimes:png|max:2048',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Please check the form.', 'errors' => $validator->errors()], 422);
        }

        $company = $this->authorizeContract($request->registration_id);

        if (!$this->payment($company)['is_paid']) {
            return response()->json(['message' => 'The invoice must be fully paid before the contract can be signed.'], 422);
        }

        $eventId = $this->eventId($company->registrationID);
        if ($eventId !== ContractGate::currentEventId()) {
            return response()->json(['message' => 'This is the contract of an earlier fair. It can no longer be signed.'], 422);
        }

        $path = null;
        try {
            DB::transaction(function () use ($request, $company, $eventId, &$path) {
                // Lock this company's signatures so two people cannot sign the same slot at once.
                $existing = DB::table('signed_contracts')
                    ->where('registration_id', $company->registrationID)
                    ->where('event_id', $eventId)
                    ->lockForUpdate()
                    ->get();

                // Either party may sign first, but each only once.
                $type = $request->signer_type;
                if ($this->nextSigner($existing) === null) {
                    abort(response()->json(['message' => 'This contract has already been signed by both parties.'], 422));
                }
                if ($existing->contains('signer_type', $type)) {
                    abort(response()->json(['message' => "The {$type} has already signed this contract. Reload the page to continue."], 422));
                }

                $path = $request->file('signature_image')->storeAs(
                    'signatures',
                    $company->registrationID . '_' . $type . '_' . bin2hex(random_bytes(8)) . '.png',
                    'public'
                );

                $other = $existing->first();
                $id = DB::table('signed_contracts')->insertGetId([
                    'registration_id' => $company->registrationID,
                    'event_id' => $eventId,
                    'signer_type' => $type,
                    'first_name' => $request->first_name,
                    'middle_name' => $request->middle_name,
                    'last_name' => $request->last_name,
                    'qualification' => $request->qualification,
                    'address' => $request->address,
                    'signature_path' => $path,
                    'related_signature_id' => $other->id ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if ($other) {
                    DB::table('signed_contracts')->where('id', $other->id)
                        ->update(['related_signature_id' => $id, 'updated_at' => now()]);
                }
            });
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            throw $e;
        } catch (\Throwable $th) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            \Log::error('Contract signing failed', ['registration_id' => $company->registrationID, 'error' => $th->getMessage()]);

            return response()->json(['message' => 'The signature could not be saved. Please try again.'], 500);
        }

        if (config('contract.organiser_from')) {
            // The first signature fixes the DG on this contract (later calls keep it); if board_signing is down, the first view after copies it.
            try {
                app(ContractOrganiser::class)->forContract($company->registrationID, $eventId, $this->firstSignedAt($company->registrationID, $eventId));
            } catch (\Throwable $th) {
                \Log::warning('Could not copy the DG onto contract ' . $company->registrationID, ['error' => $th->getMessage()]);
            }
        }

        return response()->json($this->statusPayload($company));
    }

    /** GET /contract-api/organiser-signature?registrationID=X : the DG's signature on this contract. */
    public function organiserSignature(Request $request, ContractOrganiser $organisers)
    {
        $company = $this->authorizeContract(trim((string) $request->query('registrationID')));
        $eventId = $this->eventId($company->registrationID);
        $dg = $organisers->forContract($company->registrationID, $eventId, $this->firstSignedAt($company->registrationID, $eventId));
        $file = $organisers->signatureFile($dg['signature_path'] ?? null);
        if (!$file) {
            abort(404);
        }

        return response()->file($file, ['Content-Type' => 'image/png', 'Cache-Control' => 'private, max-age=600']);
    }

    /** GET /contract-api/signature/{id} : signature image, same access rules. */
    public function signatureImage($id)
    {
        $signature = DB::table('signed_contracts')->where('id', $id)->first();
        if (!$signature) {
            abort(404);
        }
        $this->authorizeContract($signature->registration_id);

        $path = $signature->signature_path;
        if (str_contains($path, '..') || !Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return response(Storage::disk('public')->get($path), 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }

    // ------------------------------------------------------------------

    /** Page 5's Director General: null = original scan, else name, title and signature link. */
    private function organiserPayload(string $registrationID, $signatures): ?array
    {
        $dg = app(ContractOrganiser::class)->forContract($registrationID, $this->eventId($registrationID), collect($signatures)->min('created_at'));
        if ($dg === null) {
            return null;
        }

        return [
            'name' => $dg['name'],
            'title' => $dg['title'],
            'signature_url' => $dg['signature_path']
                ? route('contract.api.organiser-signature', ['registrationID' => $registrationID], false)
                : '',
        ];
    }

    /** The company for this registration ID, if the user may open its contract. */
    private function authorizeContract(string $registrationID)
    {
        $company = DB::table('companies')->where('registrationID', $registrationID)->first();
        if (!$company) {
            abort(404, 'No company was found with this registration ID.');
        }

        $user = auth()->user();
        if (!in_array((int) $user->role, self::ADMIN_ROLES, true)
            && (string) $user->myCompany !== (string) $company->companyID
            && !DB::table('company_admins')->where('adminId', $user->user_uuid)->where('companyId', $company->companyID)->exists()) {
            abort(403, 'You are not allowed to open this contract.');
        }

        return $company;
    }

    private function ownCompany()
    {
        $user = auth()->user();

        $id = $user->myCompany ?: DB::table('company_admins')->where('adminId', $user->user_uuid)->value('companyId');

        return $id ? DB::table('companies')->where('companyID', $id)->first() : null;
    }

    /** The fair whose contract is open: the current one, or the earlier one picked in Contracts Management. */
    private function eventId(string $registrationID): ?string
    {
        return session('contract_event.' . md5($registrationID)) ?: ContractGate::currentEventId();
    }

    private function statusPayload($company): array
    {
        $signatures = DB::table('signed_contracts')
            ->where('registration_id', $company->registrationID)
            ->where('event_id', $this->eventId($company->registrationID))
            ->orderBy('created_at')
            ->get();
        $next = $this->nextSigner($signatures);

        return [
            'registration_id' => $company->registrationID,
            'company' => [
                'name' => $company->companyName,
                'address' => $company->companyAddress ?? '',
                'email' => $company->companyEmail ?? '',
                'phone' => $company->companyPhone ?? ($company->companyTel ?? ''),
            ],
            'payment' => $this->payment($company)['invoice'],
            'signatures' => $signatures->map(fn ($s) => [
                'id' => $s->id,
                'signer_type' => $s->signer_type,
                'full_name' => trim(preg_replace('/\s+/', ' ', "{$s->first_name} {$s->middle_name} {$s->last_name}")),
                'qualification' => $s->qualification ?? '',
                'address' => $s->address ?? '',
                'signed_at' => $s->created_at ? \Carbon\Carbon::parse($s->created_at)->toIso8601String() : null,
                'image_url' => route('contract.api.signature', $s->id, false),
            ])->values(),
            'organiser' => $this->organiserPayload($company->registrationID, $signatures),
            'next_signer' => $next,
            'is_complete' => $next === null,
            'app_url' => route('contract.signing', ['registrationID' => $company->registrationID]),
        ];
    }

    /** When the contract got its first signature, by either party; null if unsigned. */
    private function firstSignedAt(string $registrationID, ?string $eventId)
    {
        return DB::table('signed_contracts')->where('registration_id', $registrationID)->where('event_id', $eventId)->min('created_at');
    }

    /** Someone who still has to sign (the exhibitor if neither has); null once both have. The order is free. */
    private function nextSigner($signatures): ?string
    {
        $types = collect($signatures)->pluck('signer_type');
        if (!$types->contains('exhibitor')) {
            return 'exhibitor';
        }

        return $types->contains('witness') ? null : 'witness';
    }

    /**
     * Payment check: the company's latest live (not cancelled or rejected) invoice
     * with a control number for the fair. An invoice for an earlier fair does not
     * count; only when no fair is active, its latest one from this year or last year.
     */
    private function payment($company): array
    {
        $base = DB::table('advice_notes')
            ->where('company_id', $company->companyID)
            ->whereNotNull('control_number')
            ->where('control_number', '<>', '')
            ->whereNotIn('advice_note_status', ['CANCELED', 'CANCELLED', 'REJECTED'])
            ->orderByDesc('updated_at');

        $eventId = $this->eventId($company->registrationID);
        $invoice = $eventId
            ? $base->where('event', $eventId)->first()
            : $base->whereYear('updated_at', '>=', now()->year - 1)->first();
        if (!$invoice) {
            return ['is_paid' => false, 'invoice' => null];
        }

        $total = (float) ($invoice->total_amount ?? 0);
        $paid = (float) ($invoice->amount_paid ?? 0);
        $balance = (float) ($invoice->balance ?? 0);
        // Money must actually have been received; a zero balance alone is not enough.
        $isPaid = $paid > 0 && ($paid >= $total || $balance <= 0);

        return [
            'is_paid' => $isPaid,
            'invoice' => [
                'is_paid' => $isPaid,
                'control_number' => $invoice->control_number,
                'total_amount' => $total,
                'amount_paid' => $paid,
                'balance' => $balance,
                'currency' => $invoice->currency ?: 'TZS',
            ],
        ];
    }
}
