@extends('layouts.app')

@section('content')
<style>
    .startapp-page {
        max-width: 1100px;
        margin: 20px auto 30px;
        padding: 0 15px;
    }
    .startapp-welcome {
        background-color: rgb(0, 143, 245);
        color: #fff;
        padding: 24px 28px;
        margin-bottom: 20px;
        border-radius: 4px;
    }
    .startapp-welcome .eyebrow {
        margin: 0 0 8px;
        font-size: 12px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        opacity: 0.9;
    }
    .startapp-welcome h1 {
        margin: 0 0 8px;
        font-size: 26px;
        font-weight: 700;
        line-height: 1.25;
        color: #fff;
    }
    .startapp-welcome p {
        margin: 0;
        font-size: 14px;
        line-height: 1.55;
        opacity: 0.95;
        max-width: 720px;
    }
    .startapp-welcome .event-chip {
        display: inline-block;
        margin-top: 14px;
        padding: 6px 12px;
        border: 1px solid rgba(255, 255, 255, 0.55);
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.02em;
    }
    .startapp-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
        margin-top: 20px;
    }
    .startapp-stat {
        background: #fff;
        border: 1px solid #ddd;
        border-left: 4px solid rgb(0, 143, 245);
        border-radius: 4px;
        padding: 16px 18px;
        box-shadow: 0 1px 1px rgba(0, 0, 0, 0.05);
    }
    .startapp-stat .label {
        margin: 0 0 6px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #666;
    }
    .startapp-stat .value {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
        line-height: 1.1;
        color: rgb(0, 143, 245);
    }
    .startapp-stat .hint {
        margin: 8px 0 0;
        font-size: 13px;
        color: #666;
        line-height: 1.45;
    }
    .module-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
    }
    .module-card {
        display: block;
        background: #fff;
        border: 1px solid #ddd;
        border-top: 3px solid rgb(0, 143, 245);
        border-radius: 4px;
        padding: 22px 20px 20px;
        text-decoration: none;
        color: #333;
        min-height: 100%;
        box-shadow: 0 1px 1px rgba(0, 0, 0, 0.05);
    }
    .module-card:hover,
    .module-card:focus {
        border-color: rgb(0, 143, 245);
        color: #333;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(0, 143, 245, 0.18);
    }
    .module-card .icon {
        font-size: 36px;
        color: rgb(0, 143, 245);
        margin-bottom: 12px;
        display: block;
    }
    .module-card .title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 6px;
        color: rgb(0, 143, 245);
    }
    .module-card .desc {
        font-size: 13px;
        color: #666;
        line-height: 1.5;
        margin-bottom: 14px;
    }
    .module-card .open-link {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: rgb(16, 140, 230);
    }
    .events-chart-panel {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 4px;
        margin-top: 20px;
        box-shadow: 0 1px 1px rgba(0, 0, 0, 0.05);
    }
    .events-chart-panel .panel-heading {
        padding: 14px 18px;
        border-bottom: 1px solid #eee;
    }
    .events-chart-panel h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #333;
    }
    .events-chart-panel .panel-body {
        padding: 16px 18px 18px;
    }
    .events-chart-panel p {
        margin: 0 0 12px;
        color: #777;
        font-size: 13px;
    }
    .events-chart-wrap {
        position: relative;
        height: 400px;
    }
    @media (max-width: 767px) {
        .startapp-welcome {
            padding: 20px 18px;
        }
        .startapp-welcome h1 {
            font-size: 22px;
        }
        .events-chart-wrap {
            height: 320px;
        }
    }
</style>

<div class="startapp-page">
    <div class="startapp-welcome">
        <p class="eyebrow">TanTrade SAMS</p>
        <h1>{{ $greeting }}, {{ $displayName }}</h1>
        <p>
            @if (!empty($availableModules))
                Your workspace is ready. Choose
                {{ collect($availableModules)->pluck('title')->join(', ', ' or ') }}
                to continue.
            @else
                Your workspace is ready. No modules are assigned to your account yet.
            @endif
        </p>
        @if (!empty($activeEvent?->event_name))
            <span class="event-chip">Active event: {{ $activeEvent->event_name }}</span>
        @endif
    </div>

    @if (!empty($availableModules))
        <div class="module-grid">
            @foreach ($availableModules as $module)
                <a href="{{ route('startApp.select', $module['key']) }}" class="module-card">
                    <i class="{{ $module['icon'] }} icon"></i>
                    <div class="title">{{ $module['title'] }}</div>
                    <div class="desc">{{ $module['description'] }}</div>
                    <span class="open-link">Open module</span>
                </a>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            You do not have permission to open any system module. Ask an administrator to assign a StartApp module permission.
        </div>
    @endif

    @if (!empty($externalCompanyStats))
        <div class="startapp-stats">
            <div class="startapp-stat">
                <p class="label">Companies you administer</p>
                <p class="value">{{ number_format($externalCompanyStats['companies']) }}</p>
                <p class="hint">
                    {{ $externalCompanyStats['companies'] === 1 ? 'Company linked to your account.' : 'Companies linked to your account.' }}
                </p>
            </div>
            <div class="startapp-stat">
                <p class="label">Exhibitor involvement</p>
                <p class="value">{{ number_format($externalCompanyStats['participations']) }}</p>
                <p class="hint">
                    @if ($externalCompanyStats['participations'] === 0)
                        Your companies have not exhibited yet.
                    @else
                        {{ $externalCompanyStats['companiesAsExhibitor'] === 1 ? '1 company has' : number_format($externalCompanyStats['companiesAsExhibitor']).' companies have' }}
                        exhibited in
                        {{ $externalCompanyStats['events'] === 1 ? '1 event' : number_format($externalCompanyStats['events']).' events' }}.
                    @endif
                </p>
            </div>
        </div>
    @endif

    @if (!empty($canViewEventsChart))
        <div class="events-chart-panel">
            <div class="panel-heading">
                <h2><i class="icon-stats-bars2"></i> Exhibitors per exhibition event</h2>
            </div>
            <div class="panel-body">
                <p>Number of exhibitors registered for each visible exhibition event.</p>
                <div class="events-chart-wrap">
                    <canvas id="startAppEventsChart"></canvas>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
        <script>
            (function () {
                var canvas = document.getElementById('startAppEventsChart');
                if (!canvas || typeof Chart === 'undefined') {
                    return;
                }
                new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($eventsChart['labels'] ?? []) !!},
                        datasets: [{
                            label: 'Exhibitors',
                            data: {!! json_encode($eventsChart['values'] ?? []) !!},
                            borderColor: 'rgb(0, 143, 245)',
                            backgroundColor: 'rgba(0, 143, 245, 0.12)',
                            pointBackgroundColor: 'rgb(0, 143, 245)',
                            pointRadius: 4,
                            borderWidth: 2,
                            tension: 0.25,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: { padding: { bottom: 8 } },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    title: function (items) {
                                        var labels = {!! json_encode($eventsChart['fullLabels'] ?? []) !!};
                                        return labels[items[0].dataIndex] || items[0].label;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } },
                            x: {
                                ticks: {
                                    maxRotation: 0,
                                    minRotation: 0,
                                    autoSkip: false,
                                    font: { size: 10 }
                                }
                            }
                        }
                    }
                });
            })();
        </script>
    @endif
</div>
@endsection
