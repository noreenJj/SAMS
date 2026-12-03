<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use App\Models\advice_note\advice_notes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ExpiredInvoiceReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of expired invoices.
     */
    public function index(Request $request)
    {
        // Only internal users can view reports
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $query = advice_notes::query()
            ->with('company')  // EAGER LOAD - muhimu!
            ->whereIn('advice_note_status', ['APPROVED', 'UNDER_REVIEW'])
            ->whereNotNull('advice_note_created_at');

        // Filter by date range
        if ($request->has('from_date') && $request->from_date != '') {
            $query->where('advice_note_created_at', '>=', $request->from_date . ' 00:00:00');
        }

        if ($request->has('to_date') && $request->to_date != '') {
            $query->where('advice_note_created_at', '<=', $request->to_date . ' 23:59:59');
        }

        // Filter by company
        if ($request->has('company') && $request->company != '') {
            $query->where('company_id', $request->company);
        }

        // Get expired invoices (older than X days)
        $expiryDays = $request->has('expiry_days') ? (int) $request->expiry_days : 30;
        $expiryDate = Carbon::now()->subDays($expiryDays);

        $invoices = $query->where('advice_note_created_at', '<', $expiryDate)
            ->orderBy('advice_note_created_at', 'ASC')
            ->paginate(50);

        // Calculate statistics
        $totalExpired = $invoices->total();
        $totalAmount = $invoices->sum(function ($invoice) {
            return (float) $invoice->total_amount;
        });
        $totalPaid = $invoices->sum(function ($invoice) {
            return (float) $invoice->amount_paid;
        });
        $totalBalance = $invoices->sum(function ($invoice) {
            return (float) $invoice->balance;
        });

        // Get companies for filter
        $companies = DB::table('companies')
            ->orderBy('companyName', 'ASC')
            ->where('status', 1)
            ->get();

        return view('SAC.reports.expired-invoices', compact(
            'invoices',
            'companies',
            'expiryDays',
            'totalExpired',
            'totalAmount',
            'totalPaid',
            'totalBalance'
        ));
    }

    /**
     * Export expired invoices to CSV.
     */
    public function export(Request $request)
    {
        // Only internal users can export
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $expiryDays = $request->has('expiry_days') ? (int) $request->expiry_days : 30;
        $expiryDate = Carbon::now()->subDays($expiryDays);

        $invoices = advice_notes::with('company')  // EAGER LOAD
            ->whereIn('advice_note_status', ['APPROVED', 'UNDER_REVIEW'])
            ->where('advice_note_created_at', '<', $expiryDate)
            ->orderBy('advice_note_created_at', 'ASC')
            ->get();

        $filename = 'expired-invoices-' . date('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($invoices) {
            $file = fopen('php://output', 'w');

            // Headers
            fputcsv($file, [
                'Invoice ID',
                'Company ID',
                'Company Name',
                'Total Amount',
                'Amount Paid',
                'Balance',
                'Currency',
                'Status',
                'Created Date',
                'Days Overdue',
            ]);

            // Data
            foreach ($invoices as $invoice) {
                $daysOverdue = Carbon::now()->diffInDays($invoice->advice_note_created_at);

                fputcsv($file, [
                    $invoice->advice_note_id,
                    $invoice->company_id,
                    $invoice->company->companyName ?? 'N/A',
                    $invoice->total_amount,
                    $invoice->amount_paid,
                    $invoice->balance,
                    $invoice->currency,
                    $invoice->advice_note_status,
                    $invoice->advice_note_created_at ? $invoice->advice_note_created_at->format('Y-m-d') : 'N/A',
                    $daysOverdue,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}