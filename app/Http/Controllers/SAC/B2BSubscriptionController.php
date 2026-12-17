<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use App\Services\B2BSubscriptionService;
use App\Services\B2BEmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class B2BSubscriptionController extends Controller
{
    protected $subscriptionService;

    public function __construct(B2BSubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    private function getMyCompany()
    {
        $userId = Auth::user()->user_uuid;
        $companyAdmin = DB::table('company_admins')->where('adminId', $userId)->first();
        if ($companyAdmin) {
            return DB::table('companies')->where('companyID', $companyAdmin->companyId)->first();
        }
        return DB::table('companies')->where('userID', $userId)->first();
    }

    /**
     * Pricing page — chagua tier
     */
    public function pricing()
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized');
        }

        $company = $this->getMyCompany();
        if (!$company) {
            return redirect()->route('dashboard')->with('fail', 'Company profile not found.');
        }

        $currentTier = $this->subscriptionService->getCurrentTier($company->companyID);
        $subscription = $this->subscriptionService->getActiveSubscription($company->companyID);
        $tiers = B2BSubscriptionService::TIERS;

        return view('exhibitor.b2b.pricing', compact('company', 'currentTier', 'subscription', 'tiers'));
    }

    /**
     * Unda subscription (PENDING) — redirect kwenye payment
     */
    public function subscribe(Request $request)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized');
        }

        $company = $this->getMyCompany();
        if (!$company) {
            return redirect()->route('dashboard')->with('fail', 'Company profile not found.');
        }

        $request->validate([
            'tier' => 'required|in:PREMIUM,ENTERPRISE',
        ]);

        try {
            $subscription = $this->subscriptionService->createSubscription(
                $company->companyID,
                $request->tier
            );

            return redirect()->route('exhibitor.b2b.payment', $subscription->id)
                ->with('success', 'Subscription created. Please complete payment.');
        } catch (\Exception $e) {
            return back()->with('fail', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Payment page — onyesha reference + instructions
     */
    public function payment($subscriptionId)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized');
        }

        $company = $this->getMyCompany();
        $subscription = DB::table('b2b_subscriptions')->where('id', $subscriptionId)->first();

        if (!$subscription || $subscription->companyID !== $company->companyID) {
            abort(404, 'Subscription not found');
        }

        $tierConfig = $this->subscriptionService->getTierConfig($subscription->tier);

        return view('exhibitor.b2b.payment', compact('company', 'subscription', 'tierConfig'));
    }

    /**
     * Verify payment (kwa test/demo — production itatumia GePG callback)
     */
    public function verifyPayment($subscriptionId)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized');
        }

        $company = $this->getMyCompany();
        $subscription = DB::table('b2b_subscriptions')->where('id', $subscriptionId)->first();

        if (!$subscription || $subscription->companyID !== $company->companyID) {
            abort(404, 'Subscription not found');
        }

        $this->subscriptionService->verifyPayment($subscriptionId);

        // Tuma email ya subscription activated
        $updatedSub = DB::table('b2b_subscriptions')->where('id', $subscriptionId)->first();
        $this->emailService->sendSubscriptionActivated(
            $company->companyID,
            $subscription->tier,
            $updatedSub->expires_at
        );

        return redirect()->route('exhibitor.b2b.subscription')
            ->with('success', 'Payment confirmed! Your ' . $subscription->tier . ' subscription is now active.');
    }

    /**
     * My subscription — status page
     */
    public function subscription()
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized');
        }

        $company = $this->getMyCompany();
        if (!$company) {
            return redirect()->route('dashboard')->with('fail', 'Company profile not found.');
        }

        $currentTier = $this->subscriptionService->getCurrentTier($company->companyID);
        $subscription = $this->subscriptionService->getActiveSubscription($company->companyID);
        $tierConfig = $this->subscriptionService->getTierConfig($currentTier);
        $remainingMeetings = $this->subscriptionService->remainingMeetings($company->companyID);

        // Pata history ya subscriptions
        $history = DB::table('b2b_subscriptions')
            ->where('companyID', $company->companyID)
            ->orderByDesc('created_at')
            ->get();

        return view('exhibitor.b2b.subscription', compact(
            'company', 'currentTier', 'subscription', 'tierConfig',
            'remainingMeetings', 'history'
        ));
    }
}