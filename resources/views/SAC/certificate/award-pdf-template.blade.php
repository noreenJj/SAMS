<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate of Award</title>
    <style>
        body { font-family: 'Times New Roman', serif; margin: 0; padding: 20mm; background: #fefefe; }
        .certificate { width: 257mm; height: 170mm; padding: 15mm; border: 8px double #c9a227; box-sizing: border-box; position: relative; }
        .title { font-size: 42px; color: #c9a227; text-align: center; font-weight: bold; letter-spacing: 5px; margin: 5mm 0; }
        .subtitle { font-size: 18px; color: #666; text-align: center; letter-spacing: 3px; }
        .company-name { font-size: 32px; color: #1a5490; text-align: center; font-style: italic; margin: 8mm 0; font-weight: bold; }
        .award-name { font-size: 24px; color: #333; text-align: center; margin: 5mm 0; }
        .award-position { font-size: 20px; color: #c9a227; text-align: center; font-weight: bold; margin: 3mm 0; }
        .award-description { font-size: 13px; color: #666; text-align: center; margin: 5mm 30mm; line-height: 1.6; }
        .footer { position: absolute; bottom: 15mm; left: 15mm; right: 15mm; display: flex; justify-content: space-around; }
        .footer-item { text-align: center; font-size: 11px; color: #333; }
        .footer-item .line { width: 50mm; border-top: 1px solid #333; margin: 0 auto 3mm auto; }
        .date-issued { position: absolute; bottom: 10mm; left: 15mm; font-size: 10px; color: #666; }
        .cert-no { position: absolute; top: 10mm; right: 15mm; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="cert-no">{{ $award->award_id }}</div>
        <div class="title">AWARD</div>
        <div class="subtitle">OF EXCELLENCE</div>
        <div class="company-name">{{ $award->companyName ?? 'Company Name' }}</div>
        <div class="award-name">{{ $award->award_name }}</div>
        @if($award->award_position)
            <div class="award-position">{{ $award->award_position }}</div>
        @endif
        @if($award->award_description)
            <div class="award-description">{{ $award->award_description }}</div>
        @endif
        <div class="date-issued">
            Awarded: {{ \Carbon\Carbon::parse($award->created_at)->format('d F Y') }}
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