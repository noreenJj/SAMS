<x-app-layout>
    <title>{{ env('APP_NAME') }} | Company</title>
    <!-- dashboard -->
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('permissions.index') }}"><i class="icon-home2 position-left"></i>SECTORS</a></li>
                <li class="active">View All sector</li>
            </ul>

            <ul class="breadcrumb-elements">
                @include('layouts.help');
            </ul>
        </div>
    </div>
    <!-- /page header -->

    <!-- Content area -->
    <div class="content">

        <div class="panel panel-flat">
            <div class=" panel-body table-responsive">
                <span class=" text-danger">
                    @error('sector_name')
                        {{ $message }}
                    @enderror
                </span>


                <div class=" form-group text-right">
                    <button type="submit" class=" btn btn-success" data-toggle="modal" data-target="#add_sector">Add
                        sector <i class=" icon-add-to-list"></i></button>
                </div>

                <table class="table datatable-button-html5-columns table-responsive table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>S/N</th>
                            <th>Sector Name</th>
                            <th>Created On</th>
                            <th>Updated On</th>
                            <th class=" text-center">Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                        @endphp
                        @foreach ($sectors as $item)
                            <tr>
                                <td>{{ $i }}</td>
                                <th>{{ $item->sectorName }}</th>
                                <td>{{ $item->sectorDescription }}</td>
                                <td class=" text-center">
                                    
                                    <img src="{{ asset('VirtualImages/'.$item->sectorImage) }}" height="50" width="50">
                                </td>
                                <td class=" text-center">
                                    <a data-toggle="modal" data-target="#e{{ $item->sectorID }}"><i
                                            class=" icon-pencil7"></i></a>
                                </td>
                                <td class=" text-center">
                                    <a href="" data-toggle="modal" data-target="#d{{ $item->sectorID }}"
                                        class="text-danger"> <i class=" icon-bin"></i></a>
                                </td>
                                {{-- edit role modal --}}
                                <div id="e{{ $item->sectorID }}" class="modal fade" aria-modal="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary">
                                                <button type="button" class="close"
                                                    data-dismiss="modal">&times;</button>
                                                <h5 class="modal-title">EDIT SECTOR.</h5>
                                            </div>

                                            <div class="modal-body">
                                                <form
                                                    action="{{ route('sectors.update', ['sector' => $item->sectorID]) }}"
                                                    method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class=" form-group">
                                                        <label>Sector name<i class=" text-danger">*</i></label>
                                                        <input type="text" name="sector_name" class=" form-control"
                                                            placeholder=" Permission Name"
                                                            value="{{ $item->sectorName }}">
                                                    </div>
                                                    <div class=" form-group">
                                                        <label>Sector Description </label>
                                                        <textarea name="sectorDescription" class=" form-control" placeholder="Sector Descriptions">{{ $item->sectorDescription }}</textarea>   
                                                    </div>
                                                    <div class=" form-group">
                                                        <label>Sector Image<i class=" text-danger">*</i></label>
                                                        <input type="file" name="sectorImage" class=" form-control">
                                                    </div>
                                                    <div class=" form-group">
                                                        <label>Sector Status<i class=" text-danger">*</i></label>
                                                        <select name="sectorStatus" class=" form-control">
                                                            <option value="1">ACTIVATE SECTOR</option>
                                                            <option value="0">SUSPEND SECTOR</option>
                                                        </select>
                                                    </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-link"
                                                    data-dismiss="modal">Close</button>
                                                <button type="submit"
                                                    class="btn btn-primary btn-ladda btn-ladda-spinner">Save
                                                    changes</button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- /edit role modal -->

                                {{-- delete modal --}}
                                <div id="d{{ $item->sectorID }}" class="modal fade" aria-modal="true">
                                    <div class="modal-dialog modal-md">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger">
                                                <button type="button" class="close"
                                                    data-dismiss="modal">&times;</button>
                                                <h5 class="modal-title">Are you sure you whant to delete this Sector ?
                                                </h5>
                                            </div>

                                            <div class="modal-body">
                                                <form
                                                    action="{{ route('sectors.destroy', ['sector' => $item->sectorID]) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <div class=" text-right">
                                                        <button type="button" data-dismiss="modal"
                                                            class=" btn btn-secondary">Close</button>
                                                        <button type="submit"
                                                            class="btn btn-danger ml-20 btn-ladda btn-ladda-spinner">Yes,
                                                            Delete</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- delete modal --}}


                            </tr>
                            @php
                                $i++;
                            @endphp
                        @endforeach
                    </tbody>

                </table>

            </div>

            {{-- //data here --}}
        </div>
    </div>
    <!-- /dashboard content -->

    {{-- add role modal --}}
    <form action="{{ route('sectors.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div id="add_sector" class="modal fade" aria-modal="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header bg-blue">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h5 class="modal-title">ADD SECTORS.</h5>
                    </div>

                    <div class="modal-body">

                        @csrf
                        
                            <div class=" form-group">
                                <label>Sector Name<i class=" text-danger">*</i></label>
                                <input type="text" name="sector_name" class=" form-control"
                                    placeholder=" Sector Name" value="{{ old('sector_name') }}">
                            </div>
                        
                            <div class=" form-group">
                                <label>Sector Description</label>
                                <textarea name="sectorDescription" class=" form-control" placeholder="Sector Descriptions"></textarea>   
                            </div>
                            <div class=" form-group">
                                <label>Sector Image<i class=" text-danger">*</i></label>
                                <input type="file" name="sectorImage" class=" form-control" required>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-link" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-ladda btn-ladda-spinner"><span
                                class="ladda-label">Add Sector</span></button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</x-app-layout>
