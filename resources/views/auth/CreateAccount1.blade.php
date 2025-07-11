<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Trade Fair is the web application system wich manages and control all largest trade
        Fair in Tanzania, such as Dar es salaam International Trade Fair (DITF), Tanzania industirial exhibition, e.t.c ">
    <meta name="keywords"
        content="trade fair, sabasaba, DITF, maonesho, viwanja vya maonesho, fair grounds, tradefair,tanzania,">
    <meta name="author" content="Tanzania Trade Development Authority (TanTrade)">
    <link rel="icon" href="{{ asset('images/nembo.png') }}" type="image/gif" sizes="16x16">
    <link href="{{ asset('assets/css/icons/icomoon/styles.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/core.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/components.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/colors.css') }}" rel="stylesheet" type="text/css">
    <link rel="icon" href="{{ asset('images/logo.jpg') }}" type="image/gif" sizes="16x16">
    <!-- Core JS files -->
    <script type="text/javascript" src="{{ asset('assets/js/plugins/loaders/pace.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/core/libraries/jquery.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/core/libraries/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/plugins/loaders/blockui.min.js') }}"></script>
    <!-- /core JS files -->
</head>

<body class="login-container">

    <!-- Main navbar -->
    <div class="navbar navbar-inverse bg-info">
        <div class="navbar-header ">
            <a class="navbar-brand" href="{{ route('index') }}"><img src="{{ asset('images/logo.jpg') }}"
                    alt=""></a>
            <ul class="nav navbar-nav pull-right visible-xs-block">
                <li><a href="{{ route('index') }}" data-toggle="collapse" data-target="#navbar-mobile"><i
                            class=" icon-menu5"></i></a></li>
            </ul>
        </div>

        <div class="navbar-collapse collapse" id="navbar-mobile">
            <ul class="nav navbar-nav navbar-right">
                <li>
                    <a href="{{ route('index') }}">
                        <i class=" icon-arrow-left12"> Go to Home Page </i> <span class="visible-xs-inline-block position-right"> Go to
                            website</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <!-- /main navbar -->

    <!-- Page container -->
    <div class="page-container">

        <!-- Page content -->
        <div class="page-content">

            <!-- Main content -->
            <div class="content-wrapper">
                <!-- Content area -->
                <div class="content">
                    @include('layouts.HelpDesk')
                    <form action="{{ route('register') }}" method="POST" id="myForm">
                        @csrf
                        <div class="row">
                            <div class="col-lg-6 col-lg-offset-3">
                                <div class="panel registration-form">
                                    <div class="panel-body">
                                        <div class="text-center">
                                            <div class="icon-object border-success text-success">

                                                <img src="{{ asset('images/logo.jpg') }}" height="50" width="50"
                                                    style="border-radius: 100%">

                                            </div>
                                            <h5 class="content-group-lg">Create New account <small
                                                    class="display-block">All fields with <i class=" text-danger">*</i>
                                                    are required</small></h5>
                                        </div>
                                        @if (Session::get('fail'))
                                            <div class="alert alert-danger alert-bordered">
                                                <button type="button" class="close"
                                                    data-dismiss="alert"><span>&times;</span><span
                                                        class="sr-only">Close</span></button>
                                                {{ Session::get('fail') }}
                                            </div>
                                        @elseif (Session::get('success'))
                                            <div class="alert alert-success alert-bordered">
                                                <button type="button" class="close"
                                                    data-dismiss="alert"><span>&times;</span><span
                                                        class="sr-only">Close</span></button>
                                                <span class="text-semibold">Congratulations!</span> We're Happy to
                                                inform you that, <b> your Account have been created successfully</b>,
                                                please visit your email to activate your Account.
                                            </div>
                                        @endif
                                        <div class=" form-group">
                                            <div class=" row">
                                                <div class="form-group col-md-6">
                                                    <label>First Name<i class=" text-danger">*</i></label>
                                                    <input type="text" name="firstName" class="form-control"
                                                        placeholder="First Name" value="{{ old('firstName') }}" required>
                                                    <span class=" text-danger">
                                                        @error('firstName')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
    
                                                <div class="form-group col-md-6">
                                                    <label>Last Name<i class=" text-danger">*</i></label>
                                                    <input type="text" name="lastName" class="form-control"
                                                        placeholder="Last Name" value="{{ old('lastName') }}" required>
                                                    <span class=" text-danger">
                                                        @error('lastName')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
                                            </div>

                                            <div class=" row">
                                                <div class="form-group col-md-6">
                                                    <label>Phone Number<i class=" text-danger">*</i> </label>
                                                    <input type="text" name="phoneNumber" class="form-control"
                                                        placeholder="Eg 255753427137" value="{{ old('phoneNumber') }}" required>
                                                    <span class=" text-danger">
                                                        @error('phoneNumber')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
    
                                                <div class="form-group col-md-6">
                                                    <label>User Email <i class=" text-danger">*</i> <span
                                                            class=" text-muted text-small">(You must have access to it
                                                            to complete registration)</span></label>
                                                    <input type="text" class="form-control" name="userEmail"
                                                        placeholder="User Email" value="{{ old('userEmail') }}" required>
                                                    <span class=" text-danger">
                                                        @error('userEmail')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
                                            </div>

                                           <div class=" row">
                                            <div class="form-group col-md-6">
                                                <label>Password <i class=" text-danger">*</i> <a href="#"><span
                                                            class=" text-muted icon-info22"
                                                            title="Password must be minimum length of 8 characters, with atleast one UpperCase, One Lowercase, One Number and one special Character.">
                                                        </span></a> </label>
                                                <input type="password" class="form-control" name="password"
                                                    placeholder="Password" value="{{ old('password') }}" required>
                                                <span class=" text-danger">
                                                    @error('password')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Confirm Password <i class=" text-danger">*</i>
                                                </label>
                                                <input type="password" class="form-control" id="phone"
                                                    name="password_confirmation" placeholder="Confirm Password"
                                                    value="{{ old('password_confirmation') }}" required>
                                                <span class=" text-danger">
                                                    @error('password_confirmation')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>
                                           </div>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" class="styled" required>
                                                    Accept <a href="{{ route('terms_and_condition.index') }}">terms of
                                                        service</a>
                                                </label>
                                            </div>

                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" class="styled">
                                                    Subscribe to <a href="https://marketinfo.tantrade.go.tz/"
                                                        target="_newtab">Trade Opportunities</a> Notifications
                                                </label>
                                            </div>


                                        </div>

                                        <div class="text-right">
                                            <a href="{{ route('login') }}"  class="btn btn-link"><a
                                                    href="{{ route('login') }}"><i
                                                        class="icon-arrow-left13 position-left"></i> Back to
                                                    login</a></a>
                                            <button type="submit" id="submitBtn"
                                                class="btn bg-teal-400 ml-20   btn-ladda btn-ladda-spinner">Create
                                                account<b><i class=" icon-arrow-right13"></i></b> </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Footer -->
                    @include('layouts.footer')
                    <!-- /footer -->
                </div>
                <!-- /content area -->
            </div>
            <!-- /main content -->
        </div>
        <!-- /page content -->

    </div>
    <!-- /page container -->

</body>

</html>
<script>
    $(document).ready(function() {
        $('#myForm').on('submit', function() {
            $('#submitBtn').prop('disabled', true);
        });
    });
</script>

<script>
    $(function() {
        @if (Session::get('success'))
            $(document).ready(function() {
                new PNotify({
                    title: 'OK',
                    text: '{{ session::get('success') }}',
                    icon: 'icon-check',
                    type: 'success'
                });
            });
        @endif

        @if (Session::get('fail'))
            $(document).ready(function() {
                new PNotify({
                    title: 'Ooops!',
                    text: '{{ session::get('fail') }}',
                    icon: 'icon-x',
                    type: 'error',
                });
            });
        @endif

    });
</script>