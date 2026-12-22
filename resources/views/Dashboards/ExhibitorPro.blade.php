{{-- ═══════════════ EXHIBITOR DASHBOARD ═══════════════ --}}
{{-- MY COMPANY INFO --}}
@if($myCompany)
<div class="company-badge">
    <div class="row">
        <div class="col-md-8">
            <h4 style="margin: 0 0 6px; color: #1e3a8a;"><i class="icon-office"></i> {{ $myCompany->companyName }}</h4>
            <p style="margin: 0; color: #6b7280; font-size: 13px;">
                @if($myCompany->companyCategory) <strong>Category:</strong> {{ $myCompany->companyCategory }} @endif
                @if($myCompany->tinNo) · <strong>TIN:</strong> {{ $myCompany->tinNo }} @endif
                @if($myCompany->companyEmail) · {{ $myCompany->companyEmail }} @endif
            </p>
        </div>
        <div class="col-md-4 text-right">
            <span class="label label-success" style="padding: 6px 12px; font-size: 12px;">Active Exhibitor</span>
        </div>
    </div>
</div>
@else
<div class="alert alert-warning">
    <i class="icon-warning2"></i> <strong>{{ __('dashboard.no_company_title') }}</strong>
    {{ __('dashboard.no_company_message') }}
</div>
@endif

{{-- KPI — MY STATS --}}
<div class="row">
    <div class="col-md-3"><div class="kpi-card kpi-blue"><i class="icon-grid-alt icon"></i><div class="val">{{ number_format($myBooths ?? 0) }}</div><div class="lbl">My Booths</div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-green"><i class="icon-certificate icon"></i><div class="val">{{ number_format($myCertificates ?? 0) }}</div><div class="lbl">My Certificates</div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-gold"><i class="icon-trophy icon"></i><div class="val">{{ number_format($myAwards ?? 0) }}</div><div class="lbl">My Awards</div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-purple"><i class="icon-file-text2 icon"></i><div class="val">{{ number_format($myInvoices ?? 0) }}</div><div class="lbl">My Invoices</div></div></div>
</div>

{{-- OUTSTANDING PAYMENTS --}}
@if(($myOutstandingTzs ?? 0) > 0 || ($myOutstandingUsd ?? 0) > 0)
<div class="alert alert-warning" style="margin-top: 15px;">
    <i class="icon-warning2"></i>
    <strong>Outstanding Balance:</strong>
    @if(($myOutstandingTzs ?? 0) > 0) {{ number_format($myOutstandingTzs, 2) }} TZS @endif
    @if(($myOutstandingUsd ?? 0) > 0) {{ number_format($myOutstandingUsd, 2) }} USD @endif
    &mdash; {{ __('dashboard.complete_payment') }}.
</div>
@endif

