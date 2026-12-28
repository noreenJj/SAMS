<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\advice_note\advice_notes;
use App\Models\companies;
use App\Models\exhibition\exhibitors;
use App\Models\sectors;
use App\Models\settings\events;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Traits\UserRegistrationTrait;
use App\Models\booking\booked_booths;
use App\Models\booking\booked_pavilions;
use App\Support\CompanyAccountLink;
use App\Models\ePermit\ApplicationInvoice;
use App\Models\ePermit\ePermitApplication;
use App\Models\ePermit\PromotionEventType;
use App\Models\exhibition\exhibition_products;
use App\Models\Inquiry\BookingInquiry;
use App\Models\setting\ExchangeRate;
use App\Models\space\booths;
use App\Models\space\pavilions;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Traits\ThirdPartIntergrationTraits;

class userDashboardController extends Controller
{
    use UserRegistrationTrait;
    use ThirdPartIntergrationTraits;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function StartApplication(Request $request)
    {
        $request->session()->forget('moduleNo');
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Create company link for exhibitor (kama haipo)
        if ((int) $user->account_type === 2) {
            try {
                CompanyAccountLink::ensureLinked($user);
                $myCompanyCount = CompanyAccountLink::companyIds($user)->count();
                session(['myCompany' => $myCompanyCount]);
            } catch (\Throwable $e) {
                \Log::warning('StartApplication company link error: ' . $e->getMessage());
            }
        }

        $canViewEventsChart = $this->userCanViewStartAppChart($user);
        $eventsChart = ['labels' => [], 'values' => [], 'fullLabels' => []];
        if ($canViewEventsChart) {
            $events = events::orderBy('event_start_date')->get(['event_id', 'event_name', 'event_start_date']);
            foreach ($events as $event) {
                $eventsChart['labels'][] = $this->shortEventChartLabel($event);
                $eventsChart['fullLabels'][] = $event->event_name;
                $eventsChart['values'][] = exhibitors::where('exhibitor_event', $event->event_id)->count();
            }
        }

        $hour = (int) now()->format('G');
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
        $displayName = trim(($user->first_name ?? '').' '.($user->last_name ?? ''));
        if ($displayName === '') {
            $displayName = $user->email;
        }
        $activeEvent = events::where('event_status', 1)->first(['event_name']);
        $availableModules = startapp_available_modules($user);
        $externalCompanyStats = $this->externalCompanyStats($user);

        return view('FrontEnd.Dashboard.StartDashboard', compact(
            'eventsChart',
            'canViewEventsChart',
            'greeting',
            'displayName',
            'activeEvent',
            'availableModules',
            'externalCompanyStats'
        ));
    }

    public function selectModule(string $module)
    {
        $aliases = [
            '1' => 'tradefair',
            '2' => 'epermit',
            '3' => 'etac',
        ];
        $module = $aliases[$module] ?? $module;
        $definitions = startapp_module_definitions();

        if (!isset($definitions[$module])) {
            return redirect()->route('startApp');
        }

        $user = Auth::user();
        if (!startapp_user_can_module($user, $module)) {
            return redirect()->route('startApp')->with(
                'fail',
                permission_denied_message($definitions[$module]['permission'])
            );
        }

        session(['moduleNo' => $definitions[$module]['moduleNo']]);

        return redirect($this->startAppModuleUrl($user, $module));
    }

    private function startAppModuleUrl($user, string $module): string
    {
        if ($module === 'tradefair') {
            return url('/dashboard');
        }

        if ($module === 'etac') {
            return url('/eTAC/gate_Collections');
        }

        if ($user && $user->can('manage-myapplications')) {
            return url('/ePermit/apply_permit/create');
        }

        return route('permitDashboard');
    }

    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            $accountType = (int) $user->account_type;

            session(['moduleNo' => 1]);

            $activeEventObj = events::where('event_status', 1)->first();
            $eventName = $activeEventObj ? $activeEventObj->event_name : 'No Active Event';
            $eventId = $activeEventObj ? $activeEventObj->event_id : null;
            $dashboard = [
                'user' => $user,
                'accountType' => $accountType,
                'activeEventObj' => $activeEventObj,
                'eventName' => $eventName,
                'event_id' => $eventId,
            ];

            if ($accountType === 1) {
                $dashboard = array_merge($dashboard, $this->staffDashboardData($user, $eventId));
            }

            if ($accountType === 2) {
                $dashboard = array_merge($dashboard, $this->exhibitorDashboardData($user, $eventId));
            }

