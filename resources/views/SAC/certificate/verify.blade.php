@extends('layouts.app')

@section('content')
<style>
    .verify-wrap {
        max-width: 900px;
        margin: 30px auto;
        padding: 0 15px;
    }
    .verify-header {
        background: #1e3a8a;
        color: #fff;
        padding: 20px 30px;
        border-radius: 12px 12px 0 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .verify-header h2 {
        margin: 0;
        font-size: 22px;
        font-weight: bold;
        letter-spacing: 0.5px;
    }
    .verify-header .verify-badge {
        background: #fff;
        color: #1e3a8a;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }
    .verify-body {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-top: none;
        border-radius: 0 0 12px 12px;
        padding: 30px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    }
    .verify-status {
        text-align: center;
        margin-bottom: 30px;
    }
    .verify-status .icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 90px;
        height: 90px;
        border-radius: 50%;
        margin-bottom: 15px;
        font-size: 48px;
        font-weight: bold;
        line-height: 1;
    }
    .verify-status.valid .icon {
        background: #d1fae5;
        color: #059669;
    }
    .verify-status.invalid .icon {
        background: #fee2e2;
        color: #dc2626;
    }
    .verify-status h3 {
        font-size: 26px;
        font-weight: bold;
        margin: 0 0 8px;
    }
    .verify-status.valid h3 { color: #059669; }
    .verify-status.invalid h3 { color: #dc2626; }
    .verify-status p {
        color: #6b7280;
        margin: 0;
        font-size: 14px;
    }
    .verify-content {
        display: grid;
        grid-template-columns: 1fr 200px;
        gap: 30px;
        align-items: start;
    }
    .verify-details {
        border-collapse: collapse;
        width: 100%;
    }
    .verify-details tr {
        border-bottom: 1px solid #f3f4f6;
    }
    .verify-details tr:last-child {
        border-bottom: none;
    }
    .verify-details th {
        text-align: left;
        padding: 10px 0;
        font-weight: 600;
        color: #6b7280;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        width: 40%;
    }
    .verify-details td {
        padding: 10px 0;
        color: #111827;
        font-size: 14px;
        font-weight: 500;
    }
    .verify-details td.highlight {
        color: #1e3a8a;
        font-weight: 700;
        font-family: 'Courier New', monospace;
        font-size: 15px;
    }
    .verify-qr {
        text-align: center;
        padding: 12px;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
    }
    .verify-qr img {
        max-width: 160px;
        height: auto;
        display: block;
        margin: 0 auto;
    }
    .verify-qr p {
        margin: 8px 0 0;
        font-size: 11px;
        color: #6b7280;
    }
    .verify-actions {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #f3f4f6;
        display: flex;
        gap: 10px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .verify-actions .btn {
        padding: 10px 22px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }
    .btn-verify-primary {
        background: #1e3a8a;
        color: #fff;
    }
    .btn-verify-primary:hover { background: #1e40af; color: #fff; }
    .btn-verify-gold {
        background: #c9a227;
        color: #fff;
    }
    .btn-verify-gold:hover { background: #b08f1f; color: #fff; }
    .btn-verify-outline {
        background: #fff;
        color: #374151;
        border: 1px solid #d1d5db;
    }
    .btn-verify-outline:hover { background: #f9fafb; color: #111827; }
    .verify-footer {
        text-align: center;
        margin-top: 20px;
        color: #9ca3af;
        font-size: 12px;
        line-height: 1.6;
    }
    .verify-footer a { color: #1e3a8a; text-decoration: none; }
    .verify-footer a:hover { text-decoration: underline; }
    .verified-at {
        background: #eff6ff;
        border-left: 4px solid #1e3a8a;
        padding: 10px 15px;
        border-radius: 4px;
        margin-top: 20px;
        font-size: 13px;
        color: #1e40af;
    }
    .verified-at strong { color: #1e3a8a; }
    @media (max-width: 640px) {
        .verify-content { grid-template-columns: 1fr; }
        .verify-header { flex-direction: column; gap: 10px; }
    }

    /* ============================================================
       PRINT MODE — A4 single page, no headers/footers
       ============================================================ */
    @media print {
        @page {
            size: A4 portrait;
            margin: 8mm;
        }
        html, body {
            background: #fff !important;
            margin: 0 !important;
            padding: 0 !important;
            font-size: 11px !important;
        }

        /* Hide everything */
        body * { visibility: hidden; }

        /* Show only verify content */
        .verify-wrap, .verify-wrap * { visibility: visible; }

        .verify-wrap {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            max-width: 100%;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Compact for one page */
        .verify-header {
            padding: 10px 15px !important;
            border-radius: 4px 4px 0 0 !important;
            background: #1e3a8a !important;
            color: #fff !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .verify-header h2 { font-size: 16px !important; }
        .verify-header .verify-badge {
            padding: 3px 10px !important;
            font-size: 10px !important;
        }
        .verify-body {
            padding: 15px !important;
            box-shadow: none !important;
            border: 1px solid #ccc !important;
            border-radius: 0 0 4px 4px !important;
            page-break-inside: avoid;
        }
        .verify-status {
            margin-bottom: 15px !important;
        }
        .verify-status .icon {
            width: 50px !important;
            height: 50px !important;
            font-size: 26px !important;
            margin-bottom: 8px !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .verify-status h3 {
            font-size: 18px !important;
            margin: 0 0 4px !important;
        }
        .verify-status p {
            font-size: 11px !important;
        }
        .verify-content {
            grid-template-columns: 1fr 140px !important;
            gap: 15px !important;
        }
        .verify-details th {
            padding: 5px 0 !important;
            font-size: 9px !important;
        }
        .verify-details td {
            padding: 5px 0 !important;
            font-size: 11px !important;
        }
        .verify-details td.highlight {
            font-size: 12px !important;
        }
        .verify-qr {
            padding: 6px !important;
        }
        .verify-qr img {
            max-width: 110px !important;
        }
        .verify-qr p {
            font-size: 9px !important;
            margin: 4px 0 0 !important;
        }
        .verified-at {
            padding: 6px 10px !important;
            font-size: 10px !important;
            margin-top: 10px !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .verify-footer {
            margin-top: 10px !important;
            font-size: 9px !important;
            line-height: 1.4 !important;
        }

        /* Hide interactive elements */
        .verify-actions,
        .no-print,
        button,
        .btn,
        a.btn,
        nav, .navbar, .sidebar, .page-header, .footer,
        header, footer, aside {
            display: none !important;
            visibility: hidden !important;
        }

        /* Links as plain text */
        a { color: #111827 !important; text-decoration: none !important; }
    }
</style>

<div class="verify-wrap">
    {{-- HEADER --}}
    <div class="verify-header">
        <h2>Certificate Verification</h2>
        <span class="verify-badge">TANTRADE | DITF</span>
    </div>

    <div class="verify-body">
        @if($valid)
            {{-- VALID STATUS --}}
            <div class="verify-status valid">
                <div class="icon">&#10003;</div>
                <h3>Certificate Valid</h3>
                <p>This certificate has been verified and is authentic.</p>
            </div>

            {{-- DETAILS + QR --}}
            <div class="verify-content">
                <div>
                    <table class="verify-details">
                        <tr>
                            <th>Certificate Number</th>
                            <td class="highlight">{{ $certificate->certificate_number }}</td>
                        </tr>
                        <tr>
                            <th>Type</th>
                            <td>{{ ucfirst(str_replace('_', ' ', $certificate->certificate_type)) }}</td>
                        </tr>
                        <tr>
                            <th>Issued To</th>
                            <td><strong>{{ $certificate->company->companyName ?? 'N/A' }}</strong></td>
                        </tr>
                        @if($certificate->company && $certificate->company->tinNo)
                        <tr>
                            <th>TIN</th>
                            <td>{{ $certificate->company->tinNo }}</td>
                        </tr>
                        @endif
                        @if($certificate->company && $certificate->company->companyCategory)
                        <tr>
                            <th>Category</th>
                            <td>{{ $certificate->company->companyCategory }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Exhibition Year</th>
                            <td>{{ $certificate->exhibition_year }}</td>
                        </tr>
                        <tr>
                            <th>Issued Date</th>
                            <td>{{ $certificate->issued_at ? $certificate->issued_at->format('d M Y') : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span style="background:#d1fae5; color:#059669; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">
                                    {{ $certificate->status }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>

                <div>
                    <div class="verify-qr">
                        @if($qrCode)
                            <img src="data:image/svg+xml;base64,{{ $qrCode }}" alt="QR">
                            <p>Scan to verify</p>
                        @else
                            <div style="padding:30px 10px; color:#9ca3af; font-size:12px;">
                                QR<br>unavailable
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="verified-at">
                <strong>Verified on:</strong> {{ now()->format('d M Y, H:i') }} (EAT)
            </div>

            @php
                $u = auth()->user();
                $canDownload = false;
                $isOwner = false;

                if ($u) {
                    if ((int) $u->account_type === 1) {
                        $canDownload = true;
                        $isOwner = true;
                    } elseif ((int) $u->account_type === 2) {
                        $myCompanies = \DB::table('company_admins')
                            ->where('adminId', $u->user_uuid)
                            ->pluck('companyId')
                            ->toArray();
                        $isOwner = in_array($certificate->companyID, $myCompanies)
                                || $certificate->userID === $u->user_uuid;
                        $canDownload = $isOwner;
                    }
                }
            @endphp

            <div class="verify-actions no-print">
                @if($certificate->file_path && $canDownload)
                    <a href="{{ route('certificate.download', $certificate->certificate_id) }}" class="btn btn-verify-primary">
                        Download Certificate
                    </a>
                @elseif(!$u)
                    <a href="{{ route('login') }}?redirect={{ urlencode(url()->current()) }}" class="btn btn-verify-primary">
                        Login to Download
                    </a>
                @elseif(!$isOwner)
                    <div style="width:100%; text-align:center; padding:12px; background:#fef3c7; border:1px solid #fde68a; border-radius:6px; font-size:13px; color:#92400e;">
                        <strong>Note:</strong> Download is available to the certificate owner only.
                        @if($certificate->company && $certificate->company->companyName)
                            <br>Certificate belongs to <strong>{{ $certificate->company->companyName }}</strong>.
                        @endif
                    </div>
                @endif

                <a href="javascript:window.print()" class="btn btn-verify-gold no-print">
                    Print
                </a>
            </div>

            <div class="verify-footer">
                Issued by <a href="{{ url('/') }}">TANTRADE</a> - Dar es Salaam International Trade Fair (DITF)<br>
                Verification code: <strong>{{ $searchedCode }}</strong>
            </div>
        @else
            {{-- INVALID STATUS --}}
            <div class="verify-status invalid">
                <div class="icon">&#10007;</div>
                <h3>Certificate Not Found</h3>
                <p>{{ $message ?? 'The verification code you entered is not valid.' }}</p>
            </div>

            <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:20px; margin-top:20px;">
                <p style="margin:0 0 10px; color:#991b1b; font-weight:600;">What you can do:</p>
                <ul style="margin:0; padding-left:20px; color:#7f1d1d; font-size:14px; line-height:1.7;">
                    <li>Check that the verification code was entered correctly</li>
                    <li>Scan the QR code on the certificate PDF</li>
                    <li>Contact the administrator if the problem persists</li>
                </ul>
            </div>

            <div style="margin-top:20px; padding:12px 15px; background:#f9fafb; border-radius:6px; font-size:13px; color:#6b7280;">
                Code searched: <strong style="color:#374151; font-family:'Courier New', monospace;">{{ $searchedCode }}</strong>
            </div>

            <div class="verify-actions no-print">
                <a href="javascript:history.back()" class="btn btn-verify-outline">Go Back</a>
            </div>

            <div class="verify-footer">
                Issued by <a href="{{ url('/') }}">TANTRADE</a> - Dar es Salaam International Trade Fair (DITF)
            </div>
        @endif
    </div>
</div>
@endsection