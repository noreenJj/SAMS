<!-- ================= TANTRADE PUBLIC HEADER ================= -->
<style>
    :root {
        --sams-blue: rgb(0, 143, 245);
        --sams-blue-dark: rgb(16, 140, 230);
        --sams-text: #1f2933;
        --sams-muted: #5f6b76;
        --sams-line: #d9e2ec;
        --sams-soft: #f4f8fb;
    }

    body {
        padding-top: 128px;
    }

    .header-modern {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 3000;
        background: #ffffff;
        border-bottom: 1px solid var(--sams-line);
        box-shadow: 0 1px 0 rgba(15, 23, 42, 0.04);
    }

    .sams-brandbar {
        padding: 10px 0;
        background: #fff;
    }

    .sams-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: inherit;
    }

    .sams-brand img.coat {
        height: 58px;
        width: auto;
    }

    .sams-brand img.tantrade {
        height: 48px;
        width: auto;
        margin-left: auto;
    }

    .sams-brand-copy {
        min-width: 0;
    }

    .sams-brand-copy .org {
        display: block;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--sams-text);
        line-height: 1.25;
    }

    .sams-brand-copy .sys {
        display: block;
        margin-top: 2px;
        font-size: 12px;
        color: var(--sams-blue);
        font-weight: 600;
    }

    .sams-navbar {
        background: var(--sams-blue);
    }

    .sams-navbar .container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 48px;
    }

    .nav-desktop {
        display: none;
        width: 100%;
    }

    @media (min-width: 992px) {
        .nav-desktop {
            display: flex;
        }
        .mobile-toggle {
            display: none !important;
        }
    }

    .nav-desktop > ul {
        list-style: none;
        display: flex;
        gap: 4px;
        margin: 0;
        padding: 0;
        align-items: center;
        width: 100%;
    }

    .nav-desktop > ul > li {
        position: relative;
    }

    .nav-desktop > ul > li.login-item {
        margin-left: auto;
    }

    .nav-desktop a.nav-link-main {
        color: #fff;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        padding: 12px 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 0;
        background: transparent;
        cursor: pointer;
    }

    .nav-desktop a.nav-link-main:hover,
    .nav-desktop li.open > a.nav-link-main,
    .nav-desktop a.nav-link-main.active {
        background: rgba(255,255,255,0.14);
        color: #fff;
    }

    .sams-nav-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        min-width: 250px;
        background: #ffffff;
        border: 1px solid var(--sams-line);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
        padding: 6px 0;
        opacity: 0;
        visibility: hidden;
        transform: translateY(6px);
        transition: opacity .18s ease, transform .18s ease, visibility .18s ease;
        z-index: 20;
    }

    .nav-desktop li:hover > .sams-nav-dropdown,
    .nav-desktop li.open > .sams-nav-dropdown,
    .nav-desktop li:focus-within > .sams-nav-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .sams-nav-dropdown a {
        display: block;
        padding: 10px 16px;
        color: var(--sams-text);
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
    }

    .sams-nav-dropdown a:hover,
    .sams-nav-dropdown a.active {
        background: var(--sams-soft);
        color: var(--sams-blue);
    }

    .login-btn {
        padding: 7px 16px !important;
        border: 1px solid #fff !important;
        color: #fff !important;
        background: transparent;
    }

    .login-btn:hover {
        background: #fff !important;
        color: var(--sams-blue) !important;
    }

    .mobile-toggle {
        font-size: 22px;
        color: #fff;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: transparent;
        border: 0;
    }

    .mobile-sidebar {
        display: none;
    }

    @media (max-width: 991px) {
        body {
            padding-top: 118px;
        }

        .sams-brand img.tantrade {
            display: none;
        }

        .sams-brand img.coat {
            height: 46px;
        }

        .sams-navbar .container {
            justify-content: flex-end;
        }

        .mobile-sidebar {
            display: block;
        }

        .mobile-sidebar .sidebar-panel {
            position: fixed;
            top: 0;
            left: -300px;
            width: 290px;
            height: 100%;
            background: #ffffff;
            z-index: 4000;
            overflow-y: auto;
            box-shadow: 2px 0 12px rgba(0,0,0,.15);
            transition: left .3s ease;
        }

        .mobile-sidebar .sidebar-panel.open {
            left: 0;
        }

        .mobile-sidebar .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid var(--sams-line);
            background: #ffffff;
        }

        .mobile-sidebar .sidebar-header img {
            max-height: 42px;
            width: auto;
        }

        .mobile-sidebar .sidebar-close {
            font-size: 28px;
            color: var(--sams-blue);
            cursor: pointer;
            background: none;
            border: none;
            line-height: 1;
        }

        .mobile-sidebar .sidebar-item {
            display: block;
            padding: 14px 20px;
            color: var(--sams-text);
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            border-bottom: 1px solid #f0f0f0;
        }

        .mobile-sidebar .sidebar-item:hover,
        .mobile-sidebar .sidebar-item.active {
            background: var(--sams-soft);
            color: var(--sams-blue);
        }

        .mobile-sidebar .sidebar-group-title {
            width: 100%;
            padding: 14px 20px;
            color: var(--sams-text);
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 0;
            border-bottom: 1px solid #f0f0f0;
            background: #fff;
            text-align: left;
        }

        .mobile-sidebar .sidebar-group-title.open i.caret {
            transform: rotate(180deg);
        }

        .mobile-sidebar .sidebar-submenu {
            display: none;
            background: #f8fafc;
        }

        .mobile-sidebar .sidebar-submenu.open {
            display: block;
        }

        .mobile-sidebar .sidebar-submenu .sidebar-item {
            padding-left: 36px;
            font-weight: 500;
            font-size: 14px;
        }

        .mobile-sidebar .sidebar-login {
            margin: 20px;
            text-align: center;
            padding: 12px 22px !important;
            border: 1px solid var(--sams-blue);
            color: #fff !important;
            font-weight: 700;
            background: var(--sams-blue);
            display: block;
            text-decoration: none;
        }

        .mobile-sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 3999 !important;
        }

        .mobile-sidebar-overlay.active {
            display: block;
        }
    }
