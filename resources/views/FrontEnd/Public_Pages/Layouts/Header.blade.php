<div class="header-inner" style="border-bottom: 5px solid rgb(50, 172, 209)">
    <div class="container">
        <div class="inner">
            <div class="row">
                <div class="col-lg-2 col-md-3 col-12">
                    <!-- Start Logo -->
                    <div class="logo">
                        <a href="{{ route('index') }}"><img src="{{ asset('images/logo.jpg') }}" alt="#"
                                height="70" width="100"></a>
                    </div>
                    <!-- End Logo -->

                    <!-- Mobile Nav -->
                    <div class="mobile-nav">

                    </div>
                    <!-- End Mobile Nav -->

                </div>
                <div class="col-lg-10 col-md-9 col-12">
                    <!-- Main Menu -->
                    <div class="main-menu">
                        <nav class="navigation">
                            <ul class="nav menu">
                                <li class="{{ Route::is('index') ? 'active' : '' }}"><a href="{{ route('index') }}">Home
                                    </a></li>
                                <li><a href="#">About SabaSaba <i class="icofont-rounded-down"></i></a>
                                    <ul class="dropdown">
                                        <li class="{{ Route::is('About_ditf') ? 'active' : '' }}">
                                            <a href="{{ route('About_ditf') }}">Understanding SabaSaba</a>
                                        </li>
                                        <li class="{{ Route::is('ditf_map') ? 'active' : '' }}">
                                            <a href="{{ route('preview_programs.index') }}">SabaSaba Programs</a>
                                        </li>
                                        <li class="{{ Route::is('ditf_map') ? 'active' : '' }}">
                                            <a href="{{ route('ditf_map') }}">SabaSaba Ground Map</a>
                                        </li>
                                        <li class="{{ Route::is('discover_exhibitor.index') ? 'active' : '' }}">
                                            <a href="{{ route('discover_exhibitor.index') }}">Discover Exhibitors
                                                </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('exhibited_products.index') }}">Discover Exhibited
                                                Products</a>
                                        </li>

                                    </ul>
                                </li>
                                <li>
                                    <a href="#">Trade PromotionEvents <i class="icofont-rounded-down"></i></a>
                                    <ul class="dropdown">
                                        <li>
                                            <a href="{{ route('/') }}">
                                                Apply Trade Promotion Event Permit
                                            </a>
                                        </li>
                                        <li><a href="{{ route('approved_events') }}">Approved Trade Promotion
                                                Events</a></li>

                                    </ul>
                                </li>

                                <li><a href="#">Online Booking <i class="icofont-rounded-down"></i></a>
                                    <ul class="dropdown">
                                        <li><a href="{{ route('exhibition_space_booking.index') }}">SabaSaba Exhibition
                                                Space Booking</a></li>

                                                <li><a href="{{ route('sponsorship_package_groups') }}">SabaSaba Sponsorship Packages
                                                    </a></li>
                                        {{-- <li><a href="{{ route('sabasaba_tickets') }}">SabaSaba Online Ticket
                                                Booking</a></li> --}}
                                        <li><a href="{{ route('online_booking.index') }}">Functional Halls & Office
                                                Rental Booking</a></li>

                                    </ul>
                                </li>

                               

                                <li class="{{ Route::is('login') ? 'active' : '' }}"><a href="{{ route('login') }}">
                                        Login <i class=" fa fa-unlock"></i></a></li>
                                        
                                        {{-- <li>
                                            <div id="google_translate_element"></div>
                                        </li> --}}
                            </ul>
                        </nav>
                    </div>
                    <!--/ End Main Menu -->
                    
                </div>
                {{-- <div class="col-lg-2 col-12">
                    <div class="get-quote">
                        <a href="{{ route('login') }}" class="btn">Login</a>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
</div>
