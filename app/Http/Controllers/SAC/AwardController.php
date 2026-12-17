<?php

namespace App\Http\Controllers\SAC;

use App\Http\Controllers\Controller;
use App\Models\SAC\Award;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SAC\AwardCategory;

class AwardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    

    /**
     * Display a listing of awards (admin).
     */
    public function index(Request $request)
    {
        if (Auth::user()->account_type != 1) {
            abort(403, 'Unauthorized');
        }

        $query = Award::with(['company', 'user', 'awardCategory']);

        if ($request->has('year') && $request->year != '') {
            $query->where('exhibition_year', $request->year);
        }

        $awards = $query->orderBy('created_at', 'DESC')->paginate(25);

        return view('SAC.award.index', compact('awards'));
    }

    /**
     * Show form for creating a new award.
     */
   public function create()
{
    if (Auth::user()->account_type != 1) {
        abort(403, 'Unauthorized');
    }

    $companies = \App\Models\companies::orderBy('companyName', 'ASC')
        ->where('status', 1)
        ->get();

    $categories = AwardCategory::orderBy('category_name', 'ASC')
        ->get();

    return view('SAC.award.create', compact(
        'companies',
        'categories'
    ));
}

    /**
     * Store a new award (admin only).
     */
    
public function store(Request $request)
{
    \Log::info('AWARD STORE METHOD REACHED', [
    'data' => $request->except([
        'certificate_file',
        'award_photo',
        '_token'
    ])
]);
    if (Auth::user()->account_type != 1) {
        abort(403, 'Unauthorized');
    }

    $validated = $request->validate([
        'companyID' => 'required|exists:companies,companyID',
        'userID' => 'nullable|exists:users,id',
        'exhibition_year' => 'required',
        'award_category_id' => 'required|exists:awardcategories,award_category_id',
        'award_position' => 'nullable|string|max:100',
        'award_description' => 'nullable|string|max:2000',
        'certificate_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        'award_photo' => 'nullable|file|mimes:jpg,jpeg,png|max:5120',
    ]);

    try {
        $certificatePath = null;
        $photoPath = null;

        if ($request->hasFile('certificate_file')) {
            $certificatePath = $request->file('certificate_file')
                ->store('awards/certificates/' . date('Y/m'), 'public');
        }

        if ($request->hasFile('award_photo')) {
            $photoPath = $request->file('award_photo')
                ->store('awards/photos/' . date('Y/m'), 'public');
        }

        // Get selected category
        $category = AwardCategory::findOrFail(
            $validated['award_category_id']
        );

        Award::create([
            'companyID' => $validated['companyID'],
            'userID' => $validated['userID'] ?? null,
            'exhibition_year' => $validated['exhibition_year'],

            // Save category ID
            'award_category_id' => $category->award_category_id,

            // Keep award_name for existing certificate functionality
            'award_name' => $category->category_name,

            'award_position' => $validated['award_position'] ?? null,
            'award_description' => $validated['award_description'] ?? null,
            'certificate_path' => $certificatePath,
            'award_photo_path' => $photoPath,
            'created_by' => Auth::user()->id,
        ]);

        return redirect()
            ->route('award.index')
            ->with('success', 'Award created successfully!');

    } catch (\Throwable $th) {

        \Log::error('Award creation failed: ' . $th->getMessage());

        return back()
            ->with('fail', 'Error: ' . $th->getMessage())
            ->withInput();
    }
}

    /**
     * Display the specified award.
     */
    public function show($id)
    {
        $award = Award::with(['company', 'user'])->findOrFail($id);

        if (Auth::user()->account_type != 1 && $award->userID != Auth::user()->id) {
            abort(403, 'Unauthorized');
        }

        return view('SAC.award.show', compact('award'));
    }

    /**
     * Download award certificate (PDF) with company name auto-filled.
     */
    public function download($awardId)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('fail', 'Please login to download.');
        }

        $award = Award::with(['company', 'user'])->findOrFail($awardId);

        // Authorization
        $isAdmin = (int) $user->account_type === 1;
        $myCompanyId = \DB::table('company_admins')->where('adminId', $user->user_uuid)->value('companyId');
        $isOwner = ($award->companyID == $myCompanyId) || ($award->userID == $user->user_uuid);

        if (!$isAdmin && !$isOwner) {
            abort(403, 'Unauthorized');
        }

        // Resolve company name
        $companyName = optional($award->company)->companyName;
        if (!$companyName && $award->userID) {
            $u = \DB::table('users')->where('user_uuid', $award->userID)->first();
            if ($u) $companyName = trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? ''));
        }
        if (!$companyName) $companyName = 'Exhibitor';

        // Template path
        $templatePath = $award->certificate_path ? public_path($award->certificate_path) : null;
        $ext = ($templatePath && file_exists($templatePath))
            ? strtolower(pathinfo($templatePath, PATHINFO_EXTENSION))
            : null;

        try {
            if ($ext === 'pdf') {
                $pdfBytes = $this->generateFromPdfTemplate($templatePath, $award, $companyName);
            } elseif (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                $pdfBytes = $this->generateFromImageTemplate($templatePath, $award, $companyName);
            } else {
                $pdfBytes = $this->generateFromHtmlTemplate($award, $companyName);
            }
        } catch (\Throwable $e) {
            \Log::error('Award download failed: ' . $e->getMessage());
            return back()->with('fail', 'Certificate generation failed: ' . $e->getMessage());
        }

        $filename = 'Award_' . \Str::slug($award->award_name) . '_' . \Str::slug($companyName) . '.pdf';

        return response()->streamDownload(function () use ($pdfBytes) {
            echo $pdfBytes;
        }, $filename, ['Content-Type' => 'application/pdf']);
    }

    /**
     * Generate PDF from uploaded PDF template (FPDI overlay).
     */
    private function generateFromPdfTemplate($templatePath, $award, $companyName)
    {
        if (!class_exists('setasign\Fpdi\Fpdi')) {
            return file_get_contents($templatePath);
        }

        $fpdi = new \setasign\Fpdi\Fpdi();
        $fpdi->setSourceFile($templatePath);
        $tplId = $fpdi->importPage(1);
        $size = $fpdi->getTemplateSize($tplId);

        $fpdi->AddPage($size['orientation'], [$size['width'], $size['height']]);
        $fpdi->useTemplate($tplId);

        // Overlay company name — center, ~50% height
        $fpdi->SetFont('Helvetica', 'B', 24);
        $fpdi->SetTextColor(26, 84, 144); // #1a5490
        $fpdi->SetXY(20, $size['height'] * 0.5);
        $fpdi->Cell($size['width'] - 40, 15, $companyName, 0, 1, 'C');

        // Overlay award name
        $fpdi->SetFont('Helvetica', '', 14);
        $fpdi->SetTextColor(51, 51, 51);
        $fpdi->SetXY(20, $size['height'] * 0.5 + 18);
        $fpdi->Cell($size['width'] - 40, 10, $award->award_name, 0, 1, 'C');

        // Overlay position
        if ($award->award_position) {
            $fpdi->SetFont('Helvetica', 'B', 12);
            $fpdi->SetTextColor(201, 162, 39);
            $fpdi->SetXY(20, $size['height'] * 0.5 + 30);
            $fpdi->Cell($size['width'] - 40, 10, $award->award_position, 0, 1, 'C');
        }

        return $fpdi->Output('S');
    }

    /**
     * Generate PDF from uploaded image template (GD overlay then DomPDF).
     */
    private function generateFromImageTemplate($templatePath, $award, $companyName)
    {
        $ext = strtolower(pathinfo($templatePath, PATHINFO_EXTENSION));
        if ($ext === 'png') {
            $img = imagecreatefrompng($templatePath);
        } else {
            $img = imagecreatefromjpeg($templatePath);
        }
        if (!$img) {
            throw new \Exception('Cannot read template image: ' . $templatePath);
        }

        imageantialias($img, true);

        $w = imagesx($img);
        $h = imagesy($img);

        $navy = imagecolorallocate($img, 26, 54, 93);
        $gold = imagecolorallocate($img, 201, 162, 39);
        $dark = imagecolorallocate($img, 51, 51, 51);

        // Fonts
        $fontBold = public_path('fonts/arialbd.ttf');
        $fontRegular = public_path('fonts/arial.ttf');
        if (!file_exists($fontBold)) $fontBold = 'C:/Windows/Fonts/arialbd.ttf';
        if (!file_exists($fontRegular)) $fontRegular = 'C:/Windows/Fonts/arial.ttf';
        if (!file_exists($fontBold)) $fontBold = $fontRegular;
        if (!file_exists($fontRegular)) $fontRegular = $fontBold;

        if (!file_exists($fontBold)) {
            throw new \Exception('No fonts available');
        }

        // Helper closure: draw centered text with auto-shrink + vertical centering
        $drawCentered = function ($text, $size, $font, $color, $targetY, $maxWRatio) use ($img, $w) {
            $maxW = $w * $maxWRatio;
            $bbox = imagettfbbox($size, 0, $font, $text);
            $tw = $bbox[2] - $bbox[0];
            while ($tw > $maxW && $size > 15) {
                $size -= 2;
                $bbox = imagettfbbox($size, 0, $font, $text);
                $tw = $bbox[2] - $bbox[0];
            }
            $x = ($w - $tw) / 2;
            $y = $targetY - ($bbox[7] + $bbox[1]) / 2;
            imagettftext($img, $size, 0, $x, $y, $color, $font, $text);
        };

        // Draw dynamic text at template placeholder positions
        // Company name — 35.4% height
        $drawCentered($companyName, $w * 0.042, $fontBold, $navy, $h * 0.354, 0.80);

        // Award name — 54.8% height
        $drawCentered($award->award_name, $w * 0.030, $fontBold, $gold, $h * 0.548, 0.75);

        // Position — 63.7% height
        if ($award->award_position) {
            $drawCentered($award->award_position, $w * 0.024, $fontBold, $navy, $h * 0.637, 0.60);
        }

        // Save to temp PNG
        $tmp = tempnam(sys_get_temp_dir(), 'award_') . '.png';
        imagepng($img, $tmp);
        imagedestroy($img);

        // Convert to PDF via base64 data URI
        $imgData = base64_encode(file_get_contents($tmp));
        @unlink($tmp);

        $pdfClass = class_exists('Barryvdh\DomPDF\Facade\Pdf')
            ? 'Barryvdh\DomPDF\Facade\Pdf'
            : 'Barryvdh\DomPDF\Facade';

        $html = '<html><head><style>@page{margin:0;}body{margin:0;padding:0;}</style></head>'
              . '<body><img src="data:image/png;base64,' . $imgData . '" style="width:100%;height:auto;display:block;"></body></html>';

        $pdf = $pdfClass::setOptions([
            'isRemoteEnabled' => true,
            'isHtml5ParserEnabled' => true,
        ])->loadHTML($html)->setPaper([0, 0, 842, 595], 'landscape');

        $output = $pdf->output();

        if (substr($output, 0, 4) !== '%PDF') {
            throw new \Exception('DomPDF did not return PDF. Got: ' . bin2hex(substr($output, 0, 4)));
        }

        return $output;
    }

    /**
     * Generate PDF from HTML template (fallback — no upload).
     */
    private function generateFromHtmlTemplate($award, $companyName)
    {
        $pdfClass = class_exists('Barryvdh\DomPDF\Facade\Pdf')
            ? 'Barryvdh\DomPDF\Facade\Pdf'
            : 'Barryvdh\DomPDF\Facade';

        $html = view('SAC.certificate.award-pdf-template', [
            'award' => $award,
            'companyName' => $companyName,
        ])->render();

        return $pdfClass::loadHTML($html)->setPaper('a4', 'landscape')->output();
    }
}
