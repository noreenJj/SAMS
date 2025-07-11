<x-app-layout>
    <title>{{ env('APP_NAME') }} | Account Profile</title>
    <!-- dashboard -->
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a><i class="icon-home2 position-left"></i>Home</a></li>
                <li class="active">My Profile</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>
    <!-- /page header -->

    <!-- Content area -->
    <div class="content">

        <div class="panel panel-flat">
            <div class=" panel-body table-responsive">

                <div class=" panel-body">

                    @if (Auth::user()->account_type == 1)
                        {{-- for internal users --}}
                        <div class=" row">
                            <div class=" col-md-4">
                                <div class=" row">
                                    <div class=" col-md-2">
                                        <div class=" form-group col-md-2 text-center">
                                            @if (empty(Auth::user()->profile_image))
                                                <b class=" text-danger">No Profile Image Uploaded</b>
                                            @else
                                                <img src="{{ asset('profile_images/' . Auth::user()->profile_image) }}"
                                                    class=" img-rounded" height="50" width="50"><br>Profile
                                            @endif

                                        </div>
                                    </div>

                                    <div class=" col-md-2">
                                        <div class=" form-group col-md-2 text-center">
                                            @if (empty(Auth::user()->user_signature))
                                                <b class=" text-danger">No Signature Uploaded</b>
                                            @else
                                                <img src="{{ asset('signatures/' . Auth::user()->user_signature) }}"
                                                    class=" img-rounded" height="50" width="60"><br>Signature
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class=" form-group col-md-8">
                                <h1><b class=" text-primary">{{ Auth::user()->first_name }}
                                        {{ Auth::user()->last_name }}</b> </h1>
                                <form action="{{ route('profiles.update', ['profile' => Auth::user()->user_uuid]) }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class=" row">
                                        <div class=" form-group col-md-6">
                                            <label>User First Name</label>
                                            <input type="text" name="first_name" class=" form-control"
                                                value="{{ Auth::user()->first_name }} ">
                                            <span class=" text-danger">
                                                @error('first_name')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                        </div>
                                        <div class=" form-group col-md-6">
                                            User Middle Name
                                            <input type="text" name="middle_name" class=" form-control"
                                                value="{{ Auth::user()->middle_name }}">
                                            <span class=" text-danger">
                                                @error('middle_name')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                        </div>
                                    </div>
                                    <div class=" row">
                                        <div class=" form-group col-md-6">
                                            <label>User Last Name</label>
                                            <input type="text" name="last_name" class=" form-control"
                                                value="{{ Auth::user()->last_name }}">
                                            <span class=" text-danger">
                                                @error('last_name')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                        </div>
                                        <div class=" form-group col-md-6">
                                            <label>User Email</label>
                                            <input type="text" class=" form-control" disabled
                                                value="{{ Auth::user()->email }}">
                                        </div>
                                    </div>
                                    <div class=" row">
                                        <div class=" form-group col-md-6">
                                            <label>User Phone Number</label>
                                            <input type="text" name="phone_number" class=" form-control"
                                                value="{{ Auth::user()->phone_number }}">
                                            <span class=" text-danger">
                                                @error('phone_number')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                        </div>
                                        <div class=" form-group col-md-6">
                                            <label>User Role</label>
                                            <input type="text" class=" form-control" value="{{ $role }}"
                                                disabled>
                                        </div>

                                    </div>
                                    <div class=" row form-group">
                                        <div class=" form-group col-md-6">
                                            <label>Profile Image</label>
                                            <input type="file" name="profile_image"
                                                class=" form-control profile_image">
                                            <span class=" text-danger">
                                                @error('profile_image')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                        </div>

                                        <div class=" form-group col-md-6">
                                            <label>User Signature</label>
                                            <input type="file" name="userSignature"
                                                class=" form-control profile_image">
                                            <span class=" text-danger">
                                                @error('userSignature')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                        </div>
                                    </div>

                                    <div class=" row form-group">
                                        <div class=" col-md-12 text-right">
                                            <button type="submit"
                                                class=" btn btn-primary btn-ladda ladda-spinner">Update Profile</button>
                                        </div>
                                    </div>
                                </form>

                            </div>

                        </div>
                        {{-- end internal user --}}
                    @elseif (Auth::user()->account_type == 2)
                        <div class="panel panel-flat">
                            
                            <ul class="media-list media-list-linked">
                                <li class="media"
                                    style="border: 1px solid rgb(209, 208, 208);background-color:aliceblue">
                                    <div class="media-link cursor-pointer" data-toggle="collapse"
                                        data-target="#personalProfile">
                                        <div class="media-left">
                                            @if (Auth::user()->profile_image)
                                                <img src="{{ asset('profile_images/' . Auth::user()->profile_image) }}"
                                                    class="img-circle" alt="">
                                            @else
                                                <img src="{{ asset('assets/images/cover.jpg') }}" class="img-circle"
                                                    alt="">
                                            @endif
                                        </div>
                                        <div class="media-body text-primary ">
                                            <div class="media-heading text-semibold">{{ Auth::user()->first_name }}
                                                {{ Auth::user()->last_name }}'s Profile</div>
                                            <span class="text-muted">Company or Insititution Account Admin</span>
                                        </div>
                                        <div class="media-right media-middle text-nowrap">
                                            <i class=" icon-arrow-right13 display-block"></i>
                                        </div>
                                    </div>

                                    <div class="collapse" id="personalProfile">
                                        <div class="contact-details">
                                            
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <div class=" row form-group">

                            <form
                                action="{{ route('profiles.update', ['profile' => Auth::user()->user_uuid]) }}"
                                method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class=" row">
                                    <div class=" form-group col-md-4">
                                        <label>First Name<i class=" text-danger">*</i></label>
                                        <input type="text" name="first_name"
                                            class=" form-control"
                                            value="{{ Auth::user()->first_name }}">
                                        <span class=" text-danger">
                                            @error('first_name')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class=" form-group col-md-4">
                                        <label>Middle Name<i class=" text-danger">*</i></label>
                                        <input type="text" name="middle_name"
                                            class=" form-control"
                                            value="{{ Auth::user()->middle_name }}">
                                        <span class=" text-danger">
                                            @error('middle_name')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class=" form-group col-md-4">
                                        <label>Last Name<i class=" text-danger">*</i></label>
                                        <input type="text" name="last_name"
                                            class=" form-control"
                                            value="{{ Auth::user()->last_name }}">
                                        <span class=" text-danger">
                                            @error('last_name')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                                <div class=" row">
                                    <div class=" form-group col-md-4">
                                        <label>User Email<i class=" text-danger">*</i></label>
                                        <input type="email" name="email"
                                            class=" form-control"
                                            value="{{ Auth::user()->email }}">
                                        <span class=" text-danger">
                                            @error('email')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class=" form-group col-md-4">
                                        <label>User Phone<i class=" text-danger">*</i></label>
                                        <input type="text" name="phone_number"
                                            class=" form-control"
                                            value="{{ Auth::user()->phone_number }}">
                                        <span class=" text-danger">
                                            @error('phone_number')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class=" form-group col-md-4">
                                        <label>User Profile Image<i
                                                class=" text-danger">*</i></label>
                                        <input type="file" name="profile_image"
                                            class=" form-control">
                                        <span class=" text-danger">
                                            @error('profile_image')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                                <div class=" col-md-12 form-group text-right">
                                    <button type="submit" class=" btn btn-primary">Update
                                        Personal Profile</button>
                                </div>
                            </form>

                        </div>


                        {{-- external users --}}
                        <div class=" ">

                            <div class=" col-md-12">

                                <h4>
                                    <a href="{{ route('companies.index') }}" class=" text-primary">View my companies
                                        <i class=" icon-arrow-right13"></i></a>
                                </h4>

                            </div>

                            <br>
                            <legend></legend>

                        </div>

                        {{-- end external users --}}
                    @endif
                    <p class=" text-small text-muted">Account was created on
                        {{ date('M d, Y', strtotime(Auth::user()->user_created_at)) }}.</p>
                </div>
            </div>
            {{-- //data here --}}
        </div>
    </div>
    </div>
    <!-- /dashboard content -->
</x-app-layout>


<div id="change-image" class="modal fade" aria-modal="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h5 class="modal-title text-uppercase text-center">Change your profile image</h5>
            </div>

            <div class="modal-body">
                <form action="{{ route('profiles.update', ['profile' => Auth::user()->id]) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class=" form-group">
                        <input type="file" name="profile_image" class=" form-control profile_image">
                    </div>
                    <input type="hidden" name="image" value="{{ Auth::user()->profile_image }}">
                    <div class=" text-right">
                        <button type="button" data-dismiss="modal" class=" btn btn-secondary">Close</button>
                        <button type="submit" class="btn btn-primary ml-20 save">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
{{-- upload modal --}}
<script>
    $("#country").change(function() {
        if ($(this).val() == "Tanzania") { //for functional Halls

            $("#region").show();
        } else {
            $("#region").hide();

        }
    });
</script>
