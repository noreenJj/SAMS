<!-- ================= TANTRADE RESPONSIVE HEADER ================= -->
<style>
    :root {
        --blue: #0d6efd;
        --blue-light: #e9f4ff;
        --text-blue: #0d6efd;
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
        background: #ffffff;
        border-bottom: 1px solid #e5e7eb;
    }

    .header-inner {
        padding: 12px 0;
    }

    /* ===== LOGO ===== */
    .logo img {
        max-height: 55px;
        width: auto;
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
        color: var(--text-blue);
        font-weight: 600;
        text-decoration: none;
        padding: 6px 0;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .nav-desktop a:hover {
        color: #084298;
    }

    .nav-desktop i {
        transition: transform .3s ease;
    }

    .nav-desktop li:hover > a i {
        transform: rotate(180deg);
    }

    /* ===== DROPDOWN ===== */
    .dropdown {
        position: absolute;
        top: 120%;
        left: 0;
        min-width: 260px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(13,110,253,.15);
        padding: 6px 0;

        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: all .25s ease;
    }

    .nav-desktop li:hover > .dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .dropdown ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .dropdown li {
        width: 100%;
    }

    .dropdown a {
        display: block;
        padding: 12px 20px;
        color: var(--text-blue);
        font-weight: 600;
    }

    .dropdown a:hover {
        background: var(--blue-light);
        color: var(--blue);
    }

    /* ===== LOGIN BUTTON ===== */
    .login-btn {
        padding: 8px 24px;
        border-radius: 30px;
        border: 2px solid var(--blue);
        color: var(--blue) !important;
        background: transparent;
        transition: all .25s ease;
    }

    .login-btn:hover {
        background: var(--blue);
        color: #fff !important;
    }

    /* ===== MOBILE ===== */
    .mobile-toggle {
        font-size: 26px;
        color: var(--blue);
        cursor: pointer;
        display: none;
    }

    @media (max-width: 991px) {
        .mobile-toggle {
            display: block;
        }

        .nav-desktop {
            display: none;
            width: 100%;
            margin-top: 12px;
        }

        .nav-desktop.active {
            display: block;
        }

        .nav-desktop ul {
            flex-direction: column;
            gap: 0;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
            padding: 10px 0;
        }

        .nav-desktop li {
            width: 100%;
        }

        .nav-desktop > ul > li > a {
            padding: 12px 20px;
            width: 100%;
            justify-content: space-between;
        }

        /* Disable hover dropdown on mobile */
        .dropdown {
            position: static;
            opacity: 1;
            visibility: visible;
            transform: none;
            box-shadow: none;
            display: none;
            padding-left: 10px;
        }

        .nav-desktop li.open > .dropdown {
            display: block;
        }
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
                        <a href="{{ route('login') }}" class="login-btn p-10">
                            Login<i class="fa fa-unlock"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>
<!-- ================= END HEADER ================= -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.querySelector('.mobile-toggle');
        const nav = document.querySelector('.nav-desktop');

        toggle.addEventListener('click', () => {
            nav.classList.toggle('active');
        });

        document.querySelectorAll('.nav-desktop > ul > li > a').forEach(link => {
            link.addEventListener('click', function (e) {
                const parent = this.parentElement;
                const dropdown = parent.querySelector('.dropdown');

                if (dropdown && window.innerWidth < 992) {
                    e.preventDefault();
                    parent.classList.toggle('open');
                }
            });
        });
    });
</script>

