<?php

namespace App\Http\Controllers\Ads;

use App\Http\Controllers\Controller;
use App\Mail\PaymentVerifiedMail;
use App\Models\Advertisements\TextAdvertisement;
use App\Models\companies;
use App\Services\GePG\GePGService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class GePGController extends Controller
{
    public function __construct(protected GePGService $gepg) {}

    /**
     * Generate (or fetch) control number for an ad.
     * Called from exhibitor's ad show page when they click "Get Control Number".
     */
    public function generate(Request $request, string $id)
    {
        $ad = TextAdvertisement::findOrFail($id);
        $company = companies::where('user_id', $request->user()->id)->first();

        abort_unless($company && (int) $ad->company_id === (int) $company->id, 403);
        abort_unless($ad->payment_status === 'pending', 400, 'Payment already processed.');

        $result = $this->gepg->requestControlNumber($ad);

        if (! $result['success']) {
            return back()->with('error', $result['message'] ?? 'Failed to generate control number.');
        }

        $msg = 'Control number generated: ' . $result['control_number'];
        if (!empty($result['sandbox'])) {
            $msg .= ' (sandbox)';
        }

        return back()->with('success', $msg);
    }

    /**
     * Check payment status (manual refresh).
     */
    public function status(Request $request, string $id)
    {
        $ad = TextAdvertisement::findOrFail($id);
        $company = companies::where('user_id', $request->user()->id)->first();
        abort_unless($company && (int) $ad->company_id === (int) $company->id, 403);

        if ($ad->payment_status === 'paid') {
            return back()->with('success', 'Payment confirmed! Your ad is awaiting admin approval.');
        }

        return back()->with('info', 'Payment not yet received. Please check again in a few minutes.');
    }

    /**
     * GePG webhook endpoint (called by GePG servers).
     */
    public function callback(Request $request)
    {
        // Shared-secret check (in addition to signature)
        $expected = (string) config('gepg.callback_secret', '');
        if ($expected !== '' && $request->header('X-GePG-Secret') !== $expected) {
            Log::warning('[GePG] callback rejected: bad shared secret');
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Signature verification — GePG signs the raw body
        $raw = $request->getContent();
        $signature = $request->header('X-GePG-Signature') ?? $request->header('Signature');
        if ($signature && ! $this->gepg->verifySignature(base64_decode($signature), $raw)) {
            Log::warning('[GePG] callback signature invalid');
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $result = $this->gepg->handleCallback($request->all());

        if ($result['success'] && $result['ad']) {
            try {
                if ($result['ad']->contact_email) {
                    Mail::to($result['ad']->contact_email)->locale(session('locale', config('app.locale', 'en')))->queue(new PaymentVerifiedMail($result['ad']));
                }
            } catch (\Throwable $e) {
                Log::warning('[GePG] email failed', ['error' => $e->getMessage()]);
            }
        }

        return response()->json(['status' => 'received'], 200);
    }

    /**
     * Admin — manually mark ad as paid (fallback when control number payment
     * was made but webhook failed).
     */
    public function manualMark(Request $request, string $id)
    {
        // Admin-only guard (in addition to route middleware)
        $user = $request->user();
        $isAdmin = $user && (
            (method_exists($user, 'hasRole') && ($user->hasRole('Admin') || $user->hasRole('Super Admin')))
            || ($user->email ?? '') === config('mail.admin_email', 'admin@tantrade.go.tz')
        );
        abort_unless($isAdmin, 403, 'Only administrators can mark payments manually.');
        $request->validate([
            'receipt_number' => 'nullable|string|max:100',
        ]);

        $ad = TextAdvertisement::findOrFail($id);

        $ad->payment_status  = 'paid';
        $ad->paid_at         = now();
        $ad->gepg_status     = 'paid';
        $ad->gepg_paid_at    = now();
        $ad->gepg_receipt    = $request->receipt_number ?: ('MANUAL-' . strtoupper(\Illuminate\Support\Str::random(8)));
        $ad->save();

        try {
            if ($ad->contact_email) {
                Mail::to($ad->contact_email)->locale(session('locale', config('app.locale', 'en')))->queue(new PaymentVerifiedMail($ad));
            }
        } catch (\Throwable $e) {}

        return back()->with('success', 'Payment marked as received manually.');
    }
}