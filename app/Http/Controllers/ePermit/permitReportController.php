<?php

namespace App\Http\Controllers\ePermit;

use App\Models\ePermit\ApplicationInvoice;
use App\Models\Companies\CompanyAdmin;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\ePermit\ePermitApplication;
use App\Models\setting\ExchangeRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Symfony\Component\HttpFoundation\StreamedResponse;

class permitReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Existing Permit Reports
    |--------------------------------------------------------------------------
    | Keep this method for your existing report page.
    */

    public function getPermitReports(Request $request)
    {
        try {
            if (!$request->user() ||
                $request->user()->cannot('Manage PermitReports', Role::class)) {
                return back()->with('fail', config('Messages.401'));
            }

            $data = ePermitApplication::leftJoin(
                'companies',
                'e_permit_applications.companyId',
                '=',
                'companies.companyID'
            )
            ->leftJoin(
                'application_invoices',
                'e_permit_applications.applicationId',
                '=',
                'application_invoices.referenceApplication'
            )
            ->leftJoin(
                'trade_promotion_events',
                'e_permit_applications.applicationId',
                '=',
                'trade_promotion_events.eventApplicationId'
            )
            ->leftJoin(
                'promotion_event_types',
                'trade_promotion_events.tradeEventType',
                '=',
                'promotion_event_types.eventTypeId'
            )
            ->where(
                'e_permit_applications.applicationStatus',
                $request->applicationStatus
            )
            ->get();

            $title = 'PERMIT APPLICATIONS REPORT';

            session([
                'permitData' => $data,
                'permitReportTitle' => $title
            ]);

            return view(
                'ePermit.Reports.PermitIssued',
                compact('data', 'title')
            );

        } catch (\Throwable $th) {
            Log::error('Existing permit report error: ' . $th->getMessage());

            return back()->with('fail', config('Messages.500'));
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Shared Method for Independent Reports
    |--------------------------------------------------------------------------
    */

    private function loadPermitReport(Request $request, $reportType)
    {
        try {
            if (!$request->user() ||
                $request->user()->cannot('Manage PermitReports', Role::class)) {
                return back()->with('fail', config('Messages.401'));
            }

            $query = ePermitApplication::leftJoin(
                'companies',
                'e_permit_applications.companyId',
                '=',
                'companies.companyID'
            )
            ->leftJoin(
                'application_invoices',
                'e_permit_applications.applicationId',
                '=',
                'application_invoices.referenceApplication'
            )
            ->leftJoin(
                'trade_promotion_events',
                'e_permit_applications.applicationId',
                '=',
                'trade_promotion_events.eventApplicationId'
            )
            ->leftJoin(
                'promotion_event_types',
                'trade_promotion_events.tradeEventType',
                '=',
                'promotion_event_types.eventTypeId'
            );

            /*
            |--------------------------------------------------------------------------
            | Report Filters
            |--------------------------------------------------------------------------
            */

            switch ($reportType) {

                case 'submitted':

                    // Submitted applications include returned applications.
                    $query->where(function ($q) {
                        $q->whereIn(
                            'e_permit_applications.applicationStatus',
                            [2, 3, 4, 5, 6]
                        )
                        ->orWhere(function ($subQuery) {
                            $subQuery->where(
                                'e_permit_applications.applicationStatus',
                                1
                            )
                            ->whereNotNull(
                                'e_permit_applications.reviewComment'
                            );
                        });
                    });

                    $title = 'SUBMITTED APPLICATIONS REPORT';
                    break;


                case 'not_submitted':

                    // Status 1 without a review comment.
                    $query->where(
                        'e_permit_applications.applicationStatus',
                        1
                    )
                    ->whereNull(
                        'e_permit_applications.reviewComment'
                    );

                    $title = 'NOT SUBMITTED APPLICATIONS REPORT';
                    break;


                case 'reviewed':

                    // Status 3 = REVIEWED.
                    $query->where(
                        'e_permit_applications.applicationStatus',
                        3
                    );

                    $title = 'REVIEWED APPLICATIONS REPORT';
                    break;


                case 'issued':

                    // Status 6 = CERTIFICATE ISSUED.
                    $query->where(
                        'e_permit_applications.applicationStatus',
                        6
                    );

                    $title = 'ISSUED CERTIFICATES REPORT';
                    break;


                case 'all':

                    // No status filter: display all applications.
                    $title = 'ALL PERMIT APPLICATIONS REPORT';
                    break;


                default:

                    return back()->with(
                        'fail',
                        'Invalid report selected.'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | Get Report Data
            |--------------------------------------------------------------------------
            */

            $data = $query->get();


            /*
            |--------------------------------------------------------------------------
            | Save Data for Excel Export
            |--------------------------------------------------------------------------
            */

            session([
                'permitData' => $data,
                'permitReportTitle' => $title
            ]);


            /*
            |--------------------------------------------------------------------------
            | Open the Correct Independent Blade Page
            |--------------------------------------------------------------------------
            */

            $views = [
                'submitted' => 'ePermit.Reports.Submitted',
                'not_submitted' => 'ePermit.Reports.NotSubmitted',
                'reviewed' => 'ePermit.Reports.Reviewed',
                'issued' => 'ePermit.Reports.IssuedCertificates',
                'all' => 'ePermit.Reports.AllApplications',
            ];

            return view(
                $views[$reportType],
                compact('data', 'title')
            );

        } catch (\Throwable $th) {

            Log::error(
                'Permit report error: ' . $th->getMessage()
            );

            return back()->with('fail', config('Messages.500'));
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Individual Report Methods
    |--------------------------------------------------------------------------
    */

    public function getSubmittedReports(Request $request)
    {
        return $this->loadPermitReport($request, 'submitted');
    }


    public function getNotSubmittedReports(Request $request)
    {
        return $this->loadPermitReport($request, 'not_submitted');
    }


    public function getReviewedReports(Request $request)
    {
        return $this->loadPermitReport($request, 'reviewed');
    }


    public function getIssuedCertificateReports(Request $request)
    {
        return $this->loadPermitReport($request, 'issued');
    }


    public function getAllReports(Request $request)
    {
        return $this->loadPermitReport($request, 'all');
    }


    /*
    |--------------------------------------------------------------------------
    | Export Permit Report to Excel
    |--------------------------------------------------------------------------
    */

    public function ExportPermitReport(Request $request)
    {
        try {

            if (!$request->user() ||
                $request->user()->cannot('Manage PermitReports', Role::class)) {
                return back()->with('fail', config('Messages.401'));
            }

            /*
            | Get selected report data from session.
            */

            $data = session('permitData');

            if ($data === null) {
                return back()->with(
                    'fail',
                    'Please open a permit report before exporting.'
                );
            }


            /*
            | Get USD exchange rate.
            */

            $rateRecord = ExchangeRate::where(
                'currencyCode',
                'USD'
            )->first();

            if (!$rateRecord) {
                return back()->with(
                    'fail',
                    'USD exchange rate was not found.'
                );
            }

            $rate = $rateRecord->SELLING;


            /*
            | Create Excel spreadsheet.
            */

            $spreadsheet = new Spreadsheet();

            $sheet = $spreadsheet->getActiveSheet();

            $title = session(
                'permitReportTitle',
                'PERMIT APPLICATIONS REPORT'
            );


            /*
            | Report heading.
            */

            $sheet->setCellValue(
                'A1',
                'TANZANIA TRADE DEVELOPMENT AUTHORITY - ' .
                $title . ' - ' .
                date('M d, Y') .
                '. 1 USD = ' . $rate . ' TZS'
            );


            /*
            | Excel table headings.
            */

            $headers = [
                'A2' => 'COMPANY NAME',
                'B2' => 'EVENT TITLE',
                'C2' => 'EVENT VENUE',
                'D2' => 'EVENT DATE',
                'E2' => 'CONTROL NUMBER',
                'F2' => 'INVOICE AMOUNT (TZS)',
                'G2' => 'AMOUNT PAID (TZS)',
            ];

            foreach ($headers as $cell => $heading) {
                $sheet->setCellValue($cell, $heading);
            }


            /*
            | Insert report records.
            */

            $i = 3;

            foreach ($data as $value) {

                $invoiceAmount = (float) ($value->invoiceAmount ?? 0);

                $amountPaid = (float) ($value->amountPaid ?? 0);


                /*
                | Convert USD to TZS.
                */

                if (($value->currency ?? '') == 'USD') {

                    $invoiceAmount = $invoiceAmount * $rate;

                    $amountPaid = $amountPaid * $rate;
                }


                $sheet->setCellValue(
                    'A' . $i,
                    $value->companyName ?? ''
                );

                $sheet->setCellValue(
                    'B' . $i,
                    ($value->eventTitle ?? '') .
                    ' (' . ($value->promotionEventTypeName ?? '') . ')'
                );

                $sheet->setCellValue(
                    'C' . $i,
                    $value->venueAddress ?? ''
                );

                $sheet->setCellValue(
                    'D' . $i,
                    ($value->startFrom ?? '') .
                    ' - ' .
                    ($value->endDate ?? '')
                );

                $sheet->setCellValue(
                    'E' . $i,
                    $value->controlNumber ?? ''
                );

                $sheet->setCellValue(
                    'F' . $i,
                    $invoiceAmount
                );

                $sheet->setCellValue(
                    'G' . $i,
                    $amountPaid
                );


                /*
                | Highlight fully paid applications.
                */

                if (
                    $invoiceAmount > 0 &&
                    $invoiceAmount <= $amountPaid
                ) {
                    $sheet->getStyle('A' . $i . ':G' . $i)
                        ->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setARGB('75e897');
                }

                $i++;
            }


            /*
            | Calculate totals.
            */

            $totalRow = $i;

            $lastDataRow = $i - 1;

            if ($lastDataRow >= 3) {

                $sheet->setCellValue(
                    'F' . $totalRow,
                    '=SUM(F3:F' . $lastDataRow . ')'
                );

                $sheet->setCellValue(
                    'G' . $totalRow,
                    '=SUM(G3:G' . $lastDataRow . ')'
                );

            } else {

                $sheet->setCellValue('F' . $totalRow, 0);

                $sheet->setCellValue('G' . $totalRow, 0);
            }


            /*
            | Style total row.
            */

            $sheet->getStyle('A' . $totalRow . ':G' . $totalRow)
                ->getFont()
                ->setBold(true);

            $sheet->getStyle('A' . $totalRow . ':G' . $totalRow)
                ->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()
                ->setARGB('c2c0ef');


            /*
            | Format amounts.
            */

            $sheet->getStyle('F3:G' . $totalRow)
                ->getNumberFormat()
                ->setFormatCode('#,##0.00');


            /*
            | Style report heading.
            */

            $sheet->mergeCells('A1:G1');

            $sheet->getStyle('A1:G1')
                ->getFont()
                ->setBold(true);

            $sheet->getStyle('A1:G1')
                ->getFont()
                ->setSize(15);

            $sheet->getStyle('A1:G1')
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);


            /*
            | Style table headings.
            */

            $sheet->getStyle('A2:G2')
                ->getFont()
                ->setBold(true);

            $sheet->getStyle('A2:G2')
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);


            /*
            | Add table borders.
            */

            $sheet->getStyle('A1:G' . $totalRow)
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);


            /*
            | Set automatic column widths.
            */

            foreach (range('A', 'G') as $column) {

                $sheet->getColumnDimension($column)
                    ->setAutoSize(true);
            }

            $sheet->getRowDimension(1)->setRowHeight(50);


            /*
            | Add logos if the image files exist.
            */

            $logoPaths = [
                'A1' => public_path('images/nembo.png'),
                'G1' => public_path('images/Logo.png'),
            ];

            foreach ($logoPaths as $cell => $path) {

                if (file_exists($path)) {

                    $drawing = new Drawing();

                    $drawing->setName('Logo');

                    $drawing->setDescription('Company Logo');

                    $drawing->setPath($path);

                    $drawing->setHeight(50);

                    $drawing->setCoordinates($cell);

                    $drawing->setWorksheet($sheet);
                }
            }


            /*
            | Download Excel file.
            */

            $writer = new Xlsx($spreadsheet);

            $fileName = 'permitsReport_' . date('d_m_Y') . '.xlsx';

            return new StreamedResponse(
                function () use ($writer) {
                    $writer->save('php://output');
                },
                200,
                [
                    'Content-Type' =>
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

                    'Content-Disposition' =>
                        'attachment; filename="' . $fileName . '"',

                    'Cache-Control' => 'max-age=0',
                ]
            );

        } catch (\Throwable $th) {

            Log::error(
                'Permit Excel export error: ' . $th->getMessage()
            );

            return back()->with(
                'fail',
                'Unable to export permit report. Please check the Laravel log.'
            );
        }
    }

    //===============INVOICE PAID AND NOT PAID EPERMIT REPORT=============
    /**
 * Get paid or not-paid invoice records.
 */
private function getInvoiceReportData(Request $request, $type)
{
    $query = ApplicationInvoice::query()
        ->leftJoin(
            'companies',
            'application_invoices.customerId',
            '=',
            'companies.companyID'
        )
        ->leftJoin(
            'trade_promotion_events',
            'application_invoices.referenceApplication',
            '=',
            'trade_promotion_events.eventApplicationId'
        )
        ->leftJoin(
            'e_permit_applications',
            'application_invoices.referenceApplication',
            '=',
            'e_permit_applications.applicationId'
        )
        ->leftJoin(
            'application_reviewers',
            'e_permit_applications.applicationId',
            '=',
            'application_reviewers.applicationReference'
        )
        ->leftJoin(
            'users',
            'application_reviewers.asignedUser',
            '=',
            'users.user_uuid'
        )
        ->select(
            'application_invoices.*',
            'companies.companyName',
            'trade_promotion_events.eventTitle'
        )
        ->selectRaw(
         "CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name) AS reviewedBy"
       );

    // Account type 2: show only invoices for companies managed by this user.
    if (Auth::user()->account_type == 2) {
        $companyIds = CompanyAdmin::where(
            'adminId',
            Auth::user()->user_uuid
        )->pluck('companyId');

        $query->whereIn(
            'e_permit_applications.companyId',
            $companyIds
        );
    }

    // Paid means the full invoice amount has been paid.
    if ($type == 'paid') {
        $query->whereRaw(
            'COALESCE(application_invoices.amountPaid, 0) >= application_invoices.invoiceAmount'
        );
    }

    // Not paid includes unpaid and partially paid invoices.
    elseif ($type == 'not-paid') {
        $query->whereRaw(
            'COALESCE(application_invoices.amountPaid, 0) < application_invoices.invoiceAmount'
        );
    }

    return $query
        ->orderBy('application_invoices.invoiceDate', 'DESC')
        ->get();
}


/**
 * Display paid invoices.
 */
public function getPaidInvoiceReports(Request $request)
{
    try {
        if ($request->user()->cannot('Manage Invoices', Role::class)) {
            return back()->with('fail', config('Messages.401'));
        }

        $data = $this->getInvoiceReportData($request, 'paid');

        return view('ePermit.Reports.PaidInvoices', compact('data'));

    } catch (\Throwable $th) {
        \Log::error('PAID INVOICE REPORT ERROR', [
        'message' => $th->getMessage(),
        'file' => $th->getFile(),
        'line' => $th->getLine(),
        'trace' => $th->getTraceAsString()
    ]);

    return back()->with('fail', config('Messages.500'));
    }
}


/**
 * Display not-paid invoices.
 */
public function getNotPaidInvoiceReports(Request $request)
{
    try {
        if ($request->user()->cannot('Manage Invoices', Role::class)) {
            return back()->with('fail', config('Messages.401'));
        }

        $data = $this->getInvoiceReportData($request, 'not-paid');

        return view('ePermit.Reports.NotPaidInvoices', compact('data'));

    } catch (\Throwable $th) {
        \Log::error('NOT PAID INVOICE REPORT ERROR', [
        'message' => $th->getMessage(),
        'file' => $th->getFile(),
        'line' => $th->getLine(),
        'trace' => $th->getTraceAsString()
    ]);

    return back()->with('fail', config('Messages.500'));
    }
}


/**
 * Export paid or not-paid invoices to Excel.
 */
public function exportInvoiceReport(Request $request, $type)
{
    try {
        if ($request->user()->cannot('Manage Invoices', Role::class)) {
            return back()->with('fail', config('Messages.401'));
        }

        if (!in_array($type, ['paid', 'not-paid'])) {
            abort(404);
        }

        // Use exactly the same query as the displayed report.
        $invoices = $this->getInvoiceReportData($request, $type);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle($type == 'paid' ? 'Paid Invoices' : 'Not Paid Invoices');

        // Report heading.
        $sheet->setCellValue('A1', strtoupper($type) . ' PERMIT INVOICES REPORT');
        $sheet->mergeCells('A1:I1');

        // Column headings.
        $headings = [
            'Invoice No',
            'Company Name',
            'Event Title',
            'Control Number',
            'Invoice Amount',
            'Currency',
            'Amount Paid',
            'Reviewed By',
            'Invoice Date'
        ];

        $sheet->fromArray($headings, null, 'A3');

        // Add invoice records.
        $row = 4;

        foreach ($invoices as $invoice) {
            $sheet->fromArray([
                $invoice->invoiceNo ?? '',
                $invoice->companyName ?? '',
                $invoice->eventTitle ?? '',
                $invoice->controlNumber ?? '',
                $invoice->invoiceAmount ?? 0,
                $invoice->currency ?? '',
                $invoice->amountPaid ?? 0,
                $invoice->reviewedBy ?? '',
                $invoice->invoiceDate ?? ''
            ], null, 'A' . $row);

            $row++;
        }

        // Format report heading.
        $sheet->getStyle('A1:I1')->getFont()
            ->setBold(true)
            ->setSize(14);

        // Format column headings.
        $sheet->getStyle('A3:I3')->getFont()->setBold(true);

        // Automatically adjust column widths.
        foreach (range('A', 'I') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Add filters to the column headings.
        $lastRow = max(3, $row - 1);
        $sheet->setAutoFilter("A3:I{$lastRow}");

        // Generate Excel filename.
        $filename = $type == 'paid'
            ? 'Paid_Permit_Invoices_Report.xlsx'
            : 'Not_Paid_Permit_Invoices_Report.xlsx';

        // Download Excel file.
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);

    } catch (\Throwable $th) {
        \Log::error('Invoice Excel export error: ' . $th->getMessage());

        return back()->with('fail', config('Messages.500'));
    }
}
//======Expired permit and REvenue report=========================
/*
|--------------------------------------------------------------------------
|  Expired Permits
|--------------------------------------------------------------------------
*/
public function getExpiredPermitReports(Request $request)
{
    try {
        if (!$request->user() ||
            $request->user()->cannot('Manage PermitReports', Role::class)) {
            return back()->with('fail', config('Messages.401'));
        }

        // Use newExpireDate when it exists; otherwise use expireDate.
        // Your stored dates use both YYYY-MM-DD and DD-MM-YYYY.
        $expiryDate = "COALESCE(NULLIF(application_invoices.newExpireDate, ''), application_invoices.expireDate)";
        $parsedExpiryDate = "
            STR_TO_DATE(
                {$expiryDate},
                CASE
                    WHEN {$expiryDate} REGEXP '^[0-9]{4}-'
                        THEN '%Y-%m-%d'
                    ELSE '%d-%m-%Y'
                END
            )
        ";

        $query = ApplicationInvoice::query()
            ->leftJoin(
                'e_permit_applications',
                'application_invoices.referenceApplication',
                '=',
                'e_permit_applications.applicationId'
            )
            ->leftJoin(
                'companies',
                'e_permit_applications.companyId',
                '=',
                'companies.companyID'
            )
            ->leftJoin(
                'trade_promotion_events',
                'application_invoices.referenceApplication',
                '=',
                'trade_promotion_events.eventApplicationId'
            )
            ->select(
                'application_invoices.invoiceNo',
                'application_invoices.referenceApplication',
                'application_invoices.expireDate',
                'application_invoices.newExpireDate',
                'application_invoices.invoiceAmount',
                'application_invoices.amountPaid',
                'application_invoices.currency',
                'application_invoices.invoiceStatus',
                'companies.companyName',
                'trade_promotion_events.eventTitle'
            )
            ->selectRaw("{$parsedExpiryDate} AS parsedExpiryDate")
            ->where(function ($q) {
              $q->whereNotNull('application_invoices.expireDate')
                ->orWhereNotNull('application_invoices.newExpireDate');
       })
            ->whereRaw("{$parsedExpiryDate} < CURDATE()")
            ->orderByRaw("{$parsedExpiryDate} DESC");

        // Account type 2 sees only their managed companies.
        if (Auth::user()->account_type == 2) {
            $companyIds = CompanyAdmin::where(
                'adminId',
                Auth::user()->user_uuid
            )->pluck('companyId');

            $query->whereIn(
                'e_permit_applications.companyId',
                $companyIds
            );
        }

        $data = $query->get();
        $title = 'EXPIRED PERMITS REPORT';

        return view('ePermit.Reports.ExpiredPermits', compact('data', 'title'));

    } catch (\Throwable $th) {
        Log::error('Expired permits report error: ' . $th->getMessage());

        return back()->with('fail', config('Messages.500'));
    }
}


/*
|--------------------------------------------------------------------------
|  Permit Revenue Report
|--------------------------------------------------------------------------
*/
public function getPermitRevenueReport(Request $request)
{
    try {
        if (!$request->user() ||
            $request->user()->cannot('Manage PermitReports', Role::class)) {
            return back()->with('fail', config('Messages.401'));
        }

        $query = ApplicationInvoice::query()
            ->select('application_invoices.currency')
            ->selectRaw('COUNT(*) AS invoiceCount')
            ->selectRaw('SUM(application_invoices.invoiceAmount) AS totalInvoiced')
            ->selectRaw('SUM(COALESCE(application_invoices.amountPaid, 0)) AS totalCollected')
            ->selectRaw('SUM(GREATEST(application_invoices.invoiceAmount - COALESCE(application_invoices.amountPaid, 0), 0)) AS outstanding')
            ->groupBy('application_invoices.currency')
            ->orderBy('application_invoices.currency');

        if (Auth::user()->account_type == 2) {
            $companyIds = CompanyAdmin::where(
                'adminId',
                Auth::user()->user_uuid
            )->pluck('companyId');

            $query->whereIn(
                'application_invoices.customerId',
                $companyIds
            );
        }

        $data = ApplicationInvoice::query()
        ->selectRaw('
        currency,
        COUNT(*) AS invoiceCount,
        SUM(COALESCE(invoiceAmount, 0)) AS totalInvoiceAmount,
        SUM(COALESCE(amountPaid, 0)) AS totalAmountPaid,
        SUM(COALESCE(invoiceAmount, 0) - COALESCE(amountPaid, 0)) AS outstanding
        ')
        ->groupBy('currency')
        ->orderBy('currency')
        ->get();
        $title = 'PERMIT REVENUE REPORT';

        return view('ePermit.Reports.PermitRevenue', compact('data', 'title'));

    } catch (\Throwable $th) {
        Log::error('Permit revenue report error: ' . $th->getMessage());

        return back()->with('fail', config('Messages.500'));
    }
}
//=================export to excel for expired permit and revenue report=========================
public function exportExpiredPermitReports()
{
    $data = ApplicationInvoice::query()
        ->select([
            'invoiceNo',
            'referenceApplication',
            'invoiceAmount',
            'amountPaid',
            'currency',
            'expireDate',
            'newExpireDate',
            'invoiceStatus',
        ])
        ->whereRaw("
            STR_TO_DATE(
                COALESCE(NULLIF(newExpireDate, ''), expireDate),
                CASE
                    WHEN COALESCE(NULLIF(newExpireDate, ''), expireDate) LIKE '%-%-%'
                         AND SUBSTRING_INDEX(COALESCE(NULLIF(newExpireDate, ''), expireDate), '-', 1) > 31
                    THEN '%Y-%m-%d'
                    ELSE '%d-%m-%Y'
                END
            ) < CURDATE()
        ")
        ->get();

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Expired Permits');

    $sheet->fromArray([
        [
            'Invoice No',
            'Application Reference',
            'Invoice Amount',
            'Amount Paid',
            'Currency',
            'Expiry Date',
            'New Expiry Date',
            'Invoice Status',
        ],
    ], null, 'A1');

    $row = 2;

    foreach ($data as $invoice) {
        $sheet->fromArray([
            [
                $invoice->invoiceNo,
                $invoice->referenceApplication,
                $invoice->invoiceAmount,
                $invoice->amountPaid,
                $invoice->currency,
                $invoice->expireDate,
                $invoice->newExpireDate,
                $invoice->invoiceStatus,
            ],
        ], null, 'A' . $row);

        $row++;
    }

    foreach (range('A', 'H') as $column) {
        $sheet->getColumnDimension($column)->setAutoSize(true);
    }

    $fileName = 'expired_permit_reports_' . date('Y-m-d') . '.xlsx';

    return response()->streamDownload(function () use ($spreadsheet) {
        (new Xlsx($spreadsheet))->save('php://output');
    }, $fileName);
}


public function exportPermitRevenueReport()
{
    $data = ApplicationInvoice::query()
        ->selectRaw('
            currency,
            COUNT(*) as invoiceCount,
            SUM(COALESCE(invoiceAmount, 0)) as totalInvoiceAmount,
            SUM(COALESCE(amountPaid, 0)) as totalAmountPaid,
            SUM(COALESCE(invoiceAmount, 0) - COALESCE(amountPaid, 0)) as outstanding
        ')
        ->groupBy('currency')
        ->orderBy('currency')
        ->get();

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Permit Revenue');

    $sheet->fromArray([
        [
            'Currency',
            'Number of Invoices',
            'Total Invoice Amount',
            'Total Amount Paid',
            'Outstanding Amount',
        ],
    ], null, 'A1');

    $row = 2;

    foreach ($data as $item) {
        $sheet->fromArray([
            [
                $item->currency,
                $item->invoiceCount,
                $item->totalInvoiceAmount,
                $item->totalAmountPaid,
                $item->outstanding,
            ],
        ], null, 'A' . $row);

        $row++;
    }

    foreach (range('A', 'E') as $column) {
        $sheet->getColumnDimension($column)->setAutoSize(true);
    }

    $fileName = 'permit_revenue_report_' . date('Y-m-d') . '.xlsx';

    return response()->streamDownload(function () use ($spreadsheet) {
        (new Xlsx($spreadsheet))->save('php://output');
    }, $fileName);
}
}