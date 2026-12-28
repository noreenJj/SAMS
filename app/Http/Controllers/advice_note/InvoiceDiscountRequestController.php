<?php

namespace App\Http\Controllers\advice_note;

use App\Http\Controllers\Controller;
use App\Models\advice_note\advice_notes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceDiscountRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        if ($request->user()->cannot('apply-discount')) {
            return back()->with('fail', permission_denied_message('apply-discount'));
        }

        $requestDates = DB::table('comments')
            ->join('advice_notes', 'advice_notes.advice_note_id', '=', 'comments.referenceId')
            ->where('advice_notes.discount', '>', 0)
            ->whereColumn('comments.commentedBy', 'advice_notes.initially_assessed_by')
            ->where(function ($query) {
                $query->whereColumn('comments.comment', 'advice_notes.discount_reasons')
                    ->orWhereNull('advice_notes.discount_reasons');
            })
            ->groupBy('comments.referenceId')
            ->select('comments.referenceId', DB::raw('MIN(comments.commentDate) as request_date'));

        $events = DB::table('events')->where('visibility', 1)->orderByDesc('event_start_date')->get(['event_id', 'event_name']);
        $event = (string) $request->query('event', '');
        $search = trim((string) $request->query('q', ''));
        $status = $request->exists('status') ? (string) $request->query('status') : 'UNDER_REVIEW';
        if (!in_array($status, ['', 'UNDER_REVIEW', 'APPROVED'], true)) {
            $status = 'UNDER_REVIEW';
        }

        $baseQuery = advice_notes::leftJoin('companies', 'advice_notes.company_id', '=', 'companies.companyID')
            ->leftJoin('users', 'advice_notes.initially_assessed_by', '=', 'users.user_uuid')
            ->leftJoinSub($requestDates, 'discount_request_dates', function ($join) {
                $join->on('discount_request_dates.referenceId', '=', 'advice_notes.advice_note_id');
            })
            ->where('advice_notes.discount', '>', 0)
            ->when($event !== '', function ($query) use ($event) {
                $query->where('advice_notes.event', $event);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('advice_notes.advice_note_id', 'like', '%' . $search . '%')
                        ->orWhere('advice_notes.sp_invoice_no', 'like', '%' . $search . '%')
                        ->orWhere('companies.companyName', 'like', '%' . $search . '%')
                        ->orWhere('users.first_name', 'like', '%' . $search . '%')
                        ->orWhere('users.last_name', 'like', '%' . $search . '%');
                });
            });

        $counts = [
            'all' => (clone $baseQuery)->count(),
            'UNDER_REVIEW' => (clone $baseQuery)->where(function ($query) {
                $query->whereNull('advice_notes.finally_assessed_by')
                    ->orWhere('advice_notes.finally_assessed_by', '');
            })->count(),
            'APPROVED' => (clone $baseQuery)->whereNotNull('advice_notes.finally_assessed_by')
                ->where('advice_notes.finally_assessed_by', '!=', '')
                ->count(),
        ];

        $filtered = $baseQuery
            ->when($status === 'APPROVED', function ($query) {
                $query->whereNotNull('advice_notes.finally_assessed_by')
                    ->where('advice_notes.finally_assessed_by', '!=', '');
            })
            ->when($status === 'UNDER_REVIEW', function ($query) {
                $query->where(function ($query) {
                    $query->whereNull('advice_notes.finally_assessed_by')
                        ->orWhere('advice_notes.finally_assessed_by', '');
                });
            });

        // Use the same fallback for older invoices in both the summary and the list.
        $requested = 'CASE WHEN advice_notes.discountAmount > 0 THEN advice_notes.discountAmount
            ELSE CEIL(advice_notes.total_amount * advice_notes.discount) / 100 END';
        $totals = (clone $filtered)->toBase()
            ->groupBy('advice_notes.currency')
            ->orderBy('advice_notes.currency')
            ->selectRaw("advice_notes.currency, SUM(advice_notes.total_amount) AS invoice_total,
                SUM($requested) AS requested_total")
            ->get();

        $discountRequests = $filtered
            ->orderByDesc('discount_request_dates.request_date')
            ->orderByDesc('advice_notes.advice_note_created_at')
            ->paginate(config('global.DATA_LIMIT'), [
                'advice_notes.advice_note_id',
                'advice_notes.sp_invoice_no',
                'companies.companyName',
                'advice_notes.discount',
                DB::raw("$requested AS requested_amount"),
                'advice_notes.total_amount',
                'advice_notes.currency',
                'advice_notes.finally_assessed_by',
                'users.first_name',
                'users.last_name',
                'discount_request_dates.request_date',
            ])
            ->appends([
                'event' => $event,
                'q' => $search,
                'status' => $status,
            ]);

        return view('advice_note.DiscountRequests', compact('discountRequests', 'search', 'status', 'counts', 'events', 'event', 'totals'));
    }
}
