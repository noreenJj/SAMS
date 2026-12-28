@php
    $kpis = $kpis ?? ['booked' => 0, 'available' => 0, 'exhibitors' => 0, 'invoices' => 0];
    $chartPermissions = $chartPermissions ?? [];
    $canViewOccupancy = !empty($chartPermissions['occupancy']);
    $canViewCategory = !empty($chartPermissions['category']);
    $canViewExhibitors = !empty($chartPermissions['exhibitors']);
    $canViewInvoices = !empty($chartPermissions['invoices']);
    $canViewCollectionsTzs = !empty($chartPermissions['collectionsTzs']);
    $canViewCollectionsUsd = !empty($chartPermissions['collectionsUsd']);
    $occupancyChart = $occupancyChart ?? ['labels' => [], 'values' => []];
    $categoryChart = $categoryChart ?? ['labels' => [], 'fullLabels' => [], 'booked' => [], 'available' => []];
    $exhibitorsChart = $exhibitorsChart ?? ['labels' => [], 'fullLabels' => [], 'values' => []];
    $collectionsChart = $collectionsChart ?? ['labels' => [], 'fullLabels' => [], 'paidTzs' => [], 'dueTzs' => [], 'paidUsd' => [], 'dueUsd' => [], 'hasUsd' => false];
    $invoiceStatusChart = $invoiceStatusChart ?? ['labels' => [], 'values' => []];
    $hasOccupancy = array_sum($occupancyChart['values'] ?? []) > 0;
    $hasCategories = !empty($categoryChart['labels']);
    $hasExhibitors = array_sum($exhibitorsChart['values'] ?? []) > 0;
    $hasCollections = !empty($collectionsChart['labels']);
    $hasInvoices = array_sum($invoiceStatusChart['values'] ?? []) > 0;
    $showUsdCollections = $canViewCollectionsUsd && !empty($collectionsChart['hasUsd']);
    $hasAnyGraph = $canViewOccupancy || $canViewCategory || $canViewExhibitors || $canViewInvoices || $canViewCollectionsTzs || $showUsdCollections;
@endphp

@if($canViewOccupancy || $canViewExhibitors || $canViewInvoices)
<div class="sams-dash-kpis">
    @if($canViewOccupancy)
        <div class="sams-dash-kpi">
            <p class="label">Booked spaces</p>
            <p class="value">{{ number_format($kpis['booked']) }}</p>
            <p class="hint">Occupied in the active event</p>
        </div>
        <div class="sams-dash-kpi">
            <p class="label">Available spaces</p>
            <p class="value">{{ number_format($kpis['available']) }}</p>
            <p class="hint">Open and free to book</p>
        </div>
    @endif
    @if($canViewExhibitors)
        <div class="sams-dash-kpi">
            <p class="label">Exhibitors</p>
            <p class="value">{{ number_format($kpis['exhibitors']) }}</p>
            <p class="hint">Registered for this event</p>
        </div>
    @endif
    @if($canViewInvoices)
        <div class="sams-dash-kpi">
            <p class="label">Event invoices</p>
            <p class="value">{{ number_format($kpis['invoices']) }}</p>
            <p class="hint">Excluding cancelled and rejected</p>
        </div>
    @endif
</div>
@endif

@if(!$hasAnyGraph)
    <div class="sams-dash-alert">No dashboard graphs are assigned to your account.</div>
