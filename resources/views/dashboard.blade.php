@extends('layouts.app')
@section('content')
<style>
    .kpi-card { border-radius: 10px; padding: 20px; color: #fff; position: relative; overflow: hidden; }
    .kpi-card .icon { font-size: 48px; opacity: 0.25; position: absolute; right: 15px; top: 15px; }
    .kpi-card .val { font-size: 32px; font-weight: 700; line-height: 1; }
    .kpi-card .lbl { font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.9; margin-top: 6px; }
    .kpi-blue { background: linear-gradient(135deg, #1e3a8a, #3b82f6); }
    .kpi-gold { background: linear-gradient(135deg, #c9a227, #eab308); }
    .kpi-green { background: linear-gradient(135deg, #059669, #10b981); }
    .kpi-purple { background: linear-gradient(135deg, #7c3aed, #a855f7); }
    .kpi-red { background: linear-gradient(135deg, #dc2626, #ef4444); }
    .stat-tile { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; text-align: center; }
    .stat-tile .val { font-size: 24px; font-weight: 700; color: #1e3a8a; }
    .stat-tile .lbl { font-size: 11px; color: #6b7280; text-transform: uppercase; margin-top: 4px; }
    .notif-item, .activity-item { display: flex; gap: 10px; padding: 10px; border-bottom: 1px solid #f3f4f6; font-size: 13px; align-items: center; }
    .notif-item:last-child, .activity-item:last-child { border-bottom: none; }
    .notif-item .notif-icon { width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 16px; }
    .notif-item .notif-body, .activity-item .a-body { flex: 1; min-width: 0; }
    .notif-item .notif-title, .activity-item .a-title { font-weight: 600; color: #111827; }
    .notif-item .notif-sub, .activity-item .a-sub { color: #6b7280; font-size: 11px; }
    .activity-item .a-icon { width: 36px; height: 36px; border-radius: 8px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 18px; color: #fff; }
    .chart-container { position: relative; height: 280px; }
    .company-badge { background: #eff6ff; border-left: 4px solid #1e3a8a; padding: 15px; border-radius: 6px; margin-bottom: 15px; }
</style>

<div style="padding: 15px;">
    {{-- WELCOME --}}
    <div class="panel panel-flat" style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: #fff; padding: 22px 25px; margin-bottom: 15px; border-radius: 10px;">
        <h3 style="margin: 0 0 6px; font-weight: 700;">{{ __('dashboard.welcome_greeting', ['name' => $user->first_name ?? $user->email]) }}!</h3>
        <p style="margin: 0; opacity: 0.9; font-size: 14px;">
            TanTrade SAMS
            @if(isset($eventName) && !in_array($eventName, ['No Active Event', 'Error']))
                · <strong>{{ $eventName }}</strong>
            @endif
        </p>
    </div>

    @if(($accountType ?? 0) === 1)
        {{-- ═══════════════ ADMIN DASHBOARD ═══════════════ --}}
        @include('Dashboards.AdminPro', [
            'companies' => $companies ?? 0,
            'total_events' => $total_events ?? 0,
            'sectorCount' => $sectorCount ?? 0,
            'allExhibitors' => $allExhibitors ?? 0,
            'liveStats' => $liveStats ?? [],
            'eventsChart' => $eventsChart ?? ['labels' => [], 'values' => []],
            'sectorsChart' => $sectorsChart ?? ['labels' => [], 'values' => []],
            'expected_tzs' => $expected_tzs ?? 0,
            'amount_paid_tzs' => $amount_paid_tzs ?? 0,
            'total_invoices' => $total_invoices ?? 0,
            'expected_usd' => $expected_usd ?? 0,
            'amount_paid_usd' => $amount_paid_usd ?? 0,
            'newRequest' => $newRequest ?? 0,
            'attendedRequest' => $attendedRequest ?? 0,
            'notifications' => $notifications ?? [],
            'recentActivity' => $recentActivity ?? [],
        ])
    @elseif(($accountType ?? 0) === 2)
        {{-- ═══════════════ EXHIBITOR DASHBOARD ═══════════════ --}}
        @include('Dashboards.ExhibitorPro', [
            'myCompany' => $myCompany ?? null,
            'myBooths' => $myBooths ?? 0,
            'myCertificates' => $myCertificates ?? 0,
            'myAwards' => $myAwards ?? 0,
            'myInvoices' => $myInvoices ?? 0,
            'myOutstandingTzs' => $myOutstandingTzs ?? 0,
            'myOutstandingUsd' => $myOutstandingUsd ?? 0,
            'boothsList' => $boothsList ?? collect(),
            'invoicesList' => $invoicesList ?? collect(),
            'certificatesList' => $certificatesList ?? collect(),
            'awardsList' => $awardsList ?? collect(),
            'notifications' => $notifications ?? [],
            'recentActivity' => $recentActivity ?? [],
        ])
    @else
        {{-- ═══════════════ GENERIC DASHBOARD ═══════════════ --}}
        <div class="panel panel-flat">
            <div class="panel-body text-center" style="padding: 40px;">
                <i class="icon-info22 icon-4x text-blue-400"></i>
                <h4>{{ __('dashboard.welcome_default_title') }}</h4>
                <p class="text-muted">{{ __('dashboard.no_dashboard_message') }}</p>
                <p class="text-muted"><small>Account type: {{ $accountType ?? 'N/A' }}</small></p>
            </div>
        </div>
    @endif
</div>
@endsection