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
                        <i class=" icon-arrow-left12"> Go to Home Page </i> <span
                            class="visible-xs-inline-block position-right"> </span>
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
                    <!-- Advanced login -->
                    @include('layouts.HelpDesk')
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="panel panel-body login-form">
                            <div class="text-center">
                                <div class="icon-object border-slate-600 text-slate-300">
                                    <img src="{{ asset('images/logo.jpg') }}" height="50" width="50"
                                        style="border-radius: 100%">
                                </div>
                                <h5 class="content-group">Login to your account <small class="display-block">Your
                                        credentials</small></h5>
                                        
                            </div>
                            
                            @if (Session::get('fail'))
                                <div class=" alert alert-warning">
                                    {{ Session::get('fail') }}
                                </div>
                            @elseif (Session::get('success'))
                                <div class=" alert alert-info">
                                    {{ Session::get('success') }}
                                </div>
                            @endif

                            <div class="form-group has-feedback has-feedback-left">
                                <label>Email / Username<i class=" text-danger">*</i></label>
                                <input type="text" name="user_name" class="form-control"
                                    placeholder="Email / Username">
                                <div class="form-control-feedback">
                                    <i class="icon-user text-muted"></i>
                                </div>
                                <span class="text-danger"> @error('user_name')
                                        {{ $message }}
                                    @enderror </span>
                            </div>

                            <div class="form-group has-feedback has-feedback-left">
                                <label>Password<i class=" text-danger">*</i></label>
                                <input type="password" name="password" class="form-control" placeholder="Password">
                                <div class="form-control-feedback">
                                    <i class="icon-lock2 text-muted"></i>
                                </div>
                                <span class="text-danger"> @error('password')
                                        {{ $message }}
                                    @enderror </span>
                            </div>

                            <div class="form-group login-options">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label class="checkbox-inline">
                                            <input type="checkbox" class="styled">
                                            Remember
                                        </label>
                                    </div>

                                    <div class="col-sm-6 text-right">
                                        <a href="{{ route('password.request') }}">Forgot password?</a>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn bg-blue btn-block">Login <i
                                        class="icon-arrow-right14 position-right"></i></button>
                            </div>
                            <div class="content-divider text-muted form-group"><span>Don't have an account?</span>
                            </div>
                            <a href="{{ route('registration') }}"
                                class="btn btn-default btn-block content-group">Sign
                                up</a>
                            <span class="help-block text-center no-margin">By continuing, you're confirming that you've
                                read our <a href="{{ route('terms_and_condition.index') }}">Terms &amp; Conditions.</a></span>
                        </div>
                    </form>
                    <!-- /advanced login -->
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
