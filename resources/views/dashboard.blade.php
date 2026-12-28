@extends('layouts.app')
@section('content')
<title>{{ env('APP_NAME') }} | Dashboard</title>
<style>
    .sams-dash { padding: 4px 2px 12px; }
    .sams-dash-hero {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        align-items: flex-start;
        background: rgb(0, 143, 245);
        color: #fff;
        border-radius: 4px;
        padding: 20px 22px;
        margin-bottom: 16px;
    }
    .sams-dash-hero h1 {
        margin: 0 0 6px;
        font-size: 24px;
        font-weight: 700;
        color: #fff;
        line-height: 1.25;
    }
    .sams-dash-hero p { margin: 0; font-size: 13px; opacity: 0.95; line-height: 1.5; }
    .sams-dash-hero .event-chip {
        display: inline-block;
        margin-top: 10px;
        padding: 5px 10px;
        border: 1px solid rgba(255,255,255,0.55);
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
    }
    .sams-dash-kpis {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }
    .sams-dash-kpi {
        background: #fff;
        border: 1px solid #ddd;
        border-left: 4px solid rgb(0, 143, 245);
        border-radius: 4px;
        padding: 14px 16px;
    }
    .sams-dash-kpi .label {
        margin: 0 0 6px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #666;
    }
    .sams-dash-kpi .value {
        margin: 0;
        font-size: 26px;
        font-weight: 700;
        line-height: 1.1;
        color: rgb(0, 143, 245);
    }
    .sams-dash-kpi .hint { margin: 6px 0 0; font-size: 12px; color: #777; }
    .sams-dash-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }
    .sams-dash-card {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 4px;
        min-width: 0;
    }
    .sams-dash-card.wide { grid-column: 1 / -1; }
    .sams-dash-card .card-head {
        padding: 14px 16px 10px;
        border-bottom: 1px solid #eee;
    }
    .sams-dash-card h2 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #333;
    }
    .sams-dash-card .card-head p {
        margin: 4px 0 0;
        font-size: 12px;
        color: #777;
        line-height: 1.45;
    }
    .sams-dash-card .card-body { padding: 12px 16px 16px; }
    .sams-dash-chart { position: relative; height: 280px; }
    .sams-dash-chart.tall { height: 320px; }
    .sams-dash-empty {
        height: 220px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #888;
        font-size: 13px;
        text-align: center;
        padding: 16px;
    }
    .sams-dash-alert {
        background: #fff8e8;
        border: 1px solid #f0d7a2;
        border-left: 4px solid #e0a100;
        border-radius: 4px;
        padding: 12px 14px;
        margin-bottom: 16px;
        color: #6a4b00;
        font-size: 13px;
    }
    .sams-dash-company {
        background: #fff;
        border: 1px solid #ddd;
        border-left: 4px solid rgb(0, 143, 245);
        border-radius: 4px;
        padding: 14px 16px;
        margin-bottom: 16px;
    }
    .sams-dash-company h2 { margin: 0 0 4px; font-size: 18px; color: rgb(0, 143, 245); }
    .sams-dash-company p { margin: 0; color: #666; font-size: 13px; }
    @media (max-width: 991px) {
        .sams-dash-kpis, .sams-dash-grid { grid-template-columns: 1fr 1fr; }
        .sams-dash-hero { flex-direction: column; }
    }
    @media (max-width: 767px) {
        .sams-dash-kpis, .sams-dash-grid { grid-template-columns: 1fr; }
        .sams-dash-hero h1 { font-size: 20px; }
        .sams-dash-chart, .sams-dash-chart.tall { height: 250px; }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<div class="sams-dash">
    <div class="sams-dash-hero">
        <div>
            <h1>{{ __('dashboard.welcome_greeting', ['name' => $user->first_name ?? $user->email]) }}</h1>
            <p>Space allocation overview for the current exhibition event.</p>
            @if(!empty($eventName) && !in_array($eventName, ['No Active Event', 'Error']))
                <span class="event-chip">{{ $eventName }}</span>
            @endif
        </div>
    </div>

    @if(!empty($error))
        <div class="sams-dash-alert">The dashboard could not load the latest figures. Please refresh the page.</div>
    @elseif(($accountType ?? 0) === 1)
        @include('Dashboards.AdminPro')
    @elseif(($accountType ?? 0) === 2)
        @include('Dashboards.ExhibitorPro')
    @else
        <div class="sams-dash-card">
            <div class="card-body">
                <h2>{{ __('dashboard.welcome_default_title') }}</h2>
                <p>{{ __('dashboard.no_dashboard_message') }}</p>
            </div>
        </div>
    @endif
</div>
@endsection
