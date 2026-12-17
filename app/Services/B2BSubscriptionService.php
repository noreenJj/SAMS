<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class B2BSubscriptionService
{
    const TIERS = [
        'BASIC' => [
            'name' => 'Basic',
            'price' => 0,
            'currency' => 'TZS',
            'max_sectors' => 2,
            'max_matches_shown' => 5,
            'show_contact' => false,
            'max_meetings_per_month' => 0,
            'export_csv' => false,
            'featured' => false,
            'features' => [
                'Set up to 2 B2B sectors',
                'View 5 matches (names only)',
                'Basic analytics',
            ],
        ],
        'PREMIUM' => [
            'name' => 'Premium',
            'price' => 50000,
            'currency' => 'TZS',
            'max_sectors' => 5,
            'max_matches_shown' => 999999,
            'show_contact' => true,
            'max_meetings_per_month' => 10,
            'export_csv' => true,
            'featured' => false,
            'features' => [
                'Set up to 5 B2B sectors',
                'View ALL matches with match scores',
                'Contact details visible (email, phone)',
                'Send up to 10 meeting requests per month',
                'Advanced analytics dashboard',
                'Export matches to CSV',
            ],
        ],
        'ENTERPRISE' => [
            'name' => 'Enterprise',
            'price' => 150000,
            'currency' => 'TZS',
            'max_sectors' => 999,
            'max_matches_shown' => 999999,
            'show_contact' => true,
            'max_meetings_per_month' => 999,
            'export_csv' => true,
            'featured' => true,
            'features' => [
                'Unlimited B2B sectors',
                'View ALL matches + priority ranking',
                'Contact details visible',
                'Unlimited meeting requests',
                'Advanced analytics + trends',
                'Featured listing (top of search)',
                'Priority support',
                'Dedicated account manager',
            ],
        ],
    ];

    /**
     * Pata subscription ya sasa ya company
     */
    public function getActiveSubscription($companyID, $eventId = null)
    {
        $query = DB::table('b2b_subscriptions')
            ->where('companyID', $companyID)
            ->where('payment_status', 'PAID')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });

        if ($eventId) {
            $query->where(function ($q) use ($eventId) {
                $q->where('event_id', $eventId)
                  ->orWhereNull('event_id');
            });
        }

        return $query->orderByDesc('created_at')->first();
    }

    /**
     * Pata tier ya sasa ya company
     */
    public function getCurrentTier($companyID, $eventId = null)
    {
        $sub = $this->getActiveSubscription($companyID, $eventId);
        return $sub ? $sub->tier : 'BASIC';
    }

    /**
     * Pata tier configuration
     */
    public function getTierConfig($tier)
    {
        return self::TIERS[$tier] ?? self::TIERS['BASIC'];
    }

    /**
     * Check kama company ina ruhusa ya feature
     */
    public function canAccess($companyID, $feature, $eventId = null)
    {
        $tier = $this->getCurrentTier($companyID, $eventId);
        $config = $this->getTierConfig($tier);

        return $config[$feature] ?? false;
    }

    /**
     * Pata limits za tier
     */
    public function getLimits($companyID, $eventId = null)
    {
        $tier = $this->getCurrentTier($companyID, $eventId);
        return $this->getTierConfig($tier);
    }

    /**
     * Unda subscription mpya (PENDING)
     */
    public function createSubscription($companyID, $tier, $eventId = null)
    {
        if (!isset(self::TIERS[$tier])) {
            throw new \Exception('Invalid tier');
        }

        $config = self::TIERS[$tier];
        $reference = 'B2B-' . strtoupper(Str::random(10));

        // Futa subscription za PENDING za awali
        DB::table('b2b_subscriptions')
            ->where('companyID', $companyID)
            ->where('payment_status', 'PENDING')
            ->delete();

        $id = (string) Str::uuid();

        DB::table('b2b_subscriptions')->insert([
            'id' => $id,
            'companyID' => $companyID,
            'event_id' => $eventId,
            'tier' => $tier,
            'amount' => $config['price'],
            'currency' => $config['currency'],
            'payment_status' => 'PENDING',
            'payment_reference' => $reference,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('b2b_subscriptions')->where('id', $id)->first();
    }

    /**
     * Verify payment (kwa admin au GePG callback)
     */
    public function verifyPayment($subscriptionId)
    {
        $sub = DB::table('b2b_subscriptions')->where('id', $subscriptionId)->first();

        if (!$sub) {
            return false;
        }

        DB::table('b2b_subscriptions')->where('id', $subscriptionId)->update([
            'payment_status' => 'PAID',
            'starts_at' => now(),
            'expires_at' => now()->addDays(365),
            'updated_at' => now(),
        ]);

        return true;
    }

    /**
     * Angalia kama company inaweza kuomba meeting
     */
    public function canRequestMeeting($companyID, $eventId = null)
    {
        $tier = $this->getCurrentTier($companyID, $eventId);
        $config = $this->getTierConfig($tier);

        if ($config['max_meetings_per_month'] <= 0) {
            return false;
        }

        $count = DB::table('b2b_meeting_requests')
            ->where('requester_company_id', $companyID)
            ->where('requested_at', '>=', now()->startOfMonth())
            ->count();

        return $count < $config['max_meetings_per_month'];
    }

    /**
     * Pata remaining meeting requests
     */
    public function remainingMeetings($companyID, $eventId = null)
    {
        $tier = $this->getCurrentTier($companyID, $eventId);
        $config = $this->getTierConfig($tier);

        if ($config['max_meetings_per_month'] >= 999) {
            return 'Unlimited';
        }

        $count = DB::table('b2b_meeting_requests')
            ->where('requester_company_id', $companyID)
            ->where('requested_at', '>=', now()->startOfMonth())
            ->count();

        return max(0, $config['max_meetings_per_month'] - $count);
    }
}