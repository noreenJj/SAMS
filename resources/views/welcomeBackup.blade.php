<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="Tantrade,DITF,SAMS,Vibari,e-Permit,Sabasaba">
    <meta name="description" content="Tanzania Trade Development Authority - Digital Trade Services">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tanzania Trade Development Authority | TanTrade</title>
    @include('FrontEnd.Public_Pages.Layouts.CssDesigns')
</head>
<body>
    @include('FrontEnd.Public_Pages.Layouts.TopHeader')
    @include('FrontEnd.Public_Pages.Layouts.Header')

    <!-- Hero Section -->
    <section style="padding: 60px 20px; text-align: center; background: linear-gradient(135deg, #0d6efd, #198754); color: white;">
        <h1 style="font-size: 3rem; margin-bottom: 20px;">Karibu SAMS</h1>
        <p style="font-size: 1.2rem;">Space Allocation Management System - Tanzania Trade Development Authority</p>
        <a href="{{ route('login') }}" style="display: inline-block; margin-top: 20px; padding: 12px 30px; background: white; color: #0d6efd; text-decoration: none; border-radius: 5px; font-weight: bold;">Ingia Sasa</a>
    </section>

    <!-- Sponsors Section -->
    @if(isset($sponsors) && count($sponsors) > 0)
    <section style="padding: 40px 20px;">
        <h2 style="text-align: center;">Sponsors</h2>
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px;">
            @foreach($sponsors as $sponsor)
                <div style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">{{ $sponsor->name ?? 'Sponsor' }}</div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Slidings Section -->
    @if(isset($slidings) && count($slidings) > 0)
    <section style="padding: 40px 20px;">
        <h2 style="text-align: center;">Advertisements</h2>
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px;">
            @foreach($slidings as $sliding)
                <div style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">{{ $sliding->advertisement_title ?? 'Advertisement' }}</div>
            @endforeach
        </div>
    </section>
    @endif

    @include('FrontEnd.Public_Pages.Layouts.Footer')
</body>
</html>