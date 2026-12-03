<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use App\Services\B2BSubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminB2BController extends Controller
{
    protected $subscriptionService;

    public function __construct(B2BSubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    private function checkAdmin()
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized — Admin only');
        }
    }

    /**
     * Admin B2B Dashboard — revenue + subscriptions overview
     */
    public function dashboard()
    {
        $this->checkAdmin();

        // Revenue statistics
        $totalRevenue = DB::table('b2b_subscriptions')
            ->where('payment_status', 'PAID')
            ->sum('amount');

        $pendingRevenue = DB::table('b2b_subscriptions')
            ->where('payment_status', 'PENDING')
            ->sum('amount');

        $monthlyRevenue = DB::table('b2b_subscriptions')
            ->where('payment_status', 'PAID')
            ->whereMonth('starts_at', now()->month)
            ->whereYear('starts_at', now()->year)
            ->sum('amount');

        // Subscription counts
        $totalSubscriptions = DB::table('b2b_subscriptions')->count();
        $activeSubscriptions = DB::table('b2b_subscriptions')
            ->where('payment_status', 'PAID')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            })
            ->count();
        $pendingSubscriptions = DB::table('b2b_subscriptions')
            ->where('payment_status', 'PENDING')
            ->count();

        // By tier
        $byTier = DB::table('b2b_subscriptions')
            ->where('payment_status', 'PAID')
            ->select('tier', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as revenue'))
            ->groupBy('tier')
            ->get();

        // Recent subscriptions
        $recentSubscriptions = DB::table('b2b_subscriptions')
            ->join('companies', 'b2b_subscriptions.companyID', '=', 'companies.companyID')
            ->select(
                'b2b_subscriptions.*',
                'companies.companyName',
                'companies.companyEmail'
            )
            ->orderByDesc('b2b_subscriptions.created_at')
            ->limit(10)
            ->get();

        // Meeting requests stats
        $totalMeetings = DB::table('b2b_meeting_requests')->count();
        $pendingMeetings = DB::table('b2b_meeting_requests')->where('status', 'PENDING')->count();
        $acceptedMeetings = DB::table('b2b_meeting_requests')->where('status', 'ACCEPTED')->count();

        // Top companies by matches (companies with most sectors)
        $topCompanies = DB::table('company_sectors')
            ->join('companies', 'company_sectors.companyID', '=', 'companies.companyID')
            ->where('companies.status', 1)
            ->select('companies.companyID', 'companies.companyName', DB::raw('COUNT(*) as sectors_count'))
            ->groupBy('companies.companyID', 'companies.companyName')
            ->orderByDesc('sectors_count')
            ->limit(10)
            ->get();

        // Monthly revenue trend (last 6 months)
        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $revenue = DB::table('b2b_subscriptions')
                ->where('payment_status', 'PAID')
                ->whereMonth('starts_at', $month->month)
                ->whereYear('starts_at', $month->year)
                ->sum('amount');
            $monthlyTrend[] = [
                'month' => $month->format('M Y'),
                'revenue' => $revenue,
            ];
        }

        return view('SAC.b2b-admin.dashboard', compact(
            'totalRevenue', 'pendingRevenue', 'monthlyRevenue',
            'totalSubscriptions', 'activeSubscriptions', 'pendingSubscriptions',
            'byTier', 'recentSubscriptions',
            'totalMeetings', 'pendingMeetings', 'acceptedMeetings',
            'topCompanies', 'monthlyTrend'
        ));
    }

    /**
     * Orodha ya subscriptions zote
     */
    public function subscriptions(Request $request)
    {
        $this->checkAdmin();

        $query = DB::table('b2b_subscriptions')
            ->join('companies', 'b2b_subscriptions.companyID', '=', 'companies.companyID')
            ->select(
                'b2b_subscriptions.*',
                'companies.companyName',
                'companies.companyEmail'
            );

        // Filters
        if ($request->filled('status')) {
            $query->where('b2b_subscriptions.payment_status', $request->status);
        }

        if ($request->filled('tier')) {
            $query->where('b2b_subscriptions.tier', $request->tier);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('companies.companyName', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('b2b_subscriptions.payment_reference', 'LIKE', '%' . $request->search . '%');
            });
        }

        if ($request->filled('from_date')) {
            $query->whereDate('b2b_subscriptions.created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('b2b_subscriptions.created_at', '<=', $request->to_date);
        }

        $subscriptions = $query->orderByDesc('b2b_subscriptions.created_at')->paginate(30);

        // Statistics
        $totalRevenue = DB::table('b2b_subscriptions')->where('payment_status', 'PAID')->sum('amount');
        $pendingRevenue = DB::table('b2b_subscriptions')->where('payment_status', 'PENDING')->sum('amount');

        return view('SAC.b2b-admin.subscriptions', compact(
            'subscriptions', 'totalRevenue', 'pendingRevenue'
        ));
    }

    /**
     * Manual verify payment
     */
    public function verifyPayment($subscriptionId)
    {
        $this->checkAdmin();

        $this->subscriptionService->verifyPayment($subscriptionId);

        return back()->with('success', 'Payment verified successfully. Subscription is now active.');
    }

    /**
     * Reject/cancel pending subscription
     */
    public function rejectSubscription($subscriptionId)
    {
        $this->checkAdmin();

        $sub = DB::table('b2b_subscriptions')->where('id', $subscriptionId)->first();

        if (!$sub) {
            return back()->with('fail', 'Subscription not found');
        }

        DB::table('b2b_subscriptions')->where('id', $subscriptionId)->update([
            'payment_status' => 'CANCELLED',
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Subscription cancelled.');
    }

    /**
     * Meeting requests list
     */
    public function meetings(Request $request)
    {
        $this->checkAdmin();

        $query = DB::table('b2b_meeting_requests')
            ->join('companies as requester', 'b2b_meeting_requests.requester_company_id', '=', 'requester.companyID')
            ->join('companies as target', 'b2b_meeting_requests.target_company_id', '=', 'target.companyID')
            ->select(
                'b2b_meeting_requests.*',
                'requester.companyName as requester_name',
                'requester.companyEmail as requester_email',
                'target.companyName as target_name',
                'target.companyEmail as target_email'
            );

        if ($request->filled('status')) {
            $query->where('b2b_meeting_requests.status', $request->status);
        }

        $meetings = $query->orderByDesc('b2b_meeting_requests.created_at')->paginate(30);

        return view('SAC.b2b-admin.meetings', compact('meetings'));
    }

    /**
     * Admin Notifications View — zote za B2B
     */
    public function notifications(Request $request)
    {
        $this->checkAdmin();

        $query = DB::table('b2b_notifications')
            ->join('companies', 'b2b_notifications.companyID', '=', 'companies.companyID')
            ->select(
                'b2b_notifications.*',
                'companies.companyName',
                'companies.companyEmail'
            );

        if ($request->filled('type')) {
            $query->where('b2b_notifications.type', $request->type);
        }

        if ($request->filled('is_read')) {
            $query->where('b2b_notifications.is_read', $request->is_read == '1');
        }

        $notifications = $query->orderByDesc('b2b_notifications.created_at')->paginate(30);

        $stats = [
            'total' => DB::table('b2b_notifications')->count(),
            'unread' => DB::table('b2b_notifications')->where('is_read', false)->count(),
            'meeting_requests' => DB::table('b2b_notifications')->where('type', 'MEETING_REQUEST')->count(),
            'accepted' => DB::table('b2b_notifications')->where('type', 'MEETING_ACCEPTED')->count(),
        ];

        return view('SAC.b2b-admin.notifications', compact('notifications', 'stats'));
    }
}