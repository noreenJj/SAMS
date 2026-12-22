<x-app-layout>
    <title>{{ env('APP_NAME') }} | Space Occupancy</title>

    <style>
        .occ { --occ-ink:#1c2333; --occ-muted:#5d6678; --occ-rule:#e2e6ee; --occ-tint:#f5f7fb;
               --occ-booked:#1f5fbf; --occ-booked-bg:#eef4fd; --occ-free:#1a7f4b; --occ-free-bg:#ecf8f1;
               --occ-closed:#6b7280; --occ-closed-bg:#f1f2f5; --occ-due:#b42318; --occ-due-bg:#fdecea;
               --occ-part:#a15c07; --occ-part-bg:#fef4e4; color:var(--occ-ink); }
        .occ a { color:inherit; }
        .occ a:hover { text-decoration:underline; }

        .occ-head { display:flex; flex-wrap:wrap; align-items:flex-end; justify-content:space-between; gap:12px 24px; margin-bottom:16px; }
        .occ-head h1 { font-size:22px; font-weight:700; margin:0 0 2px; }
        .occ-head p { margin:0; color:var(--occ-muted); }
        .occ-meter { min-width:240px; flex:0 1 320px; }
        .occ-meter__label { display:flex; justify-content:space-between; font-size:12px; color:var(--occ-muted); margin-bottom:4px; }
        .occ-meter__label b { color:var(--occ-ink); font-size:14px; }
        .occ-bar { height:8px; border-radius:6px; background:var(--occ-rule); overflow:hidden; }
        .occ-bar i { display:block; height:100%; background:var(--occ-booked); border-radius:6px; }

        .occ-tiles { display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:10px; margin-bottom:14px; }
        .occ-tile { text-align:left; background:#fff; border:1px solid var(--occ-rule); border-top:3px solid var(--tile, #14284b);
                    border-radius:8px; padding:10px 14px; cursor:pointer; transition:box-shadow .15s, background .15s; }
        .occ-tile:hover { box-shadow:0 4px 14px rgba(20,40,75,.1); }
        .occ-tile[aria-pressed="true"] { background:var(--tile-bg, #eef1f7); box-shadow:inset 0 0 0 1px var(--tile, #14284b); }
        .occ-tile b { display:block; font-size:24px; line-height:1.2; font-weight:700; }
        .occ-tile span { font-size:12.5px; color:var(--occ-muted); }
        .occ-tile small { display:block; font-size:11.5px; color:var(--occ-muted); margin-top:2px; }

        .occ-toolbar { position:sticky; top:0; z-index:20; display:flex; flex-wrap:wrap; gap:8px 10px; align-items:center;
                       background:#fff; border:1px solid var(--occ-rule); border-radius:8px; padding:8px 10px; margin-bottom:16px; }
        .occ-toolbar input, .occ-toolbar select { height:36px; border:1px solid #cfd5e1; border-radius:6px; padding:0 10px; background:#fff; color:var(--occ-ink); }
        .occ-toolbar input { flex:1 1 280px; min-width:0; }
        .occ-toolbar select { flex:0 1 240px; min-width:0; }
        .occ-toolbar input:focus, .occ-toolbar select:focus { outline:2px solid var(--occ-booked); outline-offset:-1px; }
        .occ-count { color:var(--occ-muted); font-size:12.5px; white-space:nowrap; margin-left:auto; }
        .occ-link { background:none; border:0; padding:4px 6px; color:var(--occ-booked); font-size:12.5px; cursor:pointer; white-space:nowrap; }
        .occ-link:hover { text-decoration:underline; }

        .occ-cat { margin-bottom:22px; }
        .occ-cat__head { display:flex; flex-wrap:wrap; align-items:baseline; gap:4px 12px; border-bottom:2px solid #14284b; padding-bottom:6px; margin-bottom:12px; }
        .occ-cat__head h2 { font-size:16px; font-weight:700; margin:0; }
        .occ-cat__head span { font-size:12.5px; color:var(--occ-muted); }

        .occ-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(230px, 1fr)); gap:8px; }

        .occ-unit { background:#fff; border:1px solid var(--occ-rule); border-left:4px solid var(--occ-closed);
                    border-radius:6px; padding:8px 10px; font-size:12.5px; line-height:1.4; min-width:0; }
        .occ-unit[data-state="booked"] { border-left-color:var(--occ-booked); }
        .occ-unit[data-state="free"] { border-left-color:var(--occ-free); background:var(--occ-free-bg); }
        .occ-unit[data-state="closed"] { background:var(--occ-closed-bg); }
        .occ-unit[hidden], .occ-pav[hidden], .occ-cat[hidden], .occ-grid[hidden] { display:none; }
        .occ-unit__top { display:flex; justify-content:space-between; align-items:baseline; gap:8px; }
        .occ-unit__no { font-weight:700; font-size:13px; overflow-wrap:anywhere; }
        .occ-unit__size { color:var(--occ-muted); font-size:11.5px; white-space:nowrap; }
        .occ-who { margin-top:4px; }
        .occ-who + .occ-who { border-top:1px dashed var(--occ-rule); margin-top:6px; padding-top:6px; }
        .occ-who__name { display:block; font-weight:600; overflow-wrap:anywhere; }
        .occ-who__meta { display:block; color:var(--occ-muted); font-size:11.5px; overflow-wrap:anywhere; }
        .occ-who__money { display:flex; flex-wrap:wrap; align-items:center; gap:4px 6px; margin-top:4px; }
        .occ-note { display:block; color:var(--occ-muted); font-size:11.5px; margin-top:3px; overflow-wrap:anywhere; }
        .occ-note--clamp { display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
        .occ-pill { display:inline-block; padding:0 6px; border-radius:10px; font-size:11px; font-weight:600; line-height:17px; white-space:nowrap; }
        .occ-pill.paid { background:var(--occ-free-bg); color:var(--occ-free); }
        .occ-pill.partial { background:var(--occ-part-bg); color:var(--occ-part); }
        .occ-pill.unpaid, .occ-pill.warn { background:var(--occ-due-bg); color:var(--occ-due); }
        .occ-pill.none { background:var(--occ-closed-bg); color:var(--occ-closed); }
        .occ-pill.move { background:var(--occ-part-bg); color:var(--occ-part); }
        .occ-state { font-weight:600; margin-top:4px; }
        .occ-unit[data-state="free"] .occ-state { color:var(--occ-free); }
        .occ-unit[data-state="closed"] .occ-state { color:var(--occ-closed); }

        .occ-pav { background:#fff; border:1px solid var(--occ-rule); border-radius:8px; margin-bottom:8px; }
        .occ-pav > summary { display:grid; grid-template-columns:minmax(0, 1fr) minmax(90px, 200px) auto; gap:4px 14px; align-items:center;
                             padding:10px 14px; cursor:pointer; list-style:none; }
        .occ-pav > summary::-webkit-details-marker { display:none; }
        .occ-pav > summary:hover { background:var(--occ-tint); border-radius:8px; }
        .occ-pav__name { font-weight:700; overflow-wrap:anywhere; }
        .occ-pav__name::before { content:"\25B8"; display:inline-block; width:14px; color:var(--occ-muted); }
        .occ-pav[open] .occ-pav__name::before { content:"\25BE"; }
        .occ-pav__stat { font-size:12.5px; color:var(--occ-muted); white-space:nowrap; text-align:right; }
        .occ-pav__body { padding:0 14px 12px; }
        .occ-sub { font-size:13px; font-weight:600; color:var(--occ-muted); margin:0 0 8px; }
        .occ-sub + .occ-grid { margin-bottom:14px; }

        .occ-empty { text-align:center; color:var(--occ-muted); padding:40px 16px; background:#fff; border:1px dashed #cfd5e1; border-radius:8px; }

        @media (max-width: 640px) {
            .occ-pav > summary { grid-template-columns:minmax(0, 1fr); }
            .occ-pav__stat { text-align:left; white-space:normal; }
            .occ-count { margin-left:0; }
        }
    </style>

    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class="icon-home position-left"></i> Home</a></li>
                <li class="active">Space Occupancy</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    @php
        $bookable = $totals['booked'] + $totals['free'];
        $percent = $bookable ? round($totals['booked'] / $bookable * 100) : 0;
    @endphp

    <div class="content occ" id="occ">
        <div class="occ-head">
            <div>
                <h1>Space Occupancy</h1>
                <p>{{ $event->event_name }}</p>
            </div>
            <div class="occ-meter">
                <div class="occ-meter__label">
                    <span>Booked of all open spaces</span>
                    <b>{{ $percent }}%</b>
                </div>
                <div class="occ-bar"><i style="width:{{ $percent }}%"></i></div>
            </div>
        </div>

        <div class="occ-tiles" role="group" aria-label="Filter by status">
            <button type="button" class="occ-tile" data-filter="all" aria-pressed="true">
                <b>{{ number_format($totals['total']) }}</b><span>All spaces</span>
            </button>
            <button type="button" class="occ-tile" data-filter="booked" aria-pressed="false" style="--tile:var(--occ-booked);--tile-bg:var(--occ-booked-bg)">
                <b>{{ number_format($totals['booked']) }}</b><span>Booked</span>
                <small>{{ number_format($exhibitors) }} {{ \Illuminate\Support\Str::plural('exhibitor', $exhibitors) }}</small>
            </button>
            <button type="button" class="occ-tile" data-filter="free" aria-pressed="false" style="--tile:var(--occ-free);--tile-bg:var(--occ-free-bg)">
                <b>{{ number_format($totals['free']) }}</b><span>Free to book</span>
                <small>{{ number_format($totals['free_size'], 1) }} m&sup2; in total</small>
            </button>
            <button type="button" class="occ-tile" data-filter="due" aria-pressed="false" style="--tile:var(--occ-due);--tile-bg:var(--occ-due-bg)">
                <b>{{ number_format($totals['due']) }}</b><span>Balance due</span>
                @foreach ($balances as $currency => $amount)
                    <small>{{ number_format($amount, 2) }} {{ $currency }}</small>
                @endforeach
            </button>
            <button type="button" class="occ-tile" data-filter="closed" aria-pressed="false" style="--tile:var(--occ-closed);--tile-bg:var(--occ-closed-bg)">
                <b>{{ number_format($totals['closed']) }}</b><span>Not open for booking</span>
            </button>
        </div>

        <div class="occ-toolbar">
            <input type="search" id="occ-search" placeholder="Search company, registration no., phone, invoice, booth, pavilion or street" aria-label="Search spaces">
            <select id="occ-category" aria-label="Filter by category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category['slug'] }}">{{ $category['name'] }}</option>
                @endforeach
            </select>
            <button type="button" class="occ-link" id="occ-toggle">Expand all</button>
            <a class="btn btn-default btn-sm" id="occ-export" href="{{ route('space_occupancy.export') }}">Download Excel</a>
            <span class="occ-count" id="occ-count" aria-live="polite"></span>
        </div>

        @foreach ($categories as $category)
            <section class="occ-cat" data-category="{{ $category['slug'] }}">
                <div class="occ-cat__head">
                    <h2>{{ $category['name'] }}</h2>
                    <span>{{ number_format($category['counts']['booked']) }} booked, {{ number_format($category['counts']['free']) }} free ({{ number_format($category['counts']['free_size'], 1) }} m&sup2;), {{ number_format($category['counts']['total']) }} in total</span>
                </div>

                @if ($category['whole']->isNotEmpty())
                    <div class="occ-grid" data-group>
                        @foreach ($category['whole'] as $pavilion)
                            @include('booking.partials.occupancy-unit', ['unit' => $pavilion['units'][0]])
                        @endforeach
                    </div>
                @endif

                @if ($category['whole']->isNotEmpty() && $category['shared']->isNotEmpty())
                    <div style="height:10px"></div>
                @endif

                @foreach ($category['shared'] as $pavilion)
                    @php
                        $open = $pavilion['counts']['booked'] + $pavilion['counts']['free'];
                        $share = $open ? round($pavilion['counts']['booked'] / $open * 100) : 0;
                    @endphp
                    <details class="occ-pav" data-group>
                        <summary>
                            <span class="occ-pav__name">{{ $pavilion['name'] }}</span>
                            <span class="occ-pav__meter occ-bar" title="{{ $share }}% of open booths booked"><i style="width:{{ $share }}%"></i></span>
                            <span class="occ-pav__stat">{{ $pavilion['counts']['booked'] }} booked, {{ $pavilion['counts']['free'] }} free{{ $pavilion['counts']['closed'] ? ', '.$pavilion['counts']['closed'].' not open' : '' }}</span>
                        </summary>
                        <div class="occ-pav__body">
                            <div class="occ-grid">
                                @foreach ($pavilion['units'] as $unit)
                                    @include('booking.partials.occupancy-unit', ['unit' => $unit])
                                @endforeach
                            </div>
                        </div>
                    </details>
                @endforeach
            </section>
        @endforeach

        <div class="occ-empty" id="occ-empty" hidden>
            No spaces match. Clear the search or choose another status.
        </div>
    </div>

    <script>
        (function () {
            var root = document.getElementById('occ');
            var search = document.getElementById('occ-search');
            var category = document.getElementById('occ-category');
            var count = document.getElementById('occ-count');
            var empty = document.getElementById('occ-empty');
            var toggle = document.getElementById('occ-toggle');
            var exportLink = document.getElementById('occ-export');
            var exportUrl = exportLink.getAttribute('href');
            var tiles = root.querySelectorAll('.occ-tile');
            var sections = root.querySelectorAll('.occ-cat');
            var units = root.querySelectorAll('.occ-unit');
            var filter = 'all';
            var timer;

            function matchesFilter(unit) {
                if (filter === 'all') { return true; }
                if (filter === 'due') { return unit.dataset.due === '1'; }
                return unit.dataset.state === filter;
            }

            function apply() {
                var terms = search.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
                var narrowed = terms.length > 0 || filter !== 'all';
                var shown = 0;

                units.forEach(function (unit) {
                    var text = unit.dataset.search;
                    var visible = matchesFilter(unit) && terms.every(function (term) { return text.indexOf(term) !== -1; });
                    unit.hidden = !visible;
                });

                sections.forEach(function (section) {
                    var inCategory = !category.value || section.dataset.category === category.value;
                    var anyInSection = false;

                    section.querySelectorAll('[data-group]').forEach(function (group) {
                        var any = group.querySelector('.occ-unit:not([hidden])') !== null;
                        group.hidden = !any;
                        if (group.tagName === 'DETAILS' && narrowed) { group.open = any; }
                        anyInSection = anyInSection || any;
                    });

                    section.hidden = !(inCategory && anyInSection);
                    if (!section.hidden) { shown += section.querySelectorAll('.occ-unit:not([hidden])').length; }
                });

                empty.hidden = shown > 0;
                count.textContent = shown.toLocaleString() + (shown === 1 ? ' space' : ' spaces');
                exportLink.href = exportUrl + '?' + new URLSearchParams({ status: filter, category: category.value, q: search.value.trim() }).toString();
            }

            tiles.forEach(function (tile) {
                tile.addEventListener('click', function () {
                    filter = tile.dataset.filter;
                    tiles.forEach(function (other) { other.setAttribute('aria-pressed', other === tile ? 'true' : 'false'); });
                    apply();
                });
            });

            search.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(apply, 150);
            });
            category.addEventListener('change', apply);

            toggle.addEventListener('click', function () {
                var expand = toggle.textContent === 'Expand all';
                root.querySelectorAll('details.occ-pav').forEach(function (pavilion) {
                    if (!pavilion.hidden) { pavilion.open = expand; }
                });
                toggle.textContent = expand ? 'Collapse all' : 'Expand all';
            });

            apply();
        })();
    </script>
</x-app-layout>
