<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ env('APP_NAME') }} | Exhibited Products</title>
    <link rel="icon" href="{{ asset('images/logo.jpg') }}" type="image/gif" sizes="16x16">
</head>

<style>
    .product-card {
        margin-bottom: 20px;
        min-height: 100%;
    }

    .product-card .thumb img {
        width: 100%;
        height: 180px;
        object-fit: contain;
        background: #f7f7f7;
        padding: 8px;
    }

    .product-search {
        margin-bottom: 20px;
    }

    .product-search-input {
        width: 100%;
        margin-bottom: 8px;
    }

    @media (min-width: 768px) {
        .product-search-input {
            width: 70%;
            margin-bottom: 0;
        }
    }

    body {
        padding-bottom: 80px;
    }

    .product-pagination {
        clear: both;
        margin: 8px 0 24px;
    }

    .product-pagination .sams-google-pagination {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 16px;
        min-height: 52px;
        padding: 8px 0;
        border-top: 1px solid #dadce0;
        color: #5f6368;
        font-size: 13px;
    }

    .product-pagination .sams-page-nav {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .product-pagination .sams-page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        color: #5f6368;
        text-decoration: none;
        line-height: 32px;
    }

    .product-pagination .sams-page-btn:hover {
        background: #f1f3f4;
        color: rgb(0, 143, 245);
    }

    .product-pagination .sams-page-btn.is-disabled {
        color: #bdc1c6;
        pointer-events: none;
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
                        <div class=" col-md-12 form-group p-5">
                            @include('layouts.ExhibitionTime')
                            <p style="font-size: 2vmin">
                                <b>TanTrade</b> catalyses collaboration, stimulates innovation and creates tangible
                                opportunities for all. Preview all products and obtain products of your interest, then
                                contact the exhibitor for more information.
                            </p>
                        </div>

                        <div class="col-md-12 product-search">
                            <form method="GET" action="{{ route('exhibited_products.index') }}" class="form-inline">
                                <div class="form-group" style="width: 100%;">
                                    <input type="search" name="q" value="{{ $search }}" class="form-control product-search-input"
                                        placeholder="Search products, services or exhibitors">
                                    <button type="submit" class="btn btn-primary">Search</button>
                                    @if ($search !== '')
                                        <a href="{{ route('exhibited_products.index') }}" class="btn btn-default">Clear</a>
                                    @endif
                                </div>
                            </form>
                        </div>

                        <div class="row col-md-12 form-group">
                            @forelse ($myProducts as $item)
                                @php
                                    $imageUrl = \App\Http\Controllers\FrontEnd\VirtualExhibition\VirtualExhibitionController::productImageUrl($item->service_image_name);
                                @endphp
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="thumbnail no-padding zoom product-card">
                                        <div class="thumb">
                                            <img src="{{ $imageUrl }}" alt="{{ $item->service_name }}" class="img-fluid"
                                                onerror="this.onerror=null;this.src='{{ asset('images/ditflogo.jpg') }}';">
                                            <div class="caption-overflow">
                                                <span>
                                                    <a href="{{ $imageUrl }}" class="btn bg-success-400 btn-icon btn-xs"
                                                        data-popup="lightbox"><i class=" icon-eye"></i></a>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="caption">
                                            <h6 class=" text-bold no-margin">
                                                {{ Illuminate\Support\Str::limit($item->service_name, 40) }}
                                            </h6>
                                            <p class="display-block" style="text-align: justify">
                                                {{ Illuminate\Support\Str::limit($item->service_descriptions, 100) }}
                                                <a href="{{ route('exhibited_products.show', ['exhibited_product' => $item->virtual_service_id]) }}">view more</a>
                                            </p>
                                            <p><b>Exhibited By:</b>
                                                {{ Illuminate\Support\Str::limit($item->companyName, 50) }}</p>

                                            @if ($item->event_status == 1 && $item->exhibitor_id)
                                                <a href="{{ route('discover_exhibitor.show', ['discover_exhibitor' => $item->exhibitor_id]) }}"
                                                    class="btn-default btn-block btn text-primary">View Stand <i
                                                        class=" icon-pin"></i>
                                                </a>
                                            @endif

                                            @if (!empty($item->website))
                                                <p><i class="icon-sphere"></i>
                                                    <a href="{{ $item->website }}" target="_blank" rel="noopener">{{ $item->website }}</a>
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-md-12">
                                    <div class="alert alert-warning">
                                        <h3>
                                            @if ($search !== '')
                                                No products matched "{{ $search }}".
                                            @else
                                                No product or service has been posted yet.
                                            @endif
                                        </h3>
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        @if ($myProducts->total() > 0)
                            <div class="col-md-12 product-pagination">
                                {{ $myProducts->links() }}
                            </div>
                        @endif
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
