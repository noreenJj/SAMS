<x-app-layout>
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('api_logs.index') }}"><i class="icon-accessibility position-left"></i> API REQUESTS</a></li>
                <li class="active">View All API requests</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    <div class="content">
        <div class="panel panel-white">
            <div class="panel-body">
                <div class="api-logs-heading">
                    <h4>LIST OF API REQUEST RESPONSES</h4>
                </div>

                <div class="table-responsive api-logs-table-wrap">
                    <table class="table table-bordered table-striped table-hover api-logs-table">
                        <thead>
                            <tr>
                                <th class="text-bold text-center col-index">#</th>
                                <th class="text-bold col-response">Response Details</th>
                                <th class="text-bold col-reminder">Reminder</th>
                                <th class="text-bold text-center col-date">Date Received</th>
                                <th class="text-bold text-center col-status">STATUS</th>
                                <th class="text-bold text-center col-actions">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($response as $item)
                                <tr>
                                    <td class="text-center col-index" data-label="#">{{ $response->firstItem() + $loop->index }}</td>
                                    <td class="col-response" data-label="Response Details">
                                        <div class="api-log-text">{{ $item->response }}</div>
                                    </td>
                                    <td class="col-reminder" data-label="Reminder">
                                        <div class="api-log-text">{{ $item->reminder }}</div>
                                    </td>
                                    <td class="text-center col-date" data-label="Date Received">
                                        {{ $item->response_date ? date('d-m-Y h:i:s', strtotime($item->response_date)) : 'N/A' }}
                                    </td>
                                    <td class="text-center col-status" data-label="STATUS">{{ $item->status }}</td>
                                    <td class="text-center col-actions" data-label="ACTIONS">
                                        <a href="#" data-toggle="modal" data-target="#delete_response{{ $item->id }}" class="text-danger">
                                            Delete <i class="icon-bin"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted api-logs-empty">No API request responses found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="api-logs-pagination">
                    {{ $response->links() }}
                </div>
            </div>
        </div>
    </div>

    @foreach ($response as $item)
        <div id="delete_response{{ $item->id }}" class="modal fade" aria-modal="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header bg-danger">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h5 class="modal-title">Are you sure you want to delete this Response?</h5>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('api_logs.destroy', ['api_log' => $item->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="text-right">
                                <button type="button" data-dismiss="modal" class="btn btn-secondary">Close</button>
                                <button type="submit" class="btn btn-danger btn-ladda btn-ladda-spinner" data-style="slide-down">
                                    <span class="ladda-label">Yes, Delete</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</x-app-layout>

<style>
    .api-logs-heading {
        background-color: rgb(227, 232, 236);
        margin-bottom: 15px;
        padding: 12px 15px;
    }
    .api-logs-heading h4 {
        margin: 0;
        text-align: center;
    }
    .api-logs-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .api-logs-table {
        width: 100%;
        margin-bottom: 0;
    }
    .api-logs-table > thead > tr > th,
    .api-logs-table > tbody > tr > td {
        vertical-align: top;
        padding: 10px 8px;
    }
    .api-logs-table .col-index { width: 50px; white-space: nowrap; }
    .api-logs-table .col-date,
    .api-logs-table .col-status,
    .api-logs-table .col-actions { white-space: nowrap; }
    .api-logs-table .col-response { min-width: 220px; }
    .api-logs-table .col-reminder { min-width: 140px; }
    .api-log-text {
        white-space: normal;
        word-break: break-word;
        overflow-wrap: anywhere;
        line-height: 1.45;
    }
    .api-logs-empty { padding: 28px 12px !important; }
    .api-logs-pagination {
        margin-top: 15px;
        overflow-x: auto;
    }
    .api-logs-pagination .sams-google-pagination {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        width: 100%;
    }

    @media (max-width: 1199px) {
        .api-logs-table .col-response { min-width: 140px; }
        .api-logs-table .col-reminder { min-width: 96px; }
        .api-logs-table .col-date { white-space: normal; }
    }

    @media (max-width: 767px) {
        .api-logs-heading h4 { font-size: 16px; }
        .api-logs-table-wrap,
        .api-logs-table-wrap .sams-table-scroll {
            overflow: visible;
            border: 0;
        }
        .api-logs-table,
        .api-logs-table tbody,
        .api-logs-table tr,
        .api-logs-table td {
            display: block;
            width: 100% !important;
        }
        .api-logs-table thead { display: none; }
        .api-logs-table tbody tr {
            border: 1px solid #ddd;
            margin-bottom: 12px;
            background: #fff;
        }
        .api-logs-table tbody tr.sams-row-hidden {
            display: none !important;
        }
        .api-logs-table.table-striped > tbody > tr:nth-of-type(odd) {
            background: #fff;
        }
        .api-logs-table > tbody > tr > td,
        .content table.sams-table.api-logs-table > tbody > tr > td,
        .content table.sams-table.api-logs-table td.sams-action-cell {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            width: 100% !important;
            border: 0;
            border-bottom: 1px solid #eee;
            text-align: right;
            white-space: normal;
        }
        .api-logs-table > tbody > tr > td:last-child { border-bottom: 0; }
        .api-logs-table > tbody > tr > td:before {
            content: attr(data-label);
            flex: 0 0 38%;
            max-width: 140px;
            text-align: left;
            font-weight: 700;
            color: #555;
        }
        .api-logs-table .col-response,
        .api-logs-table .col-reminder {
            min-width: 0;
        }
        .api-logs-table .api-log-text {
            flex: 1;
            text-align: right;
        }
        .api-logs-table .api-logs-empty {
            display: block;
            text-align: center;
        }
        .api-logs-table .api-logs-empty:before { display: none; }
        .api-logs-pagination .sams-google-pagination {
            justify-content: center;
        }
    }
</style>
