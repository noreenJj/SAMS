<style>
    table {
        width: 100%;
    }

    .thead {
        background-color: rgb(231, 229, 240);
    }

    body {
        font-family: 'Arial';
    }
</style>

<div style=" font-family:Arial;font-size:12px">
    <table style="width: 100%;">
        @include('reports.reports_layouts.report_header')
    </table>
    <br>
    <div style="width: 100%; border-bottom:10px solid blue;"></div>
    <div style="width: 100%; border-bottom:10px solid green;"></div>


    <br>
    <table style="width: 100%;font-size:12px">
        <thead>

            <tr>
                <th colspan="2">
                    <b>CONTROL NO: <b style="color:blue; letter-spacing:3px;">
                            @if ($item->sp_invoice_no != null && $item->control_number == null)
                                <a href="{{ route('adviceNotes.show', ['adviceNote' => $item->advice_note_id]) }}"
                                    class=" text-brown-300"> Refresh <i class=" icon-database-refresh"></i></a>
                            @elseif ($item->sp_invoice_no == null)
                                Not Requested
                                @else{{ $item->control_number }}
                        </b>
                        @endif
                    </b>
                    @if ($item->advice_note_status == 'CANCELED')
                        <label style="background-color: red;padding:1%;color:white;border-radius:5%;">
                            <b style="text-align:center">C A N C E L E D</b>
                        </label>
                    @endif

                </th>

                <th colspan="2">
                    <b style=" text-align:center; float:right;"> INVOICE # <b>{{ $item->advice_note_id }}</b></b>
                </th>
            </tr>

        </thead>
        <tbody>
            <tr>
                <td colspan="2">
                    <br>
                    <p><b>Invoiced To:</b></p>
                    <b>TSRN: </b>{{ $item->registrationID }}<br>
                    <b>Customer Name:</b> {{ $item->companyName }}<br>
                    <b>Address:</b> {{ $item->companyAddress ?? '' }} {{ $item->companyLocation }}<br>
                    <b>Email:</b> {{ $item->companyEmail ?? '-' }}<br>
                    <b> Tel:</b> {{ $item->companyPhone ?? '-' }}<br>
                    <b style="margin-left:auto;margin-right:0">TIN NO: <b
                            style="font-family:Chilanka">{{ $item->tinNo ?? '-' }}</b></b><br>

                </td>
                <td style="text-align: right;" colspan="2">
                    <p style="color:rgb(28, 28, 29);"><b>Payment Details:</b></p>
                    <b>Total Amount: </b> {{ number_format($item->total_amount - $item->discount, 2) }}
                    {{ $item->currency }}<br>
                    <b>Date Of Issue:</b> {{ date('M d, Y', strtotime($item->advice_note_created_at)) }}<br>
                    <b>Deadline Date: </b> {{ date('M d, Y', strtotime($item->advice_note_deadline)) }}<br>
                    {{-- @if ($item->amount_paid > 0) --}}
                    <b>Amount Paid: <b style="color: green;">{{ number_format($item->amount_paid, 2) }}
                            {{ $item->currency }}</b></b><br>
                    <b>Balance: <b style="color: red;">{{ number_format($item->total_amount - $item->amount_paid, 2) }}
                            {{ $item->currency }}</b></b><br><br>
                    {{-- <div style="padding: 1%;background-color:rgb(40, 228, 212);border-radius:4%; color:blue; border:1px solid green;"><b>Status: </b>{{ $item->advice_note_status }}</div> --}}
                </td>
            </tr>
        </tbody>
    </table>

    <br>
    <p><b>Descriptions:</b> Being charged for Participating {{ $item->event_name }}.
    </p>
    <table border="1" cellpadding="2" style="font-size:12px">
        <thead>
            <tr class=" thead">
                <th style="text-align: center">Particular Name</th>
                <th style="text-align: center">Qty</th>
                <th style="text-align: center">Unit Price</th>
                <th style="text-align: center">Sub Total</th>
            </tr>
        </thead>
        <tbody>
            @php $total=0; @endphp
            @foreach ($particulars as $particular)
                <tr>
                    <td>{{ $particular->particular_name }} - <i
                            style="font-size: 10px;">{{ $description = $particular->particular_description }}
                            ({{ $particular->particular_category }})
                        </i></td>
                    <td style="text-align: center">{{ number_format($particular->particular_quantity, 2) }}</td>
                    <td style="text-align: right;">{{ number_format($particular->cost_for_one_particular, 2) }}
                        {{ $particular->type_of_currency }}</td>
                    <td style="text-align: right;">
                        {{ number_format($subtotal = $particular->cost_for_one_particular * $particular->particular_quantity) }}
                        {{ $particular->type_of_currency }}</td>

                </tr>
                @php $total=$total+$subtotal; @endphp
            @endforeach
            <tr>
                <td colspan="3" style=" text-align:right">Sub Total </td>
                <td style=" text-align:right">{{ number_format($total, 2) }} {{ $particular->type_of_currency }}
                </td>
            </tr>

            @if ($item->vat > 0)
                <tr>
                    <td colspan="3" style="text-align: right">VAT (18%)</td>
                    <td style="text-align: right">{{ number_format($vat = $total * 0.18, 2) }}
                        {{ $particular->type_of_currency }}</td>
                </tr>
            @else
                @php $vat=0; @endphp
            @endif

            {{-- TOTAL COSTS --}}
            @php
                $total = $total + $vat;
                $grand_total = $total;
            @endphp
            {{-- TOTAL COSTS --}}
            <tr>
                <td colspan="3" style="text-align:right"> TOTAL COST: </td>
                <td style="text-align:right"><b>{{ number_format(ceil($grand_total * 100) / 100, 2) }}</b>
                    {{ $item->currency }}</td>
            </tr>

            {{-- descriptions  --}}
            @if ($item->advice_note_description || $item->discount > 0)
                <tr>
                    <td colspan="4" style="font-size: 12px;text-align:justify">
                        @if ($item->discount > 0)
                            This invoice has been applied with a withholding Tax
                            {{-- {{ $item->discount }}% of
                            {{ number_format(ceil(($item->discountAmount + $item->total_amount) * 100) / 100), 2 }}
                            which is
                            equal to {{ number_format(ceil($item->discountAmount * 100) / 100, 2) }} --}}
                        @endif {{ $item->advice_note_description }}
                    </td>
                </tr>
            @endif
            {{-- end description  --}}

        </tbody>
    </table>


    {{-- ############# --}}

    @if ($item->control_number != null)
        {{-- ****** BANK TRANSFER DETAILS ******* --}}
        @include('advice_note.InvoiceLayouts.BankDetails')
        {{-- ******** /End Bank TRANSFER DETAILS ****** --}}
    @endif

    <br>
    <table>
        <tr>
            <td style=" text-align:center;" colspan="4">
                <img
                    src="data:images/png;base64, {{ base64_encode(QrCode::size(50)->generate(env('APP_URL') . '/verify/' . $item->advice_note_id)) }} "><br>
                <b style="font-size:6px; font-famil:cambria; letter-spacing:7px;">{{ $item->advice_note_id }}</b>
            </td>
        </tr>
    </table>



</div>