@else
<div class="sams-dash-grid">
    @if($canViewOccupancy)
    <div class="sams-dash-card">
        <div class="card-head">
            <h2>Space occupancy</h2>
            <p>Booked, available, and not-open spaces for the active event.</p>
        </div>
        <div class="card-body">
            @if($hasOccupancy)
                <div class="sams-dash-chart"><canvas id="occupancyChart"></canvas></div>
            @else
                <div class="sams-dash-empty">No space occupancy data for the active event.</div>
            @endif
        </div>
    </div>
    @endif

    @if($canViewInvoices)
    <div class="sams-dash-card">
        <div class="card-head">
            <h2>Invoice status</h2>
            <p>Current-event invoices by review and approval status.</p>
        </div>
        <div class="card-body">
            @if($hasInvoices)
                <div class="sams-dash-chart"><canvas id="invoiceStatusChart"></canvas></div>
            @else
                <div class="sams-dash-empty">No invoices have been raised for the active event yet.</div>
            @endif
        </div>
    </div>
    @endif

    @if($canViewCategory)
    <div class="sams-dash-card wide">
        <div class="card-head">
            <h2>Occupancy by space category</h2>
            <p>Booked and available spaces in each category of the active event.</p>
        </div>
        <div class="card-body">
            @if($hasCategories)
                <div class="sams-dash-chart tall"><canvas id="categoryChart"></canvas></div>
            @else
                <div class="sams-dash-empty">No space categories are assigned to the active event.</div>
            @endif
        </div>
    </div>
    @endif

    @if($canViewExhibitors)
    <div class="sams-dash-card wide">
        <div class="card-head">
            <h2>Exhibitors per event</h2>
            <p>How many exhibitors registered for each visible exhibition event.</p>
        </div>
        <div class="card-body">
            @if($hasExhibitors)
                <div class="sams-dash-chart tall"><canvas id="exhibitorsChart"></canvas></div>
            @else
                <div class="sams-dash-empty">No exhibitor registrations are available yet.</div>
            @endif
        </div>
    </div>
    @endif

    @if($canViewCollectionsTzs)
    <div class="sams-dash-card {{ $showUsdCollections ? '' : 'wide' }}">
        <div class="card-head">
            <h2>Collections in TZS</h2>
            <p>Paid and outstanding amounts on approved invoices, by event.</p>
        </div>
        <div class="card-body">
            @if($hasCollections)
                <div class="sams-dash-chart tall"><canvas id="collectionsTzsChart"></canvas></div>
            @else
                <div class="sams-dash-empty">No approved TZS invoices are available yet.</div>
            @endif
        </div>
    </div>
    @endif

    @if($showUsdCollections)
        <div class="sams-dash-card {{ $canViewCollectionsTzs ? '' : 'wide' }}">
            <div class="card-head">
                <h2>Collections in USD</h2>
                <p>Paid and outstanding USD amounts on approved invoices, by event.</p>
            </div>
            <div class="card-body">
                <div class="sams-dash-chart tall"><canvas id="collectionsUsdChart"></canvas></div>
            </div>
        </div>
    @endif
</div>
@endif

