<?php

namespace App\Http\Controllers\Ads;

use App\Http\Controllers\Controller;
use App\Mail\PaymentVerifiedMail;
use App\Models\Advertisements\TextAdvertisement;
use App\Models\companies;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PaymentsController extends Controller
{
    /** Initiate a payment via a mobile money provider */
    public function initiate(Request $request, string $id, string $provider)
    {
        $ad = TextAdvertisement::findOrFail($id);
        $company = companies::where('user_id', $request->user()->id)->first();

        abort_unless($company && (int) $ad->company_id === (int) $company->id, 403);
        abort_unless($ad->payment_status === 'pending', 400, 'Payment already processed.');

        $providers = config('payments.providers', []);
        abort_unless(isset($providers[$provider]) && !empty($providers[$provider]['enabled']), 404, 'Payment method not available.');

        $phone = $request->input('phone', $ad->contact_phone);
        if (!$phone) {
            return back()->with('error', 'Phone number is required.');
        }

        try {
            $gateway = PaymentGatewayManager::resolve($provider);
            $result = $gateway->initiate(
                (string) $ad->payment_reference,
                (int) $ad->amount_paid,
                (string) $phone,
                'TanTrade Ad: ' . $ad->advertisement_title
            );

            if (!$result->success) {
                return back()->with('error', $result->message ?? 'Payment initiation failed.');
            }

            // Log initiation
            Log::info('Payment initiated', [
                'ad_id' => $ad->advertisement_id,
                'provider' => $provider,
                'ref' => $result->providerReference,
            ]);

            return back()->with('success', $result->message ?? 'Please check your phone to authorize payment.');
        } catch (\Throwable $e) {
            Log::error('Payment initiation error', [
                'ad_id' => $ad->advertisement_id,
                'provider' => $provider,
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'Payment error: ' . $e->getMessage());
        }
    }

    /** Handle provider callback (webhook) */
    public function callback(Request $request, string $provider)
    {
        Log::info("Payment callback: $provider", $request->all());

        try {
            $gateway = PaymentGatewayManager::resolve($provider);
            $result = $gateway->handleCallback($request->all());

            if ($result->success && $result->status === 'success') {
                // Find ad by provider reference embedded or by original reference
                $ad = TextAdvertisement::where('payment_status', 'pending')
                    ->where(function ($q) use ($result) {
                        if ($result->providerReference) {
                            $q->where('payment_reference', 'like', '%' . $result->providerReference . '%');
                        }
                    })
                    ->first();

                // Fallback: try to extract from payload
                if (!$ad) {
                    $ref = $request->input('reference') ?? $request->input('billrefnumber') ?? $request->input('transactionId');
                    if ($ref) {
                        $ad = TextAdvertisement::where('payment_reference', $ref)->first();
                    }
                }

                if ($ad) {
                    $ad->payment_status = 'paid';
                    $ad->paid_at = now();
                    $ad->save();

                    try {
                        if ($ad->contact_email) {
                            Mail::to($ad->contact_email)->locale(session('locale', config('app.locale', 'en')))->queue(new PaymentVerifiedMail($ad));
                        }
                    } catch (\Throwable $e) {
                        Log::warning('Failed to send payment email', ['error' => $e->getMessage()]);
                    }
                }
            }

            return response()->json(['status' => 'received'], 200);
        } catch (\Throwable $e) {
            Log::error('Payment callback error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}