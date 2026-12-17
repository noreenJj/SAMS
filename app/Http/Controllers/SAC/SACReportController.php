<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SACReportController extends Controller
{
    /**
     * 1.1.2.7 — Participating countries
     */
    public function participatingCountries(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $year = $request->input('year', date('Y'));

        $data = DB::table('companies')
            ->select('originality', DB::raw('COUNT(*) as count'))
            ->whereNotNull('originality')
            ->where('status', 1)
            ->groupBy('originality')
            ->orderByDesc('count')
            ->get();

        $total = $data->sum('count');

        return view('SAC.reports.participating-countries', compact('data', 'total', 'year'));
    }

    /**
     * 1.1.2.8 — Regions, councils, institutions
     */
    public function regionsCouncils(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $year = $request->input('year', date('Y'));

        $data = DB::table('companies')
            ->select('region', DB::raw('COUNT(*) as count'))
            ->whereNotNull('region')
            ->where('region', '!=', '')
            ->where('status', 1)
            ->groupBy('region')
            ->orderByDesc('count')
            ->get();

        $total = $data->sum('count');

        return view('SAC.reports.regions-councils', compact('data', 'total', 'year'));
    }

    /**
     * 1.1.2.4 — Year-on-year comparison
     * Njia rahisi: chukua data kwanza, process kwenye PHP
     */
    public function yearOnYear(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        // Booths by year — chukua data kwanza
        $boothsRaw = DB::table('booked_booths')
            ->select('exhibition_year', DB::raw('COUNT(*) as count'))
            ->whereNotNull('exhibition_year')
            ->groupBy('exhibition_year')
            ->get();

        // Process kwenye PHP — badilisha UUID kuwa event_name
        $boothsByYear = $boothsRaw->map(function ($item) {
            $event = DB::table('events')->where('event_id', $item->exhibition_year)->first();
            return (object) [
                'year_label' => $event ? $event->event_name : $item->exhibition_year,
                'count' => $item->count,
            ];
        })->sortBy('year_label')->values();

        // Pavilions by year
        $pavilionsRaw = DB::table('booked_pavilions')
            ->select('exhibition_year', DB::raw('COUNT(*) as count'))
            ->whereNotNull('exhibition_year')
            ->groupBy('exhibition_year')
            ->get();

        $pavilionsByYear = $pavilionsRaw->map(function ($item) {
            $event = DB::table('events')->where('event_id', $item->exhibition_year)->first();
            return (object) [
                'year_label' => $event ? $event->event_name : $item->exhibition_year,
                'count' => $item->count,
            ];
        })->sortBy('year_label')->values();

        // Companies by year
        $companiesByYear = DB::table('companies')
            ->select(DB::raw('YEAR(registrationDate) as year'), DB::raw('COUNT(*) as count'))
            ->whereNotNull('registrationDate')
            ->groupBy('year')
            ->orderBy('year')
            ->get();

        return view('SAC.reports.year-on-year', compact('boothsByYear', 'pavilionsByYear', 'companiesByYear'));
    }

    /**
     * 1.1.2.3 — Main and sub-exhibitors
     */
    


/**
 * Get main company IDs with successful (fully paid) bookings
 * for the selected event.
 */
private function bookedMainCompanyIds($eventId)
{
    return DB::table('companies as c')
        ->select('c.companyID')
        ->where(function ($query) use ($eventId) {

            // Successful booth booking
            $query->whereExists(function ($subQuery) use ($eventId) {
                $subQuery->select(DB::raw(1))
                    ->from('booked_booths as bb')
                    ->join('advice_notes as an', 'bb.advice_note_id', '=', 'an.advice_note_id')
                    ->whereColumn('bb.companyID', 'c.companyID')
                    ->where('bb.exhibition_year', $eventId)
                    ->where('an.event', $eventId)
                    ->where('an.advice_note_status', 'APPROVED')
                    ->whereNotNull('an.balance')
                    ->whereRaw('CAST(an.balance AS DECIMAL(15,2)) = 0')
                    ->whereNotExists(function ($cancelQuery) {
                        $cancelQuery->select(DB::raw(1))
                            ->from('canceled_advice_notes as can')
                            ->whereColumn('can.advice_note_id', 'an.advice_note_id');
                    });
            })

            // OR successful pavilion booking
            ->orWhereExists(function ($subQuery) use ($eventId) {
                $subQuery->select(DB::raw(1))
                    ->from('booked_pavilions as bp')
                    ->join('advice_notes as an', 'bp.advice_note_id', '=', 'an.advice_note_id')
                    ->whereColumn('bp.companyID', 'c.companyID')
                    ->where('bp.exhibition_year', $eventId)
                    ->where('an.event', $eventId)
                    ->where('an.advice_note_status', 'APPROVED')
                    ->whereNotNull('an.balance')
                    ->whereRaw('CAST(an.balance AS DECIMAL(15,2)) = 0')
                    ->whereNotExists(function ($cancelQuery) {
                        $cancelQuery->select(DB::raw(1))
                            ->from('canceled_advice_notes as can')
                            ->whereColumn('can.advice_note_id', 'an.advice_note_id');
                    });
            });
        });
}


private function mainExhibitorsQuery($eventId)
{
    return DB::table('companies')
        ->whereIn('companyID', $this->bookedMainCompanyIds($eventId))
        ->where(function ($query) {
            $query->whereNull('associate_company')
                  ->orWhere('associate_company', '');
        })
        ->where('status', 1)
        ->select(
            'companyID',
            'companyName',
            'companyPhone',
            'companyEmail',
            'companyLocation',
            'region',
            'country',
            'originality'
        );
}

private function subExhibitorsQuery($eventId)
{
    return DB::table('associate_companies as ac')
        ->join('companies as c', 'ac.company_id', '=', 'c.companyID')
        ->whereIn('c.companyID', $this->bookedMainCompanyIds($eventId))
        ->where('c.status', 1)
        ->select(
            'ac.ass_company_id',
            'ac.company_name',
            'ac.company_phone',
            'ac.company_email',
            'ac.asscompany_location',
            'c.companyID as main_company_id',
            'c.companyName as main_company_name'
        );
}


/**
 * Display Main and Sub-Exhibitors report.
 */
public function mainSubExhibitors(Request $request)
{
    if (Auth::user()->account_type != 1) {
        abort(403, 'Unauthorized');
    }

    // Load events for dropdown.
    $events = DB::table('events')
        ->orderBy('event_start_date', 'desc')
        ->get();

    $eventId = $request->input('event_id');

    $mainExhibitors = 0;
    $subExhibitors = 0;

    $mainList = collect();
    $subList = collect();

    // Only load report after an event is selected.
    if ($request->filled('event_id')) {

        $request->validate([
            'event_id' => 'required|exists:events,event_id',
        ]);

        $mainQuery = $this->mainExhibitorsQuery($eventId);
        $subQuery = $this->subExhibitorsQuery($eventId);

        $mainExhibitors = (clone $mainQuery)->count();
        $subExhibitors = (clone $subQuery)->count();

        $mainList = $mainQuery
            ->orderBy('companyName')
            ->get();

        $subList = $subQuery
            ->orderBy('c.companyName')
            ->orderBy('ac.company_name')
            ->get();
    }

    $selectedEvent = $events->firstWhere('event_id', $eventId);

    return view('SAC.reports.main-sub-exhibitors', compact(
        'events',
        'eventId',
        'selectedEvent',
        'mainExhibitors',
        'subExhibitors',
        'mainList',
        'subList'
    ));
}

/**
 * Export Main Exhibitors to Excel.
 */
public function exportMainExhibitors(Request $request)
{
    if (Auth::user()->account_type != 1) {
        abort(403, 'Unauthorized');
    }

    $request->validate([
        'event_id' => 'required|exists:events,event_id',
    ]);

    $eventId = $request->event_id;

    $mainList = $this->mainExhibitorsQuery($eventId)
        ->orderBy('companyName')
        ->get();

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setTitle('Main Exhibitors');

    $sheet->fromArray([
        [
            '#',
            'Company Name',
            'Phone',
            'Email',
            'Location',
            'Region',
            'Country',
            'Originality'
        ]
    ], null, 'A1');

    $row = 2;

    foreach ($mainList as $index => $item) {
        $sheet->fromArray([
            $index + 1,
            $item->companyName,
            $item->companyPhone,
            $item->companyEmail,
            $item->companyLocation,
            $item->region,
            $item->country,
            $item->originality
        ], null, 'A' . $row);

        $row++;
    }

    foreach (range('A', 'H') as $column) {
        $sheet->getColumnDimension($column)->setAutoSize(true);
    }

    $sheet->getStyle('A1:H1')->getFont()->setBold(true);

    return response()->streamDownload(function () use ($spreadsheet) {
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        $spreadsheet->disconnectWorksheets();
    }, 'main-exhibitors-' . date('Y-m-d') . '.xlsx');
}

/**
 * Export Sub-Exhibitors to Excel.
 */
public function exportSubExhibitors(Request $request)
{
    if (Auth::user()->account_type != 1) {
        abort(403, 'Unauthorized');
    }

    $request->validate([
        'event_id' => 'required|exists:events,event_id',
    ]);

    $eventId = $request->event_id;

    $subList = $this->subExhibitorsQuery($eventId)
        ->orderBy('c.companyName')
        ->orderBy('ac.company_name')
        ->get();

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setTitle('Sub-Exhibitors');

    $sheet->fromArray([
        [
            '#',
            'Sub-Exhibitor Name',
            'Phone',
            'Email',
            'Location',
            'Main Company'
        ]
    ], null, 'A1');

    $row = 2;

    foreach ($subList as $index => $item) {
        $sheet->fromArray([
            $index + 1,
            $item->company_name,
            $item->company_phone,
            $item->company_email,
            $item->asscompany_location,
            $item->main_company_name
        ], null, 'A' . $row);

        $row++;
    }

    foreach (range('A', 'F') as $column) {
        $sheet->getColumnDimension($column)->setAutoSize(true);
    }

    $sheet->getStyle('A1:F1')->getFont()->setBold(true);

    return response()->streamDownload(function () use ($spreadsheet) {
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        $spreadsheet->disconnectWorksheets();
    }, 'sub-exhibitors-' . date('Y-m-d') . '.xlsx');
}

 //=====================end of main and sub-exhibitors report functions=====================

    /**
     * 1.1.2.1 — Registered spaces (indoor/outdoor)
     */
    public function registeredSpaces(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $year = $request->input('year', date('Y'));

        $boothsByStatus = DB::table('booths')
            ->select('bookingStatus', DB::raw('COUNT(*) as count'))
            ->groupBy('bookingStatus')
            ->orderByDesc('count')
            ->get();

        $boothsByCategory = DB::table('booths')
            ->leftJoin('booth_categories', 'booths.booth_category', '=', 'booth_categories.booth_category_id')
            ->select(
                'booth_categories.category_name',
                DB::raw('COUNT(booths.boothID) as count')
            )
            ->groupBy('booth_categories.category_name')
            ->orderByDesc('count')
            ->get();

        $boothsByLocation = DB::table('booths')
            ->select('location', DB::raw('COUNT(*) as count'))
            ->whereNotNull('location')
            ->groupBy('location')
            ->get();

        $totalBooths = DB::table('booths')->count();
        $bookedBooths = DB::table('booths')->where('bookingStatus', 'BOOKED')->count();
        $availableBooths = DB::table('booths')->where('bookingStatus', 'AVAILABLE')->count();

        return view('SAC.reports.registered-spaces', compact(
            'boothsByStatus', 'boothsByCategory', 'boothsByLocation',
            'totalBooths', 'bookedBooths', 'availableBooths', 'year'
        ));
    }

    /**
     * 1.1.2.2 — Applicants by group (sector)
     */
    public function applicantsByGroup(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $year = $request->input('year', date('Y'));

        $data = DB::table('companies')
            ->leftJoin('sectors', 'companies.companySector', '=', 'sectors.sectorID')
            ->select(
                'sectors.sectorName as group_name',
                DB::raw('COUNT(companies.companyID) as count')
            )
            ->where('companies.status', 1)
            ->groupBy('sectors.sectorName')
            ->orderByDesc('count')
            ->get();

        $total = $data->sum('count');

        return view('SAC.reports.applicants-by-group', compact('data', 'total', 'year'));
    }

    /**
     * 1.1.2.5 — Report: Relocated Exhibitors
     */
    public function relocatedExhibitors(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $query = DB::table('booking_movements as bm')
            ->leftJoin('companies as c', 'bm.companyID', '=', 'c.companyID')
            ->leftJoin('events as e', 'bm.bookingID', '=', 'e.event_id')
            ->where('bm.movement_type', 'RELOCATED')
            ->select(
                'bm.*',
                'c.companyName',
                'c.companyEmail',
                'e.event_name'
            );

        if ($request->filled('from_date')) {
            $query->whereDate('bm.created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('bm.created_at', '<=', $request->to_date);
        }
        if ($request->filled('search')) {
            $query->where('c.companyName', 'LIKE', '%' . $request->search . '%');
        }

        $relocations = $query->orderByDesc('bm.created_at')->paginate(30);

        $totalRelocations = DB::table('booking_movements')->where('movement_type', 'RELOCATED')->count();
        $monthlyRelocations = DB::table('booking_movements')
            ->where('movement_type', 'RELOCATED')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('SAC.reports.relocated-exhibitors', compact('relocations', 'totalRelocations', 'monthlyRelocations'));
    }

    /**
     * 1.1.2.10 — Report: Unrented Spaces
     */
    public function unrentedSpaces(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $query = DB::table('booths')
            ->leftJoin('booth_categories', 'booths.booth_category', '=', 'booth_categories.booth_category_id')
            ->leftJoin('pavilions', 'booths.pavilionID', '=', 'pavilions.pavilionID')
            ->where(function ($q) {
                $q->whereNull('booths.bookingStatus')
                  ->orWhere('booths.bookingStatus', 'AVAILABLE')
                  ->orWhere('booths.bookingStatus', 'UNRESERVED');
            })
            ->select(
                'booths.boothID',
                'booths.boothNo',
                'booths.boothSize',
                'booths.bookingStatus',
                'booths.boothCost',
                'booths.location',
                'booth_categories.category_name',
                'pavilions.pavilionName'
            );

        if ($request->filled('size_range')) {
            $query->where('booths.boothSize', $request->size_range);
        }
        if ($request->filled('category')) {
            $query->where('booths.booth_category', $request->category);
        }
        if ($request->filled('search')) {
            $query->where('booths.boothNo', 'LIKE', '%' . $request->search . '%');
        }

        $spaces = $query->orderBy('booths.boothNo')->paginate(30);

        // Statistics
        $totalUnrented = DB::table('booths')
            ->where(function ($q) {
                $q->whereNull('bookingStatus')
                  ->orWhere('bookingStatus', 'AVAILABLE')
                  ->orWhere('bookingStatus', 'UNRESERVED');
            })
            ->count();

        $bySize = DB::table('booths')
            ->where(function ($q) {
                $q->whereNull('bookingStatus')
                  ->orWhere('bookingStatus', 'AVAILABLE')
                  ->orWhere('bookingStatus', 'UNRESERVED');
            })
            ->select('boothSize', DB::raw('COUNT(*) as count'))
            ->groupBy('boothSize')
            ->orderByDesc('count')
            ->get();

        $byCategory = DB::table('booths')
            ->leftJoin('booth_categories', 'booths.booth_category', '=', 'booth_categories.booth_category_id')
            ->where(function ($q) {
                $q->whereNull('booths.bookingStatus')
                  ->orWhere('booths.bookingStatus', 'AVAILABLE')
                  ->orWhere('booths.bookingStatus', 'UNRESERVED');
            })
            ->select('booth_categories.category_name', DB::raw('COUNT(*) as count'))
            ->groupBy('booth_categories.category_name')
            ->orderByDesc('count')
            ->get();

        $categories = DB::table('booth_categories')->orderBy('category_name')->get(['booth_category_id', 'category_name']);

        return view('SAC.reports.unrented-spaces', compact(
            'spaces', 'totalUnrented', 'bySize', 'byCategory', 'categories'
        ));
    }
}