<!DOCTYPE html>
<html lang="en">
<head>
    <!-- ===================== META ===================== -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description"
          content="Trade Fair is a web application that manages and controls major trade fairs in Tanzania,
          including Dar es Salaam International Trade Fair (DITF) and other national exhibitions.">

    <meta name="keywords"
          content="trade fair, sabasaba, DITF, maonesho, viwanja vya maonesho, tradefair, tanzania">

    <meta name="author" content="Tanzania Trade Development Authority (TanTrade)">

    <!-- ===================== ICONS ===================== -->
    <link rel="icon" href="{{ asset('images/nembo.png') }}" sizes="16x16">
    <link rel="icon" href="{{ asset('images/logo.jpg') }}" sizes="16x16">

    <!-- ===================== STYLES ===================== -->
    <link rel="stylesheet" href="{{ asset('assets/css/icons/icomoon/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/colors.css') }}">

    <!-- ===================== CORE JS ===================== -->
    <script src="{{ asset('assets/js/plugins/loaders/pace.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/libraries/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/libraries/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/loaders/blockui.min.js') }}"></script>

    <!-- ===================== INLINE STYLES ===================== -->
    <style>
        #logo {
            font-size: 250%;
            padding: 5%;
            text-shadow: 1px 1px 1px #000, 2px 2px 1px #000;
            text-align: center;
        }

        .zoom {
            transition: transform .5s;
        }

        .zoom:hover {
            transform: scale(1.02);
        }

        .table-header {
            background-color: rgb(222, 222, 228);
            border: 0.5px solid rgb(163, 224, 219);
        }

        #h1 { font-size: 250%; }
        #h2 { font-size: 200%; }
        #h3 { font-size: 150%; }
        #h4 { font-size: 100%; }

        #h1, #h2, #h3, #h4 {
            text-shadow: 1px 1px 1px #000, 2px 2px 1px #000;
        }
    </style>
</head>

<body class="navbar-top">

    <!-- ===================== BACKGROUND ===================== -->
    <img src="{{ asset('images/tz-flag.jpg') }}"
         alt=""
         style="position:absolute;width:100%;height:100%;opacity:10%;z-index:-1;">

    <!-- ===================== HEADER ===================== -->
    @include('layouts.header')

    <!-- ===================== PAGE CONTAINER ===================== -->
    <div class="page-container">
        <div class="page-content">

            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- ===================== MAIN CONTENT ===================== -->
            <div class="content-wrapper">
                <main>
                    {{ $slot }}
                </main>
            </div>

        </div>
    </div>

    <!-- ===================== FOOTER ===================== -->
    @include('layouts.footer')

</body>
</html>

<!-- ===================== THEME JS ===================== -->
<script src="{{ asset('assets/js/core/app.js') }}"></script>

<!-- ===================== BUTTONS ===================== -->
<script src="{{ asset('assets/js/plugins/buttons/spin.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/buttons/ladda.min.js') }}"></script>
<script src="{{ asset('assets/js/pages/components_buttons.js') }}"></script>

<!-- ===================== DATATABLES ===================== -->
<script src="{{ asset('assets/js/plugins/tables/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/forms/selects/select2.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/tables/datatables/extensions/jszip/jszip.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/tables/datatables/extensions/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/tables/datatables/extensions/pdfmake/vfs_fonts.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/tables/datatables/extensions/buttons.min.js') }}"></script>
<script src="{{ asset('assets/js/pages/datatables_extension_buttons_html5.js') }}"></script>
<script src="{{ asset('assets/js/pages/components_popups.js') }}"></script>
<script src="{{ asset('assets/js/pages/datatables_basic.js') }}"></script>
<script src="{{ asset('assets/js/pages/datatables_api.js') }}"></script>

<!-- ===================== FORMS ===================== -->
<script src="{{ asset('assets/js/plugins/forms/selects/bootstrap_select.min.js') }}"></script>
<script src="{{ asset('assets/js/pages/form_bootstrap_select.js') }}"></script>

