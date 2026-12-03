@extends('layouts.app')

@section('title', 'Browse & Book Booth')

@section('content')
<style>
    .booking-hero {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7db9e8 100%);
        color: #fff;
        padding: 60px 30px;
        border-radius: 16px;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(30, 60, 114, 0.25);
    }
    .booking-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 500px;
        height: 500px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }
    .booking-hero::after {
        content: '';
        position: absolute;
        bottom: -40%;
        left: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }
    .booking-hero h1 {
        font-size: 2.4rem;
        font-weight: 700;
        margin-bottom: 15px;
        position: relative;
        z-index: 1;
    }
    .booking-hero p.lead {
        font-size: 1.1rem;
        opacity: 0.95;
        margin-bottom: 25px;
        position: relative;
        z-index: 1;
    }
    .feature-list {
        list-style: none;
        padding: 0;
        margin: 0;
        position: relative;
        z-index: 1;
    }
    .feature-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 0;
        font-size: 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .feature-list li:last-child { border-bottom: none; }
    .feature-list .check-icon {
        flex-shrink: 0;
        width: 28px;
        height: 28px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: #4ade80;
        background: rgba(74, 222, 128, 0.15);
    }
    .cta-badge {
        display: inline-block;
        background: rgba(255, 215, 0, 0.2);
        border: 1px solid rgba(255, 215, 0, 0.5);
        color: #ffd700;
        padding: 12px 24px;
        border-radius: 50px;
        font-weight: 600;
        margin-top: 20px;
        position: relative;
        z-index: 1;
    }
    .section-title {
        text-align: center;
        margin: 50px 0 40px;
    }
    .section-title h2 {
        font-size: 2rem;
        font-weight: 700;
        color: #1e3c72;
        margin-bottom: 10px;
        position: relative;
        display: inline-block;
        padding-bottom: 15px;
    }
    .section-title h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #1e3c72, #7db9e8);
        border-radius: 2px;
    }
    .section-title p {
        color: #64748b;
        font-size: 1.05rem;
        margin-top: 10px;
    }
    .space-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        transition: all 0.3s ease;
        background: #fff;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }
    .space-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(30, 60, 114, 0.15);
        border-color: #7db9e8;
    }
    .space-card-header {
        padding: 24px 20px;
        background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%);
        border-bottom: 1px solid #e2e8f0;
        position: relative;
    }
    .space-card-icon {
        width: 56px;
        height: 56px;
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 24px;
        margin-bottom: 14px;
        box-shadow: 0 4px 12px rgba(30, 60, 114, 0.25);
    }
    .space-card-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        line-height: 1.4;
    }
    .space-card-body {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .space-card-price {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1e3c72;
        margin-bottom: 5px;
    }
    .space-card-price-unit {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 500;
    }
    .space-card-desc {
        color: #64748b;
        font-size: 0.92rem;
        line-height: 1.6;
        margin: 15px 0 20px;
        flex-grow: 1;
    }
    .btn-book {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: #fff;
        border: none;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        width: 100%;
    }
    .btn-book:hover {
        background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
        color: #fff;
        box-shadow: 0 6px 20px rgba(30, 60, 114, 0.35);
        transform: translateY(-2px);
        text-decoration: none;
    }
    .btn-book i { transition: transform 0.3s ease; }
    .btn-book:hover i { transform: translateX(4px); }
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: #f8fafc;
        border-radius: 14px;
        border: 2px dashed #cbd5e1;
    }
    .empty-state i {
        font-size: 64px;
        color: #94a3b8;
        margin-bottom: 20px;
    }
    .empty-state h4 { color: #475569; }
</style>

<div class="content-wrapper">
    <div class="content">

        {{-- HERO SECTION --}}
        <div class="booking-hero">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1>Browse &amp; Book Booth</h1>
                    <p class="lead">
                        Say goodbye to the hassle of manual bookings!
                        With our Online Space Booking System, you can:
                    </p>
                </div>
                <div class="col-lg-5">
                    <ul class="feature-list">
                        <li>
                            <span class="check-icon"><i class="icon-checkmark3"></i></span>
                            <span><strong>Explore Available Spaces</strong> &mdash; View layouts and choose your perfect space.</span>
                        </li>
                        <li>
                            <span class="check-icon"><i class="icon-checkmark3"></i></span>
                            <span><strong>Instant Reservations</strong> &mdash; Secure your space with just a few clicks.</span>
                        </li>
                        <li>
                            <span class="check-icon"><i class="icon-checkmark3"></i></span>
                            <span><strong>24/7 Access</strong> &mdash; Book anytime, anywhere, at your convenience.</span>
                        </li>
                        <li>
                            <span class="check-icon"><i class="icon-checkmark3"></i></span>
                            <span><strong>Transparent Pricing</strong> &mdash; See all costs upfront with no hidden fees.</span>
                        </li>
                    </ul>
                    <div class="cta-badge">
                        <i class="icon-star-full2"></i>
                        Don't Miss Out! Secure your exhibition space today.
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION TITLE --}}
        <div class="section-title">
            <h2>Available Space Categories</h2>
            <p>Choose the perfect space for your exhibition needs</p>
        </div>

        {{-- CATEGORIES GRID --}}
        @if(isset($spaceCategories) && count($spaceCategories) > 0)
            <div class="row">
                @foreach($spaceCategories as $category)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="space-card">
                            <div class="space-card-header">
                                <div class="space-card-icon">
                                    <i class="icon-office"></i>
                                </div>
                                <h3 class="space-card-title">{{ $category->category_name }}</h3>
                            </div>
                            <div class="space-card-body">
                                <div class="space-card-price">
                                    {{ number_format($category->cost_one_msq, 2) }}
                                    <span class="space-card-price-unit">{{ $category->type_of_currency }} / M&sup2;</span>
                                </div>
                                <p class="space-card-desc">
                                    {{ \Illuminate\Support\Str::limit($category->category_descriptions, 120) }}
                                </p>
                                <a href="{{ route('exhibition_space_booking.show', ['exhibition_space_booking' => $category->category_id]) }}"
                                   class="btn-book">
                                    <i class="icon-cart-plus"></i>
                                    Book This Space
                                    <i class="icon-arrow-right8"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="icon-info22"></i>
                <h4>No Space Categories Available</h4>
                <p class="text-muted">Please check back later &mdash; new spaces are added regularly.</p>
            </div>
        @endif

    </div>
</div>
@endsection