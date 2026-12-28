@php
    $chartPermissions = $chartPermissions ?? [];
    $canViewPaymentsTzs = !empty($chartPermissions['paymentsTzs']);
    $canViewPaymentsUsd = !empty($chartPermissions['paymentsUsd']);
    $canViewInvoices = !empty($chartPermissions['invoices']);
    $paymentChart = $paymentChart ?? ['labels' => ['Paid', 'Outstanding'], 'tzs' => [0, 0], 'usd' => [0, 0]];
    $invoiceStatusChart = $invoiceStatusChart ?? ['labels' => [], 'values' => []];
    $hasTzs = array_sum($paymentChart['tzs'] ?? []) > 0;
    $hasUsd = array_sum($paymentChart['usd'] ?? []) > 0;
    $hasInvoices = array_sum($invoiceStatusChart['values'] ?? []) > 0;
    $hasAnyGraph = $canViewPaymentsTzs || $canViewPaymentsUsd || $canViewInvoices;
@endphp

@if($myCompany)
    <div class="sams-dash-company">
        <h2>{{ $myCompany->companyName }}</h2>
        <p>
            @if(!empty($companyCount) && $companyCount > 1)
                {{ $companyCount }} companies linked to your account.
            @else
                Company linked to your exhibitor account.
            @endif
            @if($myCompany->tinNo) TIN {{ $myCompany->tinNo }}@endif
        </p>
    </div>
@else
    <div class="sams-dash-alert">
        <strong>{{ __('dashboard.no_company_title') }}</strong>
        {{ __('dashboard.no_company_message') }}
    </div>
@endif

@if(($canViewPaymentsTzs && ($myOutstandingTzs ?? 0) > 0) || ($canViewPaymentsUsd && ($myOutstandingUsd ?? 0) > 0))
    <div class="sams-dash-alert">
        <strong>Outstanding balance:</strong>
        @if($canViewPaymentsTzs && ($myOutstandingTzs ?? 0) > 0) {{ number_format($myOutstandingTzs, 2) }} TZS @endif
        @if($canViewPaymentsUsd && ($myOutstandingUsd ?? 0) > 0) {{ number_format($myOutstandingUsd, 2) }} USD @endif
        — {{ __('dashboard.complete_payment') }}.
    </div>
@endif

<div class="sams-dash-kpis">
    <div class="sams-dash-kpi">
        <p class="label">Booked spaces</p>
        <p class="value">{{ number_format($myBooths ?? 0) }}</p>
        <p class="hint">Spaces held for the active event</p>
    </div>
    @if($canViewInvoices)
        <div class="sams-dash-kpi">
            <p class="label">Invoices</p>
            <p class="value">{{ number_format($myInvoices ?? 0) }}</p>
            <p class="hint">Invoices linked to your company</p>
        </div>
    @endif
    @if($canViewPaymentsTzs)
        <div class="sams-dash-kpi">
            <p class="label">Outstanding TZS</p>
            <p class="value">{{ number_format($myOutstandingTzs ?? 0, 0) }}</p>
            <p class="hint">Amount still unpaid</p>
        </div>
    @endif
    @if($canViewPaymentsUsd)
        <div class="sams-dash-kpi">
            <p class="label">Outstanding USD</p>
            <p class="value">{{ number_format($myOutstandingUsd ?? 0, 2) }}</p>
            <p class="hint">Amount still unpaid</p>
        </div>
    @endif
</div>

@if(!$hasAnyGraph)
    <div class="sams-dash-alert">No dashboard graphs are assigned to your account.</div>
@else
<div class="sams-dash-grid">
    @if($canViewPaymentsTzs)
    <div class="sams-dash-card">
        <div class="card-head">
            <h2>Payments in TZS</h2>
            <p>Paid versus outstanding amounts on your invoices.</p>
        </div>
        <div class="card-body">
            @if($hasTzs)
                <div class="sams-dash-chart"><canvas id="exhibitorTzsChart"></canvas></div>
            @else
                <div class="sams-dash-empty">No TZS invoices are linked to your company.</div>
            @endif
        </div>
    </div>
    @endif
    @if($canViewPaymentsUsd)
    <div class="sams-dash-card">
        <div class="card-head">
            <h2>Payments in USD</h2>
            <p>Paid versus outstanding amounts on your invoices.</p>
        </div>
        <div class="card-body">
            @if($hasUsd)
                <div class="sams-dash-chart"><canvas id="exhibitorUsdChart"></canvas></div>
            @else
                <div class="sams-dash-empty">No USD invoices are linked to your company.</div>
            @endif
        </div>
    </div>
    @endif
    @if($canViewInvoices)
    <div class="sams-dash-card wide">
        <div class="card-head">
            <h2>Invoice status</h2>
            <p>Where your invoices stand in review and approval.</p>
        </div>
        <div class="card-body">
            @if($hasInvoices)
                <div class="sams-dash-chart"><canvas id="exhibitorInvoiceChart"></canvas></div>
            @else
                <div class="sams-dash-empty">No invoices are linked to your company.</div>
            @endif
        </div>
    </div>
    @endif
</div>
@endif

<script>
(function () {
    var blue = 'rgb(0, 143, 245)';
    var due = 'rgb(224, 161, 0)';
    var rejected = 'rgb(198, 74, 74)';
    var closed = 'rgb(176, 190, 197)';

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
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } }
            }
        });
    }

    ready(function () {
        if (typeof Chart === 'undefined') return;
        doughnut('exhibitorTzsChart', {!! json_encode($paymentChart['labels']) !!}, {!! json_encode($paymentChart['tzs']) !!}, [blue, due]);
        doughnut('exhibitorUsdChart', {!! json_encode($paymentChart['labels']) !!}, {!! json_encode($paymentChart['usd']) !!}, [blue, due]);
        doughnut('exhibitorInvoiceChart', {!! json_encode($invoiceStatusChart['labels']) !!}, {!! json_encode($invoiceStatusChart['values']) !!}, [blue, due, rejected, closed]);
    });
})();
</script>
