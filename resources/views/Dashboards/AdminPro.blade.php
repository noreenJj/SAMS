{{-- ═══════════════ ADMIN DASHBOARD ═══════════════ --}}
{{-- KPI --}}
<div class="row">
    <div class="col-md-3"><div class="kpi-card kpi-blue"><i class="icon-office icon"></i><div class="val">{{ number_format($companies ?? 0) }}</div><div class="lbl">Companies</div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-gold"><i class="icon-calendar icon"></i><div class="val">{{ number_format($total_events ?? 0) }}</div><div class="lbl">Events</div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-green"><i class="icon-stack icon"></i><div class="val">{{ number_format($sectorCount ?? 0) }}</div><div class="lbl">Sectors</div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-purple"><i class="icon-users icon"></i><div class="val">{{ number_format($allExhibitors ?? 0) }}</div><div class="lbl">Exhibitors</div></div></div>
</div>

{{-- LIVE STATS --}}
<div class="panel panel-flat" style="margin-top: 15px;">
    <div class="panel-heading"><h5 class="panel-title"><i class="icon-pulse2"></i> Live System Stats</h5></div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-3 col-sm-6" style="margin-bottom: 10px;"><div class="stat-tile"><div class="val">{{ $liveStats['waypoints_active'] ?? 0 }}</div><div class="lbl">Active Waypoints</div></div></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 10px;"><div class="stat-tile"><div class="val">{{ $liveStats['routes_total'] ?? 0 }}</div><div class="lbl">Map Routes</div></div></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 10px;"><div class="stat-tile"><div class="val">{{ number_format($liveStats['booths_assigned'] ?? 0) }}</div><div class="lbl">Booths Assigned</div></div></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 10px;"><div class="stat-tile"><div class="val">{{ number_format($liveStats['certificates_issued'] ?? 0) }}</div><div class="lbl">Certificates</div></div></div>
        </div>
        <div class="row">
            <div class="col-md-3 col-sm-6" style="margin-bottom: 10px;"><div class="stat-tile"><div class="val">{{ number_format($liveStats['awards_total'] ?? 0) }}</div><div class="lbl">Awards</div></div></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 10px;"><div class="stat-tile"><div class="val">{{ number_format($liveStats['penalties_total'] ?? 0) }}</div><div class="lbl">Penalties</div></div></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 10px;"><div class="stat-tile"><div class="val">{{ number_format($liveStats['suspensions_active'] ?? 0) }}</div><div class="lbl">Suspensions</div></div></div>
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

{{-- NOTIFICATIONS + ACTIVITY --}}
<div class="row" style="margin-top: 15px;">
    <div class="col-md-6">
        <div class="panel panel-flat">
            <div class="panel-heading"><h5 class="panel-title"><i class="icon-bell2"></i> Recent Notifications</h5></div>
            <div class="panel-body" style="padding: 0;">
                @php $hasNotifs = false; @endphp
                @if(count($notifications['certificates'] ?? []) > 0)
                    @php $hasNotifs = true; @endphp
                    @foreach($notifications['certificates'] as $c)
                        <div class="notif-item">
                            <div class="notif-icon" style="background:#d1fae5; color:#059669;">🎓</div>
                            <div class="notif-body">
                                <div class="notif-title">Certificate Issued — {{ $c->companyName ?? 'N/A' }}</div>
                                <div class="notif-sub">{{ $c->certificate_number }} · {{ \Carbon\Carbon::parse($c->issued_at ?? now())->diffForHumans() }}</div>
                            </div>
                        </div>
                    @endforeach
                @endif
                @if(count($notifications['penalties'] ?? []) > 0)
                    @php $hasNotifs = true; @endphp
                    @foreach($notifications['penalties'] as $p)
                        <div class="notif-item">
                            <div class="notif-icon" style="background:#fee2e2; color:#dc2626;">⚠️</div>
                            <div class="notif-body">
                                <div class="notif-title">Penalty — {{ $p->reason ?? 'N/A' }}</div>
                                <div class="notif-sub">{{ \Carbon\Carbon::parse($p->created_at ?? now())->diffForHumans() }}</div>
                            </div>
                        </div>
                    @endforeach
                @endif
                @if(!$hasNotifs)
                    <div style="padding: 30px; text-align: center; color: #9ca3af;"><i class="icon-bell2 icon-2x" style="opacity:0.4;"></i><p>No notifications</p></div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel panel-flat">
            <div class="panel-heading"><h5 class="panel-title"><i class="icon-history"></i> Recent Activity</h5></div>
            <div class="panel-body" style="padding: 0;">
                @if(count($recentActivity ?? []) > 0)
                    @foreach($recentActivity as $a)
                        <div class="activity-item">
                            <div class="a-icon" style="background: {{ $a['color'] }};">{{ $a['icon'] }}</div>
                            <div class="a-body">
                                <div class="a-title">{{ $a['title'] }}</div>
                                <div class="a-sub">{{ $a['description'] }} · {{ \Carbon\Carbon::parse($a['time'])->diffForHumans() }}</div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div style="padding: 30px; text-align: center; color: #9ca3af;"><i class="icon-history icon-2x" style="opacity:0.4;"></i><p>No recent activity</p></div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- QUICK LINKS --}}
<div class="panel panel-flat" style="margin-top: 15px;">
    <div class="panel-heading"><h5 class="panel-title"><i class="icon-link"></i> Quick Links</h5></div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/admin/live-map') }}" class="btn btn-default btn-block"><i class="icon-map"></i> Map Editor</a></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/sac/certificate/templates') }}" class="btn btn-default btn-block"><i class="icon-certificate"></i> Certificates</a></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/sac/penalties') }}" class="btn btn-default btn-block"><i class="icon-warning2"></i> Penalties</a></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/sac/reports') }}" class="btn btn-default btn-block"><i class="icon-stats-bars2"></i> Reports</a></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/live-map') }}" class="btn btn-default btn-block"><i class="icon-location3"></i> Public Map</a></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/sac/suspension') }}" class="btn btn-default btn-block"><i class="icon-blocked"></i> Suspensions</a></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/admin/live-map/qr-batch') }}" class="btn btn-default btn-block"><i class="icon-qrcode"></i> QR Batch</a></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/sac/admin/b2b') }}" class="btn btn-default btn-block"><i class="icon-users2"></i> B2B</a></div>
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
                datasets: [{ label: 'Exhibitors', data: {!! json_encode($eventsChart['values'] ?? []) !!}, backgroundColor: 'rgba(30, 58, 138, 0.8)', borderColor: 'rgba(30, 58, 138, 1)', borderWidth: 1, borderRadius: 6 }]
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
                datasets: [{ data: {!! json_encode($sectorsChart['values'] ?? []) !!}, backgroundColor: ['#1e3a8a','#c9a227','#059669','#dc2626','#7c3aed','#ea580c','#0891b2','#be185d'], borderWidth: 2, borderColor: '#fff' }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 10 } } } } }
        });
    }
})();
</script>