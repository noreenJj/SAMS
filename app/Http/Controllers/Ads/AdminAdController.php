<?php

namespace App\Http\Controllers\Ads;

use App\Http\Controllers\Controller;
use App\Mail\AdApprovedMail;
use App\Mail\AdRejectedMail;
use App\Mail\PaymentVerifiedMail;
use App\Models\Advertisements\TextAdvertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdminAdController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $q = TextAdvertisement::query();

        switch ($filter) {
            case 'pending':
                $q->where('status', 0)->whereNull('rejection_reason');
                break;
            case 'awaiting_payment':
                $q->where('payment_status', 'pending')->whereNull('payment_proof');
                break;
            case 'awaiting_verification':
                $q->where('payment_status', 'pending')->whereNotNull('payment_proof');
                break;
            case 'live':
                $q->where('status', 1);
                break;
            case 'expired':
                $q->whereNotNull('expired_at');
                break;
            case 'rejected':
                $q->whereNotNull('rejection_reason');
                break;
        }

        $ads = $q->orderByDesc('payment_proof_uploaded_at')
            ->orderByDesc('paid_at')
            ->paginate(20);

        $stats = [
            'total'                 => TextAdvertisement::count(),
            'awaiting_payment'      => TextAdvertisement::where('payment_status', 'pending')->whereNull('payment_proof')->count(),
            'awaiting_verification' => TextAdvertisement::where('payment_status', 'pending')->whereNotNull('payment_proof')->count(),
            'live'                  => TextAdvertisement::where('status', 1)->count(),
            'expired'               => TextAdvertisement::whereNotNull('expired_at')->count(),
            'rejected'              => TextAdvertisement::whereNotNull('rejection_reason')->count(),
        ];

        return view('admin.ads.index', compact('ads', 'stats', 'filter'));
    }

    public function show(string $id)
    {
        $ad = TextAdvertisement::findOrFail($id);
        $packages = config('ad_packages');
        return view('admin.ads.show', compact('ad', 'packages'));
    }

    public function verifyPayment(Request $request, string $id)
    {
        $ad = TextAdvertisement::findOrFail($id);
        abort_unless($ad->payment_status === 'pending', 400, 'Payment is not pending.');

        $ad->payment_status = 'paid';
        $ad->paid_at = now();
        if (!$ad->payment_reference) {
            $ad->payment_reference = 'AD-' . strtoupper(\Illuminate\Support\Str::random(10));
        }
        $ad->save();

        // Email exhibitor
        $this->safeMail($ad, new PaymentVerifiedMail($ad));

        return back()->with('success', 'Payment verified. Notification email sent.');
    }

    public function approve(Request $request, string $id)
    {
        $ad = TextAdvertisement::findOrFail($id);
        abort_unless($ad->payment_status === 'paid', 400, 'Payment must be verified before approval.');

        $packages = config('ad_packages');
        $pkg = $packages[$ad->package_type] ?? $packages['basic'];

        $ad->status            = 1;
        $ad->approved_at       = now();
        $ad->approved_by       = $request->user()->id;
        $ad->rejection_reason  = null;
        $ad->expired_at        = null;
        $ad->starts_at         = now();
        $ad->ends_at           = now()->addDays((int) $pkg['duration_days']);
        $ad->save();

        $this->safeMail($ad, new AdApprovedMail($ad));

        return back()->with('success', 'Ad is now LIVE. Notification email sent.');
    }

    public function reject(Request $request, string $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $ad = TextAdvertisement::findOrFail($id);

        $ad->status           = 0;
        $ad->approved_at      = null;
        $ad->rejection_reason = $request->rejection_reason;
        $ad->save();

        $this->safeMail($ad, new AdRejectedMail($ad));

        return back()->with('success', 'Ad rejected. Notification email sent.');
    }

    private function safeMail(TextAdvertisement $ad, $mailable): void
    {
        if (!$ad->contact_email) return;
        try {
            Mail::to($ad->contact_email)->locale(session('locale', config('app.locale', 'en')))->queue($mailable);
        } catch (\Throwable $e) {
            Log::warning('Email send failed', [
                'ad_id' => $ad->advertisement_id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}