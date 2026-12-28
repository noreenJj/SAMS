<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ env('APP_NAME') }} | Product Details</title>
    <link rel="icon" href="{{ asset('images/logo.jpg') }}" type="image/gif" sizes="16x16">
</head>

<style>
    .product-detail-image {
        width: 100%;
        max-height: 360px;
        object-fit: contain;
        background: #f7f7f7;
        padding: 12px;
    }

    body {
        padding-bottom: 80px;
    }
</style>
@include('WelcomePageLayouts.welcomeCss')

<body>
    <div class="page-container ">
        <div class="page-content">
            <div class="content-wrapper">
                @include('WelcomePageLayouts.welcomeHeaderMenu')

                <div class=" panel table-responsive">
                    <div class=" panel-body">
                        <div class="form-group col-md-12">
                            <a href="{{ route('exhibited_products.index') }}" class="btn btn-default text-primary">
                                <i class="icon-arrow-left12"></i> Back to products
                            </a>
                        </div>

                        <div class="col-md-12 form-group p-5">
                            <p style="font-size: 2vmin">
                                <b>TanTrade</b> catalyses collaboration, stimulates innovation and creates tangible
                                opportunities for all. Preview all products and obtain products of your interest, then
                                contact the exhibitor for more information.
                            </p>
                        </div>

                        <div class="row col-md-12 form-group">
                            @foreach ($myProducts as $item)
                                @php
                                    $imageUrl = \App\Http\Controllers\FrontEnd\VirtualExhibition\VirtualExhibitionController::productImageUrl($item->service_image_name);
                                @endphp
                                <div class="col-lg-4 col-md-5">
                                    <div class="thumbnail no-padding zoom">
                                        <div class="thumb">
                                            <img src="{{ $imageUrl }}" alt="{{ $item->service_name }}"
                                                class="product-detail-image"
                                                onerror="this.onerror=null;this.src='{{ asset('images/ditflogo.jpg') }}';">
                                            <div class="caption-overflow">
                                                <span>
                                                    <a href="{{ $imageUrl }}" class="btn bg-success-400 btn-icon btn-xs"
                                                        data-popup="lightbox"><i class=" icon-eye"></i></a>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="caption">
                                            <h6 class="text-bold no-margin">{{ $item->service_name }}</h6>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-7 zoom">
                                    <h4 class="text-bold">{{ $item->service_name }}</h4>
                                    <p style="text-align: justify">{{ $item->service_descriptions }}</p>
                                    <p><b>Exhibited By:</b> {{ $item->companyName }}</p>

                                    @if ($item->event_status == 1 && $item->exhibitor_id)
                                        <a href="{{ route('discover_exhibitor.show', ['discover_exhibitor' => $item->exhibitor_id]) }}"
                                            class="btn-default btn btn text-primary">View Stand <i class="icon-pin"></i>
                                        </a>
                                    @endif

                                    @if (!empty($item->website))
                                        <p><i class="icon-sphere"></i>
                                            <a href="{{ $item->website }}" target="_blank" rel="noopener">{{ $item->website }}</a>
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.footer')
    </div>
</body>

</html>
@include('FrontEnd.Public_Pages.Layouts.scripts')
<script type="text/javascript" src="{{ asset('assets/js/pages/components_popups.js') }}"></script>
