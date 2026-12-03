<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use App\Services\B2BMatchingService;
use App\Services\B2BSubscriptionService;
use App\Services\B2BNotificationService;
use App\Services\B2BEmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ExhibitorB2BController extends Controller
{
    protected $matchingService;
    protected $subscriptionService;
    protected $notificationService;

    public function __construct(
        B2BMatchingService $matchingService,
        B2BSubscriptionService $subscriptionService,
        B2BNotificationService $notificationService
    ) {
        $this->matchingService = $matchingService;
        $this->subscriptionService = $subscriptionService;
        $this->notificationService = $notificationService;
    }

    private function getMyCompany()
    {
        $userId = Auth::user()->user_uuid;

        $companyAdmin = DB::table('company_admins')->where('adminId', $userId)->first();
        if ($companyAdmin) {
            return DB::table('companies')->where('companyID', $companyAdmin->companyId)->first();
        }

        // Removed: companies table has no 'userID' column. Return null to trigger graceful redirect.
        return null;
    }

    public function dashboard()
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized â€” Exhibitor only');
        }

        $company = $this->getMyCompany();

        if (!$company) {
            return redirect()->route('dashboard')->with('fail', 'Company profile not found.');
        }

        $mySectors = DB::table('company_sectors')
            ->join('sectors', 'company_sectors.sectorID', '=', 'sectors.sectorID')
            ->where('company_sectors.companyID', $company->companyID)
            ->select('sectors.sectorName', 'sectors.sectorID', 'company_sectors.is_primary')
            ->orderBy('company_sectors.is_primary', 'DESC')
            ->get();

        $allMatches = $this->matchingService->findMatches($company, 100);
        $totalMatches = $allMatches->count();
        $topMatches = $allMatches->take(10);
        $excellentMatches = $allMatches->where('match_level', 'EXCELLENT')->count();
        $goodMatches = $allMatches->where('match_level', 'GOOD')->count();

        $myBooth = DB::table('booked_booths')
            ->join('booths', 'booked_booths.boothID', '=', 'booths.boothID')
            ->where('booked_booths.companyID', $company->companyID)
            ->select('booths.boothNo', 'booths.latitude', 'booths.longitude')
            ->first();

        $tier = $this->subscriptionService->getCurrentTier($company->companyID);
        $limits = $this->subscriptionService->getLimits($company->companyID);
        $unreadNotifications = $this->notificationService->countUnread($company->companyID);

        return view('exhibitor.b2b.dashboard', compact(
            'company', 'mySectors', 'topMatches', 'totalMatches',
            'excellentMatches', 'goodMatches', 'myBooth', 'tier', 'limits', 'unreadNotifications'
        ));
    }

    public function edit()
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized â€” Exhibitor only');
        }

        $company = $this->getMyCompany();

        if (!$company) {
            return redirect()->route('dashboard')->with('fail', 'Company profile not found.');
        }

        $sectors = DB::table('sectors')
            ->where('sectorStatus', 1)
            ->orderBy('sectorName')
            ->get(['sectorID', 'sectorName']);

        $selectedSectors = DB::table('company_sectors')
            ->where('companyID', $company->companyID)
            ->get(['sectorID', 'is_primary']);

        return view('exhibitor.b2b.edit', compact('company', 'sectors', 'selectedSectors'));
    }

    public function update(Request $request)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized â€” Exhibitor only');
        }

        $company = $this->getMyCompany();

        if (!$company) {
            return redirect()->route('dashboard')->with('fail', 'Company profile not found.');
        }

        $request->validate([
            'country' => 'nullable|string|max:255',
            'council' => 'nullable|string|max:255',
            'institution_type' => 'nullable|in:PUBLIC,PRIVATE,JOINT_VENTURE',
            'sector_ids' => 'required|array|min:1|max:5',
            'sector_ids.*' => 'string|exists:sectors,sectorID',
        ]);

        DB::table('companies')->where('companyID', $company->companyID)->update([
            'country' => $request->country,
            'council' => $request->council,
            'institution_type' => $request->institution_type,
            'updated_at' => now(),
        ]);

        DB::table('company_sectors')->where('companyID', $company->companyID)->delete();

        foreach ($request->sector_ids as $index => $sectorId) {
            DB::table('company_sectors')->insert([
                'id' => (string) Str::uuid(),
                'companyID' => $company->companyID,
                'sectorID' => $sectorId,
                'is_primary' => $index === 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('exhibitor.b2b.dashboard')
            ->with('success', 'B2B profile updated successfully. Your matches have been recalculated.');
    }

    public function matches(Request $request)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized â€” Exhibitor only');
        }

        $company = $this->getMyCompany();

        if (!$company) {
            return redirect()->route('dashboard')->with('fail', 'Company profile not found.');
        }

        $mySectors = DB::table('company_sectors')
            ->where('companyID', $company->companyID)
            ->pluck('sectorID')
            ->toArray();

        $tier = $this->subscriptionService->getCurrentTier($company->companyID);
        $limits = $this->subscriptionService->getLimits($company->companyID);

        if (empty($mySectors)) {
            return view('exhibitor.b2b.matches', [
                'company' => $company,
                'matches' => collect(),
                'mySectorsList' => collect(),
                'total' => 0,
                'perPage' => 30,
                'page' => 1,
                'stats' => ['excellent' => 0, 'good' => 0, 'fair' => 0, 'low' => 0],
                'tier' => $tier,
                'limits' => $limits,
                'showContact' => false,
                'canExport' => false,
                'isLimited' => false,
                'totalHidden' => 0,
                'noSectors' => true,
            ]);
        }

        $allMatches = $this->matchingService->findMatches($company, 200);

        if ($request->filled('min_score')) {
            $allMatches = $allMatches->filter(function ($m) use ($request) {
                return $m->score >= (int) $request->min_score;
            });
        }

        if ($request->filled('country')) {
            $allMatches = $allMatches->filter(function ($m) use ($request) {
                return $m->country && stripos($m->country, $request->country) !== false;
            });
        }

        if ($request->filled('search')) {
            $allMatches = $allMatches->filter(function ($m) use ($request) {
                return stripos($m->companyName, $request->search) !== false;
            });
        }

        if ($request->filled('sector_id')) {
            $allMatches = $allMatches->filter(function ($m) use ($request) {
                return in_array($request->sector_id, $m->common_sectors);
            });
        }

        $totalBeforeLimit = $allMatches->count();
        if ($limits['max_matches_shown'] < 999999) {
            $allMatches = $allMatches->take($limits['max_matches_shown']);
        }

        $perPage = 30;
        $page = $request->get('page', 1);
        $total = $allMatches->count();
        $matches = $allMatches->forPage($page, $perPage);

        $mySectorsList = DB::table('sectors')
            ->whereIn('sectorID', $mySectors)
            ->get(['sectorID', 'sectorName']);

        $stats = [
            'excellent' => $allMatches->where('match_level', 'EXCELLENT')->count(),
            'good' => $allMatches->where('match_level', 'GOOD')->count(),
            'fair' => $allMatches->where('match_level', 'FAIR')->count(),
            'low' => $allMatches->where('match_level', 'LOW')->count(),
        ];

        $showContact = $limits['show_contact'];
        $canExport = $limits['export_csv'];
        $isLimited = $limits['max_matches_shown'] < 999999 && $totalBeforeLimit > $limits['max_matches_shown'];
        $totalHidden = max(0, $totalBeforeLimit - $limits['max_matches_shown']);

        return view('exhibitor.b2b.matches', compact(
            'company', 'matches', 'mySectorsList', 'total', 'perPage', 'page', 'stats',
            'tier', 'limits', 'showContact', 'canExport', 'isLimited', 'totalHidden'
        ));
    }

    public function analytics()
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized â€” Exhibitor only');
        }

        $company = $this->getMyCompany();

        if (!$company) {
            return redirect()->route('dashboard')->with('fail', 'Company profile not found.');
        }

        $mySectors = DB::table('company_sectors')
            ->where('companyID', $company->companyID)
            ->pluck('sectorID')
            ->toArray();

        $allMatches = $this->matchingService->findMatches($company, 500);
        $totalPotentialMatches = $allMatches->count();

        $matchLevels = [
            'EXCELLENT' => $allMatches->where('match_level', 'EXCELLENT')->count(),
            'GOOD' => $allMatches->where('match_level', 'GOOD')->count(),
            'FAIR' => $allMatches->where('match_level', 'FAIR')->count(),
            'LOW' => $allMatches->where('match_level', 'LOW')->count(),
        ];

        $sectorDistribution = DB::table('company_sectors as cs')
            ->join('sectors', 'cs.sectorID', '=', 'sectors.sectorID')
            ->join('companies', 'cs.companyID', '=', 'companies.companyID')
            ->where('companies.status', 1)
            ->select('sectors.sectorName', 'sectors.sectorID', DB::raw('COUNT(DISTINCT cs.companyID) as count'))
            ->groupBy('sectors.sectorID', 'sectors.sectorName')
            ->orderByDesc('count')
            ->limit(15)
            ->get();

        $countryDistribution = DB::table('companies')
            ->where('status', 1)
            ->whereNotNull('country')
            ->select('country', DB::raw('COUNT(*) as count'))
            ->groupBy('country')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        $institutionDistribution = DB::table('companies')
            ->where('status', 1)
            ->whereNotNull('institution_type')
            ->select('institution_type', DB::raw('COUNT(*) as count'))
            ->groupBy('institution_type')
            ->get();

        $mySectorsStats = [];
        foreach ($mySectors as $sectorId) {
            $sector = DB::table('sectors')->where('sectorID', $sectorId)->first();
            if ($sector) {
                $count = $allMatches->filter(function ($m) use ($sectorId) {
                    return in_array($sectorId, $m->common_sectors);
                })->count();
                $mySectorsStats[] = (object) [
                    'sectorName' => $sector->sectorName,
                    'count' => $count,
                ];
            }
        }

        $topMatches = $allMatches->take(5);

        return view('exhibitor.b2b.analytics', compact(
            'company', 'sectorDistribution', 'countryDistribution',
            'institutionDistribution', 'mySectorsStats', 'totalPotentialMatches',
            'matchLevels', 'topMatches'
        ));
    }

    public function requestMeeting(Request $request)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized');
        }

        $company = $this->getMyCompany();
        if (!$company) {
            return back()->with('fail', 'Company not found');
        }

        $request->validate([
            'target_company_id' => 'required|string',
            'message' => 'required|string|max:1000',
        ]);

        if (!$this->subscriptionService->canRequestMeeting($company->companyID)) {
            return back()->with('fail', 'Meeting limit reached. Upgrade your plan to send more requests.');
        }

        $existing = DB::table('b2b_meeting_requests')
            ->where('requester_company_id', $company->companyID)
            ->where('target_company_id', $request->target_company_id)
            ->whereIn('status', ['PENDING', 'ACCEPTED'])
            ->first();

        if ($existing) {
            return back()->with('fail', 'You already have a pending request with this company.');
        }

        DB::table('b2b_meeting_requests')->insert([
            'id' => (string) Str::uuid(),
            'requester_company_id' => $company->companyID,
            'target_company_id' => $request->target_company_id,
            'message' => $request->message,
            'status' => 'PENDING',
            'requested_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->notificationService->create(
            $request->target_company_id,
            'MEETING_REQUEST',
            'New Meeting Request',
            $company->companyName . ' ameomba kukutana nawe.',
            route('exhibitor.b2b.meeting-inbox')
        );

        return back()->with('success', 'Meeting request sent successfully! The company will be notified.');
    }

    public function meetingInbox()
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized â€” Exhibitor only');
        }

        $company = $this->getMyCompany();
        if (!$company) {
            return redirect()->route('dashboard')->with('fail', 'Company profile not found.');
        }

        $incoming = DB::table('b2b_meeting_requests')
            ->join('companies as requester', 'b2b_meeting_requests.requester_company_id', '=', 'requester.companyID')
            ->where('b2b_meeting_requests.target_company_id', $company->companyID)
            ->select(
                'b2b_meeting_requests.*',
                'requester.companyName as requester_name',
                'requester.companyEmail as requester_email',
                'requester.country as requester_country'
            )
            ->orderByDesc('b2b_meeting_requests.created_at')
            ->paginate(15, ['*'], 'incoming_page');

        $outgoing = DB::table('b2b_meeting_requests')
            ->join('companies as target', 'b2b_meeting_requests.target_company_id', '=', 'target.companyID')
            ->where('b2b_meeting_requests.requester_company_id', $company->companyID)
            ->select(
                'b2b_meeting_requests.*',
                'target.companyName as target_name',
                'target.companyEmail as target_email'
            )
            ->orderByDesc('b2b_meeting_requests.created_at')
            ->paginate(15, ['*'], 'outgoing_page');

        $pendingIncoming = DB::table('b2b_meeting_requests')
            ->where('target_company_id', $company->companyID)
            ->where('status', 'PENDING')
            ->count();

        $acceptedIncoming = DB::table('b2b_meeting_requests')
            ->where('target_company_id', $company->companyID)
            ->where('status', 'ACCEPTED')
            ->count();

        $totalSent = DB::table('b2b_meeting_requests')
            ->where('requester_company_id', $company->companyID)
            ->count();

        $remaining = $this->subscriptionService->remainingMeetings($company->companyID);

        return view('exhibitor.b2b.meeting-inbox', compact(
            'company', 'incoming', 'outgoing',
            'pendingIncoming', 'acceptedIncoming', 'totalSent', 'remaining'
        ));
    }

    public function respondMeeting(Request $request, $requestId)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized â€” Exhibitor only');
        }

        $company = $this->getMyCompany();
        if (!$company) {
            return back()->with('fail', 'Company not found');
        }

        $request->validate([
            'action' => 'required|in:ACCEPTED,DECLINED',
            'response_message' => 'nullable|string|max:1000',
        ]);

        $meeting = DB::table('b2b_meeting_requests')->where('id', $requestId)->first();

        if (!$meeting) {
            return back()->with('fail', 'Meeting request not found');
        }

        if ($meeting->target_company_id !== $company->companyID) {
            return back()->with('fail', 'Unauthorized â€” You are not the target of this request');
        }

        if ($meeting->status !== 'PENDING') {
            return back()->with('fail', 'This meeting request has already been responded to');
        }

        DB::table('b2b_meeting_requests')->where('id', $requestId)->update([
            'status' => $request->action,
            'responded_at' => now(),
            'updated_at' => now(),
        ]);

        $this->notificationService->create(
            $meeting->requester_company_id,
            $request->action === 'ACCEPTED' ? 'MEETING_ACCEPTED' : 'MEETING_DECLINED',
            'Meeting Request ' . ucfirst(strtolower($request->action)),
            'Ombi lako la kukutana na ' . $company->companyName . ' ' . ($request->action === 'ACCEPTED' ? 'imekubaliwa' : 'imekataliwa') . '.',
            route('exhibitor.b2b.view-meeting', $requestId)
        );

        // Tuma email
        $this->emailService->sendMeetingResponse(
            $meeting->requester_company_id,
            $company->companyName,
            $request->action,
            $requestId
        );

        $message = $request->action === 'ACCEPTED'
            ? 'Meeting request accepted! The requester will be notified.'
            : 'Meeting request declined.';

        return back()->with('success', $message);
    }

    public function viewMeeting($requestId)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized â€” Exhibitor only');
        }

        $company = $this->getMyCompany();
        if (!$company) {
            return redirect()->route('dashboard')->with('fail', 'Company profile not found.');
        }

        $meeting = DB::table('b2b_meeting_requests')
            ->join('companies as requester', 'b2b_meeting_requests.requester_company_id', '=', 'requester.companyID')
            ->join('companies as target', 'b2b_meeting_requests.target_company_id', '=', 'target.companyID')
            ->where('b2b_meeting_requests.id', $requestId)
            ->where(function ($q) use ($company) {
                $q->where('b2b_meeting_requests.requester_company_id', $company->companyID)
                  ->orWhere('b2b_meeting_requests.target_company_id', $company->companyID);
            })
            ->select(
                'b2b_meeting_requests.*',
                'requester.companyName as requester_name',
                'requester.companyEmail as requester_email',
                'requester.country as requester_country',
                'requester.region as requester_region',
                'target.companyName as target_name',
                'target.companyEmail as target_email',
                'target.country as target_country',
                'target.region as target_region'
            )
            ->first();

        if (!$meeting) {
            abort(404, 'Meeting not found');
        }

        $isTarget = $meeting->target_company_id === $company->companyID;
        $isRequester = $meeting->requester_company_id === $company->companyID;

        return view('exhibitor.b2b.meeting-detail', compact('company', 'meeting', 'isTarget', 'isRequester'));
    }

    public function exportMatches(Request $request)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized â€” Exhibitor only');
        }

        $company = $this->getMyCompany();
        if (!$company) {
            return back()->with('fail', 'Company profile not found.');
        }

        $limits = $this->subscriptionService->getLimits($company->companyID);
        if (!$limits['export_csv']) {
            return back()->with('fail', 'CSV export is available on Premium+ plans. Please upgrade.');
        }

        $matches = $this->matchingService->findMatches($company, 999);

        $filename = 'b2b-matches-' . str_replace(' ', '-', strtolower($company->companyName)) . '-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($matches) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Rank', 'Company', 'Match Score', 'Match Level', 'Country', 'Region', 'Institution Type', 'Email']);

            $rank = 1;
            foreach ($matches as $m) {
                fputcsv($file, [
                    $rank++,
                    $m->companyName,
                    $m->score . '%',
                    $m->match_level,
                    $m->country ?? '',
                    $m->region ?? '',
                    $m->institution_type ?? '',
                    $m->companyEmail ?? '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function notifications()
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized');
        }

        $company = $this->getMyCompany();
        if (!$company) {
            return redirect()->route('dashboard')->with('fail', 'Company profile not found.');
        }

        $notifications = $this->notificationService->getNotifications($company->companyID, 50);
        $unreadCount = $this->notificationService->countUnread($company->companyID);

        return view('exhibitor.b2b.notifications', compact('company', 'notifications', 'unreadCount'));
    }

    public function markNotificationRead($notificationId)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized');
        }

        $company = $this->getMyCompany();
        if (!$company) {
            return back()->with('fail', 'Company not found');
        }

        $this->notificationService->markAsRead($notificationId, $company->companyID);
        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllNotificationsRead()
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized');
        }

        $company = $this->getMyCompany();
        if (!$company) {
            return back()->with('fail', 'Company not found');
        }

        $this->notificationService->markAllAsRead($company->companyID);
        return back()->with('success', 'All notifications marked as read.');
    }
}