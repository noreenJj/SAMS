@include('layouts.EventControl')
{{-- EXHIBITOR PARTICIPATIONS --}}
@can('View Participation Reports')
    <div class="panel panel-white">
        <div class=" panel-body ">
            <div class="row form-group table-responsive col-md-12">
                <div class=" form-group col-md-12 table-responsive">
                    <div class=" form-group col-md-12 zoom text-center">
                        <h4 class="text-bold text-center text-success" id="h2" style="font-size:3vmin">EXHIBITOR
                            PARTICIPATION TREND FOR
                            {{ $total_events }} EVENTS.</h1>
                            <a href="{{ route('exhibitors.index') }}">
                                <div id="exhibitor_chart2"></div>
                            </a>
                    </div>

                </div>
            </div>
        </div>
    @endcan
    {{-- EXHIBITOR PARTICIPATIONS --}}



    {{-- INVOICE AND COLLECTION SUMMARY --}}
    @can('View Collection Reports')
        <a href="{{ route('payments.index') }}">
            <div class=" panel" title="View Payment Corrections">
                <div class=" panel-body">
                    <div class=" form-group col-md-12 zoom table-responsive">
                        <div class=" form-group col-md-12 ">
                            <table class=" table table-bordered table-striped border-warning">
                                <thead>
                                    <tr style="background-color: rgb(232, 234, 240);">
                                        <th colspan="4" class=" text-center text-bold">INVOICE GENERATION AND COLLECTION
                                            SUMMARY (CURRENT EVENT).</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center text-bold text-uppercase">TOTAL INVOICE GENERATED</th>
                                        <th class="text-center text-bold text-uppercase">TOTAL EXPECTED AMOUNT</th>
                                        <th class="text-center text-bold text-uppercase">TOTAL AMOUNT PAID</th>
                                        <th class="text-center text-bold text-uppercase">BALANCE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class=" text-bold">
                                        <td class="text-center">{{ number_format($total_invoices) }} Invoices</td>
                                        <td class="text-center">
                                            {{ number_format($expected_tzs, 2) }} TZS
                                            <hr>
                                            {{ number_format($expected_usd, 2) }} USD
                                        </td>
                                        <td class="text-center text-success">
                                            {{ number_format($amount_paid_tzs, 2) }} TZS
                                            <hr>
                                            {{ number_format($amount_paid_usd, 2) }} USD
                                        </td>

                                        <td
                                            class="text-center @if ($expected_tzs - $amount_paid_tzs > 0) text-warning @else text-success @endif">
                                            {{ number_format($expected_tzs - $amount_paid_tzs, 2) }} TZS
                                            <hr>
                                            {{ number_format($expected_usd - $amount_paid_usd, 2) }} USD
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    @endcan
    {{-- INVOICE AND COLLECTION SUMMARY --}}


    @can('VIEW SAMMARY REPORT')
        <div class="panel panel-white">
            <div class="panel-body">
                <div class="form-group row  table-responsive">

                    <div class="zoom col-md-4  form-group  bg-primary ">
                        <a href="{{ route('Exhibition-Events.index') }}" class=" text-white">
                            <h3 class="no-margin">{{ number_format($total_events) }}</h3>
                            <b class=" text-uppercase text-bold">Total Registered Events</b>
                        </a>
                    </div>

                    <div class=" zoom col-md-4  form-group bg-success">
                        <div class="  form-group">
                            <a href="{{ route('sectors.index') }}" class=" text-white ">
                                <h3 class="no-margin">{{ number_format($sectorCount) }}</h3>
                                <b class=" text-uppercase text-bold">Total Sectors</b>
                            </a>
                        </div>
                    </div>

                    <div class="zoom col-md-4  form-group  bg-teal-400">
                        <a href="{{ route('companies.index') }}" class=" text-white ">
                            <h3 class="no-margin">{{ number_format($companies) }}</h3>
                            <b class=" text-uppercase text-bold">Total Registered Companies</b>
                        </a>
                    </div>


                    <div class="zoom col-md-4  form-group  bg-pink">
                        <div class="  form-group ">
                            <a href="{{ route('products.index') }}" class=" text-white">
                                <h3 class="no-margin">{{ number_format($exhibited_products) }}</h3>
                                <b class=" text-uppercase text-bold">Exhibited Products</b>
                            </a>
                        </div>
                    </div>

                    <div class="zoom col-md-4  form-group bg-brown">
                        <div class="  form-group ">
                            <a href="{{ route('products.index') }}" class=" text-white">
                                <h3 class="no-margin ">{{ number_format($allExhibitors) }}</h3>
                                <b class=" text-uppercase text-bold">Total All Event Exhibitors</b>
                            </a>
                        </div>
                    </div>

                    <div class="zoom col-md-4  form-group bg-pink-800">
                        <div class="  form-group ">
                            <a href="{{ route('discover_exhibitor.index') }}" class=" text-white">
                                <h3 class="no-margin ">{{ number_format($currentExhibitors) }}</h3>
                                <b class=" text-uppercase text-bold">Total Current Event Exhibitors</b>
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    @endcan



    {{-- internal User --}}