            return view('dashboard', $dashboard);
        } catch (\Throwable $th) {
            \Log::error('Dashboard error: ' . $th->getMessage());
            $user = Auth::user();
            $accountType = (int) $user->account_type;
            $myCompany = null;
            if ($accountType === 2) {
                try {
                    CompanyAccountLink::ensureLinked($user);
                    $myCompany = CompanyAccountLink::primaryCompany($user);
                } catch (\Throwable $e) {}
            }

            return view('dashboard', [
                'user' => $user,
                'accountType' => $accountType,
                'activeEventObj' => null,
                'eventName' => 'Error',
                'error' => $th->getMessage(),
                'myCompany' => $myCompany,
            ]);
        }
    }

    private function staffDashboardData($user, ?string $eventId): array
    {
        $canViewOccupancy = $this->userCanViewDashboardGraph($user, 'view-dashboard-occupancy-graph');
        $canViewCategory = $this->userCanViewDashboardGraph($user, 'view-dashboard-category-occupancy-graph');
        $canViewExhibitors = $this->userCanViewDashboardGraph($user, 'view-dashboard-exhibitors-graph');
        $canViewInvoices = $this->userCanViewDashboardGraph($user, 'view-dashboard-invoice-status-graph');
        $canViewCollectionsTzs = $this->userCanViewDashboardGraph($user, 'view-dashboard-collections-tzs-graph');
        $canViewCollectionsUsd = $this->userCanViewDashboardGraph($user, 'view-dashboard-collections-usd-graph');

        $occupancy = ($canViewOccupancy || $canViewCategory)
            ? $this->occupancyForEvent($eventId)
            : ['booked' => 0, 'available' => 0, 'closed' => 0, 'categories' => ['labels' => [], 'fullLabels' => [], 'booked' => [], 'available' => []]];
        $exhibitorsChart = $canViewExhibitors ? $this->exhibitorsByEventChart() : ['labels' => [], 'fullLabels' => [], 'values' => []];
        $collections = ($canViewCollectionsTzs || $canViewCollectionsUsd)
            ? $this->collectionsByEventChart()
            : ['labels' => [], 'fullLabels' => [], 'paidTzs' => [], 'dueTzs' => [], 'paidUsd' => [], 'dueUsd' => [], 'hasUsd' => false];
        $invoiceStatus = $canViewInvoices ? $this->invoiceStatusChart($eventId) : ['labels' => [], 'values' => []];
        $currentExhibitors = ($canViewExhibitors && $eventId) ? exhibitors::where('exhibitor_event', $eventId)->count() : 0;
        $openInvoices = ($canViewInvoices && $eventId)
            ? advice_notes::where('event', $eventId)->whereNotIn('advice_note_status', ['CANCELED', 'REJECTED'])->count()
            : 0;

        return [
            'chartPermissions' => [
                'occupancy' => $canViewOccupancy,
                'category' => $canViewCategory,
                'exhibitors' => $canViewExhibitors,
                'invoices' => $canViewInvoices,
                'collectionsTzs' => $canViewCollectionsTzs,
                'collectionsUsd' => $canViewCollectionsUsd,
            ],
            'kpis' => [
                'booked' => $occupancy['booked'],
                'available' => $occupancy['available'],
                'exhibitors' => $currentExhibitors,
                'invoices' => $openInvoices,
            ],
            'occupancyChart' => [
                'labels' => ['Booked', 'Available', 'Not open'],
                'values' => [$occupancy['booked'], $occupancy['available'], $occupancy['closed']],
            ],
            'categoryChart' => $occupancy['categories'],
            'exhibitorsChart' => $exhibitorsChart,
            'collectionsChart' => $collections,
            'invoiceStatusChart' => $invoiceStatus,
        ];
    }

    private function exhibitorDashboardData($user, ?string $eventId): array
    {
        $myCompany = null;
        $companyIds = collect();
        try {
            CompanyAccountLink::ensureLinked($user);
            $companyIds = CompanyAccountLink::companyIds($user);
            $myCompany = CompanyAccountLink::primaryCompany($user);
        } catch (\Throwable $e) {
        }

        $canViewPaymentsTzs = $this->userCanViewDashboardGraph($user, 'view-dashboard-exhibitor-payments-tzs-graph');
        $canViewPaymentsUsd = $this->userCanViewDashboardGraph($user, 'view-dashboard-exhibitor-payments-usd-graph');
        $canViewInvoices = $this->userCanViewDashboardGraph($user, 'view-dashboard-exhibitor-invoice-status-graph');

        $bookedSpaces = 0;
        $invoiceCount = 0;
        $outstandingTzs = 0;
        $outstandingUsd = 0;
        $paidTzs = 0;
        $paidUsd = 0;
        $invoiceStatus = ['labels' => [], 'values' => []];

        if ($companyIds->isNotEmpty()) {
            $bookedQuery = booked_pavilions::whereIn('companyID', $companyIds);
            if ($eventId) {
                $bookedQuery->where('exhibition_year', $eventId);
            }
            $bookedSpaces = $bookedQuery->count();

            if ($canViewPaymentsTzs || $canViewPaymentsUsd || $canViewInvoices) {
                $invoices = advice_notes::whereIn('company_id', $companyIds)
                    ->where('advice_note_status', '!=', 'CANCELED');

                $invoiceCount = (clone $invoices)->count();
                $rows = (clone $invoices)->get(['advice_note_status', 'currency', 'total_amount', 'amount_paid']);
                foreach ($rows as $invoice) {
                    $total = (float) $invoice->total_amount;
                    $paid = (float) $invoice->amount_paid;
                    $due = max($total - $paid, 0);
                    if ($invoice->currency === 'USD') {
                        $paidUsd += $paid;
                        $outstandingUsd += $due;
                    } else {
                        $paidTzs += $paid;
                        $outstandingTzs += $due;
                    }
                }

                if ($canViewInvoices) {
                    $statusCounts = (clone $invoices)
                        ->select('advice_note_status', DB::raw('COUNT(*) as total'))
                        ->groupBy('advice_note_status')
                        ->pluck('total', 'advice_note_status');
                    foreach ($statusCounts as $status => $count) {
                        $invoiceStatus['labels'][] = $this->invoiceStatusLabel($status);
                        $invoiceStatus['values'][] = (int) $count;
                    }
                }
            }
        }

        return [
            'chartPermissions' => [
                'paymentsTzs' => $canViewPaymentsTzs,
                'paymentsUsd' => $canViewPaymentsUsd,
                'invoices' => $canViewInvoices,
            ],
            'myCompany' => $myCompany,
            'companyCount' => $companyIds->count(),
            'myBooths' => $bookedSpaces,
            'myInvoices' => $invoiceCount,
            'myOutstandingTzs' => $outstandingTzs,
            'myOutstandingUsd' => $outstandingUsd,
            'paymentChart' => [
                'labels' => ['Paid', 'Outstanding'],
                'tzs' => [$paidTzs, $outstandingTzs],
                'usd' => [$paidUsd, $outstandingUsd],
            ],
            'invoiceStatusChart' => $invoiceStatus,
        ];
    }

    private function occupancyForEvent(?string $eventId): array
    {
        $empty = ['booked' => 0, 'available' => 0, 'closed' => 0, 'categories' => ['labels' => [], 'fullLabels' => [], 'booked' => [], 'available' => []]];
        if (! $eventId) {
            return $empty;
        }

        $bookedLookup = booked_pavilions::where('exhibition_year', $eventId)->pluck('pavilionID')->unique()->flip();
        $pavilions = pavilions::query()
            ->leftJoin('space_categories', 'pavilions.pavilionCategory', '=', 'space_categories.category_id')
            ->where('space_categories.category_event', $eventId)
            ->get([
                'pavilions.pavilionID',
                'pavilions.space_status',
                'space_categories.category_name',
            ]);

        if ($pavilions->isEmpty()) {
            return $empty;
        }

        $booths = booths::whereIn('pavilionID', $pavilions->pluck('pavilionID'))
            ->get(['boothID', 'pavilionID', 'bookingStatus'])
            ->groupBy('pavilionID');

        $totals = ['booked' => 0, 'available' => 0, 'closed' => 0];
        $categories = [];

        foreach ($pavilions as $pavilion) {
            $category = $pavilion->category_name ?: 'Uncategorised';
            if (! isset($categories[$category])) {
                $categories[$category] = ['booked' => 0, 'available' => 0, 'closed' => 0];
            }

            $pavilionBooths = $booths->get($pavilion->pavilionID, collect());
            $states = [];
            if ($pavilionBooths->isNotEmpty()) {
                foreach ($pavilionBooths as $booth) {
                    $isBooked = $bookedLookup->has($booth->boothID);
                    $inLayout = $pavilion->space_status !== 'SUNSPENDED'
                        && ($booth->bookingStatus === null || $booth->bookingStatus !== 'SUNSPENDED');
                    if (! $inLayout && ! $isBooked) {
                        continue;
                    }
                    $bookable = $pavilion->space_status === 'UNRESERVED'
                        && $booth->bookingStatus !== null
                        && $booth->bookingStatus !== 'SUNSPENDED';
                    $states[] = $isBooked ? 'booked' : ($bookable ? 'available' : 'closed');
                }
            } else {
                $isBooked = $bookedLookup->has($pavilion->pavilionID);
                if ($pavilion->space_status === 'SUNSPENDED' && ! $isBooked) {
                    continue;
                }
                $states[] = $isBooked ? 'booked' : ($pavilion->space_status === 'UNRESERVED' ? 'available' : 'closed');
            }

            foreach ($states as $state) {
                $totals[$state]++;
                $categories[$category][$state]++;
            }
        }

        ksort($categories, SORT_NATURAL | SORT_FLAG_CASE);
        $chart = ['labels' => [], 'fullLabels' => [], 'booked' => [], 'available' => []];
        foreach ($categories as $name => $counts) {
            if (($counts['booked'] + $counts['available'] + $counts['closed']) === 0) {
                continue;
            }
            $chart['labels'][] = $this->shortCategoryLabel($name);
            $chart['fullLabels'][] = $name;
            $chart['booked'][] = $counts['booked'];
            $chart['available'][] = $counts['available'];
        }

        return [
            'booked' => $totals['booked'],
            'available' => $totals['available'],
            'closed' => $totals['closed'],
            'categories' => $chart,
        ];
    }

    private function exhibitorsByEventChart(): array
    {
        $chart = ['labels' => [], 'fullLabels' => [], 'values' => []];
        $events = events::orderBy('event_start_date')->get(['event_id', 'event_name', 'event_start_date']);
        $counts = exhibitors::select('exhibitor_event', DB::raw('COUNT(*) as total'))
            ->groupBy('exhibitor_event')
            ->pluck('total', 'exhibitor_event');

        foreach ($events as $event) {
            $chart['labels'][] = $this->shortEventChartLabel($event);
            $chart['fullLabels'][] = $event->event_name;
            $chart['values'][] = (int) ($counts[$event->event_id] ?? 0);
        }

        return $chart;
    }

    private function collectionsByEventChart(): array
    {
        $chart = [
            'labels' => [],
            'fullLabels' => [],
            'paidTzs' => [],
            'dueTzs' => [],
            'paidUsd' => [],
            'dueUsd' => [],
            'hasUsd' => false,
        ];

        $events = events::orderBy('event_start_date')->get(['event_id', 'event_name', 'event_start_date']);
        $rows = advice_notes::where('advice_note_status', 'APPROVED')
            ->whereIn('event', $events->pluck('event_id'))
            ->select(
                'event',
                'currency',
                DB::raw('SUM(total_amount) as expected'),
                DB::raw('SUM(COALESCE(amount_paid, 0)) as paid')
            )
            ->groupBy('event', 'currency')
            ->get()
            ->groupBy('event');

        foreach ($events as $event) {
            $eventRows = $rows->get($event->event_id, collect());
            $tzs = $eventRows->firstWhere('currency', 'TZS');
            $usd = $eventRows->firstWhere('currency', 'USD');
            $paidTzs = (float) ($tzs->paid ?? 0);
            $dueTzs = max((float) ($tzs->expected ?? 0) - $paidTzs, 0);
            $paidUsd = (float) ($usd->paid ?? 0);
            $dueUsd = max((float) ($usd->expected ?? 0) - $paidUsd, 0);

            if ($paidTzs == 0 && $dueTzs == 0 && $paidUsd == 0 && $dueUsd == 0) {
                continue;
            }

            $chart['labels'][] = $this->shortEventChartLabel($event);
            $chart['fullLabels'][] = $event->event_name;
            $chart['paidTzs'][] = round($paidTzs, 2);
            $chart['dueTzs'][] = round($dueTzs, 2);
            $chart['paidUsd'][] = round($paidUsd, 2);
            $chart['dueUsd'][] = round($dueUsd, 2);
            if ($paidUsd > 0 || $dueUsd > 0) {
                $chart['hasUsd'] = true;
            }
        }

        return $chart;
    }

    private function invoiceStatusChart(?string $eventId): array
    {
        $chart = ['labels' => [], 'values' => []];
        if (! $eventId) {
            return $chart;
        }

        $counts = advice_notes::where('event', $eventId)
            ->where('advice_note_status', '!=', 'CANCELED')
            ->select('advice_note_status', DB::raw('COUNT(*) as total'))
            ->groupBy('advice_note_status')
            ->pluck('total', 'advice_note_status');

        foreach ($counts as $status => $count) {
            $chart['labels'][] = $this->invoiceStatusLabel($status);
            $chart['values'][] = (int) $count;
        }

        return $chart;
    }

    private function shortCategoryLabel(string $name): string
    {
        $short = [
            'International Halls' => 'Int. Halls',
            'International Open Space (Plot)' => 'Open Space',
            'Restaurant Spaces' => 'Restaurants',
        ];

        return $short[$name] ?? Str::limit($name, 16, '');
    }

    private function invoiceStatusLabel(?string $status): string
    {
        $labels = [
            'UNDER_REVIEW' => 'Under review',
            'APPROVED' => 'Approved',
            'REJECTED' => 'Rejected',
            'POSTPONED' => 'Postponed',
            'GENERATED' => 'Generated',
            'PENDING' => 'Pending',
        ];

        return $labels[$status] ?? Str::title(str_replace('_', ' ', (string) $status));
    }

    public function ePermitDashboard(Request $request)
    {
        try {
            if ($request->user()->cannot('view-epermitdashboard')) {
                return back()->with('fail', permission_denied_message('view-epermitdashboard'));
            }
            session(['moduleNo' => 2]);
            $promotionEventTypes = PromotionEventType::get();
            $applications = ePermitApplication::get();

            $permits = ApplicationInvoice::leftJoin('e_permit_applications', 'application_invoices.referenceApplication', '=', 'e_permit_applications.applicationId')
                ->leftJoin('trade_promotion_events', 'e_permit_applications.applicationId', '=', 'trade_promotion_events.eventApplicationId')
                ->leftJoin('companies', 'application_invoices.customerId', '=', 'companies.companyID')
                ->leftJoin('promotion_event_types', 'trade_promotion_events.tradeEventType', '=', 'promotion_event_types.eventTypeId')
                ->leftJoin('company_details', 'companies.companyID', '=', 'company_details.companyID')
                ->where('appliedBy', Auth::user()->user_uuid)
                ->where('applicationStatus', 6)->get();
                $companies=companies::leftJoin('company_admins','companies.companyID','=','company_admins.companyId')
                ->where('adminId',Auth::user()->user_uuid)->get();
            return view('ePermit.ePermitDashboard', compact('permits', 'promotionEventTypes', 'applications','companies'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500'));
        }
    }

    private function externalCompanyStats($user): ?array
    {
        if ((int) $user->account_type !== 2) {
            return null;
        }

        $companyIds = CompanyAccountLink::companyIds($user);
        $stats = [
            'companies' => $companyIds->count(),
            'participations' => 0,
            'companiesAsExhibitor' => 0,
            'events' => 0,
        ];

        if ($companyIds->isEmpty()) {
            return $stats;
        }

        $visibleEventIds = events::pluck('event_id');
        if ($visibleEventIds->isEmpty()) {
            return $stats;
        }

        $participations = exhibitors::whereIn('exhibitor_id', $companyIds)
            ->whereIn('exhibitor_event', $visibleEventIds);

        $stats['participations'] = (clone $participations)->count();
        $stats['companiesAsExhibitor'] = (clone $participations)->distinct()->count('exhibitor_id');
        $stats['events'] = (clone $participations)->distinct()->count('exhibitor_event');

        return $stats;
    }

    private function userCanViewStartAppChart($user): bool
    {
        return $this->userCanViewDashboardGraph($user, 'view-startapp-exhibitors-chart');
    }

    private function userCanViewDashboardGraph($user, string $permission): bool
    {
        if (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) {
            return true;
        }

        try {
            return $user->hasPermissionTo($permission);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function shortEventChartLabel($event): array
    {
        $name = (string) $event->event_name;
        $year = $event->event_start_date ? substr((string) $event->event_start_date, 0, 4) : '';

        if (preg_match('/^(\d+)/', $name, $matches)) {
            $edition = $matches[1];
            if (stripos($name, 'Industrial') !== false) {
                return [$edition.'th TIE', $year];
            }

            return [$edition.'th DITF', $year];
        }

        if (stripos($name, 'NANENANE') !== false) {
            return ['Nanenane', $year];
        }

        if (stripos($name, 'TIMEXPO') !== false) {
            return ['TIMEXPO', $year];
        }

        return [\Illuminate\Support\Str::limit($name, 12, ''), $year];
    }
}