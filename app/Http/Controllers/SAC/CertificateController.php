<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use App\Models\SAC\CertificateTemplate;
use App\Models\SAC\IssuedCertificate;
use App\Models\SAC\Award;
use App\Services\CertificateGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    protected $certificateService;

    public function __construct(CertificateGeneratorService $certificateService)
    {
        $this->middleware('auth')->except(['verify']);
        $this->certificateService = $certificateService;
    }

    /**
     * List certificate templates (admin only).
     */
    public function templates(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $templates = CertificateTemplate::orderByDesc('created_at')->paginate(20);

        return view('SAC.certificate.templates', compact('templates'));
    }

    /**
     * Upload certificate template (admin only).
     */
    public function uploadTemplate(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'template_name' => 'required|string|max:255',
            'certificate_type' => 'required|string',
            'exhibition_year' => 'nullable|string',
            'template_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $file = $request->file('template_file');
        $filename = 'template-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('certificate_templates', $filename, 'public');

        CertificateTemplate::create([
            'template_id' => (string) Str::uuid(),
            'template_name' => $request->template_name,
            'certificate_type' => $request->certificate_type,
            'exhibition_year' => $request->exhibition_year,
            'template_path' => 'storage/' . $path,
            'is_active' => 1,
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', 'Template uploaded successfully.');
    }

    /**
     * My Certificates (exhibitor).
     */
    public function myCertificates(Request $request)
    {
        $userId = Auth::user()->user_uuid;
        $companyAdmin = DB::table('company_admins')->where('adminId', $userId)->first();
        $myCompanyId = $companyAdmin ? $companyAdmin->companyId : null;

        $query = IssuedCertificate::with(['template', 'company'])
            ->where(function ($q) use ($myCompanyId, $userId) {
                $q->where('companyID', $myCompanyId)
                  ->orWhere('userID', $userId);
            });

        if ($request->has('year') && $request->year != '') {
            $query->where('exhibition_year', $request->year);
        }

        $certificates = $query->orderBy('created_at', 'DESC')->paginate(20);

        $currentEvent = DB::table('events')
            ->where('event_status', 1)
            ->orderByDesc('event_start_date')
            ->first();

        $eventInfo = null;
        if ($currentEvent) {
            $endDate = \Carbon\Carbon::parse($currentEvent->event_end_date);
            $visibleDate = $endDate->copy()->subDay();

            $eventInfo = (object) [
                'name' => $currentEvent->event_name,
                'start_date' => $currentEvent->event_start_date,
                'end_date' => $currentEvent->event_end_date,
                'visible_date' => $visibleDate->format('d M Y'),
                'days_until_visible' => max(0, \Carbon\Carbon::now()->diffInDays($visibleDate, false)),
            ];
        }

        $canDownload = $this->canViewCertificates();

        return view('SAC.certificate.my-certificates', compact('certificates', 'canDownload', 'eventInfo'));
    }

    /**
     * Issue a certificate (admin only) ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â na PDF generation.
     */
    public function issue(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'template_id' => 'required|exists:certificate_templates,template_id',
            'companyID' => 'required|exists:companies,companyID',
            'certificate_type' => 'required|string',
            'exhibition_year' => 'nullable|string',
        ]);

        $certificate = IssuedCertificate::create([
            'certificate_id' => (string) Str::uuid(),
            'template_id' => $request->template_id,
            'companyID' => $request->companyID,
            'certificate_type' => $request->certificate_type,
            'certificate_number' => 'CERT-' . date('Y') . '-' . str_pad(IssuedCertificate::count() + 1, 4, '0', STR_PAD_LEFT),
            'verification_code' => strtoupper(Str::random(10)),
            'exhibition_year' => $request->exhibition_year ?? date('Y'),
            'status' => 'ISSUED',
            'issued_at' => now(),
        ]);

        // Generate PDF automatically
        try {
            $this->certificateService->generate($certificate->certificate_id);
        } catch (\Exception $e) {
            \Log::error('Certificate PDF generation failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Certificate issued successfully and PDF generated.');
    }

    /**
     * Verify certificate (public).
     */
            public function verify($code)
    {
        try {
            $certificate = \App\Models\SAC\IssuedCertificate::with(['template', 'company'])
                ->where('verification_code', $code)
                ->first();

            if (!$certificate) {
                return view('SAC.certificate.verify', [
                    'valid' => false,
                    'message' => 'Certificate not found or invalid verification code.',
                    'certificate' => null,
                    'qrCode' => null,
                    'searchedCode' => $code,
                ]);
            }

            // Fetch company details (kwa display)
            $company = \App\Models\companies::where('companyID', $certificate->companyID)->first();

            // Generate QR code (kwa re-verification)
            $qrSvg = '';
            try {
                $verifyUrl = url('/sac/certificate/verify/' . $certificate->verification_code);
                if (class_exists('SimpleSoftwareIO\QrCode\Facades\QrCode')) {
                    $qrSvg = base64_encode(
                        \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                            ->size(180)
                            ->margin(1)
                            ->errorCorrection('H')
                            ->generate($verifyUrl)
                    );
                }
            } catch (\Throwable $e) {
                \Log::warning('QR generation failed on verify page', ['error' => $e->getMessage()]);
            }

            return view('SAC.certificate.verify', [
                'valid' => true,
                'certificate' => $certificate,
                'company' => $company,
                'qrCode' => $qrSvg,
                'searchedCode' => $code,
            ]);
        } catch (\Throwable $e) {
            \Log::error('Verify error', [
                'code' => $code,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            
            return view('SAC.certificate.verify', [
                'valid' => false,
                'message' => 'Verification failed. Please try again or contact administrator.',
                'certificate' => null,
                'qrCode' => null,
                'searchedCode' => $code,
            ]);
        }
    }

    /**
     * Check kama certificates zinaweza kuonekana
     */
    public function canViewCertificates()
    {
        $currentEvent = DB::table('events')
            ->where('event_status', 1)
            ->orderByDesc('event_start_date')
            ->first();

        if (!$currentEvent || !$currentEvent->event_end_date) {
            return false;
        }

        $endDate = \Carbon\Carbon::parse($currentEvent->event_end_date);
        $visibleDate = $endDate->copy()->subDay();
        $now = \Carbon\Carbon::now();

        return $now->gte($visibleDate);
    }

    /**
     * Download certificate (PDF).
     */
                public function download($certificateId)
    {
        $user = Auth::user();
        if (!$user) {
            \Log::info('Download: guest redirected to login', ['certificate_id' => $certificateId]);
            return redirect()
                ->route('login')
                ->with('fail', 'Please login to download this certificate.');
        }

        $certificate = IssuedCertificate::with(['template', 'company'])->findOrFail($certificateId);

        $isAdmin     = (int) $user->account_type === 1;
        $isExhibitor = (int) $user->account_type === 2;

        // Resolve ownership
        $userId = $user->user_uuid;
        $myCompanies = $isExhibitor
            ? DB::table('company_admins')->where('adminId', $userId)->pluck('companyId')->toArray()
            : [];
        $isOwner = in_array($certificate->companyID, $myCompanies)
                || ($certificate->userID === $userId);

        \Log::info('Download attempt', [
            'certificate_id' => $certificateId,
            'user_email' => $user->email,
            'account_type' => $user->account_type,
            'is_admin' => $isAdmin,
            'is_owner' => $isOwner,
            'cert_company' => $certificate->companyID,
            'user_companies' => $myCompanies,
        ]);

        if (!$isAdmin && !$isExhibitor) {
            return back()->with('fail', 'Only admins and exhibitors can download certificates.');
        }

        if (!$isAdmin && !$isOwner) {
            \Log::warning('Download denied — not owner', [
                'certificate_id' => $certificateId,
                'user_email' => $user->email,
            ]);
            return redirect()
                ->route('certificate.verify', $certificate->verification_code)
                ->with('fail', 'You are not authorized to download this certificate. It belongs to another company.');
        }

        if (!$this->canViewCertificates() && !$isAdmin) {
            return back()->with('fail', 'Certificates will be available 1 day before the fair closes.');
        }

        if (!in_array($certificate->status, ['ISSUED', 'COMPLETED', 'PARTICIPATION'])) {
            return back()->with('fail', 'Certificate not yet issued. Please complete payment first.');
        }

        // Resolve file path
        $absPath = $this->resolveStoredPath($certificate->file_path);

        if (!$absPath) {
            try {
                $this->certificateService->generate($certificate->certificate_id);
                $certificate = $certificate->fresh();
                $absPath = $this->resolveStoredPath($certificate->file_path);
            } catch (\Exception $e) {
                \Log::error('Certificate generation failed: ' . $e->getMessage());
                return back()->with('fail', 'Unable to generate certificate PDF. Please contact admin.');
            }
        }

        if (!$absPath) {
            \Log::error('Certificate file not found after generation', [
                'certificate_id' => $certificate->certificate_id,
                'file_path_in_db' => $certificate->file_path,
            ]);
            return back()->with('fail', 'Certificate file not found. Please contact admin.');
        }

        $downloadName = 'certificate-' . $certificate->certificate_number . '-' . now()->format('YmdHis') . '.pdf';

        return response()
            ->download($absPath, $downloadName, [
                'Content-Type' => 'application/pdf',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
    }

    /**
     * Download award certificate.
     */
    public function downloadAward($awardId)
    {
        // Delegate to AwardController@download (with PDF generation + company name)
        $awardController = new \App\Http\Controllers\SAC\AwardController();
        return $awardController->download($awardId);
    }

    /**
     * My Awards ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â view awards za exhibitor.
     */
    public function myAwards(Request $request)
    {
        if (Auth::user()->account_type != 2) {
            abort(403, 'Unauthorized ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â Exhibitor only');
        }

        $userId = Auth::user()->user_uuid;
        $companyAdmin = DB::table('company_admins')->where('adminId', $userId)->first();
        $myCompanyId = $companyAdmin ? $companyAdmin->companyId : null;

        $awards = Award::where(function ($q) use ($myCompanyId, $userId) {
            $q->where('companyID', $myCompanyId)
              ->orWhere('userID', $userId);
        })->orderByDesc('created_at')->get();

        $canDownload = $this->canViewCertificates();

        return view('SAC.certificate.my-awards', compact('awards', 'canDownload'));
    }

    /**
     * Preview certificate template (SAMS-app pattern).
     */
    public function preview($id)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $tpl = \App\Models\SAC\CertificateTemplate::findOrFail($id);
        $absolutePath = $this->resolveTemplatePath($tpl->template_path);

        if (!$absolutePath) {
            abort(404, 'Template file not found. DB path: ' . ($tpl->template_path ?? 'NULL'));
        }

        return response()->file($absolutePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . ($tpl->template_name ?? 'template.pdf') . '"',
        ]);
    }

    /**
     * Download certificate template (SAMS-app pattern).
     */
    public function downloadTemplate($id)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $tpl = \App\Models\SAC\CertificateTemplate::findOrFail($id);
        $absolutePath = $this->resolveTemplatePath($tpl->template_path);

        if (!$absolutePath) {
            abort(404, 'Template file not found.');
        }

        return response()->download($absolutePath, $tpl->template_name ?? basename($absolutePath));
    }

    /**
     * Resolve DB template_path to absolute filesystem path.
     */
    private function resolveTemplatePath($dbPath)
    {
        if (!$dbPath) {
            return null;
        }

        $normalized = preg_replace('#^storage/app/public/#', '', $dbPath);
        $normalized = preg_replace('#^storage/#', '', $normalized);
        $normalized = ltrim($normalized, '/');

        $candidates = [
            storage_path('app/public/' . $normalized),
            public_path($normalized),
            public_path('storage/' . $normalized),
            $dbPath,
        ];

        foreach ($candidates as $p) {
            if ($p && file_exists($p)) {
                return $p;
            }
        }
        return null;
    }

    /**
     * Resolve a stored file_path from DB to an absolute filesystem path.
     * Handles all formats:
     *   - "certificates/abc.pdf"                    (new ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â disk public root=public/)
     *   - "storage/certificates/abc.pdf"            (old ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â asset via symlink)
     *   - "storage/app/public/certificates/abc.pdf" (full relative)
     */
    private function resolveStoredPath($dbPath)
    {
        if (!$dbPath) {
            return null;
        }

        // Try 1: as-is (new format)
        $p = public_path($dbPath);
        if (file_exists($p)) {
            return $p;
        }

        // Try 2: strip leading "storage/"
        $stripped = preg_replace('#^storage/#', '', $dbPath);
        $p = public_path($stripped);
        if (file_exists($p)) {
            return $p;
        }

        // Try 3: storage/app/public/...
        $p = storage_path('app/public/' . $stripped);
        if (file_exists($p)) {
            return $p;
        }

        // Try 4: public/storage/...
        $p = public_path('storage/' . $stripped);
        if (file_exists($p)) {
            return $p;
        }

        return null;
    }
}