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

        /* ── Sidebar — offer-card style (Uiverse.io) ─────────────────── */
        :root {
            --sb-bg:          #0b0c10;
            --sb-bg-light:    #12141a;
            --sb-bg-hover:    #1a1c23;
            --sb-border:      rgba(255,255,255,0.05);
            --sb-border-hover:rgba(255,255,255,0.1);
            --sb-text:        #ffffff;
            --sb-text-dim:    #9496a8;
            --sb-accent:      #8b5cf6;
            --sb-accent-rgb:  139,92,246;
            --sb-accent-bg:   #1f143d;
        }
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 220px;
            height: 100vh;
            background: var(--sb-bg);
            border-right: 1px solid var(--sb-border);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0;
            padding: 0;
            z-index: 10;
            font-family: 'Inter','Segoe UI',Roboto,sans-serif;
            color: var(--sb-text);
            overflow: hidden;
        }
        .sidebar::before {
            content: "";
            position: absolute;
            top: 50%; transform: translateY(-50%);
            left: -40px;
            width: 60px; height: 50%;
            background: var(--sb-accent);
            filter: blur(60px);
            opacity: 0.12;
            pointer-events: none;
        }
        .sidebar > * { position: relative; z-index: 1; }

        .sidebar-inner {
            width: 100%;
            padding: 1.6em 1.2em;
            display: flex;
            flex-direction: column;
            gap: 1.6em;
        }

        /* Header */
        .sb-header { text-align: center; }
        .sb-title {
            margin: 0 0 0.25em;
            font-size: 1.15em;
            font-weight: 600;
        }
        .sb-subtitle {
            margin: 0;
            font-size: 0.78em;
            color: var(--sb-text-dim);
            line-height: 1.4;
        }

        /* Progress dots */
        .sb-progress {
            display: flex;
            justify-content: center;
            gap: 0.4em;
        }
        .sb-dot {
            width: 2em; height: 0.22em;
            background: rgba(255,255,255,0.12);
            border-radius: 1em;
        }
        .sb-dot--active {
            background: var(--sb-accent);
            box-shadow: 0 0 10px rgba(var(--sb-accent-rgb),0.5);
        }

        /* Layout option cards */
        .sb-options {
            display: flex;
            flex-direction: column;
            gap: 0.6em;
            width: 100%;
        }
        .sb-option { cursor: pointer; display: block; user-select: none; position: relative; }
        .sb-option input { position: absolute; opacity: 0; width: 0; height: 0; }
        .sb-option-content {
            display: flex;
            align-items: center;
            padding: 0.7em 1em;
            background: var(--sb-bg-light);
            border: 1px solid var(--sb-border);
            border-radius: 16px;
            transition: all 0.25s ease;
        }
        .sb-option input:hover  + .sb-option-content { background: var(--sb-bg-hover); border-color: var(--sb-border-hover); }
        .sb-option input:active + .sb-option-content { transform: scale(0.98); }
        .sb-option input:checked + .sb-option-content {
            border-color: rgba(var(--sb-accent-rgb),0.4);
            background: rgba(var(--sb-accent-rgb),0.1);
        }
        .sb-option-icon {
            width: 2.4em; height: 2.4em;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--sb-accent-bg);
            color: var(--sb-accent);
            margin-right: 0.9em;
            flex-shrink: 0;
        }
        .sb-option-icon svg { width: 1.1em; height: 1.1em; }
        .sb-option-text { flex-grow: 1; display: flex; flex-direction: column; gap: 0.15em; }
        .sb-option-title { font-weight: 500; font-size: 0.88em; }
        .sb-option-desc  { font-size: 0.72em; color: var(--sb-text-dim); }
        .sb-option-arrow {
            width: 1.8em; height: 1.8em;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sb-text-dim);
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        .sb-option-arrow svg { width: 0.9em; height: 0.9em; }
        .sb-option input:checked + .sb-option-content .sb-option-arrow,
        .sb-option input:hover   + .sb-option-content .sb-option-arrow {
            background: rgba(255,255,255,0.08);
            color: var(--sb-text);
        }

        /* Print button (elijahgummer styled-button) */
        .styled-button {
            position: relative;
            padding: 0.65rem 1.1rem;
            font-size: 0.82rem;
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
            font-family: inherit;
        }
        .styled-button::before {
            content: "";
            position: absolute;
            top: -2px; right: -1px; bottom: -1px; left: -1px;
            background: linear-gradient(to bottom, #292929, #000000);
            z-index: -1;
            border-radius: 9999px;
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
            width: 28px; height: 28px;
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

        /* Footer buttons (back) */
        .sb-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }
        .sb-btn {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.05);
            color: var(--sb-text-dim);
            padding: 0.45em 0.9em 0.45em 0.45em;
            border-radius: 2em;
            font-size: 0.78em;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5em;
            transition: all 0.3s ease;
            font-family: inherit;
            text-decoration: none;
        }
        .sb-btn:hover { background: rgba(255,255,255,0.05); color: var(--sb-text); }
        .sb-btn:active { transform: scale(0.96); }
        .sb-btn-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.08);
            width: 1.8em; height: 1.8em;
            border-radius: 8px;
        }
        .sb-btn-icon svg { width: 0.9em; height: 0.9em; }
        .sb-count {
            color: var(--sb-text-dim);
            font-size: 0.72em;
            text-align: center;
        }

        /* ── Sheets area ───────────────────────────────────────────────── */
        .sheets-area {
            margin-left: 220px;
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

        /* ── Print-mode visibility ─────────────────────────────────────── */
        body.mode-front .sheet-back { display: none !important; }
        body.mode-back  .sheet-front { display: none !important; }

        /* ── Print rules ───────────────────────────────────────────────── */
        @media print {
            html, body { background: white; }
            .sidebar { display: none !important; }
            .sheets-area { margin: 0; padding: 0; gap: 0; }
            .sheet { box-shadow: none; page-break-after: always; }
            .sheet:last-child { page-break-after: auto; }
            body.mode-front .sheet-back { display: none !important; }
            body.mode-back  .sheet-front { display: none !important; }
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
        <div class="sidebar-inner">
            {{-- Progress dots --}}
            <div class="sb-progress">
                <div class="sb-dot sb-dot--active"></div>
                <div class="sb-dot {{ $perPage === 4 ? 'sb-dot--active' : '' }}"></div>
                <div class="sb-dot"></div>
            </div>

            {{-- Header --}}
            <div class="sb-header">
                <div class="sb-title">Print Badges</div>
                <div class="sb-subtitle">{{ count($badges) }} badge{{ count($badges) === 1 ? '' : 's' }} ready to print on A4</div>
            </div>

            {{-- Layout options --}}
            <form action="{{ url()->current() }}" method="POST" class="sb-options">
                @csrf
                @method('GET')
                @foreach (request()->except(['layout', '_method', '_token']) as $key => $value)
                    @if (is_array($value))
                        @foreach ($value as $v)
                            <input type="hidden" name="{{ $key }}[]" value="{{ $v }}"/>
                        @endforeach
                    @else
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}"/>
                    @endif
                @endforeach

                <label class="sb-option">
                    <input type="radio" name="layout" value="6"
                           {{ $perPage === 6 ? 'checked' : '' }}
                           onchange="this.form.submit()"/>
                    <div class="sb-option-content">
                        <div class="sb-option-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                            </svg>
                        </div>
                        <div class="sb-option-text">
                            <span class="sb-option-title">6 per page</span>
                            <span class="sb-option-desc">2 &times; 3 grid layout</span>
                        </div>
                        <div class="sb-option-arrow">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </div>
                    </div>
                </label>

                <label class="sb-option">
                    <input type="radio" name="layout" value="4"
                           {{ $perPage === 4 ? 'checked' : '' }}
                           onchange="this.form.submit()"/>
                    <div class="sb-option-content">
                        <div class="sb-option-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="8" height="8"></rect>
                                <rect x="13" y="3" width="8" height="8"></rect>
                                <rect x="3" y="13" width="8" height="8"></rect>
                                <rect x="13" y="13" width="8" height="8"></rect>
                            </svg>
                        </div>
                        <div class="sb-option-text">
                            <span class="sb-option-title">4 per page</span>
                            <span class="sb-option-desc">2 &times; 2 larger badges</span>
                        </div>
                        <div class="sb-option-arrow">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </div>
                    </div>
                </label>
            </form>

            {{-- Print mode (front/back/both) — JS only, no reload --}}
            <div class="sb-options">
                <label class="sb-option">
                    <input type="radio" name="print-mode" value="both" checked
                           onchange="setPrintMode('both')"/>
                    <div class="sb-option-content">
                        <div class="sb-option-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="18" rx="2"></rect>
                                <line x1="12" y1="3" x2="12" y2="21"></line>
                            </svg>
                        </div>
                        <div class="sb-option-text">
                            <span class="sb-option-title">Both sides</span>
                            <span class="sb-option-desc">Front + back (duplex)</span>
                        </div>
                        <div class="sb-option-arrow">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </div>
                    </div>
                </label>

                <label class="sb-option">
                    <input type="radio" name="print-mode" value="front"
                           onchange="setPrintMode('front')"/>
                    <div class="sb-option-content">
                        <div class="sb-option-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="3" width="16" height="18" rx="2"></rect>
                                <line x1="8" y1="7" x2="16" y2="7"></line>
                                <line x1="8" y1="11" x2="14" y2="11"></line>
                            </svg>
                        </div>
                        <div class="sb-option-text">
                            <span class="sb-option-title">Front only</span>
                            <span class="sb-option-desc">Badge face side</span>
                        </div>
                        <div class="sb-option-arrow">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </div>
                    </div>
                </label>

                <label class="sb-option">
                    <input type="radio" name="print-mode" value="back"
                           onchange="setPrintMode('back')"/>
                    <div class="sb-option-content">
                        <div class="sb-option-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="3" width="16" height="18" rx="2"></rect>
                                <circle cx="12" cy="12" r="4"></circle>
                            </svg>
                        </div>
                        <div class="sb-option-text">
                            <span class="sb-option-title">Back only</span>
                            <span class="sb-option-desc">Logo / info side</span>
                        </div>
                        <div class="sb-option-arrow">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </div>
                    </div>
                </label>
            </div>

            {{-- Print button --}}
            <button class="styled-button" onclick="window.print()">
                Print A4
                <div class="inner-button">
                    <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"
                         height="18px" width="18px" class="icon">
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

            {{-- Footer --}}
            <div class="sb-footer">
                <a class="sb-btn" href="javascript:history.back()">
                    <span class="sb-btn-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 18l-6-6 6-6"></path>
                        </svg>
                    </span>
                    Back
                </a>
                <div class="sb-count">{{ count($badges) }} badge{{ count($badges) === 1 ? '' : 's' }}</div>
            </div>
        </div>
    </div>

    {{-- ── Sheets (front + back alternating for duplex) ──────────────── --}}
    <div class="sheets-area">
        @foreach (array_chunk($badges, $perPage) as $page)
            {{-- Front sheet --}}
            <div class="sheet sheet-front">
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

        function setPrintMode(mode) {
            document.body.classList.remove('mode-front', 'mode-back');
            if (mode !== 'both') document.body.classList.add('mode-' + mode);
        }

        window.addEventListener('load', () => {
            document.querySelectorAll('.front-wrap').forEach(renderBadge);
        });
    </script>

</body>
</html>
