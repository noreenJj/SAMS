<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Print Badges</title>
    <script type="text/javascript" src="https://unpkg.com/qr-code-styling@1.9.2/lib/qr-code-styling.js"></script>
    <style>
        /* ── A4 page setup ─────────────────────────────────────────────── */
        @page { size: A4 portrait; margin: 0; }

        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; background: #e8e8e8; font-family: Arial, sans-serif; }

        body.layout-6 { --grid-rows: 3; --badge-w: 63.33mm; --badge-h: 95mm;  }
        body.layout-4 { --grid-rows: 2; --badge-w: 98.65mm; --badge-h: 148mm; }

        /* ── Sidebar (screen only) ─────────────────────────────────────── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 160px;
            height: 100vh;
            background: #1b1b1b;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 14px;
            padding: 24px 16px;
            z-index: 10;
        }
        .sidebar h4 {
            color: #aaa; font-size: 11px; text-transform: uppercase;
            letter-spacing: 1px; margin: 0 0 6px; text-align: center;
        }
        .btn {
            width: 100%; padding: 12px 10px; border: none; border-radius: 8px;
            font-size: 13px; font-weight: bold; cursor: pointer;
            text-decoration: none; display: block; text-align: center;
            transition: opacity .2s;
        }
        .btn:hover { opacity: .85; }
        /* ── Styled Print button (Uiverse.io by elijahgummer) ─────────── */
        .styled-button {
            position: relative;
            padding: 0.7rem 1.2rem;
            font-size: 0.85rem;
            font-weight: bold;
            color: #ffffff;
            background: linear-gradient(to bottom, #171717, #242424);
            border-radius: 9999px;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,1), 0 10px 20px rgba(0,0,0,0.4);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #292929;
            width: 100%;
        }
        .styled-button::before {
            content: "";
            position: absolute;
            top: -2px; right: -1px; bottom: -1px; left: -1px;
            background: linear-gradient(to bottom, #292929, #000000);
            z-index: -1;
            border-radius: 9999px;
            transition: all 0.2s ease;
        }
        .styled-button:active {
            transform: translateY(2px);
            box-shadow: 0 1px 2px rgba(0,0,0,1), 0 5px 10px rgba(0,0,0,0.4);
        }
        .styled-button .inner-button {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(to bottom, #171717, #242424);
            width: 30px; height: 30px;
            margin-left: 8px;
            border-radius: 50%;
            box-shadow: 0 0 1px rgba(0,0,0,1);
            border: 1px solid #252525;
            transition: all 0.2s ease;
        }
        .styled-button .inner-button::before {
            content: "";
            position: absolute;
            top: -2px; right: -1px; bottom: -1px; left: -1px;
            background: linear-gradient(to bottom, #292929, #000000);
            z-index: -1;
            border-radius: 9999px;
        }
        .styled-button .inner-button .icon {
            filter: drop-shadow(0 10px 20px rgba(26,25,25,0.9)) drop-shadow(0 0 4px rgba(0,0,0,1));
            transition: all 0.4s ease-in-out;
        }
        .styled-button:hover .inner-button .icon {
            filter: drop-shadow(0 10px 20px rgba(50,50,50,1)) drop-shadow(0 0 20px rgba(2,2,2,1));
            transform: rotate(-35deg);
        }
        .btn-back  { background: #444;    color: #fff; font-weight: normal; font-size: 12px; }
        .btn-layout        { background: #2a2a2a; color: #bbb; font-weight: normal; font-size: 12px; }
        .btn-layout.active { background: #13487e; color: #fff; font-weight: bold; }
        .layouts-group { display: flex; gap: 6px; width: 100%; }
        .layouts-group .btn { padding: 10px 6px; }
        .count     { color: #aaa; font-size: 11px; text-align: center; margin-top: 4px; }

        /* ── Sheets area ───────────────────────────────────────────────── */
        .sheets-area {
            margin-left: 160px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }

        .sheet {
            width: 210mm;
            height: 297mm;
            background: white;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            grid-template-rows: repeat(var(--grid-rows, 3), 1fr);
            box-shadow: 0 6px 24px rgba(0,0,0,0.25);
            position: relative;
        }

        .cell {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* ── Badge — keeps 576 × 864.16 aspect (1.5003) ──────────────────
             6-up (2×3) → 63.33 × 95 mm
             4-up (2×2) → 98.65 × 148 mm  (cells are ~105 × 148.5mm)   */
        .badge-wrap {
            position: relative;
            width:  var(--badge-w, 63.33mm);
            height: var(--badge-h, 95mm);
            overflow: visible;
        }

        .badge-bg {
            position: absolute;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            display: block;
        }

        .qr-canvas, .badge-text {
            position: absolute;
            white-space: nowrap;
        }
        .qr-canvas { box-sizing: border-box; background: #fff; border-radius: 6px; padding: 4px; }
        .qr-canvas svg { display: block; width: 100%; height: 100%; }

        .badge-strip { position: absolute; border-radius: 4px; }

        .badge-name {
            font-family: 'Times New Roman', serif;
            font-weight: 700;
            color: #1b1b1b;
            letter-spacing: 0.05em;
            transform: translateX(-50%);
        }

        .badge-company {
            font-family: Arial, sans-serif;
            color: #444444;
            transform: translateX(-50%);
        }

        .badge-group {
            font-family: 'Times New Roman', serif;
            font-weight: 700;
            letter-spacing: 0.06em;
            transform: translate(-50%, -50%);
        }

        /* ── Print rules ───────────────────────────────────────────────── */
        @media print {
            html, body { background: white; }
            .sidebar { display: none !important; }
            .sheets-area { margin: 0; padding: 0; gap: 0; }
            .sheet { box-shadow: none; page-break-after: always; }
            .sheet:last-child { page-break-after: auto; }
        }
    </style>
</head>
@php
    // ── Resolve image paths that work in both environments ───────────
    // Use asset() to honour APP_URL (including /public prefix on the
    // non-standard production nginx setup), then strip host/scheme so
    // the browser loads from whatever origin served the page.
    $bgFront = parse_url(asset('ditf26.png'),      PHP_URL_PATH);
    $bgBack  = parse_url(asset('ditf26-back.png'), PHP_URL_PATH);
@endphp
<body class="layout-{{ $perPage }}">

    {{-- ── Sidebar ──────────────────────────────────────────────────── --}}
    <div class="sidebar">
        <h4>Actions</h4>
        <button class="styled-button" onclick="window.print()">
            Print A4
            <div class="inner-button">
                <svg id="Arrow" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"
                     height="20px" width="20px" class="icon">
                    <defs>
                        <linearGradient y2="100%" x2="100%" y1="0%" x1="0%" id="iconGradient">
                            <stop style="stop-color:#FFFFFF;stop-opacity:1" offset="0%"></stop>
                            <stop style="stop-color:#AAAAAA;stop-opacity:1" offset="100%"></stop>
                        </linearGradient>
                    </defs>
                    <path fill="url(#iconGradient)"
                          d="M4 15a1 1 0 0 0 1 1h19.586l-4.292 4.292a1 1 0 0 0 1.414 1.414l6-6a.99.99 0 0 0 .292-.702V15c0-.13-.026-.26-.078-.382a.99.99 0 0 0-.216-.324l-6-6a1 1 0 0 0-1.414 1.414L24.586 14H5a1 1 0 0 0-1 1z"/>
                </svg>
            </div>
        </button>

        <form action="{{ url()->current() }}" method="POST" class="layouts-group">
            @csrf
            @method('GET')
            {{-- Preserve everything the current request carried (badges=..., badge_id[]=..., etc.) --}}
            @foreach (request()->except(['layout', '_method', '_token']) as $key => $value)
                @if (is_array($value))
                    @foreach ($value as $v)
                        <input type="hidden" name="{{ $key }}[]" value="{{ $v }}"/>
                    @endforeach
                @else
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}"/>
                @endif
            @endforeach

            <button type="submit" name="layout" value="6"
                    class="btn btn-layout {{ $perPage === 6 ? 'active' : '' }}">6-up</button>
            <button type="submit" name="layout" value="4"
                    class="btn btn-layout {{ $perPage === 4 ? 'active' : '' }}">4-up</button>
        </form>

        <a class="btn btn-back" href="javascript:history.back()">← Go Back</a>
        <div class="count">{{ count($badges) }} badge{{ count($badges) === 1 ? '' : 's' }}</div>
    </div>

    {{-- ── Sheets (front + back alternating for duplex) ──────────────── --}}
    <div class="sheets-area">
        @foreach (array_chunk($badges, $perPage) as $page)
            {{-- Front sheet --}}
            <div class="sheet">
                @foreach ($page as $idx => $b)
                    <div class="cell">
                        <div class="badge-wrap front-wrap"
                             data-strip-color="{{ $b['stripColor'] }}">
                            <img class="badge-bg" src="{{ $bgFront }}" alt=""/>
                            <div class="qr-canvas" id="qr-{{ $loop->parent->index }}-{{ $idx }}"></div>
                            <div class="badge-strip"></div>
                            <div class="badge-text badge-name">{{ $b['name'] }}</div>
                            <div class="badge-text badge-company">{{ $b['company'] }}</div>
                            <div class="badge-text badge-group"
                                 style="color: {{ $b['textColor'] }};">{{ $b['group'] }}</div>
                        </div>
                    </div>
                    {{-- Inline script per badge — executes synchronously before
                         the parser reaches the next, so no shared-state race. --}}
                    <script type="text/javascript">
                        new QRCodeStyling({
                            width:  200,
                            height: 200,
                            type:   "svg",
                            data:   "SAMS|{{ $b['id'] }}",
                            dotsOptions:          { color: "#000000", type: "rounded" },
                            cornersSquareOptions: { color: "#000000", type: "extra-rounded" },
                            cornersDotOptions:    { color: "#000000" },
                            backgroundOptions:    { color: "#ffffff" },
                            qrOptions:            { margin: 0 },
                        }).append(document.getElementById("qr-{{ $loop->parent->index }}-{{ $idx }}"));
                    </script>
                @endforeach
                @for ($i = count($page); $i < $perPage; $i++)
                    <div class="cell"></div>
                @endfor
            </div>

            {{-- Back sheet — static; only fill cells whose duplex-mirrored
                 spot has a front (long-edge flip mirrors columns). --}}
            <div class="sheet sheet-back">
                @for ($i = 0; $i < $perPage; $i++)
                    <div class="cell">
                        @if (($i ^ 1) < count($page))
                            <div class="badge-wrap back-wrap">
                                <img class="badge-bg" src="{{ $bgBack }}" alt=""/>
                            </div>
                        @endif
                    </div>
                @endfor
            </div>
        @endforeach
    </div>

    <script>
        // ── SVG coord system (same as /badge_preview) ────────────────────
        // JS only positions/sizes overlays; QR itself is server-rendered
        // to avoid the qr-code-styling library race that made every
        // client-rendered QR scan to the same value.
        const SVG_W = 576, SVG_H = 864.16;
        const QR_X  = 302.5, QR_Y  = 298.46, QR_SIZE = 156.49;
        const QR_SCALE = 1.3;
        const NAME_CX = 379.8,  NAME_BY = 184.31, NAME_FS = 15.65;
        const CO_CX   = 379.8,  CO_BY   = 193.5,  CO_FS   = 8;
        const STRIP_X = 267.89, STRIP_Y = 195.91, STRIP_W = 223.86, STRIP_H = 38.8;
        const GRP_CX  = STRIP_X + STRIP_W / 2;
        const GRP_CY  = STRIP_Y + STRIP_H / 2;
        const GRP_FS  = 21.44;

        function renderBadge(wrap) {
            const bW = wrap.offsetWidth;
            const bH = wrap.offsetHeight;
            const scaleX = bW / SVG_W;
            const scaleY = bH / SVG_H;

            const size    = Math.round(QR_SIZE * scaleX * QR_SCALE);
            const centerX = (QR_X + QR_SIZE / 2) * scaleX;
            const centerY = (QR_Y + QR_SIZE / 2) * scaleY;

            const canvas = wrap.querySelector('.qr-canvas');
            canvas.style.left   = Math.round(centerX - size / 2) + 'px';
            canvas.style.top    = Math.round(centerY - size / 2) + 'px';
            canvas.style.width  = size + 'px';
            canvas.style.height = size + 'px';

            const strip = wrap.querySelector('.badge-strip');
            strip.style.left            = (STRIP_X * scaleX).toFixed(2) + 'px';
            strip.style.top             = (STRIP_Y * scaleY).toFixed(2) + 'px';
            strip.style.width           = (STRIP_W * scaleX).toFixed(2) + 'px';
            strip.style.height          = (STRIP_H * scaleY).toFixed(2) + 'px';
            strip.style.backgroundColor = wrap.dataset.stripColor;

            setText(wrap.querySelector('.badge-name'),    NAME_CX, NAME_BY - NAME_FS, NAME_FS, scaleX, scaleY);
            setText(wrap.querySelector('.badge-company'), CO_CX,   CO_BY   - CO_FS,   CO_FS,   scaleX, scaleY);
            setText(wrap.querySelector('.badge-group'),   GRP_CX,  GRP_CY,            GRP_FS,  scaleX, scaleY);
        }

        function setText(el, cx, cy, fs, scaleX, scaleY) {
            el.style.left     = (cx * scaleX).toFixed(2) + 'px';
            el.style.top      = (cy * scaleY).toFixed(2) + 'px';
            el.style.fontSize = (fs * scaleX).toFixed(2) + 'px';
        }

        window.addEventListener('load', () => {
            document.querySelectorAll('.front-wrap').forEach(renderBadge);
        });
    </script>

</body>
</html>