{{-- MY BOOTHS --}}
<div class="row" style="margin-top: 15px;">
    <div class="col-md-6">
        <div class="panel panel-flat">
            <div class="panel-heading"><h5 class="panel-title"><i class="icon-grid-alt"></i> My Booths ({{ count($boothsList ?? []) }})</h5></div>
            <div class="panel-body" style="padding: 0;">
                @if(count($boothsList ?? []) > 0)
                    <table class="table table-condensed" style="margin: 0;">
                        <thead><tr><th>Booth No</th><th>Pavilion</th><th>Size</th><th>Location</th></tr></thead>
                        <tbody>
                            @foreach($boothsList as $b)
                                <tr>
                                    <td><strong>{{ $b->boothNo ?? 'N/A' }}</strong></td>
                                    <td>{{ $b->pavilionName ?? 'N/A' }}</td>
                                    <td>{{ $b->boothSize ?? 'N/A' }}</td>
                                    <td><span class="label label-default">{{ $b->location ?? 'N/A' }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div style="padding: 30px; text-align: center; color: #9ca3af;"><i class="icon-grid-alt icon-2x" style="opacity:0.4;"></i><p>No booths booked</p></div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="panel panel-flat">
            <div class="panel-heading"><h5 class="panel-title"><i class="icon-file-text2"></i> Recent Invoices</h5></div>
            <div class="panel-body" style="padding: 0;">
                @if(count($invoicesList ?? []) > 0)
                    <table class="table table-condensed" style="margin: 0;">
                        <thead><tr><th>Invoice</th><th>Amount</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach($invoicesList as $i)
                                <tr>
                                    <td><small>{{ $i->invoice_number ?? 'N/A' }}</small></td>
                                    <td><small>{{ number_format($i->total_amount ?? 0) }} {{ $i->currency ?? '' }}</small></td>
                                    <td>
                                        @if(in_array($i->advice_note_status ?? '', ['PAID', 'COMPLETED']))
                                            <span class="label label-success">Paid</span>
                                        @elseif(($i->advice_note_status ?? '') === 'CANCELED')
                                            <span class="label label-danger">Cancelled</span>
                                        @else
                                            <span class="label label-warning">{{ $i->advice_note_status ?? 'Pending' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div style="padding: 30px; text-align: center; color: #9ca3af;"><i class="icon-file-text2 icon-2x" style="opacity:0.4;"></i><p>No invoices</p></div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- MY CERTIFICATES + AWARDS --}}
<div class="row" style="margin-top: 15px;">
    <div class="col-md-6">
        <div class="panel panel-flat">
            <div class="panel-heading"><h5 class="panel-title"><i class="icon-certificate"></i> My Certificates</h5></div>
            <div class="panel-body" style="padding: 0;">
                @if(count($certificatesList ?? []) > 0)
                    @foreach($certificatesList as $c)
                        <div class="notif-item">
                            <div class="notif-icon" style="background:#d1fae5; color:#059669;">🎓</div>
                            <div class="notif-body">
                                <div class="notif-title">{{ $c->certificate_number ?? 'N/A' }}</div>
                                <div class="notif-sub">
                                    {{ $c->issued_at ? \Carbon\Carbon::parse($c->issued_at)->format('d M Y') : 'N/A' }}
                                    @if($c->verification_code) · Code: {{ $c->verification_code }} @endif
                                </div>
                            </div>
                            @if($c->verification_code)
                                <a href="{{ url('/sac/certificate/verify/' . $c->verification_code) }}" class="btn btn-xs btn-info" target="_blank">View</a>
                            @endif
                        </div>
                    @endforeach
                @else
                    <div style="padding: 30px; text-align: center; color: #9ca3af;"><i class="icon-certificate icon-2x" style="opacity:0.4;"></i><p>No certificates yet</p></div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="panel panel-flat">
            <div class="panel-heading"><h5 class="panel-title"><i class="icon-trophy"></i> My Awards</h5></div>
            <div class="panel-body" style="padding: 0;">
                @if(count($awardsList ?? []) > 0)
                    @foreach($awardsList as $a)
                        <div class="notif-item">
                            <div class="notif-icon" style="background:#fef3c7; color:#c9a227;">🏆</div>
                            <div class="notif-body">
                                <div class="notif-title">{{ $a->award_type ?? 'Award' }}</div>
                                <div class="notif-sub">Position: {{ $a->position ?? 'N/A' }} · {{ $a->award_note ?? 'N/A' }}</div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div style="padding: 30px; text-align: center; color: #9ca3af;"><i class="icon-trophy icon-2x" style="opacity:0.4;"></i><p>No awards yet</p></div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- RECENT ACTIVITY --}}
<div class="panel panel-flat" style="margin-top: 15px;">
    <div class="panel-heading"><h5 class="panel-title"><i class="icon-history"></i> My Recent Activity</h5></div>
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
            <div style="padding: 30px; text-align: center; color: #9ca3af;"><i class="icon-history icon-2x" style="opacity:0.4;"></i><p>No activity yet</p></div>
        @endif
    </div>
</div>

{{-- QUICK LINKS --}}
<div class="panel panel-flat" style="margin-top: 15px;">
    <div class="panel-heading"><h5 class="panel-title"><i class="icon-link"></i> Quick Links</h5></div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/sac/certificate/my-certificates') }}" class="btn btn-default btn-block"><i class="icon-certificate"></i> My Certificates</a></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/sac/certificate/my-awards') }}" class="btn btn-default btn-block"><i class="icon-trophy"></i> My Awards</a></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/live-map') }}" class="btn btn-default btn-block"><i class="icon-location3"></i> Live Map</a></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/exhibitor/b2b') }}" class="btn btn-default btn-block"><i class="icon-users2"></i> B2B Dashboard</a></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/profiles/index') }}" class="btn btn-default btn-block"><i class="icon-user"></i> My Profile</a></div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;"><a href="{{ url('/sac/map') }}" class="btn btn-default btn-block"><i class="icon-grid-alt"></i> Booth Map</a></div>
        </div>
    </div>
</div>