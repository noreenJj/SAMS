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

    <meta name="keywords" content="trade fair, sabasaba, DITF, maonesho, viwanja vya maonesho, tradefair, tanzania">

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
    <link rel="stylesheet" href="{{ asset('assets/css/sams-tables.css') }}">

    <!-- ===================== CORE JS ===================== -->
    <script src="{{ asset('assets/js/plugins/loaders/pace.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/libraries/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/libraries/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/loaders/blockui.min.js') }}"></script>

    <!-- ===================== SWEETALERT2 (MODERN) ===================== -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

        #h1 {
            font-size: 250%;
        }

        #h2 {
            font-size: 200%;
        }

        #h3 {
            font-size: 150%;
        }

        #h4 {
            font-size: 100%;
        }

        #h1,
        #h2,
        #h3,
        #h4 {
            text-shadow: 1px 1px 1px #000, 2px 2px 1px #000;
        }
    </style>
    <!-- ===================== SAC CUSTOM STYLES ===================== -->
    <style>
        .content-wrapper {
            background-color: #ffffff !important;
            padding: 25px !important;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin: 20px;
            min-height: 500px;
        }

        .card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e0e0e0;
            padding: 15px 20px;
            border-radius: 8px 8px 0 0;
        }

        .card-body {
            padding: 20px;
        }

        .table {
            background-color: #ffffff;
        }

        .table th {
            background-color: #f8f9fa;
            border-top: none;
        }

        .form-control {
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 8px 12px;
        }

        .form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }

        .badge {
            padding: 5px 10px;
            font-size: 12px;
        }

        .alert {
            border-radius: 4px;
            padding: 12px 20px;
        }

        /* Fix for forms inside content */
        main {
            background: transparent;
        }

        /* Ensure page-content has white background */
        .page-content {
            background-color: #f5f5f5;
            min-height: calc(100vh - 100px);
        }
    </style>
</head>

<body class="navbar-top">

    <!-- ===================== BACKGROUND ===================== -->
    <img src="{{ asset('images/tz-flag.jpg') }}"
        style="position:absolute;width:100%;height:100%;opacity:10%;z-index:-1;">

    <!-- ===================== HEADER ===================== -->
    @include('layouts.header')

    <!-- ===================== PAGE CONTAINER ===================== -->
    <div class="page-container">
        <div class="page-content">

            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- ===================== MAIN CONTENT ===================== -->
            <div class="content-wrapper" style="background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <main>
                    @hasSection('content')
                        @yield('content')
                    @else
                        {{ $slot ?? '' }}
                    @endif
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
<script>
    (function ($) {
        $(function () {
        var storageKey = 'samsOpenMenu';
        var $nav = $('.navigation-main');
        if (!$nav.length) {
            return;
        }

        function isMiniSidebar() {
            return $('body').hasClass('sidebar-xs') && !$('body').hasClass('sidebar-xs-indicator');
        }

        function menuKey($item) {
            return $item.attr('data-menu-key') || $.trim($item.children('a').find('span').first().text());
        }

        function openMenu($item, animate) {
            $item.addClass('active');
            $item.children('ul').removeClass('hidden-ul');
            if (animate) {
                $item.children('ul').stop(true, true).slideDown(250);
            } else {
                $item.children('ul').show();
            }
        }

        function closeMenu($item, animate) {
            $item.removeClass('active');
            if (animate) {
                $item.children('ul').stop(true, true).slideUp(250, function () {
                    $(this).addClass('hidden-ul').css('display', '');
                });
            } else {
                $item.children('ul').addClass('hidden-ul').hide();
            }
        }

        function closeOtherMenus($item, animate) {
            $item.siblings('.navigation-item').each(function () {
                closeMenu($(this), animate);
            });
        }

        function rememberMenu($item) {
            if ($item && $item.length) {
                sessionStorage.setItem(storageKey, menuKey($item));
            }
        }

        $nav.find('li').has('ul').children('a').off('click').on('click.samsMenu', function (e) {
            e.preventDefault();
            if (isMiniSidebar()) {
                return;
            }

            var $item = $(this).parent('li');
            if ($item.hasClass('disabled')) {
                return;
            }

            if ($item.hasClass('active')) {
                closeMenu($item, true);
                sessionStorage.removeItem(storageKey);
                return;
            }

            closeOtherMenus($item, true);
            openMenu($item, true);
            rememberMenu($item);
        });

        $nav.on('click.samsMenu', 'li > ul > li > a', function () {
            rememberMenu($(this).closest('.navigation-main > li'));
        });

        $nav.children('li').not('.navigation-item').children('a').on('click.samsMenu', function () {
            sessionStorage.removeItem(storageKey);
            $nav.children('.navigation-item.active').each(function () {
                closeMenu($(this), true);
            });
        });

        var $activeParent = $nav.children('li.active').has('ul').first();
        if ($activeParent.length) {
            rememberMenu($activeParent);
            openMenu($activeParent, false);
            closeOtherMenus($activeParent, false);
            return;
        }

        var savedKey = sessionStorage.getItem(storageKey);
        if (!savedKey) {
            return;
        }

        var $saved = $nav.children('.navigation-item').filter(function () {
            return menuKey($(this)) === savedKey;
        }).first();

        if ($saved.length) {
            closeOtherMenus($saved, false);
            openMenu($saved, false);
        }
        });
    })(jQuery);
