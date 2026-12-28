<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="SabaSaba, DITF, TanTrade, Dar es Salaam International Trade Fair">
    <meta name="description" content="About the Dar es Salaam International Trade Fair, known as SabaSaba, organised by TanTrade.">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Understanding SabaSaba | {{ env('APP_NAME') }}</title>
    @include('FrontEnd.Public_Pages.Layouts.CssDesigns')
    <style>
        .about-page {
            padding: 24px 0 40px;
            background: #f7fafc;
        }
        .about-intro,
        .about-panel,
        .about-sector-card {
            background: #fff;
            border: 1px solid #d9e2ec;
        }
        .about-intro {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) 180px;
            gap: 20px;
            align-items: center;
            padding: 22px;
            margin-bottom: 16px;
        }
        .about-intro h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1f2933;
            margin: 0 0 8px;
        }
        .about-intro p {
            color: #5f6b76;
            margin: 0;
            line-height: 1.55;
        }
        .about-intro img {
            width: 100%;
            max-width: 160px;
            height: auto;
            justify-self: end;
        }
        .about-facts {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }
        .about-fact {
            background: #fff;
            border: 1px solid #d9e2ec;
            padding: 14px 16px;
        }
        .about-fact span {
            display: block;
            color: #5f6b76;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .about-fact strong,
        .about-fact a {
            color: #1f2933;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.4;
        }
        .about-fact a {
            color: rgb(0, 143, 245);
        }
        .about-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(280px, 0.8fr);
            gap: 16px;
            margin-bottom: 16px;
        }
        .about-panel {
            padding: 20px 22px;
        }
        .about-panel h2 {
            font-size: 20px;
            font-weight: 700;
            color: #1f2933;
            margin: 0 0 12px;
        }
        .about-panel p {
            color: #3e4c59;
            line-height: 1.65;
            margin: 0 0 12px;
        }
        .about-panel p:last-child {
            margin-bottom: 0;
        }
        .about-panel a {
            color: rgb(0, 143, 245);
        }
        .about-video {
            position: relative;
            padding-top: 56.25%;
            background: #0b1f33;
            margin-bottom: 12px;
        }
        .about-video iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }
        .about-side-links {
            display: grid;
            gap: 8px;
        }
        .about-side-links a {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #d9e2ec;
            padding: 10px 12px;
            color: #1f2933;
            font-weight: 600;
        }
        .about-side-links a:hover {
            border-color: rgb(0, 143, 245);
            color: rgb(0, 143, 245);
        }
        .about-sectors-head {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: end;
            margin-bottom: 12px;
        }
        .about-sectors-head h2 {
            font-size: 20px;
            font-weight: 700;
            color: #1f2933;
            margin: 0;
        }
        .about-sectors-head p {
            margin: 4px 0 0;
            color: #5f6b76;
            font-size: 14px;
        }
        .about-sector-search {
            width: min(280px, 100%);
            border: 1px solid #d9e2ec;
            padding: 8px 10px;
            font-size: 14px;
        }
        .about-sector-search:focus {
            outline: 2px solid rgb(0, 143, 245);
            outline-offset: 1px;
        }
        .about-sector-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }
        .about-sector-card {
            display: block;
            padding: 12px 14px;
            color: #1f2933;
            font-weight: 600;
            min-height: 64px;
        }
        .about-sector-card:hover {
            border-color: rgb(0, 143, 245);
            color: rgb(0, 143, 245);
        }
        .about-empty {
            display: none;
            background: #fff;
            border: 1px solid #d9e2ec;
            padding: 18px;
            color: #5f6b76;
        }
        @media (max-width: 991px) {
            .about-intro,
            .about-layout,
            .about-facts,
            .about-sector-grid {
                grid-template-columns: 1fr 1fr;
            }
            .about-intro,
            .about-layout {
                grid-template-columns: 1fr;
            }
            .about-intro img {
                justify-self: start;
            }
        }
        @media (max-width: 767px) {
            .about-intro h1 {
                font-size: 22px;
            }
            .about-facts,
            .about-sector-grid {
                grid-template-columns: 1fr;
            }
            .about-sectors-head {
                flex-direction: column;
                align-items: stretch;
            }
            .about-sector-search {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    @include('FrontEnd.Public_Pages.Layouts.PageLoader')
    @include('FrontEnd.Public_Pages.Layouts.NewsButton')

    <header class="header">
        @include('FrontEnd.Public_Pages.Layouts.TopHeader')
        @include('FrontEnd.Public_Pages.Layouts.Header')
    </header>

    <div class="breadcrumbs overlay" style="background-image: url({{ asset('images/Exhibitor2.jpeg') }})">
        <div class="container">
            <div class="bread-inner">
                <h2>Understanding SabaSaba</h2>
                <ul class="bread-list">
                    <li><a href="{{ route('index') }}">Home</a></li>
                    <li><i class="icofont-simple-right"></i></li>
                    <li class="active">Understanding SabaSaba</li>
                </ul>
            </div>
        </div>
    </div>

    <section class="about-page">
        <div class="container">
            <div class="about-intro">
                <div>
                    <h1>{{ $event->event_name ?? 'Dar es Salaam International Trade Fair' }}</h1>
                    <p>
                        SabaSaba is Tanzania’s annual international trade fair, organised by the Tanzania Trade Development Authority.
                        It brings exhibitors, buyers, and visitors together at the fairgrounds in Dar es Salaam.
                    </p>
                </div>
                <img src="{{ asset('images/ditflogo.jpg') }}" alt="SabaSaba DITF logo">
            </div>

            <div class="about-facts">
                <div class="about-fact">
                    <span>Fair dates</span>
                    <strong>
                        @if (!empty($event->event_start_date) && !empty($event->event_end_date))
                            {{ \Carbon\Carbon::parse($event->event_start_date)->format('d M Y') }}
                            –
                            {{ \Carbon\Carbon::parse($event->event_end_date)->format('d M Y') }}
                        @else
                            28 June to 13 July
                        @endif
                    </strong>
                </div>
                <div class="about-fact">
                    <span>Venue</span>
                    <strong>
                        <a href="{{ route('ditf_map') }}">{{ $event->event_location ?? 'Mwalimu Nyerere International Fair Ground' }}</a>
                    </strong>
                </div>
                <div class="about-fact">
                    <span>Organiser</span>
                    <strong>
                        <a href="https://www.tantrade.go.tz/" target="_blank" rel="noopener">Tanzania Trade Development Authority</a>
                    </strong>
                </div>
            </div>

            <div class="about-layout">
                <article class="about-panel">
                    <h2>Who we are</h2>
                    <p>
                        The Dar es Salaam International Trade Fair (DITF), also known as SabaSaba, takes place annually on the 28th of June at the
                        <a href="{{ route('ditf_map') }}">Mwalimu J.K. Nyerere Trade Fair Grounds</a>.
                        The grounds are located along Kilwa Road, 8 km south east of Dar es Salaam in Tanzania.
                    </p>
                    <p>
                        The fair is an annual promotional event organised by
                        <a href="https://www.tantrade.go.tz/" target="_blank" rel="noopener">Tanzania Trade Development Authority (TanTrade)</a>.
                        TanTrade is a government institution established under the Act No. 4 of 2009, which repealed the Board of External Trade Act No. 5 of 1978 and the Board of Internal Trade Act No. 15 of 1973.
                        The first trade fair was held in 1963. It was organised by an expert from the United Kingdom in the Ministry of Trade and Cooperative Unions, Mr. Lucas, with the assistance of Mr. Mashamba, an official of the Ministry.
                    </p>
                    <p>
                        TanTrade works to establish global business partnerships through international and specialised trade fairs, solo exhibitions, product and market research, prospect development, trade missions, buyer-seller meetings, and contact marketing programmes.
                        It also provides regular trade information and consultancy services to producers, exporters, and importers.
                    </p>
                    <p>
                        Over the years, the Dar es Salaam International Trade Fair has become a shop window for Tanzanian products and for the East, Central, and Southern African region.
                        Supported by the Dar es Salaam harbour, the fair serves as a one-stop centre for reaching countries such as Kenya, Uganda, Rwanda, Burundi, Democratic Republic of Congo, Zambia, Malawi, Zimbabwe, and Botswana.
                    </p>
                    <p>
                        Participation has grown from a little over 100 companies in the late eighties to more than 1,041 companies in 1999.
                        In 2006, 1,526 exhibitors took part, including overseas participants from more than 26 countries.
                        The exhibition is among the largest in Africa, with more than 3,500 local companies, 200 foreign companies, and 26 countries attending the 2023 exhibition.
                    </p>
                </article>

                <aside class="about-panel">
                    <h2>Watch SabaSaba</h2>
                    <div class="about-video">
                        <iframe
                            src="https://www.youtube.com/embed/RFVXy6CRVR4"
                            title="SabaSaba trade fair video"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                        </iframe>
                    </div>
                    <div class="about-side-links">
                        <a href="{{ route('ditf_map') }}">Ground map <i class="fa fa-angle-right"></i></a>
                        <a href="{{ route('preview_programs.index') }}">Event programs <i class="fa fa-angle-right"></i></a>
                        <a href="{{ route('discover_exhibitor.index') }}">Discover exhibitors <i class="fa fa-angle-right"></i></a>
                        <a href="{{ route('exhibition_space_booking.index') }}">Book exhibition space <i class="fa fa-angle-right"></i></a>
                    </div>
                </aside>
            </div>

            <div class="about-sectors-head">
                <div>
                    <h2>Exhibitor sectors</h2>
                    <p>Select a sector to view exhibitors in that category.</p>
                </div>
                <input type="search" id="aboutSectorSearch" class="about-sector-search" placeholder="Search sectors" autocomplete="off">
            </div>

            <div class="about-sector-grid" id="aboutSectorGrid">
                @foreach ($sectors as $item)
                    <a class="about-sector-card" href="{{ route('discover_exhibitor.edit', ['discover_exhibitor' => $item->sectorID]) }}" data-sector-name="{{ strtolower($item->sectorName) }}">
                        {{ $item->sectorName }}
                    </a>
                @endforeach
            </div>
            <div class="about-empty" id="aboutSectorEmpty">No sector matches that search.</div>
        </div>
    </section>

    @include('FrontEnd.Public_Pages.Layouts.Footer')
    <script>
        (function () {
            var input = document.getElementById('aboutSectorSearch');
            var cards = Array.prototype.slice.call(document.querySelectorAll('.about-sector-card'));
            var empty = document.getElementById('aboutSectorEmpty');
            if (!input) {
                return;
            }
            input.addEventListener('input', function () {
                var query = input.value.toLowerCase().trim();
                var visible = 0;
                cards.forEach(function (card) {
                    var match = !query || (card.getAttribute('data-sector-name') || '').indexOf(query) !== -1;
                    card.style.display = match ? 'block' : 'none';
                    if (match) {
                        visible += 1;
                    }
                });
                empty.style.display = visible ? 'none' : 'block';
            });
        })();
    </script>
</body>
</html>
