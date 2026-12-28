<style>
    @page {
        margin: 25mm 15mm 18mm 15mm;
    }

    .invoice-document {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 12px;
        color: #111827;
        width: 100%;
        max-width: 100%;
    }

    .invoice-document table {
        width: 100%;
        border-collapse: collapse;
    }

    .invoice-document .right { text-align: right; }
    .invoice-document .center { text-align: center; }
    .invoice-document .muted { color: #6b7280; font-size: 10px; }

    .invoice-document .header-line-blue { height: 5px; background: #1d4ed8; }
    .invoice-document .header-line-green { height: 5px; background: #16a34a; margin-bottom: 14px; }

    .invoice-document .invoice-title {
        font-size: 18px;
        font-weight: bold;
        letter-spacing: 2px;
    }

    .invoice-document .box {
        border: 1px solid #e5e7eb;
        padding: 10px;
        border-radius: 6px;
    }

    .invoice-document .items th {
        background: #f1f5f9;
        font-size: 11px;
        text-transform: uppercase;
        border: 1px solid #d1d5db;
        padding: 6px;
    }

    .invoice-document .items td {
        border: 1px solid #e5e7eb;
        padding: 6px;
    }

    .invoice-document .totals .grand {
        font-size: 13px;
        font-weight: bold;
    }

    .invoice-document .watermark {
        position: fixed;
        top: 45%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-30deg);
        font-size: 80px;
        font-weight: bold;
        color: rgba(0,0,0,0.07);
        z-index: -1;
        pointer-events: none;
    }

    .invoice-document footer {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        height: 12mm;
        font-size: 9px;
        color: #374151;
        border-top: 1px solid #e5e7eb;
    }

    .invoice-document .footer-table td {
        padding: 2px 6px;
        vertical-align: middle;
    }

    @media screen {
        .invoice-document footer {
            position: static;
            height: auto;
            margin-top: 16px;
        }

        .invoice-document .watermark {
            position: absolute;
        }
    }

    @media screen and (max-width: 768px) {
        .invoice-document .invoice-meta,
        .invoice-document .invoice-meta tbody,
        .invoice-document .invoice-meta tr,
        .invoice-document .invoice-meta td {
            display: block;
            width: 100%;
        }

        .invoice-document .invoice-meta td.right {
            text-align: left;
            margin-top: 10px;
        }

        .invoice-document .invoice-items-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .invoice-document .items {
            min-width: 520px;
        }

        .invoice-document .box {
            word-break: break-word;
        }

        .invoice-document .invoice-header,
        .invoice-document .invoice-header thead,
        .invoice-document .invoice-header tbody,
        .invoice-document .invoice-header tr,
        .invoice-document .invoice-header th,
        .invoice-document .invoice-header td {
            display: block;
            width: 100%;
            text-align: center !important;
        }

        .invoice-document .invoice-header th,
        .invoice-document .invoice-header td {
            padding: 4px 0;
        }

        .invoice-document .watermark {
            font-size: 48px;
        }
    }

    .pagenum:before { content: counter(page); }
    .pagecount:before { content: counter(pages); }
</style>

<div class="invoice-document">
{{-- ================= WATERMARK ================= --}}
@if ($item->advice_note_status === 'CANCELED')
    <div class="watermark">CANCELLED</div>
@elseif ($item->amount_paid >= $item->total_amount && $item->total_amount > 0)
    <div class="watermark">PAID</div>
@endif

{{-- ================= HEADER ================= --}}
<table class="invoice-header">
    @include('reports.reports_layouts.report_header')
</table>

<div class="header-line-blue"></div>
<div class="header-line-green"></div>

{{-- ================= META ================= --}}
<table class="invoice-meta">
    <tr>
        <td>
            <div class="invoice-title">INVOICE</div>
            <div class="muted">Invoice #: {{ $item->advice_note_id }}</div>
            <div class="muted">
                Control No:
                <strong style="letter-spacing:2px;color:#1d4ed8;">
                    {{ $item->control_number ?? 'Not Issued' }}
                </strong>
            </div>
        </td>
        <td class="right">
            <div class="box">
                <b>Issue Date:</b> {{ date('M d, Y', strtotime($item->advice_note_created_at)) }}<br>
                <b>Deadline:</b> {{ date('M d, Y', strtotime($item->advice_note_deadline)) }}<br>
                <b>Total:</b> {{ number_format($item->total_amount,2) }} {{ $item->currency }}<br>
                <b>Paid:</b> {{ number_format($item->amount_paid,2) }} {{ $item->currency }}<br>
                <b>Balance:</b>
                <span style="color:#dc2626">
                    {{ number_format($item->total_amount - $item->amount_paid,2) }}
                    {{ $item->currency }}
                </span>
            </div>
        </td>
    </tr>
</table>

<br>

{{-- ================= BILL TO ================= --}}
<div class="box">
    <b>Invoiced To</b><br>
    {{ $item->companyName }}<br>
    TSRN: {{ $item->registrationID }}<br>
    {{ $item->companyAddress ?? '' }} {{ $item->companyLocation }}<br>
    Email: {{ $item->companyEmail ?? '-' }} |
    Tel: {{ $item->companyPhone ?? '-' }}<br>
    TIN: {{ $item->tinNo ?? '-' }}
</div>

<br>

<p><b>Description:</b> Charges for participation in {{ $item->event_name }}.</p>

{{-- ================= ITEMS ================= --}}
<div class="invoice-items-wrap">
<table class="items sams-table-skip">
    <thead>
        <tr>
            <th>Particular</th>
            <th class="center">Qty</th>
            <th class="right">Unit Price</th>
            <th class="right">Sub Total</th>
        </tr>
    </thead>
    <tbody>
        @php $total = 0; @endphp
        @foreach ($particulars as $p)
            @php
                $line = $p->particular_quantity * $p->cost_for_one_particular;
                $total += $line;
            @endphp
            <tr>
                <td>
                    {{ $p->particular_name }}
                    <div class="muted">{{ $p->particular_category }} @if ($p->particular_description) [{{ $p->particular_description }}] @endif</div>
                </td>
                <td class="center">{{ number_format($p->particular_quantity,2) }}</td>
                <td class="right">{{ number_format($p->cost_for_one_particular,2) }} {{ $p->type_of_currency }}</td>
                <td class="right">{{ number_format($line,2) }} {{ $p->type_of_currency }}</td>
            </tr>
        @endforeach
    </tbody>
    @php $vat = $item->total_vat_amount ?? ($item->vat ? round($total * 0.18, 2) : 0); @endphp
    <tbody class="totals">
        <tr>
            <td class="right" colspan="3">Sub Total</td>
            <td class="right">{{ number_format($total,2) }} {{ $item->currency }}</td>
        </tr>
        @if ($vat > 0)
        <tr>
            <td class="right" colspan="3">VAT (18%)</td>
            <td class="right">{{ number_format($vat,2) }} {{ $item->currency }}</td>
        </tr>
        @endif
        @if (($item->with_holding_tax ?? 0) > 0)
        <tr>
            <td class="right" colspan="3">Withholding Tax</td>
            <td class="right">&minus;{{ number_format($item->with_holding_tax, 2) }} {{ $item->currency }}</td>
        </tr>
        @endif
        <tr class="grand">
            <td class="right" colspan="3">TOTAL</td>
            <td class="right">{{ number_format($item->total_amount ?? ($total + $vat),2) }} {{ $item->currency }}</td>
        </tr>
    </tbody>
</table>
</div>

<br>

{{-- ================= PAYMENT CHANNEL (PRESERVED) ================= --}}
@if ($item->control_number)
    @include('advice_note.InvoiceLayouts.BankDetails')
@endif

<br>

{{-- ================= QR ================= --}}
<div class="center">
    <img src="data:image/png;base64,{{ base64_encode(
        QrCode::size(55)->generate(env('APP_URL').'/verify/'.$item->advice_note_id)
    ) }}">
    <div class="muted" style="letter-spacing:5px">
        {{ $item->advice_note_id }}
    </div>
</div>

{{-- ================= FOOTER (OWNERSHIP ADDED – SMALL) ================= --}}
<footer>
    <table class="footer-table" width="100%">
        <tr>
            <td>
                © {{ date('Y') }} Tanzania Trade Development Authority (TANTRADE) • System Generated
            </td>
            <td class="right">
                Page <span class="pagenum"></span>/<span class="pagecount"></span>
            </td>
        </tr>
    </table>
</footer>
</div>