</script>

<!-- ===================== BUTTONS ===================== -->
<script src="{{ asset('assets/js/plugins/buttons/spin.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/buttons/ladda.min.js') }}">
    < /cript> <
    script src = "{{ asset('assets/js/pages/components_buttons.js') }}" >
</script>

<!-- ===================== DATATABLES ===================== -->
<script src="{{ asset('assets/js/plugins/tables/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/forms/selects/select2.min.js') }}"></script>
<script src="{{ asset('assets/js/pages/datatables_basic.js') }}"></script>
<script src="{{ asset('assets/js/pages/sams-tables.js') }}"></script>

<!-- ===================== FORMS ===================== -->
<script src="{{ asset('assets/js/plugins/forms/selects/bootstrap_select.min.js') }}"></script>

<!-- ===================== UTILITIES ===================== -->
<script src="{{ asset('assets/js/core/instascan.min.js') }}"></script>
<script src="{{ asset('assets/js/pages/layout_fixed_native.js') }}"></script>

<!-- ===================== LEGACY NOTIFICATION LIBS (SAFE TO KEEP) ===================== -->
<script src="{{ asset('assets/js/plugins/notifications/bootbox.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/notifications/sweet_alert.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/notifications/pnotify.min.js') }}"></script>

@include('layouts.notifications')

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
                    register using the <b>TSRN</b> issued.
                </p>
            </div>
            @include('company.NewCompanyRegistration')
        </div>
    </div>
</div>

@php
    $myCompanies = App\Models\Companies\CompanyAdmin::where('adminId', optional(Auth::user())->user_uuid)->count();

    $myUnupdatedCompanies = App\Models\companies::leftJoin(
        'company_admins',
        'companies.companyID',
        '=',
        'company_admins.companyId',
    )
        ->where('company_admins.adminId', optional(Auth::user())->user_uuid)
        ->where('companies.lastUpdatedOn', '!=', date('Y'))
        ->count();
@endphp

@if (
    $myCompanies == 0 &&
        optional(Auth::user())->account_type == 2 &&
        !request()->routeIs('companies.*') &&
        !request()->routeIs('company_profile*'))
    <script>
        $(document).ready(function() {
            $("#NoCompany").modal('show');
        });
    </script>
@endif

@if (
    $myUnupdatedCompanies > 0 &&
        optional(Auth::user())->account_type == 2 &&
        !request()->routeIs('companies.*') &&
        !request()->routeIs('company_profile*'))
    <script>
        swal({
            title: "Unupdated Company Profile ({{ $myUnupdatedCompanies }})",
            text: "Please update your company details for the current year.",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Update Now",
            cancelButtonText: "Later"
        }, function(isConfirm) {
            if (isConfirm) {
                window.location.href = "{{ route('companies.index') }}";
            }
        });
    </script>
@endif
