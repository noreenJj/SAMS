<!doctype html>

<head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="Tantrade,DITF,SAMS,Vibari,e-Permit,Sabasaba,Dar es salaam International Trade Fair">
    <meta name="description" content="">
    <meta name='copyright' content=''>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Title -->
    <title>Tanzania Trade Development Authority - TanTrade</title>
    <!-- Favicon -->
    @include('FrontEnd.Public_Pages.Layouts.CssDesigns')

</head>

<body>

    <!-- Preloader -->
    @include('FrontEnd.Public_Pages.Layouts.PageLoader')
    <!-- End Preloader -->

    <!-- Get News Button -->
    @include('FrontEnd.Public_Pages.Layouts.NewsButton')

    <!-- Header Area -->
    <header class="header">

        <!-- Topbar -->
        @include('FrontEnd.Public_Pages.Layouts.TopHeader')
        <!-- End Topbar -->
        <!-- Header Inner -->
        @include('FrontEnd.Public_Pages.Layouts.Header')
        <!--/ End Header Inner -->
    </header>
    <!-- End Header Area -->

    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel"
        style="background-color: rgb(39, 176, 218)">
        <div class="carousel-inner">
            @php
                $i = 1;
            @endphp
            @foreach ($slidings as $item)
                <div class="carousel-item @if ($i == 1) active @endif">
                    <img src="{{ $item->slidingImage }}" class="d-block w-100" alt="Slide 2">

                </div>
                @php
                    $i++;
                @endphp
            @endforeach
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!-- Start Schedule Area -->

    <section class="schedule">
        <div class="container">
            <div class="schedule-inner">
                <div class="row col-md-12">

                    <div class="col-lg-4 col-md-6 col-12 ">
                        <!-- single-schedule -->
                        <div class="single-schedule first">
                            <div class="inner">
                                <div class="icon">
                                    <i class=" fa fa-link"></i>
                                </div>
                                <div class="single-content">
                                    <a href="{{ route('exhibition_space_booking.index') }}">
                                        <h4>ONLINE SPACE BOOKING</h4>
                                        <p>
                                            🎉 Book Your Exhibition Space Online – Effortlessly! 🚀

                                            Say goodbye to the hassle of manual bookings! With our Online Space Booking
                                            System.
                                        </p>
                                        READ MORE<i class="fa fa-long-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12">
                        <!-- single-schedule -->
                        <div class="single-schedule middle">
                            <div class="inner">
                                <div class="icon">
                                    <i class=" fa fa-ticket"></i>
                                </div>

                                <div class="single-content">
                                    <a href="{{ route('sabasaba_tickets') }}">
                                        <h4 class=" text-center">ONLINE TICKET</h4>
                                        <p>Allows users to purchase, manage, and access tickets for
                                            various events, transportation, or services through the internet. It
                                            streamlines the ticket acquisition process, replacing traditional physical
                                            ticketing methods</p>
                                        READ MORE<i class="fa fa-long-arrow-right"></i>
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 col-12">
                        <!-- single-schedule -->
                        <div class="single-schedule last">
                            <div class="inner">
                                <div class="icon">
                                    <i class=" fa fa-certificate"></i>
                                </div>
                                <div class="single-content">
                                    <a href="{{ route('/') }}">
                                        <h5 style="color: white;" class=" text-uppercase text-center">Trade Promotion
                                            Event Permit</h5>
                                        <p>
                                            Manage the process of applying for, approving, and regulating permits
                                            required to organize trade promotion events. These events can include trade
                                            fairs, exhibitions, expos, or any activity intended to promote trade,
                                            commerce, and economic development
                                        </p>
                                        READ MORE<i class="fa fa-long-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--/End Start schedule Area -->


    <!-- Start Why choose -->
    <section class="why-choose section">
        <div class="card-body">
            <div class="row form-group col-md-12">
                <div class="col-lg-6 col-12">
                    <!-- Start Choose Left -->
                    <div class="choose-left">
                        <h3>History and Why Sabasaba ?</h3>

                        <p style=" text-align:justify">
                            The Dar es Salaam International Trade Fair (DITF), also known as Saba Saba Day, takes place
                            annually on the seventh of July at the Mwalimu J.K.Nyerere Trade Fair Grounds. It is located
                            along Kilwa Road, 8 km south east of Dar es Salaam in Tanzania.
                            The Dar es Salaam International Trade Fair is an annual major promotional event organised by
                            the Board of External Trade. <a href="{{ route('About_ditf') }}" class=" text-primary">Read
                                More <i class="fa fa-long-arrow-right"></i></a>
                        </p>

                        <div class="row">
                            <div class=" col-md-12">
                                <h3>Through sabasaba you will be able to:-</h3>
                            </div>
                            <div class="col-lg-6">

                                <ul class="list">
                                    <li><i class="fa fa-caret-right"></i>Developing media relations: Exhibitions can
                                        help companies develop media relations.</li>
                                    <li><i class="fa fa-caret-right"></i>Evaluating exportation opportunities:
                                        Exhibitions can help companies evaluate exportation opportunities.
                                    </li>
                                    <li><i class="fa fa-caret-right"></i>Promoting products and services: Exhibitions
                                        allow companies to reach a larger audience and promote their products or
                                        services.
                                    </li>
                                </ul>
                            </div>
                            <div class="col-lg-6">
                                <ul class="list">
                                    <li><i class="fa fa-caret-right"></i>Identifying new customer groups: Exhibitions
                                        can help companies identify new customer groups</li>
                                    <li><i class="fa fa-caret-right"></i>Evaluating products: Exhibitions can help
                                        companies evaluate the success of new products in the market.</li>
                                    <li><i class="fa fa-caret-right"></i>Mproving brand awareness: Exhibitions can help
                                        increase brand awareness.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- End Choose Left -->
                </div>
                <div class="col-lg-6 col-12">
                    <!-- Start Choose Rights -->
                    <div class="choose-right">
                        <div class="video-image">
                            <iframe width="1560" height="500"
                                src="https://www.youtube.com/embed/M-3v4dWXEpQ?si=cdsUwRzg-f_drtPc"
                                title="YouTube video player" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                    </div>
                    <!-- End Choose Rights -->
                </div>
            </div>
        </div>
    </section>
    <!--/ End Why choose -->

    <!-- Start Fun-facts -->
    <div id="fun-facts" class="fun-facts section overlay" style="background-image: url({{ asset('images/logo.jpg') }})">
        <div class="container">
            <div class="row col-md-12">
                <div class="col-lg-4 col-md-6 col-12">
                    <!-- Start Single Fun -->
                    <div class="single-fun">
                        <i class=" fa fa-users"></i>
                        <div class="content">
                            <a href="#">
                                <span class="">{{ number_format(400000) }}+</span>
                                <p style="font-size:20px"><b>VISITORS</b></p>
                            </a>
                        </div>
                    </div>
                    <!-- End Single Fun -->
                </div>

                <div class="col-lg-4 col-md-6 col-12">
                    <!-- Start Single Fun -->
                    <div class="single-fun">
                        <i class=" fa fa-users"></i>
                        <div class="content">
                            <a href="{{ route('discover_exhibitor.index') }}">
                                <span class="">{{ number_format(3500) }}+</span>
                                <p style="font-size:20px"><b>EXHIBITORS</b></p>
                            </a>
                        </div>
                    </div>
                    <!-- End Single Fun -->
                </div>
                <div class="col-lg-4 col-md-6 col-12">
                    <!-- Start Single Fun -->
                    <div class="single-fun">
                        <i class=" fa fa-list"></i>
                        <div class="content">
                            <a href="{{ route('exhibited_products.index') }}">
                                <span class="">{{ number_format(7200) }}+</span>
                                <p style="font-size:20px"><b>PRODUCTS</b></p>
                            </a>
                        </div>
                    </div>
                    <!-- End Single Fun -->
                </div>
            </div>
        </div>
    </div>
    <!--/ End Fun-facts -->



    <!-- Start Call to action -->
    <section class="call-action overlay" data-stellar-background-ratio="0.5"
        style="background-image: url({{ asset('images/ditf2.jpg') }})">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div class="content">
                        <h2>Do you need Space for Exhibition or other more services related to Sabasaba ?</h2>
                        <p></p>
                        <div class="button">
                            <a href="{{ route('exhibition_space_booking.index') }}" class="btn">Book Space Now</a>
                            <a href="{{ route('exhibition_space_booking.index') }}" class="btn btn-primary">Read More
                                <i class="fa fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--/ End Call to action -->

    <!-- Start portfolio -->
    <section class="portfolio section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Special Thanks to our Sponsors</h2>
                        <img src="{{ asset('images/ditflogo.jpg') }}" alt="#">
                        <p style=" text-align:justify;">Heartfelt thank you to our amazing sponsors. Your generosity
                            and
                            commitment are inspiring, and we are incredibly thankful for your support.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-12">
                    <div class="owl-carousel portfolio-slider">
                        
                        @foreach ($sponsors as $value)
                            <div class="single-pf">
                                <img src="{{ asset('VirtualImages/' . $value->sponsor_logo) }}" alt="#"
                                    style="width: 100px; height:80px;border-radius:10%">
                                <a href="{{ $value->sponsor_website }}" target="_newtab" class="btn">Visit
                                    website</a>
                            </div>
                            <div class="single-pf">
                                <img src="{{ asset('VirtualImages/' . $value->sponsor_logo) }}" alt="#"
                                    style="width: 100px; height:80px;border-radius:10%">
                                <a href="{{ $value->sponsor_website }}" target="_newtab" class="btn">Visit
                                    website</a>
                            </div>
                            <div class="single-pf">
                                <img src="{{ asset('VirtualImages/' . $value->sponsor_logo) }}" alt="#"
                                    style="width: 100px; height:80px;border-radius:10%">
                                <a href="{{ $value->sponsor_website }}" target="_newtab" class="btn">Visit
                                    website</a>
                            </div>
                        @endforeach
                    </div>


                </div>
            </div>
        </div>
    </section>
    <!--/ End portfolio -->

    <!-- Footer Area -->
    @include('FrontEnd.Public_Pages.Layouts.Footer')
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <!--/ End Footer Area -->

</body>

</html>

