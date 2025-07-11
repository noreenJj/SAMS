<x-app-layout>
    <title>{{ env('APP_NAME') }} | Service Booking</title>
    {{-- page header --}}
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
    <div class="breadcrumb-line breadcrumb-line-component">
        <ul class="breadcrumb">
            <li><a href="#"><i class=" icon-home position-left"></i>Home</a></li>
            <li class="active"> Book services </li>
        </ul>
        <ul class="breadcrumb-elements">
         @include('layouts.help')
        </ul>
    </div>
    </div>
 <!-- /page header -->

 <!-- Content area -->
 <div class="content">

 <div class="panel panel-white">

 <div class=" panel-body">
    <div class=" form-group p-20">
        <h3 class="panel-title text-bold text-uppercase text-center">EXHIBITION EXTRA SERVICES BOOKING</h3>
        <p><b class=" text-danger">Note!</b> Extra service will be booked only if you have been confirmed as an exhibitor</p>
    </div>

    
    {{--  error message  --}}
    <div class=" form-group">
        @if ($errors->any())
        @foreach ($errors->all() as $error)
        <span class="text-danger ml-10">{{ $error }}</span>
        @endforeach
        @endif
    </div>
    {{--  end error message  --}}
        {{--  make booking here  --}}
       <form action="{{ route('book-services.store') }}" method="POST">
           @csrf
        <div class=" row form-group">
            {{-- checking if any customer available  --}}
            @php $i=0; @endphp
            @foreach ($booked_services as $item)
            <input type="hidden" name="customer_name" value="{{ $item->company_id }}">
            @php $i++; @endphp
            @endforeach

           {{-- INTERNAL USERS --}}
            
           @if ($i==0)
            <div class=" form-group col-md-6">
                <label>Select Customer (Company) <i class=" text-danger">*</i></label>
                <select id="search-select" name="customer_name" required>
                </select>
            </div>
            @endif
            
            {{-- END INTERNAL USERS --}}
            {{-- end of logics --}}
            <div class=" form-group col-md-4">
                <label>Select Service To Book <i class=" text-danger">*</i></label>
                <select name="service_name" class="bootstrap-select " data-live-search="true" data-width="100%" required>
                    <option value="">- - - - Select Service - - - -</option>
                    @foreach ($services as $service)
                    <option value="{{ $service->serviceID }}">{{ $service->serviceName }} ____ {{ number_format($service->serviceCost,2) }} {{ $service->type_of_currency }}</option>
                    @endforeach
                </select>
            </div>
            <div class=" col-md-2 form-group">
                <label>Service Quantity <i class="text-danger">*</i></label>
                <input type="number" name="service_quantity" class=" form-control" min="1" value="1" required>
            </div>
            {{-- exhibition year --}}
           @foreach ($services as $val)
           @endforeach
           <input type="hidden" name="exhibition_year" value="{{ $val->service_event ?? '' }}">
           {{-- end exhibition year --}}

            <div class=" col-md-12 form-group text-right form-group">
                <button class=" btn btn-primary">Add Service <i class=" icon-plus2"></i></button>
            </div>
        </div>
       </form>
       {{--   end booking --}}

       {{--  booked services  --}}
       <div class=" form-group">
           <table class=" table table-bordered table-striped table-responsive">
               <thead>

                <tr>
                    @if (Auth::user()->account_type==1)
                    @foreach ($booked_services as $data)
                    @endforeach
                    <th colspan="6" class="text-uppercase text-center text-bold"><h4>Services Booking For  <b class=" text-primary"><q>{{ $data->companyName ?? '(Customer Name)' }}</q></b> </h4></th>
                    @elseif (Auth::user()->account_type==2)
                    <th class=" text-center text-bold" colspan="6">LIST OF BOOKED SERVICES</th>
                    @endif
                </tr>

                   <tr>
                       <th class=" text-bold">#</th>
                       <th class=" text-bold text-uppercase text-center">Service Name</th>
                       <th class=" text-bold text-uppercase text-center">Service Qty</th>
                       <th class=" text-bold text-uppercase text-center">Unit Cost</th>
                       <th class=" text-bold text-uppercase text-center">Sub Total</th>
                       <th class=" text-bold text-uppercase text-center">Action</th>
                   </tr>
               </thead>
               <tbody>
                   @php $i=1; $subtotal=0; @endphp
                @foreach ($booked_services as $item)
                <tr>
                    <td>{{ $i }}</td>
                    <td>{{ $item->serviceName }}</td>
                    <td class=" text-center">{{ $item->service_quantity }}</td>
                    <td>{{ number_format($item->serviceCost,2) }}</td>
                    <td>{{ number_format($item->serviceCost*$item->service_quantity,2) }} {{ $item->type_of_currency }}</td>
                    <td class=" text-center">
                        <form action="{{ route('book-services.destroy',['book_service'=>$item->service_charge_id]) }}" method="POST">
                            @csrf
                        @method('DELETE')
                        <button type=" submit" class=" btn btn-danger"> Remove <i class=" icon-cross2"></i></button>
                        </form>
                    </td>
                </tr>
                @php
                $i++;
                $subtotal=$subtotal+$item->serviceCost*$item->service_quantity;
            @endphp
            @endforeach
            <tr>
                <td colspan="4" class=" text-right">VAT (18%)</td>
                <td>{{ number_format($vat=$subtotal*0.18,2) }} {{ $item->type_of_currency ?? '' }}</td>
            </tr>
            <tr style="font-size:2vmin" class=" text-primary text-bold">
                <td colspan="4" class=" text-right">Total Cost</td>
                <td>{{ number_format($vat+$subtotal,2) }} {{ $item->type_of_currency ?? '' }}</td>
            </tr>

               </tbody>
           </table>
       </div>
       {{--  end of booked service  --}}



       @if ($i>1)
       <form action="{{ route('adviceNotes.store') }}" method="POST">
        @csrf
        <input type="hidden" name="company_id" value="{{ $item->company_id }}">
        <input type="hidden" name="exhibition_year" value="{{ $item->exhibition_year }}">
        <input type="hidden" name="event" value="{{ $item->service_event }}">
        <input type="hidden" name="advice_note" value="advice_note">
        <input type="hidden" name="vat" value="1">
        <div class=" row">
               <div class=" col-md-12 text-right">
                <button type="submit" class=" btn btn-success btn-default btn-ladda btn-ladda-spinner ">
                    Confirm Booking
                </button>
            </div>
        </div>
        </form>
       @endif


    </div>
</div>
 </div>
 <!-- /content area -->
 </div>
 <!-- /main content -->
 </x-app-layout>

 <script>
    $(document).ready(function() {
        $('#search-select').select2({
            ajax: {
                url: '{{ route('search-exhibitors') }}', // URL for the AJAX request
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term // Search query
                    };
                },
                processResults: function(data) {
                    // print(data);
                    return {
                        results: $.map(data, function(item) {
                            return {
                                id: item.companyID,
                                text: item.registrationID + ' || ' + item.companyName +
                                    ' || ' + item.companyPhone + ' || ' + item.companyEmail,
                            };
                        })
                    };
                },
                cache: true
            },
            placeholder: 'Search from exhibitors List',
            minimumInputLength: 0,
        });
    });
</script>
