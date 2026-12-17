<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>QR Codes — DITF Waypoints</title>
    <style>
        @page { size: A4; margin: 10mm; }
        * { box-sizing: border-box; }
        body { font-family: Helvetica, Arial, sans-serif; margin: 0; padding: 0; }
        .no-print { text-align: center; padding: 10px; background: #1e3a8a; color: #fff; }
        .no-print button {
            padding: 10px 20px; background: #c9a227; color: #fff;
            border: none; border-radius: 6px; font-weight: 600;
            cursor: pointer; font-size: 14px;
        }
        .no-print button:hover { background: #b08f1f; }
        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8mm;
            padding: 10mm;
        }
        .qr-card {
            border: 2px solid #1e3a8a;
            border-radius: 8px;
            padding: 5mm;
            text-align: center;
            page-break-inside: avoid;
            background: #fff;
        }
        .qr-card .code {
            font-size: 20pt;
            font-weight: 900;
            color: #1e3a8a;
            margin-bottom: 2mm;
            font-family: 'Courier New', monospace;
        }
        .qr-card .name {
            font-size: 9pt;
            color: #374151;
            margin-bottom: 3mm;
            min-height: 12mm;
            line-height: 1.3;
        }
        .qr-card img {
            width: 45mm;
            height: 45mm;
            margin: 2mm auto;
            display: block;
        }
        .qr-card .type {
            display: inline-block;
            background: #1e3a8a;
            color: #fff;
            padding: 1mm 4mm;
            border-radius: 10px;
            font-size: 7pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5pt;
        }
        .qr-card .type.gate { background: #dc2626; }
        .qr-card .type.junction { background: #6b7280; }
        .qr-card .type.hall { background: #7c3aed; }
        .qr-card .type.landmark { background: #059669; }
        .qr-card .type.facility { background: #ea580c; }
        .qr-card .hint {
            font-size: 7pt;
            color: #9ca3af;
            margin-top: 3mm;
            font-style: italic;
        }
        @media print {
            .no-print { display: none !important; }
            .grid { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <p style="margin:0 0 10px;font-size:14px;">🖨️ QR Codes — {{ count($qrs) }} waypoints. Bonyeza kuchapisha.</p>
        <button onclick="window.print()">🖨️ Print A4</button>
        <button onclick="window.close()" style="background:#6b7280;">✕ Close</button>
    </div>

    <div class="grid">
        @foreach($qrs as $qr)
            <div class="qr-card">
                <div class="code">{{ $qr['waypoint']->code }}</div>
                <div class="name">{{ $qr['waypoint']->name }}</div>
                <img src="data:image/svg+xml;base64,{{ $qr['qr_svg'] }}" alt="QR {{ $qr['waypoint']->code }}">
                <div class="type {{ $qr['waypoint']->type }}">{{ $qr['waypoint']->type }}</div>
                <div class="hint">Scan to navigate</div>
            </div>
        @endforeach
    </div>
</body>
</html>