</style>

@php
    $permitUrl = url('/ePermit');
@endphp

<header class="header-modern">
    <div class="sams-brandbar">
        <div class="container">
            <a href="{{ route('index') }}" class="sams-brand">
                <img class="coat" src="{{ asset('images/tanzania-coat-of-arms.jpg') }}" alt="Coat of Arms of Tanzania">
                <span class="sams-brand-copy">
                    <span class="org">Tanzania Trade Development Authority</span>
                    <span class="sys">Space Allocation Management System</span>
                </span>
                <img class="tantrade" src="{{ asset('images/tantrade-logo.jpg') }}" alt="TanTrade">
            </a>
        </div>
    </div>

    <nav class="sams-navbar" aria-label="Main">
        <div class="container">
            <div class="nav-desktop">
                <ul>
                    <li>
                        <a href="{{ route('index') }}" class="nav-link-main {{ Route::is('index') ? 'active' : '' }}">Home</a>
                    </li>
                    <li>
                        <a href="#" class="nav-link-main" aria-haspopup="true" aria-expanded="false">About SabaSaba <i class="fa fa-angle-down"></i></a>
                        <div class="sams-nav-dropdown">
                            <a href="{{ route('About_ditf') }}" class="{{ Route::is('About_ditf') ? 'active' : '' }}">Understanding SabaSaba</a>
                            <a href="{{ route('preview_programs.index') }}" class="{{ Route::is('preview_programs.index') ? 'active' : '' }}">Programs</a>
                            <a href="{{ route('ditf_map') }}" class="{{ Route::is('ditf_map') ? 'active' : '' }}">Ground Map</a>
                            <a href="{{ route('discover_exhibitor.index') }}" class="{{ Route::is('discover_exhibitor.index') ? 'active' : '' }}">Discover Exhibitors</a>
                            <a href="{{ route('exhibited_products.index') }}" class="{{ Route::is('exhibited_products.index') ? 'active' : '' }}">Exhibited Products</a>
                        </div>
                    </li>
                    <li>
                        <a href="#" class="nav-link-main" aria-haspopup="true" aria-expanded="false">Trade Promotion Events <i class="fa fa-angle-down"></i></a>
                        <div class="sams-nav-dropdown">
                            <a href="{{ $permitUrl }}">Apply Event Permit</a>
                            <a href="{{ route('approved_events') }}" class="{{ Route::is('approved_events') ? 'active' : '' }}">Approved Events</a>
                        </div>
                    </li>
                    <li>
                        <a href="#" class="nav-link-main" aria-haspopup="true" aria-expanded="false">Online Booking <i class="fa fa-angle-down"></i></a>
                        <div class="sams-nav-dropdown">
                            <a href="{{ route('exhibition_space_booking.index') }}" class="{{ Route::is('exhibition_space_booking.index') ? 'active' : '' }}">Exhibition Space</a>
                            <a href="{{ route('sponsorship_package_groups') }}" class="{{ Route::is('sponsorship_package_groups') ? 'active' : '' }}">Sponsorship Packages</a>
                            <a href="{{ route('online_booking.index') }}" class="{{ Route::is('online_booking.index') ? 'active' : '' }}">Halls &amp; Offices</a>
                        </div>
                    </li>
                    <li class="login-item">
                        @auth
                            <a href="{{ route('startApp') }}" class="nav-link-main login-btn">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="nav-link-main login-btn">Login</a>
                        @endauth
                    </li>
                </ul>
            </div>

            <button type="button" class="mobile-toggle" aria-label="Open menu">
                <i class="fa fa-bars"></i>
            </button>
        </div>
    </nav>
