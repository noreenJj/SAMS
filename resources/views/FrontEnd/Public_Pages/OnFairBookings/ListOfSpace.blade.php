@extends('layouts.app')

@section('title', 'Available Spaces — ' . ($category->category_name ?? 'Category'))

@section('content')
<style>
    .back-nav { margin-bottom: 18px; }
    .back-nav a {
        color: #1e3c72; text-decoration: none; font-weight: 600;
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 18px; background: #f0f9ff; border-radius: 10px;
        transition: all 0.3s ease;
    }
    .back-nav a:hover {
        background: #e0f2fe; color: #1e3c72;
        transform: translateX(-4px); text-decoration: none;
    }
    .cat-hero {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7db9e8 100%);
        color: #fff; padding: 45px 40px; border-radius: 16px;
        margin-bottom: 35px; position: relative; overflow: hidden;
        box-shadow: 0 10px 30px rgba(30, 60, 114, 0.25);
    }
    .cat-hero::before {
        content: ''; position: absolute; top: -50%; right: -20%;
        width: 450px; height: 450px;
        background: rgba(255, 255, 255, 0.06); border-radius: 50%;
    }
    .cat-hero::after {
        content: ''; position: absolute; bottom: -50%; left: -15%;
        width: 350px; height: 350px;
        background: rgba(255, 255, 255, 0.06); border-radius: 50%;
    }
    .cat-hero-content { position: relative; z-index: 1; }
    .cat-hero h1 {
        font-size: 2rem; font-weight: 700; margin-bottom: 12px;
    }
    .cat-hero p {
        font-size: 1rem; opacity: 0.95; margin-bottom: 18px; max-width: 750px;
    }
    .hero-badges { display: flex; gap: 10px; flex-wrap: wrap; }
    .price-tag, .stat-pill {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 20px; border-radius: 50px; font-weight: 600;
    }
    .price-tag {
        background: rgba(255, 215, 0, 0.25);
        border: 1px solid rgba(255, 215, 0, 0.6);
        color: #ffd700;
    }
    .stat-pill {
        background: rgba(255, 255, 255, 0.15);
        color: #fff;
    }
    .section-title {
        text-align: center; margin: 25px 0 30px;
    }
    .section-title h2 {
        font-size: 1.6rem; font-weight: 700; color: #1e3c72;
        position: relative; display: inline-block; padding-bottom: 12px;
    }
    .section-title h2::after {
        content: ''; position: absolute; bottom: 0; left: 50%;
        transform: translateX(-50%); width: 70px; height: 4px;
        background: linear-gradient(90deg, #1e3c72, #7db9e8);
        border-radius: 2px;
    }
    .pavilion-card {
        background: #fff; border: 1px solid #e2e8f0;
        border-radius: 14px; padding: 0; overflow: hidden;
        transition: all 0.3s ease; height: 100%;
        display: flex; flex-direction: column;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }
    .pavilion-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(30, 60, 114, 0.15);
        border-color: #7db9e8;
    }
    .pavilion-head {
        padding: 22px 20px 18px;
        background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%);
        border-bottom: 1px solid #e2e8f0;
    }
    .pavilion-icon {
        width: 48px; height: 48px;
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        border-radius: 12px; display: flex;
        align-items: center; justify-content: center;
        color: #fff; font-size: 20px; margin-bottom: 12px;
        box-shadow: 0 4px 12px rgba(30, 60, 114, 0.25);
    }
    .pavilion-name {
        font-size: 1.15rem; font-weight: 700;
        color: #1e293b; margin: 0 0 8px; line-height: 1.35;
    }
    .pavilion-meta {
        font-size: 0.85rem; color: #64748b;
        display: flex; gap: 12px; flex-wrap: wrap;
    }
    .pavilion-meta span {
        display: inline-flex; align-items: center; gap: 5px;
    }
    .pavilion-body {
        padding: 18px 20px 20px;
        flex-grow: 1; display: flex; flex-direction: column;
    }
    .pavilion-desc {
        font-size: 0.88rem; color: #64748b;
        line-height: 1.55; margin: 0 0 16px;
        flex-grow: 1;
    }
    .pavilion-price {
        font-size: 1.4rem; font-weight: 700;
        color: #1e3c72; margin-bottom: 4px;
    }
    .pavilion-price-unit {
        font-size: 0.8rem; color: #64748b;
        font-weight: 500;
    }
    .booths-section {
        margin-top: 14px; padding-top: 14px;
        border-top: 1px dashed #cbd5e1;
    }
    .booths-title {
        font-size: 0.82rem; font-weight: 600;
        color: #475569; text-transform: uppercase;
        letter-spacing: 0.5px; margin-bottom: 10px;
    }
    .booth-chip {
        display: inline-flex; align-items: center;
        gap: 6px; padding: 6px 12px;
        background: #f1f5f9; border-radius: 8px;
        font-size: 0.85rem; font-weight: 600;
        color: #1e293b; margin: 3px 4px 3px 0;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .booth-chip:hover {
        background: #dbeafe; border-color: #7db9e8;
        color: #1e3c72; text-decoration: none;
        transform: translateY(-2px);
    }
    .booth-chip.booked {
        background: #fee2e2; border-color: #fca5a5;
        color: #991b1b; cursor: not-allowed;
    }
    .booth-chip .booth-size {
        font-size: 0.72rem; color: #64748b;
        font-weight: 500;
    }
    .booked-badge {
        display: inline-block; padding: 6px 14px;
        border-radius: 50px; font-size: 0.78rem;
        font-weight: 600; background: #fee2e2;
        color: #991b1b; margin-bottom: 12px;
    }
    .available-badge {
        display: inline-block; padding: 6px 14px;
        border-radius: 50px; font-size: 0.78rem;
        font-weight: 600; background: #d1fae5;
        color: #065f46; margin-bottom: 12px;
    }
    .btn-book-pavilion {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: #fff; border: none; padding: 12px 20px;
        border-radius: 10px; font-weight: 600; font-size: 0.92rem;
        transition: all 0.3s ease; display: flex;
        align-items: center; justify-content: center;
        gap: 8px; text-decoration: none; width: 100%;
        margin-top: 16px;
    }
    .btn-book-pavilion:hover {
        background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
        color: #fff;
        box-shadow: 0 6px 20px rgba(30, 60, 114, 0.35);
        text-decoration: none;
    }
    .btn-book-pavilion.disabled {
        background: #cbd5e1; color: #64748b;
        cursor: not-allowed; pointer-events: none;
    }
    .empty-state {
        text-align: center; padding: 70px 20px;
        background: #f8fafc; border-radius: 14px;
        border: 2px dashed #cbd5e1;
    }
    .empty-state i {
        font-size: 64px; color: #94a3b8; margin-bottom: 18px;
    }
    .empty-state h4 { color: #475569; margin-bottom: 8px; }
    .empty-state p { color: #94a3b8; }
    .booth-list-full {
        margin-top: 12px;
    }
</style>

<div class="content-wrapper">
    <div class="content">

        {{-- BACK NAV --}}
        <div class="back-nav">
            <a href="{{ route('exhibition_space_booking.index') }}">
                <i class="fas fa-arrow-left"></i>
                Browse &amp; Book Booth
            </a>
        </div>

        {{-- CATEGORY HERO --}}
        <div class="cat-hero">
            <div class="cat-hero-content">
                <h1>
                    <i class="fas fa-building" style="opacity: 0.85;"></i>
                    {{ $category->category_name ?? 'Category' }}
                </h1>
                <p>{{ $category->category_descriptions ?? 'Choose your preferred space from the available options below.' }}</p>
                <div class="hero-badges">
                    <span class="price-tag">
                        <i class="fas fa-tag"></i>
                        {{ number_format($category->cost_one_msq ?? 0, 2) }}
                        {{ $category->type_of_currency ?? 'TZS' }} / M&sup2;
                    </span>
                    <span class="stat-pill">
                        <i class="fas fa-th"></i>
                        {{ count($spaces ?? []) }} Pavilion{{ count($spaces ?? []) != 1 ? 's' : '' }}
                    </span>
                    <span class="stat-pill">
                        <i class="fas fa-cube"></i>
                        {{ count($booths ?? []) }} Booth{{ count($booths ?? []) != 1 ? 's' : '' }} Available
                    </span>
                </div>
            </div>
        </div>

        {{-- SECTION TITLE --}}
        @if(isset($spaces) && count($spaces) > 0)
            <div class="section-title">
                <h2>Available Pavilions &amp; Spaces</h2>
            </div>

            {{-- PAVILIONS GRID --}}
            <div class="row">
                @php
                    $bookedPavilionIds = collect($bookedPavilions ?? [])->pluck('pavilionID')->toArray();
                    $boothsByPavilion = collect($booths ?? [])->groupBy('pavilionID');
                    $bookedBoothIds = collect($bookedBooths ?? [])->pluck('boothID')->toArray();

                    // Route sahihi ya customer booking
                    $bookRouteName = \Illuminate\Support\Facades\Route::has('customer_spaces.create')
                        ? 'customer_spaces.create'
                        : null;
                @endphp

                @foreach($spaces as $pavilion)
                    @php
                        $pavilionBooked = in_array($pavilion->pavilionID, $bookedPavilionIds);
                        $pavilionBooths = $boothsByPavilion->get($pavilion->pavilionID, collect());
                    @endphp
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="pavilion-card">
                            <div class="pavilion-head">
                                <div class="pavilion-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <h3 class="pavilion-name">{{ $pavilion->pavilionName ?? 'Pavilion' }}</h3>
                                <div class="pavilion-meta">
                                    @if($pavilion->pavilion_size)
                                        <span><i class="fas fa-ruler-combined"></i> {{ $pavilion->pavilion_size }} M&sup2;</span>
                                    @endif
                                    @if($pavilion->TotalBooths)
                                        <span><i class="fas fa-cubes"></i> {{ $pavilion->TotalBooths }} Booth{{ $pavilion->TotalBooths != 1 ? 's' : '' }}</span>
                                    @endif
                                    @if($pavilion->spaceStreet)
                                        <span><i class="fas fa-map-marker-alt"></i> {{ $pavilion->spaceStreet }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="pavilion-body">
                                @if($pavilion->pavilionDescription)
                                    <p class="pavilion-desc">
                                        {{ \Illuminate\Support\Str::limit($pavilion->pavilionDescription, 120) }}
                                    </p>
                                @endif

                                <div class="pavilion-price">
                                    {{ number_format($pavilion->pavilionRate ?? $category->cost_one_msq ?? 0, 2) }}
                                    <span class="pavilion-price-unit">{{ $category->type_of_currency ?? 'TZS' }}</span>
                                </div>

                                @if($pavilionBooths->count() > 0)
                                    {{-- Individual Booths --}}
                                    <div class="booths-section">
                                        <div class="booths-title">
                                            <i class="fas fa-th"></i> Available Booths ({{ $pavilionBooths->count() }})
                                        </div>
                                        <div class="booth-list-full">
                                            @foreach($pavilionBooths as $booth)
                                                @php
                                                    $boothReserved = $booth->bookingStatus === 'RESERVED'; // held back by TanTrade, locked on the booking page too
                                                    $boothBooked = $boothReserved || in_array($booth->boothID, $bookedBoothIds);
                                                    $canBook = !$boothBooked && !$pavilionBooked;
                                                @endphp
                                                @if($bookRouteName && $canBook)
                                                    <a href="{{ route($bookRouteName, ['boothID' => $booth->boothID ?? null, 'pavilionID' => $pavilion->pavilionID]) }}"
                                                       class="booth-chip" title="Book Booth {{ $booth->boothNo }}">
                                                        <i class="fas fa-cube"></i>
                                                        {{ $booth->boothNo }}
                                                        @if($booth->boothSize)
                                                            <span class="booth-size">{{ $booth->boothSize }}M&sup2;</span>
                                                        @endif
                                                    </a>
                                                @else
                                                    <span class="booth-chip {{ $boothBooked ? 'booked' : '' }}"
                                                          title="{{ $boothReserved ? 'Reserved' : ($boothBooked ? 'Already booked' : 'Booth') }}">
                                                        <i class="fas fa-{{ $boothBooked ? 'lock' : 'cube' }}"></i>
                                                        {{ $booth->boothNo }}
                                                        @if($booth->boothSize)
                                                            <span class="booth-size">{{ $booth->boothSize }}M&sup2;</span>
                                                        @endif
                                                    </span>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>

                                    {{-- Whole Pavilion Book (kama allowedForBooking) --}}
                                    @if($pavilion->allowedForBooking && $bookRouteName && !$pavilionBooked)
                                        <a href="{{ route($bookRouteName, ['pavilionID' => $pavilion->pavilionID]) }}"
                                           class="btn-book-pavilion">
                                            <i class="fas fa-shopping-cart"></i>
                                            Book Whole Pavilion
                                        </a>
                                    @endif
                                @else
                                    {{-- No individual booths — book whole pavilion --}}
                                    @if($pavilionBooked)
                                        <span class="booked-badge">
                                            <i class="fas fa-lock"></i> Already Booked
                                        </span>
                                        <a href="#" class="btn-book-pavilion disabled">
                                            <i class="fas fa-ban"></i>
                                            Not Available
                                        </a>
                                    @else
                                        <span class="available-badge">
                                            <i class="fas fa-check-circle"></i> Available
                                        </span>
                                        @if($bookRouteName)
                                            <a href="{{ route($bookRouteName, ['pavilionID' => $pavilion->pavilionID]) }}"
                                               class="btn-book-pavilion">
                                                <i class="fas fa-shopping-cart"></i>
                                                Book This Pavilion
                                            </a>
                                        @else
                                            <a href="{{ route('exhibition_space_booking.show', ['exhibition_space_booking' => $category->category_id]) }}"
                                               class="btn-book-pavilion">
                                                <i class="fas fa-info-circle"></i>
                                                Contact Us to Book
                                            </a>
                                        @endif
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h4>No Spaces Available</h4>
                <p>Currently, all spaces in this category are reserved. Please check back later.</p>
                <a href="{{ route('exhibition_space_booking.index') }}"
                   style="display: inline-flex; align-items: center; gap: 8px; margin-top: 20px; padding: 12px 24px; background: linear-gradient(135deg, #1e3c72, #2a5298); color: #fff; border-radius: 10px; text-decoration: none; font-weight: 600;">
                    <i class="fas fa-arrow-left"></i>
                    Back to Categories
                </a>
            </div>
        @endif

    </div>
</div>
@endsection