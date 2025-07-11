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
    <style>
        #logo {
            font-size: 250%;
            padding: 5%;
            text-shadow: 1px 1px 1px rgb(0, 0, 0), 2px 2px 1px rgb(0, 0, 0);
            text-align: center;
        }

        .zoom {
            transition: transform .5s;
        }

        .zoom:hover {
            -ms-transform: scale(1.02);
            /* IE 9 */
            -webkit-transform: scale(1.02);
            /* Safari 3-8 */
            transform: scale(1.02);
        }

        .table-header {
            background-color: rgb(222, 222, 228);
            border: 0.5px solid rgb(163, 224, 219);
        }

        #h1 {
            font-size: 250%;
            text-shadow: 1px 1px 1px rgb(0, 0, 0), 2px 2px 1px rgb(0, 0, 0);
        }

        #h2 {
            font-size: 200%;
            text-shadow: 1px 1px 1px rgb(0, 0, 0), 2px 2px 1px rgb(0, 0, 0);
        }

        #h3 {
            font-size: 150%;
            text-shadow: 1px 1px 1px rgb(0, 0, 0), 2px 2px 1px rgb(0, 0, 0);
        }

        #h4 {
            font-size: 100%;
            text-shadow: 1px 1px 1px rgb(0, 0, 0), 2px 2px 1px rgb(0, 0, 0);
        }
    </style>

</head>
<img src="{{ asset('images/tz-flag.jpg') }}" style="position:absolute; width:100%; height:100%; opacity:10%;">

<body class="navbar-top">

    {{-- header --}}

    @include('layouts.header')
    {{-- //header --}}
    <!-- Page container -->
    <div class="page-container">
        <!-- Page content -->
        <div class="page-content">

            {{-- sidebar --}}
            @include('layouts.sidebar')
            {{-- //sidebar --}}

            <!-- Main content -->
            <div class="content-wrapper">
                <!-- Page header -->
                <main>
                    {{ $slot }}
                </main>

            </div>
            <!-- /page content -->

        </div>
        <!-- /page container -->
        <!-- Footer -->
        @include('layouts.footer')
        <!-- /footer -->
</body>

</html>

<!-- Theme JS files -->
<script type="text/javascript" src="{{ asset('assets/js/core/app.js') }}"></script>
{{-- <script type="text/javascript" src="{{ asset('assets/js/plugins/ui/ripple.min.js') }}"></script> --}}

{{-- spine button script  datatables --}}
<script type="text/javascript" src="{{ asset('assets/js/plugins/buttons/spin.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/buttons/ladda.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/pages/components_buttons.js') }}"></script>

{{--  datatable  --}}
<script type="text/javascript" src="{{ asset('assets/js/plugins/tables/datatables/datatables.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/selects/select2.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/tables/datatables/extensions/jszip/jszip.min.js') }}">
</script>
<script type="text/javascript"
    src="{{ asset('assets/js/plugins/tables/datatables/extensions/pdfmake/pdfmake.min.js') }}"></script>
<script type="text/javascript"
    src="{{ asset('assets/js/plugins/tables/datatables/extensions/pdfmake/vfs_fonts.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/tables/datatables/extensions/buttons.min.js') }}">
</script>
<script type="text/javascript" src="{{ asset('assets/js/pages/datatables_extension_buttons_html5.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/pages/components_popups.js') }}"></script>

<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/selects/bootstrap_select.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/pages/form_bootstrap_select.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/pages/datatables_basic.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/pages/datatables_api.js') }}"></script>
{{--  end datatables  --}}
<!-- /spine button script -->

<script type="text/javascript" src="{{ asset('assets/js/core/instascan.min.js') }}"></script>

<script type="text/javascript">
    $(document).ready(function() {

        window.setTimeout(function() {
            $().fadeTo(1000, 0).slideUp(1000, function() {
                $(this).remove();
            });
        }, 6000);

    });
</script>
<script type="text/javascript" src="{{ asset('assets/js/pages/layout_fixed_native.js') }}"></script>

<script type="text/javascript" src="{{ asset('assets/js/plugins/ui/fab.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/ui/prism.min.js') }}"></script>
{{-- <script type="text/javascript" src="{{ asset('assets/js/pages/extra_fab.js') }}"></script> --}}

<script type="text/javascript" src="{{ asset('assets/js/plugins/notifications/bootbox.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/notifications/sweet_alert.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/pages/components_notifications_pnotify.js') }}"></script>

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
<script type="text/javascript" src="{{ asset('assets/js/plugins/notifications/pnotify.min.js') }}"></script>

{{-- FOR COMPANY REGISTRATION --}}
<div id="NoCompany" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-full">
        <div class="modal-content alert alert-info">
            
            <div class="modal-body ">
                <p style="font-size: 2vmax"><b>Company Registration</b></p>
                <p style="font-size: 1.8vmin">
                    <b class="text-danger" >Note!</b> If your institution or company has participated in Dar es salaam International Trade Fair between 2022 and {{ date('Y') }} you are required to register using either TSRN or TIN. For any help and support contact <b>{{ env('CALL_CENTER') }}</b>  to avoid any inconvinience to happen.
                 </p>
            </div>
            @include('company.NewCompanyRegistration')
        </div>
    </div>
</div>
@php
    $myCompanies = App\Models\Companies\CompanyAdmin::where('adminId', Auth::user()->user_uuid)->count();
@endphp
@if ($myCompanies == 0 and Auth::user()->account_type == 2 and Route::currentRouteName() != 'company_profile' and Route::currentRouteName() != 'companies.create')

    <script>
        $(document).ready(function() {
            $("#NoCompany").modal('show');
        });
    </script>
@endif
{{-- END COMPANY REGISTRATION --}}



@if (session('bookedSpaces'))
    <script>
        $('#pnotify-info').ready(function() {
            new PNotify({
                title: 'Space Booking Notice',
                text: '<a href="{{ route('exhibition_space_booking.update', ['exhibition_space_booking' => date('YML')]) }}" class="btn btn-block btn-info">Please click here to book selected spaces</a>',
                icon: 'icon-info22',
                type: 'warning'

            });
        });
    </script>
@endif


<script>
    function disableSubmitButton() {
        document.getElementById('submitButton').disabled = true;
    }
</script>