<script>
(function () {
    var blue = 'rgb(0, 143, 245)';
    var blueSoft = 'rgba(0, 143, 245, 0.18)';
    var available = 'rgb(144, 202, 249)';
    var closed = 'rgb(176, 190, 197)';
    var due = 'rgb(224, 161, 0)';
    var rejected = 'rgb(198, 74, 74)';

    function ready(callback) {
        if (typeof Chart !== 'undefined') {
            callback();
            return;
        }
        window.addEventListener('load', callback);
    }

    function doughnut(id, labels, values, colors) {
        var canvas = document.getElementById(id);
        if (!canvas) return;
        new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{ data: values, backgroundColor: colors, borderColor: '#fff', borderWidth: 2 }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                }
            }
        });
    }

    function moneyTick(value) {
        if (Math.abs(value) >= 1000000000) return (value / 1000000000).toFixed(1) + 'B';
        if (Math.abs(value) >= 1000000) return (value / 1000000).toFixed(1) + 'M';
        if (Math.abs(value) >= 1000) return (value / 1000).toFixed(0) + 'K';
        return value;
    }

    ready(function () {
        if (typeof Chart === 'undefined') return;

        var occupancyCanvas = document.getElementById('occupancyChart');
        if (occupancyCanvas) {
            new Chart(occupancyCanvas, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($occupancyChart['labels']) !!},
                    datasets: [{
                        label: 'Spaces',
                        data: {!! json_encode($occupancyChart['values']) !!},
                        backgroundColor: [blue, available, closed],
                        borderRadius: 3
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { beginAtZero: true, ticks: { precision: 0 } }
                    }
                }
            });
        }

        doughnut(
            'invoiceStatusChart',
            {!! json_encode($invoiceStatusChart['labels']) !!},
            {!! json_encode($invoiceStatusChart['values']) !!},
            [blue, due, rejected, closed, available]
        );

        var categoryCanvas = document.getElementById('categoryChart');
        if (categoryCanvas) {
            new Chart(categoryCanvas, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($categoryChart['labels']) !!},
                    datasets: [
                        { label: 'Booked', data: {!! json_encode($categoryChart['booked']) !!}, backgroundColor: blue, borderRadius: 3 },
                        { label: 'Available', data: {!! json_encode($categoryChart['available']) !!}, backgroundColor: available, borderRadius: 3 }
                    ]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                title: function (items) {
                                    var labels = {!! json_encode($categoryChart['fullLabels'] ?? []) !!};
                                    return labels[items[0].dataIndex] || items[0].label;
                                }
                            }
                        }
                    },
                    scales: {
                        x: { beginAtZero: true, ticks: { precision: 0 } },
                        y: { ticks: { autoSkip: false, font: { size: 11 } } }
                    }
                }
            });
        }

        var exhibitorsCanvas = document.getElementById('exhibitorsChart');
        if (exhibitorsCanvas) {
            new Chart(exhibitorsCanvas, {
                type: 'line',
                data: {
                    labels: {!! json_encode($exhibitorsChart['labels']) !!},
                    datasets: [{
                        label: 'Exhibitors',
                        data: {!! json_encode($exhibitorsChart['values']) !!},
                        borderColor: blue,
                        backgroundColor: blueSoft,
                        pointBackgroundColor: blue,
                        pointRadius: 4,
                        borderWidth: 2,
                        tension: 0.25,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                title: function (items) {
                                    var labels = {!! json_encode($exhibitorsChart['fullLabels']) !!};
                                    return labels[items[0].dataIndex] || items[0].label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 } },
                        x: {
                            ticks: {
                                maxRotation: window.innerWidth < 768 ? 40 : 0,
                                minRotation: window.innerWidth < 768 ? 40 : 0,
                                autoSkip: window.innerWidth < 768,
                                font: { size: 10 }
                            }
                        }
                    }
                }
            });
        }

        function collectionsChart(id, paid, dueValues, fullLabels) {
            var canvas = document.getElementById(id);
            if (!canvas) return;
            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($collectionsChart['labels']) !!},
                    datasets: [
                        { label: 'Paid', data: paid, backgroundColor: blue, borderRadius: 3 },
                        { label: 'Outstanding', data: dueValues, backgroundColor: due, borderRadius: 3 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                title: function (items) {
                                    return fullLabels[items[0].dataIndex] || items[0].label;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                maxRotation: window.innerWidth < 768 ? 40 : 0,
                                minRotation: window.innerWidth < 768 ? 40 : 0,
                                autoSkip: false,
                                font: { size: 10 }
                            }
                        },
                        y: { beginAtZero: true, ticks: { callback: moneyTick } }
                    }
                }
            });
        }

        collectionsChart(
            'collectionsTzsChart',
            {!! json_encode($collectionsChart['paidTzs']) !!},
            {!! json_encode($collectionsChart['dueTzs']) !!},
            {!! json_encode($collectionsChart['fullLabels']) !!}
        );
        collectionsChart(
            'collectionsUsdChart',
            {!! json_encode($collectionsChart['paidUsd']) !!},
            {!! json_encode($collectionsChart['dueUsd']) !!},
            {!! json_encode($collectionsChart['fullLabels']) !!}
        );
    });
})();
</script>
