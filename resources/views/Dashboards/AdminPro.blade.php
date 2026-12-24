{{-- ═══════════════ ADMIN DASHBOARD ═══════════════ --}}
{{-- KPI --}}
<div class="row">
    <div class="col-md-3"><div class="kpi-card kpi-blue"><i class="icon-office icon"></i><div class="val">{{ number_format($companies ?? 0) }}</div><div class="lbl">Companies</div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-header"><i class="icon-calendar icon"></i><div class="val">{{ number_format($total_events ?? 0) }}</div><div class="lbl">Events</div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-primary"><i class="icon-stack icon"></i><div class="val">{{ number_format($sectorCount ?? 0) }}</div><div class="lbl">Sectors</div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-info"><i class="icon-users icon"></i><div class="val">{{ number_format($allExhibitors ?? 0) }}</div><div class="lbl">Exhibitors</div></div></div>
</div>

{{-- LIVE STATS --}}
<div class="panel panel-flat" style="margin-top: 15px;">
    <div class="panel-heading"><h5 class="panel-title"><i class="icon-pulse2"></i> Live System Stats</h5></div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-3 col-sm-6" style="margin-bottom: 10px;"><div class="stat-tile"><div class="val">{{ number_format($liveStats['booths_total'] ?? 0) }}</div><div class="lbl">Total Booths</div></div></div>
        </div>
    </div>
</div>

{{-- CHARTS --}}
<div class="row" style="margin-top: 15px;">
    <div class="col-md-7">
        <div class="panel panel-flat">
            <div class="panel-heading"><h5 class="panel-title"><i class="icon-stats-bars2"></i> Exhibitors per Event</h5></div>
            <div class="panel-body"><div class="chart-container"><canvas id="eventsChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="panel panel-flat">
            <div class="panel-heading"><h5 class="panel-title"><i class="icon-pie-chart2"></i> Companies by Sector</h5></div>
            <div class="panel-body"><div class="chart-container"><canvas id="sectorsChart"></canvas></div></div>
        </div>
    </div>
</div>

{{-- FINANCE --}}
<div class="row" style="margin-top: 15px;">
    <div class="col-md-6">
        <div class="panel panel-flat">
            <div class="panel-heading"><h5 class="panel-title"><i class="icon-coin-dollar"></i> Revenue TZS</h5></div>
            <div class="panel-body">
                <table class="table table-condensed" style="margin: 0;">
                    <tr><td>Expected</td><td class="text-right"><strong>{{ number_format($expected_tzs ?? 0) }} TZS</strong></td></tr>
                    <tr><td>Paid</td><td class="text-right"><strong class="text-success">{{ number_format($amount_paid_tzs ?? 0) }} TZS</strong></td></tr>
                    <tr><td>Total Invoices</td><td class="text-right"><strong>{{ number_format($total_invoices ?? 0) }}</strong></td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel panel-flat">
            <div class="panel-heading"><h5 class="panel-title"><i class="icon-coin-dollar"></i> Revenue USD</h5></div>
            <div class="panel-body">
                <table class="table table-condensed" style="margin: 0;">
                    <tr><td>Expected</td><td class="text-right"><strong>{{ number_format($expected_usd ?? 0, 2) }} USD</strong></td></tr>
                    <tr><td>Paid</td><td class="text-right"><strong class="text-success">{{ number_format($amount_paid_usd ?? 0, 2) }} USD</strong></td></tr>
                    <tr><td>Booking Inquiries</td><td class="text-right"><strong>{{ number_format($newRequest ?? 0) }} new / {{ number_format($attendedRequest ?? 0) }} attended</strong></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- QUICK LINKS --}}
<div class="panel panel-flat" style="margin-top: 15px;">
    <div class="panel-heading"><h5 class="panel-title"><i class="icon-link"></i> Quick Links</h5></div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/sac/reports') }}" class="btn btn-default btn-block"><i class="icon-stats-bars2"></i> Reports</a></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/contracts-management') }}" class="btn btn-default btn-block"><i class="icon-file-text2"></i> Contracts</a></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function() {
    const eventsCtx = document.getElementById('eventsChart');
    if (eventsCtx) {
        new Chart(eventsCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($eventsChart['labels'] ?? []) !!},
                datasets: [{ label: 'Exhibitors', data: {!! json_encode($eventsChart['values'] ?? []) !!}, backgroundColor: 'rgba(0, 143, 245, 0.85)', borderColor: 'rgb(0, 143, 245)', borderWidth: 1, borderRadius: 4 }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
    }
    const sectorsCtx = document.getElementById('sectorsChart');
    if (sectorsCtx) {
        new Chart(sectorsCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($sectorsChart['labels'] ?? []) !!},
                datasets: [{ data: {!! json_encode($sectorsChart['values'] ?? []) !!}, backgroundColor: ['#008FF5','#108CE6','#2196F3','#03A9F4','#4CAF50','#00BCD4','#FF9800','#607D8B'], borderWidth: 2, borderColor: '#fff' }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 10 } } } } }
        });
    }
})();
</script>
