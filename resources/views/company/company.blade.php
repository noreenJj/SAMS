<x-app-layout>
    <title>{{ env('APP_NAME') }} | Companies</title>
    <!-- dashboard -->
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class=" icon-home position-left"></i>Home</a></li>
                <li class="active">View All Companies</li>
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

            <div class="panel-body table-responsive">
                <div class=" row">

                    <div class=" form-group  col-md-12">
                        <div class=" form-group">
                            @include('company.NewCompanyRegistration')
                           </div>
                        {{-- <a href="{{ route('companies.create') }}" class=" btn btn-success">Register Company <i
                                class=" icon-add-to-list"></i></a> --}}
                    </div>
                </div>
                <div class=" form-group ">
                    <select id="search-select" name="search" class=" form-control"
                    onchange="location = this.value;">
                   </select>
                </div>

                <div class="form-group">
                    <table class=" table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class=" text-bold text-center">#</th>
                                <th class=" text-bold text-center">TSRN</th>
                                <th class=" text-bold text-center">COMPANY NAME</th>
                                <th class=" text-bold text-center">COMPANY PHONE</th>
                                <th class=" text-bold text-center">COMPANY EMAIL</th>
                                <th class=" text-bold text-center">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i=1; @endphp
                            @foreach ($companies as $item)
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td><a href="{{ route('company_profile',['companyId'=>$item->registrationID]) }}"><b>{{ $item->registrationID }}</b></a></td>
                                    <td class=" text-uppercase">{{ $item->companyName }}</td>
                                    <td>{{ $item->companyPhone }}</td>
                                    <td>{{ $item->companyEmail }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('company_profile',['companyId'=>$item->registrationID]) }}"
                                            class=" btn btn-primary"> View Company <i class=" icon-arrow-right13"></i></a>
                                        

                                            
                                    </td>
                                </tr>
                                @php $i++; @endphp
                            @endforeach
                        </tbody>
                    </table>
                   
                </div>
                <div class=" mb-10 text-right form-group">
                    {{ $companies->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
<script>
    $(document).ready(function() {
        $('#search-select').select2({
            ajax: {
                url: '{{ route('search_companies') }}', // URL for the AJAX request
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term // Search query
                    };
                },
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            return {
                                id: '{{ env('APP_URL') }}/customerReg/company_profile/' +
                                    item.registrationID,
                                text: item.registrationID+' || '+item.companyName+' || '+ item.companyPhone+' || '+ item.companyEmail,
                            };
                        })
                    };
                },
                cache: true
            },
            placeholder: 'Search Companies (write company name or Tantrade Service Registration Number) . . .',
            minimumInputLength: 0,
        });
    });
</script>