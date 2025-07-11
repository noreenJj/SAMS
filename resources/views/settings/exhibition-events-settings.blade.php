<x-app-layout>
    <title>{{ env('APP_NAME') }} | Exhibition Event</title>
    <style>
        .zoom {
            padding: 2%;
            transition: transform .5s;
        }

        .zoom:hover {
            -ms-transform: scale(1.1);
            -webkit-transform: scale(1.1);
            transform: scale(1.1);
        }
    </style>
    {{-- page header --}}
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('Exhibition-Events.index') }}"><i class="icon-home2 position-left"></i> Exhibition -
                        Events</a></li>
                <li class="active">Manage exhibition events</li>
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
            <div class="panel-heading">
                <h6 class="panel-title text-bold">EXHIBITION EVENTS</h6>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="collapse"></a></li>
                        <li><a data-action="reload" onclick="updateDiv()"></a></li>
                        <li><a data-action="close"></a></li>
                    </ul>
                </div>
            </div>

            <div class=" panel-body">

                {{-- response messages --}}

                {{-- validation messages --}}
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <span class="alert text-danger">{{ $error }} ,</span>
                    @endforeach
                @endif

                <div class="form-group text-right">
                    <a class=" btn btn-default border-primary text-primary" data-toggle="modal"
                        data-target="#new_event">Add Event <i class=" icon-plus2"></i><i
                            class=" icon-calendar22"></i></a>
                </div>
                <div class=" table-responsive">

                    {{-- AUTO SEARCH --}}
                    <div class=" form-group">
                        <form data-action="{{ route('search_event') }}" id="searcheEvent" method="POST">
                            @csrf
                            <div class="form-group has-feedback">
                                <input type="text" id="search" name="search" class="form-control input-sm"
                                    placeholder="Search here . . . . . ." id="search">
                                <div class="form-control-feedback">
                                    <i class=" icon-search4"></i>
                                </div>
                            </div>
                        </form>
                    </div>
                    {{-- END AUTOSEARCH --}}

                    <div class="form-group">
                        <table class="table table-responsive table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class=" text-center text-bold">#</th>
                                    <th class=" text-center text-bold">Event Name</th>
                                    <th class=" text-center text-bold">Event Start</th>
                                    <th class=" text-center text-bold">Event End</th>
                                    <th class=" text-center text-bold">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($events as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->event_name }}</td>
                                        <td>{{ $item->event_start_date }}</td>
                                        <td>{{ $item->event_end_date }}</td>
                                        {{-- <td class=" text-center">
                                            @if ($item->event_status == 0)
                                                <label class=" label label-default p-5">FINISHED</label>
                                            @else
                                                <label class=" label label-success p-5">IN PROGRESS</label>
                                            @endif
                                        </td> --}}

                                        {{--  action selector  --}}
                                        <td class="text-center">
                                            <ul class="icons-list">
                                                <li class="dropdown">
                                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                                        <i class="icon-menu4"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-right">
                                                        @can('Update Events')
                                                            <li>
                                                                <a data-toggle="modal"
                                                                    data-target="#edit{{ $item->event_id }}"
                                                                    class=" text-primary"><i class=" icon-pencil7"></i> Edit
                                                                    Event</a>
                                                            </li>
                                                        @endcan
                                                        @can('Delete Events')
                                                            <li>
                                                                <a data-toggle="modal"
                                                                    data-target="#delete{{ $item->event_id }}"
                                                                    class=" text-danger"><i class=" icon-bin"></i> Delete
                                                                    Event</a>
                                                            </li>
                                                        @endcan
                                                    </ul>
                                                </li>
                                            </ul>
                                        </td>
                                        {{--  //end action selector  --}}
                                    </tr>
                                    {{-- edit --}}
                                    <div id="edit{{ $item->event_id }}" class="modal fade" aria-modal="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary">
                                                    <h4 class="modal-title text-bold text-center text-uppercase">
                                                        {{ $item->event_name }} SETTING UPDATE</h5>
                                                </div>
                                                <div class="modal-body">

                                                    <div class=" form-group">
                                                        <code>Note!</code> fields with " <i class=" text-danger">*</i> "
                                                        mark are required
                                                    </div>

                                                    <form
                                                        action="{{ route('Exhibition-Events.update', ['Exhibition_Event' => $item->event_id]) }}"
                                                        method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="row form-group">
                                                            <div class=" form-group col-md-6">
                                                                <label>Event Name (Short Name)<i
                                                                        class=" text-danger">*</i></label>
                                                                <input type="text" name="event_name"
                                                                    class=" form-control"
                                                                    placeholder="Event Name   eg 46-DITF"
                                                                    value="{{ $item->event_name }}" title="Event Name"
                                                                    required>
                                                            </div>
                                                            <div class=" form-group col-md-6">
                                                                <label>Event Location<i
                                                                        class=" text-danger">*</i></label>
                                                                <input type="text" name="event_location"
                                                                    class=" form-control" placeholder="Event Location "
                                                                    value="{{ $item->event_location }}"
                                                                    title="Event Location" required>
                                                            </div>
                                                            <div class=" form-group col-md-6">
                                                                <label>Event Start<i class=" text-danger">*</i></label>
                                                                <input type="text" name="event_start_date"
                                                                    class=" form-control" placeholder=" "
                                                                    value="{{ $item->event_start_date }}"
                                                                    title="Event Start Date" required>
                                                            </div>

                                                            <div class=" form-group col-md-6">
                                                                <label>Event End<i class=" text-danger">*</i></label>
                                                                <input type="text" name="event_end_date"
                                                                    class=" form-control" placeholder=""
                                                                    value="{{ $item->event_end_date }}"
                                                                    title="Event End Date" required>
                                                            </div>
                                                            <div class=" form-group col-md-12">
                                                                <label>Event Descriptions</label>
                                                                <textarea name="event_descriptions" class=" form-control"
                                                                    placeholder="Event Descriptions Eg The Dar Es Salaam International Trade Fair (DITF) " title="Event Descritpions">{{ $item->event_descriptions }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="checkbox checkbox-switchery switchery-lg col-md-12 ">
                                                            <label>
                                                                <input type="checkbox" name="event_status"
                                                                    class="switchery form-control"
                                                                    @if ($item->event_status == 1) checked @else @endif>
                                                                Enable / Disable Event
                                                            </label>
                                                        </div>
                                                </div>
                                                <div class=" modal-footer">
                                                    <div class="  form-group text-right">
                                                        <button class=" btn btn-warning" data-dismiss="modal">
                                                            Close</button>
                                                        <button type="submit"
                                                            class="btn btn-primary border-primary btn-ladda btn-ladda-spinner"><span
                                                                class="ladda-label">Update Event</span></button>
                                                    </div>
                                                </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- /edit --}}

                                    {{-- delete --}}
                                    <div id="delete{{ $item->event_id }}" class="modal fade" aria-modal="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header bg-danger">
                                                    <h4 class="modal-title text-bold text-center text-uppercase">DELETE
                                                        {{ $item->event_name }} EVENT SETTINGS</h5>
                                                </div>
                                                <div class="modal-body">
                                                    <form
                                                        action="{{ route('Exhibition-Events.update', ['Exhibition_Event' => $item->event_id]) }}"
                                                        method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('DELETE')
                                                        <p>Are you sure you want to delete this event ?</p>
                                                </div>
                                                <div class=" modal-footer">
                                                    <div class="  form-group text-right">
                                                        <button class=" btn btn-warning" data-dismiss="modal">
                                                            Close</button>
                                                        <button type="submit"
                                                            class="btn btn-primary border-primary btn-ladda btn-ladda-spinner"><span
                                                                class="ladda-label">Yes, Delete</span></button>
                                                    </div>
                                                </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- /delete --}}
                                @endforeach
                            </tbody>
                        </table>

                        {{-- <p>{{ $events['first_page_url'] }}</p>
                    <p>
                        {{ $events->links() }}
                    </p> --}}

                        {{-- {{  }} --}}
                    </div>
                </div>
                {{-- /body contents --}}
            </div>
        </div>
    </div>