<!-- ===================== UTILITIES ===================== -->
<script src="{{ asset('assets/js/core/instascan.min.js') }}"></script>
<script src="{{ asset('assets/js/pages/layout_fixed_native.js') }}"></script>
<script src="{{ asset('assets/js/plugins/ui/fab.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/ui/prism.min.js') }}"></script>

<!-- ===================== NOTIFICATIONS ===================== -->
<script src="{{ asset('assets/js/plugins/notifications/bootbox.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/notifications/sweet_alert.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/notifications/pnotify.min.js') }}"></script>
<script src="{{ asset('assets/js/pages/components_notifications_pnotify.js') }}"></script>

<!-- ===================== AUTO HIDE ALERTS ===================== -->
<script>
    $(document).ready(function () {
        setTimeout(function () {
            $().fadeTo(1000, 0).slideUp(1000, function () {
                $(this).remove();
            });
        }, 6000);
    });
</script>

<!-- ===================== SESSION NOTIFICATIONS ===================== -->
<script>
    $(function () {

        @if (Session::get('success'))
            new PNotify({
                title: 'OK',
                text: '{{ session('success') }}',
                icon: 'icon-check',
                type: 'success'
            });
        @endif

        @if (Session::get('fail'))
            new PNotify({
                title: 'Oops!',
                text: '{{ session('fail') }}',
                icon: 'icon-x',
                type: 'error'
            });
        @endif

    });
</script>

<!-- ===================== COMPANY REGISTRATION MODAL ===================== -->
<div id="NoCompany" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-full">
        <div class="modal-content alert alert-info">
            <div class="modal-body">
                <p style="font-size:2vmax"><b>Company Registration</b></p>
                <p style="font-size:1.8vmin">
                    <b class="text-danger">Note!</b>
                    If your company participated in Dar es Salaam International Trade Fair
                    between 2022 and {{ date('Y') }},
                    you are required to register using the <b>TanTrade Service Registration Number (TSRN)</b> issued during that participation.
                    
                </p>
            </div>

            @include('company.NewCompanyRegistration')
        </div>
    </div>
</div>

@php
    $myCompanies = App\Models\Companies\CompanyAdmin::where(
        'adminId',
        Auth::user()->user_uuid
    )->count();

    // Check if their is user's unappdated Company by checking lastUpdatedOn field
    $myUnupdatedCompanies = App\Models\companies::leftJoin('company_admins', 'companies.companyID', '=', 'company_admins.companyId')
        ->where('company_admins.adminId', Auth::user()->user_uuid)
        ->where('companies.lastUpdatedOn', '!=', date('Y'))
        ->count();
@endphp


@if ($myCompanies == 0
    && Auth::user()->account_type == 2
    && Route::currentRouteName() != 'company_profile'
    && Route::currentRouteName() != 'companies.create')
<script>
    $(document).ready(function () {
        $("#NoCompany").modal('show');
    });
</script>

@endif

<!-- ===================== UNUPDATED COMPANIES SWEET ALERT ===================== -->
@if($myUnupdatedCompanies>0
    && Auth::user()->account_type==2
    && Route::currentRouteName() != 'companies.index'
    && Route::currentRouteName() != 'company_profile'
    && Route::currentRouteName() != 'companies.create'
    )

    
<script>
    $(document).ready(function () {
        swal({
            title: "Unupdated Company Profile! {{$myUnupdatedCompanies}}",
            text: "You have company profiles that have not been updated for the current year. Please update them now.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#EF5350",
            confirmButtonText: "Update Now",
            cancelButtonText: "Later",
            closeOnConfirm: false,
            closeOnCancel: true
        },
        function (isConfirm) {
            if (isConfirm) {
                window.location.href = "{{ route('companies.index') }}";
            }
        });
    });
</script>
    @endif


@if (session('bookedSpaces'))
<script>
    new PNotify({
        title: 'Space Booking Notice',
        text: '<a href="{{ route('exhibition_space_booking.update', ['exhibition_space_booking' => date('YML')]) }}" class="btn btn-info btn-block">Click here to book selected spaces</a>',
        icon: 'icon-info22',
        type: 'warning'
    });
</script>
@endif

<script>
    function disableSubmitButton() {
        document.getElementById('submitButton').disabled = true;
    }
</script>
