<div class="hidden">
    <span data-count="UNDER_REVIEW">{{ $counts['UNDER_REVIEW'] }}</span>
    <span data-count="APPROVED">{{ $counts['APPROVED'] }}</span>
    <span data-count="all">{{ $counts['all'] }}</span>
</div>

<div aria-live="polite">
    @forelse ($totals as $total)
        <div class="discount-totals">
            <strong>{{ $total->currency ?: 'Currency unspecified' }}</strong>
            <div>Invoice total<strong>{{ number_format($total->invoice_total, 2) }}</strong></div>
            <div>Total discount requested<strong>{{ number_format($total->requested_total, 2) }}</strong></div>
        </div>
    @empty
        <div class="discount-totals">
            <div>Invoice total<strong>0.00</strong></div>
            <div>Total discount requested<strong>0.00</strong></div>
        </div>
    @endforelse
</div>

<div class="clearfix form-group">
    <p class="text-muted pull-left" style="margin-top: 8px;">
        @if ($discountRequests->total() === 0)
            0
            @if ($status === 'UNDER_REVIEW')
                under review
            @elseif ($status === 'APPROVED')
                approved
            @endif
            requests
        @else
            Showing {{ $discountRequests->firstItem() }} to {{ $discountRequests->lastItem() }}
            of {{ $discountRequests->total() }}
            @if ($status === 'UNDER_REVIEW')
                under review
            @elseif ($status === 'APPROVED')
                approved
            @endif
            requests
        @endif
        @if ($search !== '')
            matching “{{ $search }}”
        @endif
    </p>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th class="text-center nowrap">#</th>
                <th class="text-bold nowrap">INVOICE NO</th>
                <th class="text-bold">COMPANY</th>
                <th class="text-bold text-right nowrap">TOTAL AMOUNT</th>
                <th class="text-bold text-right nowrap">AMOUNT REQUESTED</th>
                <th class="text-bold nowrap">REQUESTED BY</th>
                <th class="text-bold nowrap">REQUEST DATE</th>
                <th class="text-bold text-center nowrap">STATUS</th>
                <th class="text-bold text-center nowrap">ACTION</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($discountRequests as $key => $item)
                @php
                    $invoiceNo = $item->sp_invoice_no ?: $item->advice_note_id;
                    $requestedBy = trim(($item->first_name ?? '') . ' ' . ($item->last_name ?? ''));
                    $approved = !empty($item->finally_assessed_by);
                @endphp
                <tr>
                    <td class="text-center nowrap">{{ $discountRequests->firstItem() + $key }}</td>
                    <td class="nowrap">
                        <a href="{{ route('review_invoice_discount', ['id' => $item->advice_note_id]) }}"
                            class="text-bold"
                            title="Review discount for {{ $invoiceNo }}">{{ $invoiceNo }}</a>
                    </td>
                    <td class="company-cell">{{ $item->companyName ?? 'N/A' }}</td>
                    <td class="text-right nowrap">{{ number_format($item->total_amount, 2) }} {{ $item->currency }}</td>
                    <td class="text-right nowrap">
                        {{ number_format($item->requested_amount, 2) }} {{ $item->currency }}
                        <span class="text-muted">({{ number_format($item->discount, 2) }}%)</span>
                    </td>
                    <td class="nowrap">{{ $requestedBy !== '' ? $requestedBy : 'N/A' }}</td>
                    <td class="nowrap">
                        @if ($item->request_date)
                            {{ date('d M, Y h:i A', strtotime($item->request_date)) }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td class="text-center nowrap">
                        @if ($approved)
                            <span class="label label-success">APPROVED</span>
                        @else
                            <span class="label label-warning">UNDER REVIEW</span>
                        @endif
                    </td>
                    <td class="text-center nowrap">
                        <a href="{{ route('review_invoice_discount', ['id' => $item->advice_note_id]) }}"
                            class="btn btn-default btn-sm text-primary text-bold">
                            {{ $approved ? 'View' : 'Review' }}
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">
                        <div class="discount-empty-state">
                            @if ($search !== '')
                                <p class="text-bold">No discount requests match “{{ $search }}”.</p>
                                <p>Try another invoice number, company, or requester.</p>
                            @elseif ($status === 'UNDER_REVIEW')
                                <p class="text-bold">No discount requests are under review.</p>
                                @if ($counts['APPROVED'] > 0)
                                    <p>Approved requests are available in the Approved tab.</p>
                                    <button type="button" class="btn btn-default" data-status-link="APPROVED">View approved requests</button>
                                @endif
                            @elseif ($status === 'APPROVED')
                                <p class="text-bold">No approved discount requests found.</p>
                            @else
                                <p class="text-bold">No discount requests found.</p>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="text-right">
    {{ $discountRequests->links() }}
</div>