</x-app-layout>

<div id="new_event" class="modal fade" aria-modal="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h4 class="modal-title text-bold text-center">EXHIBITION EVENTS SETTINGS</h5>
            </div>
            <div class="modal-body">

                <div class=" form-group">
                    <code>Note!</code> fields with " <i class=" text-danger">*</i> " mark are required
                </div>

                <form action="{{ route('Exhibition-Events.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row form-group">
                        <div class=" form-group col-md-6">
                            <label>Event Name (Short Name)<i class=" text-danger">*</i></label>
                            <input type="text" name="event_name" class=" form-control"
                                placeholder="Event Name Eg 46-DITF " value="{{ old('event_name') }}"
                                title="Event Name" required>
                        </div>
                        <div class=" form-group col-md-6">
                            <label>Event Location<i class=" text-danger">*</i></label>
                            <input type="text" name="event_location" class=" form-control"
                                placeholder="Event Location " value="{{ old('event_location') }}"
                                title="Event Location" required>
                        </div>
                        <div class=" form-group col-md-6">
                            <label>Event Start<i class=" text-danger">*</i></label>
                            <input type="date" name="event_start_date" class=" form-control" placeholder=" "
                                value="{{ old('event_start_date') }}" title="Event Start Date" required>
                        </div>

                        <div class=" form-group col-md-6">
                            <label>Event End<i class=" text-danger">*</i></label>
                            <input type="date" name="event_end_date" class=" form-control" placeholder=""
                                value="{{ old('event_start_date') }}" title="Event End Date" required>
                        </div>
                        <div class=" form-group col-md-12">
                            <label>Event Descriptions</label>
                            <textarea name="event_descriptions" class=" form-control"
                                placeholder="Event Descriptions Eg The Dar Es Salaam International Trade Fair (DITF)  "
                                title="Event Descritpions">{{ old('event_descriptions') }}</textarea>
                        </div>
                        <div class="checkbox checkbox-switchery switchery-lg col-md-12 ">
                            <label>
                                <input type="checkbox" name="event_status" class="switchery form-control">
                                Enable / Disable Event
                            </label>
                        </div>
                    </div>
            </div>
            <div class=" modal-footer">
                <div class="  form-group text-right">
                    <button class=" btn btn-warning" data-dismiss="modal"> Close</button>
                    <button type="submit" class="btn btn-primary border-primary btn-ladda btn-ladda-spinner"><span
                            class="ladda-label">Register Event</span></button>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        var form = '#searcheEvent';
        $('#searcheEvent').on('keyup', function() {
            event.preventDefault();
            var url = $(this).attr('data-action');
            $.ajax({
                url: url,
                method: 'POST',
                data: new FormData(this),
                dataType: 'JSON',
                contentType: false,
                cache: false,
                processData: false,
                success: function(response) {
                    var htmlView = '';
                    if (response.status == 1) {
                        if (response.events.length <= 0) {
                            htmlView = +`
                    <tr>
                        <td colspan="4">No data.</td>
                    </tr>`;
                        } else {
                            for (let i = 0; i < response.events.length; i++) {
                                htmlView += `
                        <tr>
                            <td>` + (i + 1) + `</td>
                            <td>` + response.events[i].event_name + `</td>
                            <td>` + response.events[i].event_start_date + `</td>
                            <td>` + response.events[i].event_end_date + `</td>
                                        <td class="text-center">
                                            <ul class="icons-list">
                                                <li class="dropdown">
                                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                                        <i class="icon-menu4"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-right">
                                                        @can('Update Events')
                                                            <li>
                                                                <a data-toggle="modal"
                                                                    data-target="#edit` + response.events[i].event_id + `"
                                                                    class=" text-primary"><i class=" icon-pencil7"></i> Edit
                                                                    Event</a>
                                                            </li>
                                                        @endcan
                                                        @can('Delete Events')
                                                            <li>
                                                                <a data-toggle="modal"
                                                                    data-target="#delete` + response.events[i]
                                    .event_id + `"
                                                                    class=" text-danger"><i class=" icon-bin"></i> Delete
                                                                    Event</a>
                                                            </li>
                                                        @endcan
                                                    </ul>
                                                </li>
                                            </ul>
                                        </td>
                            </tr>`;
                            }
                            $('tbody').html(htmlView);
                        }
                    } 
                }
            });
        });

    });
</script>
