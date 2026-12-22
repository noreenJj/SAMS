<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateGeneratorService
{
    /**
     * Generate certificate PDF for issued certificate.
     * Uses active template (FPDI overlay) if available; falls back to blade view.
     */
    public function generate($certificateId)
    {
        $certificate = DB::table('issued_certificates as ic')
            ->leftJoin('companies as c', 'ic.companyID', '=', 'c.companyID')
            ->where('ic.certificate_id', $certificateId)
            ->select('ic.*', 'c.companyName', 'c.companyEmail', 'c.tinNo')
            ->first();

        if (!$certificate) {
            Log::warning('Certificate not found', ['certificate_id' => $certificateId]);
            return false;
        }

        // Ensure FPDF is loaded (FPDI dependency)
        $this->loadFpdf();

        // Find active template for this certificate type
        $template = DB::table('certificate_templates')
            ->where('certificate_type', $certificate->certificate_type)
            ->where('is_active', 1)
            ->orderByDesc('created_at')
            ->first();

        $templateAbsPath = $template ? $this->resolveTemplatePath($template->template_path) : null;

        $pdfBytes = null;

        // Try FPDI overlay with DITF template
        if ($templateAbsPath && class_exists('setasign\Fpdi\Fpdi') && class_exists('FPDF')) {
            try {
                $pdfBytes = $this->renderFromTemplate($templateAbsPath, $certificate);
                Log::info('Certificate rendered from template via FPDI', [
                    'certificate_id' => $certificateId,
                    'template' => $template->template_path,
                ]);
            } catch (\Throwable $e) {
                Log::error('FPDI render failed; falling back to blade: ' . $e->getMessage(), [
                    'certificate_id' => $certificateId,
                ]);
                $pdfBytes = null;
            }
        }

        // Fallback: blade template via DomPDF
        if ($pdfBytes === null) {
            $pdf = Pdf::loadView('SAC.certificate.pdf-template', [
                'certificate' => $certificate,
            ]);
            $pdf->setPaper('A4', 'landscape');
            $pdfBytes = $pdf->output();
            Log::info('Certificate rendered from blade (fallback)', ['certificate_id' => $certificateId]);
        }

        // Save file
        $filename = 'certificate-' . $certificate->certificate_number . '-' . time() . '.pdf';
        $filePath = 'certificates/' . $filename;

        if (!Storage::disk('public')->exists('certificates')) {
            Storage::disk('public')->makeDirectory('certificates');
        }

        $written = Storage::disk('public')->put($filePath, $pdfBytes);
        if (!$written) {
            Log::error('Failed to write certificate PDF to disk', [
                'certificate_id' => $certificateId,
                'path' => $filePath,
                'bytes' => strlen($pdfBytes),
                'disk_root' => Storage::disk('public')->path('/'),
            ]);
            throw new \RuntimeException('Failed to write certificate PDF to disk: ' . $filePath);
        }

        DB::table('issued_certificates')
            ->where('certificate_id', $certificateId)
            ->update([
                'file_path' => $filePath,
                'updated_at' => now(),
            ]);

        return $filePath;
    }

    /**
     * Generate award certificate PDF. (unchanged)
     */
    public function generateAward($awardId)
    {
        $award = DB::table('awards as a')
            ->leftJoin('companies as c', 'a.companyID', '=', 'c.companyID')
            ->where('a.award_id', $awardId)
            ->select('a.*', 'c.companyName', 'c.companyEmail')
            ->first();

        if (!$award) {
            return false;
        }

        $pdf = Pdf::loadView('SAC.certificate.award-pdf-template', [
            'award' => $award,
        ]);

        $pdf->setPaper('A4', 'landscape');

        $filename = 'award-' . $award->award_id . '-' . time() . '.pdf';
        $filePath = 'awards/' . $filename;

        if (!Storage::disk('public')->exists('awards')) {
            Storage::disk('public')->makeDirectory('awards');
        }

        Storage::disk('public')->put($filePath, $pdf->output());

        DB::table('awards')
            ->where('award_id', $awardId)
            ->update([
                'certificate_path' => $filePath,
                'updated_at' => now(),
            ]);

        return $filePath;
    }

    /**
     * Ensure FPDF class is loaded.
     */
    private function loadFpdf()
    {
        if (class_exists('FPDF')) {
            return;
        }
        $fpdfFile = base_path('vendor/setasign/fpdf/fpdf.php');
        if (file_exists($fpdfFile)) {
            require_once $fpdfFile;
        }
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
     * Render certificate PDF using FPDI overlay onto the template.
     * Coordinates match the DITF template (lines at y=157,171,185).
     */
    private function renderFromTemplate($templateAbsPath, $certificate)
    {
        // Fetch event info
        $event = DB::table('events')
            ->where('event_status', '1')
            ->orderByDesc('event_start_date')
            ->first();
        if (!$event) {
            $event = DB::table('events')->orderByDesc('event_start_date')->first();
        }

        $companyName = $this->latin1Safe($certificate->companyName ?? 'Company Name');
        $tinNumber   = $this->latin1Safe($certificate->tinNo ?? '-');
        $eventName   = $event ? $this->cleanEventName($event->event_name) : 'Trade Fair';
        $eventDates  = $event
            ? date('d M Y', strtotime($event->event_start_date)) . ' - ' . date('d M Y', strtotime($event->event_end_date))
            : date('d M Y');
        $verificationCode = $certificate->verification_code;
        $verificationUrl  = url('/sac/certificate/verify/' . $verificationCode);
        $issueDate        = $certificate->issued_at
            ? date('d M Y', strtotime($certificate->issued_at))
            : date('d M Y');

        $qrPng = $this->generateQrPng($verificationUrl, 300);

        // FPDI
        $pdf = new \setasign\Fpdi\Fpdi('L', 'mm', 'A4');
        $pdf->setSourceFile($templateAbsPath);
        $templateId = $pdf->importPage(1);
        $size = $pdf->getTemplateSize($templateId);
        $pdf->AddPage($size['orientation'] ?? 'L', [$size['width'], $size['height']]);
        $pdf->useTemplate($templateId);
        $pageWidth = $size['width'];

        // Company name (y=62) — dynamic font to fit
        $pdf->SetTextColor(15, 23, 42);
        $this->fitFont($pdf, 'B', $companyName, $pageWidth - 40, 24, 14);
        $pdf->SetXY(0, 62);
        $pdf->Cell($pageWidth, 12, $companyName, 0, 0, 'C');

        // TIN (y=78)
        $pdf->SetTextColor(120, 120, 120);
        $pdf->SetFont('Helvetica', '', 10);
        $pdf->SetXY(0, 78);
        $pdf->Cell($pageWidth, 6, 'TIN: ' . $tinNumber, 0, 0, 'C');

        // Event name (y=108) — dynamic font to fit
        $pdf->SetTextColor(15, 58, 128);
        $this->fitFont($pdf, 'B', $eventName, $pageWidth - 40, 18, 11);
        $pdf->SetXY(0, 108);
        $pdf->Cell($pageWidth, 10, $eventName, 0, 0, 'C');

        // Event dates (y=123)
        $pdf->SetTextColor(80, 80, 80);
        $pdf->SetFont('Helvetica', '', 11);
        $pdf->SetXY(0, 123);
        $pdf->Cell($pageWidth, 6, $eventDates, 0, 0, 'C');

        // Verification row 1 (line y=157): label + value same line
        $pdf->SetXY(70, 150);
        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetTextColor(120, 120, 120);
        $w1 = $pdf->GetStringWidth('Verification Code: ');
        $pdf->Cell($w1, 5, 'Verification Code: ', 0, 0, 'L');
        $pdf->SetFont('Courier', 'B', 10);
        $pdf->SetTextColor(30, 58, 138);
        $pdf->Cell(40, 5, $verificationCode, 0, 0, 'L');

        // Row 2 (line y=171): Issued on
        $pdf->SetXY(70, 164);
        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetTextColor(120, 120, 120);
        $w2 = $pdf->GetStringWidth('Issued on: ');
        $pdf->Cell($w2, 5, 'Issued on: ', 0, 0, 'L');
        $pdf->SetFont('Helvetica', '', 10);
        $pdf->SetTextColor(80, 80, 80);
        $pdf->Cell(40, 5, $issueDate, 0, 0, 'L');

        // Row 3 (line y=185): Verify at
        $pdf->SetXY(70, 178);
        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetTextColor(120, 120, 120);
        $w3 = $pdf->GetStringWidth('Verify at: ');
        $pdf->Cell($w3, 5, 'Verify at: ', 0, 0, 'L');
        $pdf->SetFont('Helvetica', '', 7);
        $pdf->SetTextColor(30, 58, 138);
        $pdf->Cell(80, 5, $verificationUrl, 0, 0, 'L');

        // QR
        if ($qrPng) {
            $tmp = tempnam(sys_get_temp_dir(), 'qr_') . '.png';
            file_put_contents($tmp, $qrPng);
            $pdf->Image($tmp, 25, 149, 38, 38, 'PNG');
            @unlink($tmp);
        }

        return $pdf->Output('S');
    }

    /**
     * Multi-method QR PNG generation.
     */
    private function generateQrPng($data, $size = 300)
    {
        // 1. QrCodeGenerator service
        if (class_exists('App\Services\QrCodeGenerator')) {
            try {
                $gen = app('App\Services\QrCodeGenerator');
                $tmp = tempnam(sys_get_temp_dir(), 'qr_') . '.png';
                $gen->savePng($data, $tmp, $size, 2);
                if (file_exists($tmp) && filesize($tmp) > 100) {
                    $png = file_get_contents($tmp);
                    @unlink($tmp);
                    return $png;
                }
                @unlink($tmp);
            } catch (\Throwable $e) {
                Log::warning('QrCodeGenerator failed: ' . $e->getMessage());
            }
        }

        // 2. endroid v5
        if (class_exists('Endroid\QrCode\Builder\Builder') && class_exists('Endroid\QrCode\Writer\PngWriter')) {
            try {
                $result = (new \Endroid\QrCode\Builder\Builder())
                    ->writer(new \Endroid\QrCode\Writer\PngWriter())
                    ->data($data)
                    ->size($size)
                    ->margin(5)
                    ->build();
                $png = $result->getString();
                if ($png && strlen($png) > 100) {
                    return $png;
                }
            } catch (\Throwable $e) {
                Log::warning('endroid v5 failed: ' . $e->getMessage());
            }
        }

        // 3. endroid v4
        if (class_exists('Endroid\QrCode\QrCode') && class_exists('Endroid\QrCode\Writer\PngWriter')) {
            try {
                $qr = new \Endroid\QrCode\QrCode($data);
                if (method_exists($qr, 'setSize')) $qr->setSize($size);
                $png = (new \Endroid\QrCode\Writer\PngWriter())->write($qr)->getString();
                if ($png && strlen($png) > 100) {
                    return $png;
                }
            } catch (\Throwable $e) {
                Log::warning('endroid v4 failed: ' . $e->getMessage());
            }
        }

        // 4. simple-qrcode + imagick
        if (extension_loaded('imagick') && class_exists('SimpleSoftwareIO\QrCode\Facades\QrCode')) {
            try {
                $png = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                    ->size($size)->margin(1)->errorCorrection('H')->generate($data);
                if ($png && strlen($png) > 100) {
                    return $png;
                }
            } catch (\Throwable $e) {
                Log::warning('simple-qrcode failed: ' . $e->getMessage());
            }
        }

        Log::warning('All QR methods failed');
        return null;
    }

    /**
     * Replace non-Latin-1 chars that FPDF cannot render.
     * Handles UTF-8 mojibake like â€" (–), â€™ (’), n.k.
     */
    private function latin1Safe($text)
    {
        if ($text === null) return '';
        $text = (string) $text;

        // Common smart characters → ASCII
        $map = [
            '–' => '-', '—' => '-', '−' => '-', '‒' => '-',
            '“' => '"', '”' => '"',
            '‘' => "'", '’' => "'",
            '…' => '...',
            '€' => 'EUR', '£' => 'GBP',
            'â€“' => '-', 'â€”' => '-',
            'â€™' => "'", 'â€˜' => "'",
            'â€œ' => '"', 'â€' => '"',
            'â€¦' => '...',
        ];
        $text = str_replace(array_keys($map), array_values($map), $text);

        // Fallback: iconv translit (any remaining non-Latin-1)
        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'ISO-8859-1//TRANSLIT//IGNORE', $text);
            if ($converted !== false) $text = $converted;
        }
        return $text;
    }

    /**
     * Clean event name: remove trailing date pattern and fix encoding.
     * Example: "50th DITF (SABASABA 2026) (Jun 28, 2026 – Jul 13, 2026)"
     *       → "50th DITF (SABASABA 2026)"
     */
    private function cleanEventName($name)
    {
        if (!$name) return 'Trade Fair';

        // Remove trailing "(Mon DD, YYYY – Mon DD, YYYY)" or similar date patterns
        $name = preg_replace(
            '/\s*\(\s*(?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[^()]*\d{4}[^()]*\)\s*$/i',
            '',
            $name
        );
        // Remove trailing "(YYYY)" if it's just a year inside parens after another paren
        $name = preg_replace('/\s*\(\s*\d{4}\s*\)\s*$/', '', $name);

        // Normalize whitespace
        $name = preg_replace('/\s+/', ' ', trim($name));

        return $this->latin1Safe($name);
    }

    /**
     * Set font size dynamically so the text fits within $maxWidth.
     */
    private function fitFont(\setasign\Fpdi\Fpdi $pdf, $style, $text, $maxWidth, $startSize = 18, $minSize = 9)
    {
        $size = $startSize;
        while ($size > $minSize) {
            $pdf->SetFont('Helvetica', $style, $size);
            if ($pdf->GetStringWidth($text) <= $maxWidth) {
                return $size;
            }
            $size -= 1;
        }
        $pdf->SetFont('Helvetica', $style, $minSize);
        return $minSize;
    }
}