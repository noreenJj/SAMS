<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use App\Models\SAC\Penalty;
use App\Models\companies;
use App\Models\settings\events;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PenaltyController extends Controller
{
    /**
     * Orodha ya penalties zote
     */
    public function index(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $query = Penalty::with(['company', 'event']);

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('penalty_type')) {
            $query->where('penalty_type', $request->penalty_type);
        }
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }
        if ($request->filled('from_date')) {
            $query->whereDate('issued_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('issued_at', '<=', $request->to_date);
        }

        $penalties = $query->orderByDesc('issued_at')->paginate(20);

        // Statistics
        $totalPenalties = Penalty::count();
        $pendingPenalties = Penalty::where('status', 'PENDING')->count();
        $paidPenalties = Penalty::where('status', 'PAID')->count();
        $totalAmount = Penalty::where('status', 'PENDING')->sum('amount');

        // Events
        $events = events::orderBy('event_start_date', 'DESC')->get(['event_id', 'event_name']);

        return view('SAC.penalties.index', compact(
            'penalties', 'totalPenalties', 'pendingPenalties',
            'paidPenalties', 'totalAmount', 'events'
        ));
    }

    /**
     * Fomu ya kuunda penalty mpya
     */
    public function create(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $companies = companies::where('status', 1)->orderBy('companyName')->get(['companyID', 'companyName']);
        $events = events::orderBy('event_start_date', 'DESC')->get(['event_id', 'event_name']);

        // Booked booths — kwa dropdown ya Booking
        $bookedBooths = DB::table('booked_booths')
            ->leftJoin('booths', 'booked_booths.boothID', '=', 'booths.boothID')
            ->leftJoin('companies', 'booked_booths.companyID', '=', 'companies.companyID')
            ->select(
                'booked_booths.bookingID',
                'booked_booths.companyID',
                'booths.boothNo as space_name',
                'companies.companyName'
            )
            ->orderBy('companies.companyName')
            ->get();

        // Booked pavilions — kwa dropdown ya Booking
        $bookedPavilions = DB::table('booked_pavilions')
            ->leftJoin('pavilions', 'booked_pavilions.pavilionID', '=', 'pavilions.pavilionID')
            ->leftJoin('companies', 'booked_pavilions.companyID', '=', 'companies.companyID')
            ->select(
                'booked_pavilions.bookingID',
                'booked_pavilions.companyID',
                'pavilions.pavilionName as space_name',
                'companies.companyName'
            )
            ->orderBy('companies.companyName')
            ->get();

        return view('SAC.penalties.create', compact(
            'companies', 'events', 'bookedBooths', 'bookedPavilions'
        ));
    }

    /**
     * Hifadhi penalty mpya
     */
    public function store(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'companyID' => 'required|string|exists:companies,companyID',
            'bookingID' => 'nullable|string',
            'event_id' => 'nullable|string|exists:events,event_id',
            'penalty_type' => 'required|string|in:LATE_PAYMENT,NO_SHOW,DAMAGE,RULE_VIOLATION,OTHER',
            'custom_type' => 'nullable|string|max:255',
            'other_penalty_type' => 'required_if:penalty_type,OTHER|nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'amount' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:10',
        ]);

        // Generate GePG-style control number (realistic format)
        // Format: XX-YYYYMMDD-XXXXX (xx=type, yyyymmdd=date, xxxxx=sequence)
        $date = now()->format('Ymd');
        $sequence = str_pad(Penalty::whereDate('created_at', now()->toDateString())->count() + 1, 5, '0', STR_PAD_LEFT);
        $paymentReference = 'PEN-' . $date . '-' . $sequence;

        $penalty = Penalty::create([
            'companyID' => $request->companyID,
            'bookingID' => $request->bookingID,
            'event_id' => $request->event_id,
            'penalty_type' => $request->penalty_type,
            'custom_type' => $request->penalty_type === 'OTHER' ? $request->other_penalty_type : null,
            'description' => $request->description,
            'amount' => $request->amount,
            'currency' => $request->currency ?? 'TZS',
            'payment_reference' => $paymentReference,
            'status' => 'PENDING',
            'issued_by' => Auth::id(),
            'issued_at' => now(),
        ]);

        return redirect()->route('penalties.show', $penalty->penalty_id)
            ->with('success', 'Penalty created successfully. Payment reference: ' . $paymentReference);
    }

    /**
     * Onyesha penalty moja
     */
    public function show($id)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $penalty = Penalty::with(['company', 'event'])->findOrFail($id);

        return view('SAC.penalties.show', compact('penalty'));
    }

    /**
     * Weka penalty kama PAID
     */
    public function markPaid($id)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $penalty = Penalty::findOrFail($id);
        $penalty->update([
            'status' => 'PAID',
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Penalty marked as PAID.');
    }

    /**
     * Waive penalty (kwa idhini ya admin)
     */
    public function waive(Request $request, $id)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'waiver_reason' => 'required|string|max:2000',
        ]);

        $penalty = Penalty::findOrFail($id);
        $penalty->update([
            'status' => 'WAIVED',
            'waived_at' => now(),
            'waiver_reason' => $request->waiver_reason,
        ]);

        return back()->with('success', 'Penalty waived successfully.');
    }

    /**
     * Report: penalties kwa kipindi
     */
    public function report(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $query = Penalty::with(['company', 'event']);

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }
        if ($request->filled('from_date')) {
            $query->whereDate('issued_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('issued_at', '<=', $request->to_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $penalties = $query->orderByDesc('issued_at')->get();

        // Statistics
        $totalAmount = $penalties->sum('amount');
        $paidAmount = $penalties->where('status', 'PAID')->sum('amount');
        $pendingAmount = $penalties->where('status', 'PENDING')->sum('amount');

        $events = events::orderBy('event_start_date', 'DESC')->get(['event_id', 'event_name']);

        return view('SAC.penalties.report', compact(
            'penalties', 'totalAmount', 'paidAmount',
            'pendingAmount', 'events'
        ));
    }
}