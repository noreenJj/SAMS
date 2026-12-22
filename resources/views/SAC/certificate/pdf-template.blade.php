<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate of Participation</title>
    <style>
        @page { margin: 0; }
        body {
            font-family: 'Times New Roman', serif;
            margin: 0;
            padding: 0;
            background: #fefefe;
        }
        .certificate {
            width: 297mm;
            height: 210mm;
            padding: 20mm;
            box-sizing: border-box;
            border: 8px double #1a5490;
            position: relative;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        }
        .certificate::before {
            content: '';
            position: absolute;
            top: 10mm;
            left: 10mm;
            right: 10mm;
            bottom: 10mm;
            border: 2px solid #c9a227;
            pointer-events: none;
        }
        .header {
            text-align: center;
            padding-bottom: 8mm;
        }
        .logo-section {
            font-size: 14px;
            color: #1a5490;
            letter-spacing: 3px;
            margin-bottom: 5mm;
            font-weight: bold;
        }
        .title {
            font-size: 36px;
            color: #1a5490;
            font-weight: bold;
            letter-spacing: 4px;
            margin: 5mm 0;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 16px;
            color: #666;
            letter-spacing: 2px;
            margin-bottom: 10mm;
        }
        .awarded-to {
            font-size: 14px;
            color: #666;
            text-align: center;
            margin: 8mm 0 3mm 0;
            letter-spacing: 2px;
        }
        .company-name {
            font-size: 28px;
            color: #c9a227;
            font-weight: bold;
            text-align: center;
            margin: 3mm 0;
            font-style: italic;
        }
        .certificate-type {
            font-size: 18px;
            color: #1a5490;
            text-align: center;
            margin: 10mm 0 5mm 0;
            font-weight: bold;
        }
        .body-text {
            font-size: 13px;
            color: #333;
            text-align: center;
            line-height: 1.8;
            margin: 5mm 30mm;
        }
        .footer {
            position: absolute;
            bottom: 20mm;
            left: 20mm;
            right: 20mm;
            display: flex;
            justify-content: space-between;
        }
        .footer-item {
            text-align: center;
            font-size: 11px;
            color: #333;
        }
        .footer-item .line {
            width: 60mm;
            border-top: 1px solid #333;
            margin: 0 auto 3mm auto;
        }
        .certificate-no {
            position: absolute;
            top: 15mm;
            right: 20mm;
            font-size: 10px;
            color: #999;
        }
        .verification-code {
            position: absolute;
            bottom: 15mm;
            right: 20mm;
            font-size: 9px;
            color: #999;
            font-family: monospace;
        }
        .date-issued {
            position: absolute;
            bottom: 15mm;
            left: 20mm;
            font-size: 10px;
            color: #999;
        }
        .seal {
            position: absolute;
            top: 50%;
            right: 30mm;
            transform: translateY(-50%);
            width: 30mm;
            height: 30mm;
            border: 3px solid #c9a227;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            color: #c9a227;
            font-weight: bold;
            text-align: center;
            padding: 3mm;
            background: rgba(201, 162, 39, 0.05);
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="certificate-no">
            Certificate No: {{ $certificate->certificate_number }}
        </div>

        <div class="header">
            <div class="logo-section">
                TANZANIA TRADE DEVELOPMENT AUTHORITY
            </div>
            <div class="title">Certificate</div>
            <div class="subtitle">OF PARTICIPATION</div>
        </div>

        <div class="awarded-to">THIS CERTIFICATE IS PROUDLY PRESENTED TO</div>
        <div class="company-name">{{ $certificate->companyName ?? 'Company Name' }}</div>

        <div class="body-text">
            For the outstanding participation in the
            <strong>{{ $certificate->exhibition_year }} Dar es Salaam International Trade Fair (DITF)</strong>
            held at Mwalimu J.K. Nyerere Trade Fair Grounds, Dar es Salaam, Tanzania.
        </div>

        <div class="certificate-type">
            {{ strtoupper(str_replace('_', ' ', $certificate->certificate_type)) }}
        </div>

        <div class="seal">
            TANTRADE<br>OFFICIAL<br>SEAL
        </div>

        <div class="date-issued">
            Issued: {{ \Carbon\Carbon::parse($certificate->issued_at)->format('d F Y') }}
        </div>

        <div class="verification-code">
            Verify: {{ url('/sac/certificate/verify/' . $certificate->verification_code) }}
        </div>

        <div class="footer">
            <div class="footer-item">
                <div class="line"></div>
                Director General<br>TANTRADE
            </div>
            <div class="footer-item">
                <div class="line"></div>
                Exhibition Coordinator<br>TANTRADE
            </div>
        </div>
    </div>
</body>
</html>