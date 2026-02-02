<!-- ================= TANTRADE RESPONSIVE HEADER ================= -->
<style>
    :root {
        --blue: #0d6efd;
        --green: #198754;
        --black: #0b0f19;
        --light-blue: #e9f4ff;
        --text-dark: #0b1f33;
    }

    body {
        padding-top: 85px;
    }

    /* ===== HEADER ===== */
    .header-modern {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 3000;
        background: rgba(11,15,25,.94);
        backdrop-filter: blur(8px);
    }

    .header-inner {
        padding: 12px 0;
    }

    /* ===== LOGO (NO DISTORTION) ===== */
    .logo img {
        max-height: 55px;
        width: auto;
        object-fit: contain;
        display: block;
    }

    /* ===== DESKTOP NAV ===== */
    .nav-desktop {
        display: flex;
        justify-content: flex-end;
        align-items: center;
    }

    .nav-desktop > ul {
        list-style: none;
        display: flex;
        gap: 26px;
        margin: 0;
        padding: 0;
        align-items: center;
    }

    .nav-desktop li {
        position: relative;
    }

    .nav-desktop a {
        color: #fff;
        font-weight: 600;
        text-decoration: none;
        padding: 6px 0;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .nav-desktop a:hover {
        color: #7dd3fc;
    }

    /* ===== ICON ANIMATION ===== */
    .nav-desktop i {
        transition: transform .3s ease;
    }

    .nav-desktop li:hover > a i {
        transform: rotate(180deg);
    }

    /* ==========================================================
       DROPDOWN — STRICT COLUMN (THIS FIXES YOUR ISSUE)
       ========================================================== */
    .dropdown {
        position: absolute;
        top: 120%;
        left: 0;
        min-width: 260px;
        background: var(--light-blue);
        border-radius: 14px;
        box-shadow: 0 15px 35px rgba(13,110,253,.25);
        padding: 8px 0;

        /* IMPORTANT: COLUMN SAFE */
        display: block;
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: all .3s ease;
    }

    /* Show dropdown */
    .nav-desktop li:hover > .dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    /* UL RESET (NO FLEX!) */
    .dropdown ul {
        list-style: none;
        margin: 0;
        padding: 0;
        display: block;   /* CRITICAL */
    }

    /* SUBMENU ITEMS – STACKED */
    .dropdown li {
        width: 100%;
        display: block;
        opacity: 0;
        transform: translateY(-6px);
        animation: none;
    }

    /* Cascade animation */
    .nav-desktop li:hover .dropdown li {
        animation: dropDown .35s ease forwards;
    }

    .dropdown li:nth-child(1) { animation-delay: .05s; }
    .dropdown li:nth-child(2) { animation-delay: .1s; }
    .dropdown li:nth-child(3) { animation-delay: .15s; }
    .dropdown li:nth-child(4) { animation-delay: .2s; }
    .dropdown li:nth-child(5) { animation-delay: .25s; }

    @keyframes dropDown {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* SUBMENU LINKS */
    .dropdown a {
        display: block;
        padding: 14px 22px;
        width: 100%;
        color: var(--text-dark);
        font-weight: 600;
        white-space: nowrap;
    }

    .dropdown a:hover {
        background: #d6ecff;
        color: var(--blue);
    }

    /* ===== LOGIN BUTTON ===== */
    .login-btn {
        padding: 9px 26px;
        border-radius: 30px;
        border: 2px solid #7dd3fc;
        color: #7dd3fc !important;
        background: transparent;
        transition: all .3s ease;
    }

    .login-btn:hover {
        background: linear-gradient(135deg, var(--blue), var(--green));
        border-color: transparent;
        color: #fff !important;
    }

    /* ===== MOBILE ===== */
    .mobile-toggle {
        display: none;
        font-size: 26px;
        color: #fff;
        cursor: pointer;
    }

    @media (max-width: 991px) {
        .nav-desktop { display: none; }
        .mobile-toggle { display: block; }
    }
</style>

<header class="header-modern">
    <div class="container header-inner">
        <div class="row align-items-center">
            <div class="col-6">
                <div class="logo">
                    <a href="{{ route('index') }}">
                        <img src="{{ asset('images/logo.jpg') }}" alt="TanTrade Logo">
                    </a>
                </div>
            </div>

            <div class="col-6 text-end">
                <i class="fa fa-bars mobile-toggle"></i>
            </div>

            <!-- DESKTOP NAV -->
            <div class="col-12 nav-desktop d-none d-lg-flex">
                <ul>
                    <li><a href="{{ route('index') }}">Home</a></li>

                    <li>
                        <a href="#">About SabaSaba <i class="fa fa-angle-down"></i></a>
                        <div class="dropdown">
                            <ul>
                                <li><a href="{{ route('About_ditf') }}">Understanding SabaSaba</a></li>
                                <li><a href="{{ route('preview_programs.index') }}">Programs</a></li>
                                <li><a href="{{ route('ditf_map') }}">Ground Map</a></li>
                                <li><a href="{{ route('discover_exhibitor.index') }}">Discover Exhibitors</a></li>
                                <li><a href="{{ route('exhibited_products.index') }}">Exhibited Products</a></li>
                            </ul>
                        </div>
                    </li>

                    <li>
                        <a href="#">Trade Promotion Events <i class="fa fa-angle-down"></i></a>
                        <div class="dropdown">
                            <ul>
                                <li><a href="{{ route('/') }}">Apply Event Permit</a></li>
                                <li><a href="{{ route('approved_events') }}">Approved Events</a></li>
                            </ul>
                        </div>
                    </li>

                    <li>
                        <a href="#">Online Booking <i class="fa fa-angle-down"></i></a>
                        <div class="dropdown">
                            <ul>
                                <li><a href="{{ route('exhibition_space_booking.index') }}">Exhibition Space</a></li>
                                <li><a href="{{ route('sponsorship_package_groups') }}">Sponsorship Packages</a></li>
                                <li><a href="{{ route('online_booking.index') }}">Halls & Offices</a></li>
                            </ul>
                        </div>
                    </li>

                    <li>
                        <a href="{{ route('login') }}" class="login-btn">
                            Login <i class="fa fa-unlock"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>
<!-- ================= END HEADER ================= -->
