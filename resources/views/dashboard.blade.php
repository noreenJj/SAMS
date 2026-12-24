@extends('layouts.app')
@section('content')
<style>
    .kpi-card { border-radius: 4px; padding: 20px; color: #fff; position: relative; overflow: hidden; }
    .kpi-card .icon { font-size: 48px; opacity: 0.25; position: absolute; right: 15px; top: 15px; }
    .kpi-card .val { font-size: 32px; font-weight: 700; line-height: 1; }
    .kpi-card .lbl { font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.9; margin-top: 6px; }
    .kpi-blue { background-color: rgb(0, 143, 245); }
    .kpi-header { background-color: rgb(16, 140, 230); }
    .kpi-primary { background-color: #2196F3; }
    .kpi-info { background-color: #03A9F4; }
    .stat-tile { background: #f5f5f5; border: 1px solid #ddd; border-radius: 4px; padding: 12px; text-align: center; }
    .stat-tile .val { font-size: 24px; font-weight: 700; color: rgb(0, 143, 245); }
    .stat-tile .lbl { font-size: 11px; color: #777; text-transform: uppercase; margin-top: 4px; }
    .chart-container { position: relative; height: 280px; }
    .company-badge { background: #e3f2fd; border-left: 4px solid rgb(0, 143, 245); padding: 15px; border-radius: 4px; margin-bottom: 15px; }
    .dashboard-welcome { background-color: rgb(0, 143, 245); color: #fff; padding: 22px 25px; margin-bottom: 15px; border-radius: 4px; }
</style>

<div style="padding: 15px;">
    {{-- WELCOME --}}
    <div class="dashboard-welcome">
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
        ])
    @elseif(($accountType ?? 0) === 2)
        {{-- ═══════════════ EXHIBITOR DASHBOARD ═══════════════ --}}
        @include('Dashboards.ExhibitorPro', [
            'myCompany' => $myCompany ?? null,
            'myBooths' => $myBooths ?? 0,
            'myInvoices' => $myInvoices ?? 0,
            'myOutstandingTzs' => $myOutstandingTzs ?? 0,
            'myOutstandingUsd' => $myOutstandingUsd ?? 0,
            'boothsList' => $boothsList ?? collect(),
            'invoicesList' => $invoicesList ?? collect(),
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
