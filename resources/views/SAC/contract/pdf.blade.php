<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Contract {{ $contract->version_number }}</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            line-height: 1.6;
            margin: 40px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px double #000;
            padding-bottom: 20px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 18px;
        }
        .header h3 {
            margin: 5px 0;
            font-size: 16px;
        }
        .content {
            margin-bottom: 30px;
            font-size: 12px;
            text-align: justify;
        }
        .signature-section {
            margin-top: 50px;
            padding: 20px;
            border: 3px double #000;
        }
        .signature-section h4 {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .signature-row {
            margin-bottom: 20px;
        }
        .signature-row h5 {
            margin-bottom: 10px;
            font-size: 14px;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }
        .signature-table td {
            padding: 10px;
            vertical-align: bottom;
        }
        .signature-line {
            border-bottom: 2px solid #000;
            padding: 5px 0;
            min-height: 40px;
        }
        .signature-label {
            font-size: 10px;
            color: #666;
            margin-top: 5px;
        }
        .signature-img {
            max-width: 200px;
            max-height: 60px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h3>UNITED REPUBLIC OF TANZANIA</h3>
        <h2>TANZANIA TRADE DEVELOPMENT AUTHORITY (TANTRADE)</h2>
        <h3>DAR ES SALAAM INTERNATIONAL TRADE FAIR (DITF) {{ $contract->exhibition_year }}</h3>
        <h2>PARTICIPATION CONTRACT</h2>
        <p>Version: {{ $contract->version_number }}</p>
    </div>

    <!-- Content -->
    <div class="content">
        @php
            $company = $signature->company ?? \App\Models\companies::find($signature->companyID);
            $user = $signature->user ?? \App\Models\User::find($signature->userID);
            $renderedContent = $contract->renderTemplate($company, $user);
        @endphp
        {!! nl2br($renderedContent) !!}
    </div>

    <!-- Signature Section -->
    <div class="signature-section">
        <h4>SIGNATURES OF BOTH PARTIES</h4>

        <!-- COORDINATOR (TANTRADE) -->
        <div class="signature-row">
            <h5>FOR AND ON BEHALF OF TANTRADE (COORDINATOR):</h5>
            <table class="signature-table">
                <tr>
                    <td width="50%">
                        <div class="signature-line"><strong>{{ $contract->tantrade_signer_name ?? 'TANTRADE OFFICIAL' }}</strong></div>
                        <div class="signature-label">Name</div>
                    </td>
                    <td width="50%">
                        <div class="signature-line"><strong>{{ $contract->tantrade_signer_position ?? 'Director General' }}</strong></div>
                        <div class="signature-label">Position</div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="signature-line">
                            @if($contract->tantrade_signature_data)
                                <img src="{{ $contract->tantrade_signature_data }}" class="signature-img" alt="TanTrade Signature">
                            @else
                                <span style="color: #999;">Not signed</span>
                            @endif
                        </div>
                        <div class="signature-label">Signature</div>
                    </td>
                    <td>
                        <div class="signature-line"><strong>{{ $contract->tantrade_signed_at ? $contract->tantrade_signed_at->format('d M Y') : 'N/A' }}</strong></div>
                        <div class="signature-label">Date</div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- PARTICIPANT (EXHIBITOR) -->
        <div class="signature-row">
            <h5>FOR AND ON BEHALF OF EXHIBITOR:</h5>
            <table class="signature-table">
                <tr>
                    <td width="50%">
                        <div class="signature-line"><strong>{{ $signature->signer_name ?? 'N/A' }}</strong></div>
                        <div class="signature-label">Name</div>
                    </td>
                    <td width="50%">
                        <div class="signature-line"><strong>{{ $signature->signer_position ?? 'N/A' }}</strong></div>
                        <div class="signature-label">Position</div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="signature-line">
                            @if($signature->signature_data)
                                <img src="{{ $signature->signature_data }}" class="signature-img" alt="Exhibitor Signature">
                            @else
                                <span style="color: #999;">No signature</span>
                            @endif
                        </div>
                        <div class="signature-label">Signature</div>
                    </td>
                    <td>
                        <div class="signature-line"><strong>{{ $signature->accepted_at ? $signature->accepted_at->format('d M Y') : 'N/A' }}</strong></div>
                        <div class="signature-label">Date</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>This contract was issued by the SAMS System - TanTrade</p>
        <p>This contract is valid only with the official TanTrade seal</p>
    </div>
</body>
</html>