</header>

<div class="mobile-sidebar">
    <div class="mobile-sidebar-overlay" id="sidebarOverlay" onclick="closeMobileSidebar()"></div>

    <div class="sidebar-panel" id="mobileSidebar">
        <div class="sidebar-header">
            <a href="{{ route('index') }}">
                <img src="{{ asset('images/tantrade-logo.jpg') }}" alt="TanTrade Logo">
            </a>
            <button type="button" class="sidebar-close" onclick="closeMobileSidebar()">&times;</button>
        </div>

        <a href="{{ route('index') }}" class="sidebar-item {{ Route::is('index') ? 'active' : '' }}">Home</a>

        <button type="button" class="sidebar-group-title" onclick="toggleSubmenu(this)">
            <span>About SabaSaba</span>
            <i class="fa fa-angle-down caret"></i>
        </button>
        <div class="sidebar-submenu">
            <a href="{{ route('About_ditf') }}" class="sidebar-item">Understanding SabaSaba</a>
            <a href="{{ route('preview_programs.index') }}" class="sidebar-item">Programs</a>
            <a href="{{ route('ditf_map') }}" class="sidebar-item">Ground Map</a>
            <a href="{{ route('discover_exhibitor.index') }}" class="sidebar-item">Discover Exhibitors</a>
            <a href="{{ route('exhibited_products.index') }}" class="sidebar-item">Exhibited Products</a>
        </div>

        <button type="button" class="sidebar-group-title" onclick="toggleSubmenu(this)">
            <span>Trade Promotion Events</span>
            <i class="fa fa-angle-down caret"></i>
        </button>
        <div class="sidebar-submenu">
            <a href="{{ $permitUrl }}" class="sidebar-item">Apply Event Permit</a>
            <a href="{{ route('approved_events') }}" class="sidebar-item">Approved Events</a>
        </div>

        <button type="button" class="sidebar-group-title" onclick="toggleSubmenu(this)">
            <span>Online Booking</span>
            <i class="fa fa-angle-down caret"></i>
        </button>
        <div class="sidebar-submenu">
            <a href="{{ route('exhibition_space_booking.index') }}" class="sidebar-item">Exhibition Space</a>
            <a href="{{ route('sponsorship_package_groups') }}" class="sidebar-item">Sponsorship Packages</a>
            <a href="{{ route('online_booking.index') }}" class="sidebar-item">Halls &amp; Offices</a>
        </div>

        @auth
            <a href="{{ route('startApp') }}" class="sidebar-login">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="sidebar-login">Login</a>
        @endauth
    </div>
</div>

<script>
    function openMobileSidebar() {
        document.getElementById('mobileSidebar').classList.add('open');
        document.getElementById('sidebarOverlay').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeMobileSidebar() {
        document.getElementById('mobileSidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('active');
        document.body.style.overflow = '';
    }

    function toggleSubmenu(el) {
        el.classList.toggle('open');
        var submenu = el.nextElementSibling;
        submenu.classList.toggle('open');
    }

    document.addEventListener('DOMContentLoaded', function () {
        var toggle = document.querySelector('.mobile-toggle');
        if (toggle) {
            toggle.addEventListener('click', function () {
                openMobileSidebar();
            });
        }

        document.querySelectorAll('.nav-desktop > ul > li').forEach(function (item) {
            var trigger = item.querySelector('.nav-link-main[aria-haspopup="true"]');
            if (!trigger) {
                return;
            }
            trigger.addEventListener('click', function (event) {
                event.preventDefault();
                var isOpen = item.classList.contains('open');
                document.querySelectorAll('.nav-desktop > ul > li.open').forEach(function (openItem) {
                    openItem.classList.remove('open');
                    var openTrigger = openItem.querySelector('.nav-link-main[aria-haspopup="true"]');
                    if (openTrigger) {
                        openTrigger.setAttribute('aria-expanded', 'false');
                    }
                });
                if (!isOpen) {
                    item.classList.add('open');
                    trigger.setAttribute('aria-expanded', 'true');
                }
            });
        });

        document.addEventListener('click', function (event) {
            if (!event.target.closest('.nav-desktop')) {
                document.querySelectorAll('.nav-desktop > ul > li.open').forEach(function (item) {
                    item.classList.remove('open');
                });
            }
        });
    });
</script>
