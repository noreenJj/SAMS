<x-app-layout>
    <title>{{ env('APP_NAME') }} | Discount Requests</title>
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('adviceNotes.index') }}"><i class="icon-file-spreadsheet position-left"></i> ADVICE NOTES</a></li>
                <li class="active">Discount Requests</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    <div class="content">
        <div class="panel panel-white">
            <div class="panel-body">
                <h4 class="text-center text-default text-bold">LIST OF DISCOUNT REQUESTS</h4>
                <p class="text-center text-muted">Totals include all matching requests across pages, grouped by currency.</p>

                <form id="discountRequestFilter" method="GET" action="{{ route('discount_requests.index') }}">
                    <input type="hidden" name="status" id="discountRequestStatus" value="{{ $status }}">
                    <div class="row discount-filter-row form-group">
                        <div class="col-xs-6 col-lg-4">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="icon-search4"></i></span>
                                <input type="search" name="q" value="{{ $search }}" class="form-control"
                                    placeholder="Search invoice no, company, or requester" autocomplete="off">
                                <span class="input-group-btn">
                                    <button type="button" id="clearDiscountSearch" class="btn btn-default {{ $search === '' ? 'hidden' : '' }}">Clear</button>
                                </span>
                            </div>
                        </div>
                        <div class="col-xs-6 col-lg-3">
                            <select name="event" class="form-control" aria-label="Filter by event">
                                <option value="">All events</option>
                                @foreach ($events as $option)
                                    <option value="{{ $option->event_id }}" {{ $event === (string) $option->event_id ? 'selected' : '' }}>
                                        {{ $option->event_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xs-12 col-lg-5">
                            <div class="btn-group" id="discountStatusTabs" role="group" aria-label="Discount request status">
                                <button type="button" class="btn {{ $status === 'UNDER_REVIEW' ? 'btn-primary' : 'btn-default' }}" data-status="UNDER_REVIEW">
                                    Under Review <span class="badge" data-count="UNDER_REVIEW">{{ $counts['UNDER_REVIEW'] }}</span>
                                </button>
                                <button type="button" class="btn {{ $status === 'APPROVED' ? 'btn-primary' : 'btn-default' }}" data-status="APPROVED">
                                    Approved <span class="badge" data-count="APPROVED">{{ $counts['APPROVED'] }}</span>
                                </button>
                                <button type="button" class="btn {{ $status === '' ? 'btn-primary' : 'btn-default' }}" data-status="">
                                    All <span class="badge" data-count="all">{{ $counts['all'] }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <div id="discount-request-results">
                    @include('advice_note.partials.discount-request-results')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<style>
    #discount-request-results.is-loading {
        opacity: 0.55;
        pointer-events: none;
    }
    #discountStatusTabs .badge {
        margin-left: 6px;
    }
    .discount-filter-row .input-group,
    #discountStatusTabs {
        width: 100%;
    }
    #discountStatusTabs {
        display: flex;
    }
    #discountStatusTabs .btn,
    .discount-filter-row .form-control,
    .discount-filter-row .input-group-addon,
    .discount-filter-row .input-group-btn .btn {
        height: 36px;
    }
    #discountStatusTabs .btn {
        flex: 1;
        padding-left: 8px;
        padding-right: 8px;
        white-space: nowrap;
    }
    #discount-request-results .table > thead > tr > th,
    #discount-request-results .table > tbody > tr > td {
        padding: 10px 8px;
        vertical-align: middle;
    }
    #discount-request-results .nowrap {
        white-space: nowrap;
    }
    #discount-request-results .company-cell {
        min-width: 140px;
    }
    .discount-empty-state {
        padding: 36px 16px;
        text-align: center;
        color: #777;
    }
    .discount-totals {
        display: flex;
        flex-wrap: wrap;
        gap: 12px 32px;
        align-items: center;
        padding: 12px 16px;
        margin-bottom: 6px;
        background: #f3f7fa;
        border-left: 3px solid #2196f3;
    }
    .discount-totals strong {
        display: block;
        font-size: 16px;
        font-variant-numeric: tabular-nums;
    }
    @media (max-width: 1199px) {
        #discountStatusTabs { margin-top: 10px; }
    }
    @media (max-width: 767px) {
        #discount-request-results .table-responsive {
            border: 1px solid #ddd;
        }
    }
</style>

<script>
    (function () {
        var form = document.getElementById('discountRequestFilter');
        var results = document.getElementById('discount-request-results');
        var search = form.querySelector('[name="q"]');
        var statusInput = document.getElementById('discountRequestStatus');
        var tabs = document.getElementById('discountStatusTabs');
        var clearButton = document.getElementById('clearDiscountSearch');
        var timer;
        var activeRequest;

        function setActiveTab(status) {
            Array.prototype.forEach.call(tabs.querySelectorAll('[data-status]'), function (button) {
                var isActive = button.getAttribute('data-status') === status;
                button.classList.toggle('btn-primary', isActive);
                button.classList.toggle('btn-default', !isActive);
            });
        }

        function updateClearButton() {
            clearButton.classList.toggle('hidden', search.value.trim() === '');
        }

        function updateCounts(page) {
            Array.prototype.forEach.call(tabs.querySelectorAll('[data-count]'), function (badge) {
                var next = page.querySelector('[data-count="' + badge.getAttribute('data-count') + '"]');
                if (next) {
                    badge.textContent = next.textContent;
                }
            });
        }

        function loadResults(url) {
            if (activeRequest) {
                activeRequest.abort();
            }
            activeRequest = new AbortController();
            results.classList.add('is-loading');

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: activeRequest.signal
            })
                .then(function (response) { return response.text(); })
                .then(function (html) {
                    var page = new DOMParser().parseFromString(html, 'text/html');
                    var nextResults = page.getElementById('discount-request-results');
                    if (nextResults) {
                        results.innerHTML = nextResults.innerHTML;
                        updateCounts(page);
                    }
                    window.history.replaceState(null, '', url);
                })
                .catch(function (error) {
                    if (error.name !== 'AbortError') {
                        results.classList.remove('is-loading');
                    }
                })
                .finally(function () {
                    results.classList.remove('is-loading');
                });
        }

        function searchNow() {
            clearTimeout(timer);
            updateClearButton();
            var params = new URLSearchParams(new FormData(form));
            loadResults(form.action + '?' + params.toString());
        }

        form.querySelector('[name="event"]').addEventListener('change', searchNow);

        search.addEventListener('input', function () {
            updateClearButton();
            clearTimeout(timer);
            timer = setTimeout(searchNow, 350);
        });

        clearButton.addEventListener('click', function () {
            search.value = '';
            search.focus();
            searchNow();
        });

        tabs.addEventListener('click', function (event) {
            var button = event.target.closest('[data-status]');
            if (!button) {
                return;
            }
            statusInput.value = button.getAttribute('data-status');
            setActiveTab(statusInput.value);
            searchNow();
        });

        results.addEventListener('click', function (event) {
            var pageLink = event.target.closest('.pagination a, .sams-google-pagination a');
            if (pageLink) {
                event.preventDefault();
                loadResults(pageLink.href);
                return;
            }

            var statusLink = event.target.closest('[data-status-link]');
            if (statusLink) {
                event.preventDefault();
                statusInput.value = statusLink.getAttribute('data-status-link');
                setActiveTab(statusInput.value);
                searchNow();
            }
        });
    })();
</script>
