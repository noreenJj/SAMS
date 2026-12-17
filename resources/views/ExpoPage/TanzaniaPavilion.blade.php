<!doctype html>

<head>
    <!-- Title -->
    <title>Expo2025</title>
    @include('FrontEnd.Public_Pages.Layouts.CssDesigns')
    <style>
        .changeColor:hover {
            background-color: rgb(214, 212, 212);
        }
    </style>
</head>

<body>

    <!-- Preloader -->
    @include('FrontEnd.Public_Pages.Layouts.PageLoader')
    <!-- End Preloader -->
    <!-- Header Area -->
    <header class="header">
        <!-- Header Inner -->
        @include('ExpoPage.Layouts.ExpoHeader')
        <!--/ End Header Inner -->
    </header>
    <!-- End Header Area -->

    <!-- Breadcrumbs -->
    <div class="breadcrumbs overlay" style="background-image: url({{ asset('ExpoFolder/Expobackground.png') }})">
        <div class="container">
            <div class="bread-inner">

                <div class="row">
                    <div class="col-12">
                        <h2>EXPO2025 OSAKA JAPAN</h2>
                    </div>
                </div>
                <br><br>


            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <br><br>
    <div class=" card-body col-md-12">
        <div class="col-lg-12">




            <div class="row">
                <div class="col-lg-4 col-12">
                    <img src="{{ asset('ExpoFolder/map-base-center.png') }}" style="height: 99%;width:100%">
                </div>

                <div class="col-lg-8 col-12">
                    <h3>{{ __('expo.heading_pavilion') }}</h3>
<p class="text-justify">{{ __('expo.pavilion_intro') }}</p>
<p class="text-justify"><strong>{{ __('expo.pavilion_theme') }}</strong></p>
<p class="text-justify">{{ __('expo.pavilion_products') }}</p>
<p class="text-justify">{{ __('expo.pavilion_sectors') }}</p>
<p class="text-justify">{{ __('expo.pavilion_contact') }}</p>
                    <p class=" text-justify">
                        {!! __('expo.about_intro') !!}<br><br>{!! __('expo.about_voting') !!}<br><br>{!! __('expo.about_tanzania') !!}
                        <b>BET/TanTrade</b> imefanikiwa kuratibu ushiriki wa Tanzania katika EXPO mbalimbali:-<br>
                        <div class=" row">
                        <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 1967 Montreal, Canada
                        </div>
                        <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 1992 Seville, Spain
                        </div>
                        <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 1993 Taejoin, Korea Kusini
                        </div>
                        <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 1998 Lisbon, Portugal
                        </div>
                        <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 1999 Kunming, China
                        </div>
                        <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 2000 Hannover, Germany
                        </div>
                        <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 2003 Rostock, Germany
                        </div>
                        <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 2005 Aichi, Japan
                        </div>
                        <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 2008 Zaragoza, Spain
                        </div>
                        <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 2010 Shanghai, China
                        </div>
                        <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 2012 Yeuso, Korea
                        </div>
                        <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 2015 Milan, Italia
                        </div>
                        <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 2020 Dubai, United Arab Emirates
                        </div>
                        <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 2023 Doha, Qatar
                        </div>
                         <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 2025 Osaka, Japan- Maandalizi yanaendelea
                         </div>
                         <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 2027 Belgrade, Serbia
                         </div>
                         <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> Expo 2027 Yokohama, Japan
                         </div>
                         <div class=" col-md-3">
                            <i class=" icofont-arrow-right"></i> EXPO 2030 Riyadh, Saudi Arabia
                         </div>
                        </div>
                    </p>
                </div>

            </div>

            <!--/ End Why choose -->
            <!-- Footer Area -->
            @include('FrontEnd.Public_Pages.Layouts.Footer')
            <!--/ End Footer Area -->
</body>

</html>
