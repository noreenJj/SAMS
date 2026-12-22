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
use App\Models\Companies\CompanyAdmin;
use App\Models\ePermit\ApplicationInvoice;
use App\Models\ePermit\ePermitApplication;
use App\Models\ePermit\PromotionEventType;
use App\Models\exhibition\exhibition_products;
use App\Models\Inquiry\BookingInquiry;
use App\Models\setting\ExchangeRate;
use Spatie\Permission\Models\Role;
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
                // FIX: Use company_admins mapping instead of companies::find()
                $companyAdmin = CompanyAdmin::where('adminId', $user->user_uuid)->first();
                $myCompany = $companyAdmin ? companies::find($companyAdmin->companyId) : null;
                if ($myCompany) {
                    // Mapping already exists, no need to create
                    \Log::info("Exhibitor {$user->user_uuid} linked to company: {$myCompany->companyName}");
                }
                $myCompanyCount = CompanyAdmin::where('adminId', $user->user_uuid)->count();
                session(['myCompany' => $myCompanyCount]);
            } catch (\Throwable $e) {
                \Log::warning('StartApplication company link error: ' . $e->getMessage());
            }
        }

        return view('FrontEnd.Dashboard.StartDashboard');
    }

    public function selectModule(string $module)
    {
        $modules = [
            'tradefair' => ['moduleNo' => 1, 'url' => url('/dashboard')],
            'etac' => ['moduleNo' => 3, 'url' => url('/eTAC/gate_Collections')],
            'epermit' => ['moduleNo' => 2, 'url' => url('/ePermit/apply_permit/create')],
            '1' => ['moduleNo' => 1, 'url' => url('/dashboard')],
            '3' => ['moduleNo' => 3, 'url' => url('/eTAC/gate_Collections')],
            '2' => ['moduleNo' => 2, 'url' => url('/ePermit/apply_permit/create')],
        ];

        if (!isset($modules[$module])) {
            return redirect()->route('startApp');
        }

        session(['moduleNo' => $modules[$module]['moduleNo']]);

        return redirect($modules[$module]['url']);
    }

    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            $accountType = (int) $user->account_type;

            // ============================================================
            // FIX: Only set moduleNo=1 for staff (account_type=1)
            // Exhibitors/customers MUST NOT get admin sidebar menus
            // ============================================================
            if ($accountType === 1) {
                session(['moduleNo' => 1]);
            } else {
                session()->forget('moduleNo');
            }

            // SHARED DATA
            $activeEventObj = \DB::table('events')->where('event_status', 1)->first();
            $eventName = $activeEventObj ? $activeEventObj->event_name : 'No Active Event';
            $event_id = $activeEventObj ? $activeEventObj->event_id : null;

            // ADMIN DATA (account_type = 1)
            $adminData = [];
            if ($accountType === 1) {
                $adminData['companies'] = \DB::table('companies')->where('status', 1)->count();
                $adminData['total_events'] = \DB::table('events')->count();
                $adminData['sectorCount'] = \DB::table('sectors')->count();
                $adminData['allExhibitors'] = \DB::table('exhibitors')->count();
                $adminData['currentExhibitors'] = $event_id ? \DB::table('exhibitors')->where('exhibitor_event', $event_id)->count() : 0;
                $adminData['exhibited_products'] = $event_id ? \DB::table('exhibition_products')->where('event', $event_id)->count() : 0;
                $adminData['total_invoices'] = \DB::table('advice_notes')->where('advice_note_status', '!=', 'CANCELED')->count();
                $adminData['expected_tzs'] = \DB::table('advice_notes')->where('advice_note_status', '!=', 'CANCELED')->where('currency', 'TZS')->sum('total_amount') ?? 0;
                $adminData['expected_usd'] = \DB::table('advice_notes')->where('advice_note_status', '!=', 'CANCELED')->where('currency', 'USD')->sum('total_amount') ?? 0;
                $adminData['amount_paid_tzs'] = \DB::table('advice_notes')->where('advice_note_status', '!=', 'CANCELED')->where('currency', 'TZS')->sum('amount_paid') ?? 0;
                $adminData['amount_paid_usd'] = \DB::table('advice_notes')->where('advice_note_status', '!=', 'CANCELED')->where('currency', 'USD')->sum('amount_paid') ?? 0;
                $adminData['newRequest'] = $event_id ? \DB::table('booking_inquiries')->where('eventId', $event_id)->where('inquiryStatus', 0)->count() : 0;
                $adminData['attendedRequest'] = $event_id ? \DB::table('booking_inquiries')->where('eventId', $event_id)->where('inquiryStatus', '!=', 'CANCELED')->count() : 0;

                $adminData['liveStats'] = [
                    'waypoints_active' => \Schema::hasTable('map_waypoints') ? \DB::table('map_waypoints')->where('is_active', 1)->count() : 0,
                    'waypoints_total' => \Schema::hasTable('map_waypoints') ? \DB::table('map_waypoints')->count() : 0,
                    'routes_total' => \Schema::hasTable('map_routes') ? \DB::table('map_routes')->count() : 0,
                    'booths_total' => \Schema::hasTable('booths') ? \DB::table('booths')->count() : 0,
                    'booths_assigned' => \Schema::hasTable('booths') ? \DB::table('booths')->whereNotNull('nearest_waypoint_id')->count() : 0,
                    'certificates_issued' => \Schema::hasTable('issued_certificates') ? \DB::table('issued_certificates')->count() : 0,
                    'awards_total' => \Schema::hasTable('participant_awards') ? \DB::table('participant_awards')->count() : 0,
                    'penalties_total' => \Schema::hasTable('penalties') ? \DB::table('penalties')->count() : 0,
                    'suspensions_active' => \Schema::hasTable('participant_suspensions') ? \DB::table('participant_suspensions')->whereIn('status', ['suspended', 'pending_review'])->count() : 0,
                ];

                $adminData['eventsChart'] = ['labels' => [], 'values' => []];
                try {
                    $events = \DB::table('events')->select('event_id', 'event_name')->orderByDesc('event_start_date')->limit(8)->get();
                    foreach ($events as $ev) {
                        $adminData['eventsChart']['labels'][] = substr($ev->event_name, 0, 20);
                        $adminData['eventsChart']['values'][] = \DB::table('exhibitors')->where('exhibitor_event', $ev->event_id)->count();
                    }
                } catch (\Throwable $e) {}

                $adminData['sectorsChart'] = ['labels' => [], 'values' => []];
                try {
                    $sectors = \DB::table('companies')->select('companySector', \DB::raw('COUNT(*) as total'))
                        ->whereNotNull('companySector')->where('companySector', '!=', '')
                        ->groupBy('companySector')->orderByDesc('total')->limit(8)->get();
                    foreach ($sectors as $s) {
                        $adminData['sectorsChart']['labels'][] = substr($s->companySector, 0, 25);
                        $adminData['sectorsChart']['values'][] = $s->total;
                    }
                } catch (\Throwable $e) {}

                $adminData['notifications'] = ['certificates' => [], 'penalties' => [], 'suspensions' => []];
                try {
                    $adminData['notifications']['certificates'] = \DB::table('issued_certificates')
                        ->leftJoin('companies', 'companies.companyID', '=', 'issued_certificates.companyID')
                        ->select('issued_certificates.certificate_number', 'issued_certificates.issued_at', 'companies.companyName')
                        ->orderByDesc('issued_certificates.created_at')->limit(5)->get();
                } catch (\Throwable $e) {}
                try {
                    $adminData['notifications']['penalties'] = \DB::table('penalties')->orderByDesc('created_at')->limit(5)->get();
                } catch (\Throwable $e) {}
                try {
                    $adminData['notifications']['suspensions'] = \DB::table('participant_suspensions')
                        ->leftJoin('companies', 'companies.companyID', '=', 'participant_suspensions.company_id')
                        ->select('participant_suspensions.*', 'companies.companyName')
                        ->orderByDesc('participant_suspensions.created_at')->limit(5)->get();
                } catch (\Throwable $e) {}

                $adminData['recentActivity'] = [];
                try {
                    $moves = \DB::table('booking_movements')->orderByDesc('created_at')->limit(5)->get();
                    foreach ($moves as $m) {
                        $adminData['recentActivity'][] = [
                            'type' => 'movement', 'title' => ucfirst($m->action ?? 'relocation'),
                            'description' => 'Company ' . substr($m->company_id ?? 'N/A', 0, 8) . '...',
                            'time' => $m->created_at, 'icon' => 'ÃƒÂ°Ã…Â¸Ã¢â‚¬ÂÃ¢â‚¬Å¾', 'color' => '#7c3aed',
                        ];
                    }
                    $certs = \DB::table('issued_certificates')->orderByDesc('created_at')->limit(5)->get();
                    foreach ($certs as $c) {
                        $adminData['recentActivity'][] = [
                            'type' => 'certificate', 'title' => 'Certificate Issued',
                            'description' => $c->certificate_number,
                            'time' => $c->created_at, 'icon' => 'ÃƒÂ°Ã…Â¸Ã…Â½Ã¢â‚¬Å“', 'color' => '#059669',
                        ];
                    }
                } catch (\Throwable $e) {}
                usort($adminData['recentActivity'], fn($a, $b) => strtotime($b['time']) - strtotime($a['time']));
                $adminData['recentActivity'] = array_slice($adminData['recentActivity'], 0, 10);
            }

            // EXHIBITOR DATA (account_type = 2)
            $exhibitorData = [];
            if ($accountType === 2) {
                $myCompany = null;
                try {
                    $myCompany = \DB::table('company_admins')
                        ->join('companies', 'companies.companyID', '=', 'company_admins.companyId')
                        ->where('company_admins.adminId', $user->user_uuid)
                        ->select('companies.*')
                        ->first();
                } catch (\Throwable $e) {}

                $exhibitorData['myCompany'] = $myCompany;
                $companyId = $myCompany->companyID ?? null;

                $exhibitorData['myBooths'] = $companyId ? \DB::table('booked_booths')
                    ->leftJoin('booths', 'booked_booths.boothID', '=', 'booths.boothID')
                    ->where('booked_booths.companyID', $companyId)->count() : 0;

                $exhibitorData['myCertificates'] = $companyId ? \DB::table('issued_certificates')
                    ->where('companyID', $companyId)->count() : 0;

                $exhibitorData['myAwards'] = $companyId ? \DB::table('participant_awards')
                    ->where('companyID', $companyId)->count() : 0;

                $exhibitorData['myInvoices'] = $companyId ? \DB::table('advice_notes')
                    ->where('companyID', $companyId)->where('advice_note_status', '!=', 'CANCELED')->count() : 0;

                $exhibitorData['myOutstandingTzs'] = $companyId ? \DB::table('advice_notes')
                    ->where('companyID', $companyId)->where('advice_note_status', '!=', 'CANCELED')
                    ->where('currency', 'TZS')->where('advice_note_status', '!=', 'PAID')
                    ->sum(\DB::raw('total_amount - amount_paid')) ?? 0 : 0;

                $exhibitorData['myOutstandingUsd'] = $companyId ? \DB::table('advice_notes')
                    ->where('companyID', $companyId)->where('advice_note_status', '!=', 'CANCELED')
                    ->where('currency', 'USD')->where('advice_note_status', '!=', 'PAID')
                    ->sum(\DB::raw('total_amount - amount_paid')) ?? 0 : 0;

                $exhibitorData['boothsList'] = $companyId ? \DB::table('booked_booths')
                    ->leftJoin('booths', 'booked_booths.boothID', '=', 'booths.boothID')
                    ->leftJoin('pavilions', 'booths.pavilionID', '=', 'pavilions.pavilionID')
                    ->where('booked_booths.companyID', $companyId)
                    ->select('booths.boothNo', 'booths.location', 'booths.boothSize', 'pavilions.pavilionName')
                    ->limit(10)->get() : collect();

                $exhibitorData['invoicesList'] = $companyId ? \DB::table('advice_notes')
                    ->where('companyID', $companyId)->where('advice_note_status', '!=', 'CANCELED')
                    ->orderByDesc('created_at')->limit(5)->get() : collect();

                $exhibitorData['certificatesList'] = $companyId ? \DB::table('issued_certificates')
                    ->where('companyID', $companyId)->orderByDesc('created_at')->limit(5)->get() : collect();

                $exhibitorData['awardsList'] = $companyId ? \DB::table('participant_awards')
                    ->where('companyID', $companyId)->orderByDesc('created_at')->limit(5)->get() : collect();

                $exhibitorData['notifications'] = ['certificates' => [], 'invoices' => [], 'b2b' => []];
                if ($companyId) {
                    try {
                        $exhibitorData['notifications']['certificates'] = \DB::table('issued_certificates')
                            ->where('companyID', $companyId)->orderByDesc('created_at')->limit(5)->get();
                    } catch (\Throwable $e) {}
                    try {
                        $exhibitorData['notifications']['invoices'] = \DB::table('advice_notes')
                            ->where('companyID', $companyId)->where('advice_note_status', '!=', 'CANCELED')
                            ->orderByDesc('created_at')->limit(5)->get();
                    } catch (\Throwable $e) {}
                }

                $exhibitorData['recentActivity'] = [];
                if ($companyId) {
                    try {
                        $certs = \DB::table('issued_certificates')->where('companyID', $companyId)
                            ->orderByDesc('created_at')->limit(5)->get();
                        foreach ($certs as $c) {
                            $exhibitorData['recentActivity'][] = [
                                'type' => 'certificate', 'title' => 'Certificate Received',
                                'description' => $c->certificate_number,
                                'time' => $c->created_at, 'icon' => 'ÃƒÂ°Ã…Â¸Ã…Â½Ã¢â‚¬Å“', 'color' => '#059669',
                            ];
                        }
                        $invs = \DB::table('advice_notes')->where('companyID', $companyId)
                            ->where('advice_note_status', '!=', 'CANCELED')
                            ->orderByDesc('created_at')->limit(5)->get();
                        foreach ($invs as $i) {
                            $exhibitorData['recentActivity'][] = [
                                'type' => 'invoice', 'title' => 'Invoice ' . ($i->advice_note_status ?? 'N/A'),
                                'description' => $i->invoice_number ?? 'N/A',
                                'time' => $i->created_at, 'icon' => 'ÃƒÂ°Ã…Â¸Ã‚Â§Ã‚Â¾', 'color' => '#c9a227',
                            ];
                        }
                    } catch (\Throwable $e) {}
                }
                usort($exhibitorData['recentActivity'], fn($a, $b) => strtotime($b['time']) - strtotime($a['time']));
                $exhibitorData['recentActivity'] = array_slice($exhibitorData['recentActivity'], 0, 10);
            }

            // RETURN Ã¢â‚¬â€ pass everything
            return view('dashboard', array_merge(
                ['user' => $user, 'accountType' => $accountType, 'activeEventObj' => $activeEventObj, 'eventName' => $eventName, 'event_id' => $event_id],
                $adminData,
                $exhibitorData
            ));

        } catch (\Throwable $th) {
            \Log::error('Dashboard error: ' . $th->getMessage());
            return view('dashboard', [
                'user' => Auth::user(),
                'accountType' => (int) Auth::user()->account_type,
                'activeEventObj' => null,
                'eventName' => 'Error',
                'error' => $th->getMessage(),
            ]);
        }
    }

    public function ePermitDashboard(Request $request)
    {
        try {
            if ($request->user()->cannot('View ePermitDashboard')) {
                return back()->with('fail', config('Messages.401'));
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
}