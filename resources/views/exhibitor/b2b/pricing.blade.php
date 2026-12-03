@extends('layouts.app')

@section('title', 'B2B Subscription Plans')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">B2B</span> — Subscription Plans</h4>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success alert-styled-left alert-arrow-left">{{ session('success') }}</div>
    @endif
    @if(session('fail'))
        <div class="alert alert-danger alert-styled-left alert-arrow-left">{{ session('fail') }}</div>
    @endif

    {{-- Current Plan Banner --}}
    <div class="panel panel-flat">
        <div class="panel-body">
            <div class="row">
                <div class="col-md-8">
                    <h4 class="no-margin">
                        Your Current Plan: 
                        <span class="label label-{{ $currentTier == 'BASIC' ? 'default' : ($currentTier == 'PREMIUM' ? 'warning' : 'success') }}">
                            {{ ucfirst(strtolower($currentTier)) }}
                        </span>
                    </h4>
                    @if($subscription)
                        <p class="text-muted no-margin">
                            Expires: {{ \Carbon\Carbon::parse($subscription->expires_at)->format('d M Y') }}
                        </p>
                    @else
                        <p class="text-muted no-margin">Free tier. Upgrade to unlock more B2B features.</p>
                    @endif
                </div>
                <div class="col-md-4 text-right">
                    <a href="{{ route('exhibitor.b2b.subscription') }}" class="btn btn-default">
                        <i class="icon-stats-bars2"></i> View Subscription
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Pricing Header --}}
    <div class="text-center" style="margin: 30px 0;">
        <h2 class="text-semibold">Choose Your B2B Plan</h2>
        <p class="text-muted">Unlock premium features to grow your business</p>
    </div>

    {{-- Pricing Cards --}}
    <div class="row">
        @foreach($tiers as $tierKey => $tier)
            @php
                $isCurrent = $currentTier === $tierKey;
                $isPopular = $tierKey === 'PREMIUM';
                $isEnterprise = $tierKey === 'ENTERPRISE';
            @endphp
            <div class="col-md-4">
                <div class="panel {{ $isPopular ? 'panel-flat bg-success-300' : 'panel-flat' }}" style="border: {{ $isPopular ? '2px solid #5cb85c' : '1px solid #ddd' }}; min-height: 550px;">
                    @if($isPopular)
                        <div class="text-center" style="background: #5cb85c; color: white; padding: 8px;">
                            <i class="icon-star-full2"></i> <strong>MOST POPULAR</strong>
                        </div>
                    @endif

                    <div class="panel-body text-center" style="padding: 30px;">
                        @if($isEnterprise)
                            <i class="icon-crown icon-3x text-warning-400"></i>
                        @elseif($isPopular)
                            <i class="icon-trophy icon-3x text-success-400"></i>
                        @else
                            <i class="icon-stars icon-3x text-grey-400"></i>
                        @endif

                        <h3 class="text-semibold" style="margin-top: 15px;">{{ $tier['name'] }}</h3>

                        <div style="margin: 20px 0;">
                            @if($tier['price'] == 0)
                                <h1 class="text-success no-margin"><strong>FREE</strong></h1>
                                <p class="text-muted">Forever</p>
                            @else
                                <h1 class="no-margin" style="color: {{ $isPopular ? '#5cb85c' : '#333' }};">
                                    <strong>{{ number_format($tier['price']) }}</strong>
                                </h1>
                                <p class="text-muted">{{ $tier['currency'] }} / year</p>
                            @endif
                        </div>

                        <hr>

                        <ul class="text-left" style="list-style: none; padding: 0;">
                            @foreach($tier['features'] as $feature)
                                <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                                    <i class="icon-checkmark3 text-success"></i> {{ $feature }}
                                </li>
                            @endforeach
                        </ul>

                        <div style="margin-top: 20px;">
                            @if($isCurrent)
                                <button class="btn btn-default btn-lg btn-block" disabled>
                                    <i class="icon-checkmark"></i> Current Plan
                                </button>
                            @elseif($tier['price'] == 0)
                                <button class="btn btn-default btn-lg btn-block" disabled>
                                    Default Plan
                                </button>
                            @else
                                <form method="POST" action="{{ route('exhibitor.b2b.subscribe') }}">
                                    @csrf
                                    <input type="hidden" name="tier" value="{{ $tierKey }}">
                                    <button type="submit" class="btn btn-lg btn-block {{ $isPopular ? 'btn-success' : ($isEnterprise ? 'btn-warning' : 'btn-primary') }}">
                                        <i class="icon-cart-add"></i> Subscribe Now
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Feature Comparison Table --}}
    <div class="panel panel-flat" style="margin-top: 40px;">
        <div class="panel-heading">
            <h5 class="panel-title"><i class="icon-list"></i> Feature Comparison</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr class="bg-grey-200">
                        <th style="width: 40%;">Feature</th>
                        <th class="text-center" style="width: 20%;">Basic (Free)</th>
                        <th class="text-center" style="width: 20%;">Premium (TZS 50,000)</th>
                        <th class="text-center" style="width: 20%;">Enterprise (TZS 150,000)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>B2B Sectors</strong></td>
                        <td class="text-center">2</td>
                        <td class="text-center">5</td>
                        <td class="text-center"><span class="label label-success">Unlimited</span></td>
                    </tr>
                    <tr>
                        <td><strong>Matches Shown</strong></td>
                        <td class="text-center">5 only</td>
                        <td class="text-center"><span class="label label-success">All</span></td>
                        <td class="text-center"><span class="label label-success">All + Priority</span></td>
                    </tr>
                    <tr>
                        <td><strong>Match Scores</strong></td>
                        <td class="text-center"><i class="icon-x text-danger"></i></td>
                        <td class="text-center"><i class="icon-checkmark3 text-success"></i></td>
                        <td class="text-center"><i class="icon-checkmark3 text-success"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Contact Details</strong></td>
                        <td class="text-center"><i class="icon-x text-danger"></i></td>
                        <td class="text-center"><i class="icon-checkmark3 text-success"></i></td>
                        <td class="text-center"><i class="icon-checkmark3 text-success"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Meeting Requests / Month</strong></td>
                        <td class="text-center">0</td>
                        <td class="text-center">10</td>
                        <td class="text-center"><span class="label label-success">Unlimited</span></td>
                    </tr>
                    <tr>
                        <td><strong>Analytics Dashboard</strong></td>
                        <td class="text-center">Basic</td>
                        <td class="text-center">Advanced</td>
                        <td class="text-center">Advanced + Trends</td>
                    </tr>
                    <tr>
                        <td><strong>Export to CSV</strong></td>
                        <td class="text-center"><i class="icon-x text-danger"></i></td>
                        <td class="text-center"><i class="icon-checkmark3 text-success"></i></td>
                        <td class="text-center"><i class="icon-checkmark3 text-success"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Featured Listing</strong></td>
                        <td class="text-center"><i class="icon-x text-danger"></i></td>
                        <td class="text-center"><i class="icon-x text-danger"></i></td>
                        <td class="text-center"><i class="icon-checkmark3 text-success"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Support</strong></td>
                        <td class="text-center">Email</td>
                        <td class="text-center">Priority</td>
                        <td class="text-center"><span class="label label-success">Dedicated</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- FAQ --}}
    <div class="panel panel-flat" style="margin-top: 30px;">
        <div class="panel-heading">
            <h5 class="panel-title"><i class="icon-question7"></i> Frequently Asked Questions</h5>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-semibold">When does my subscription start?</h6>
                    <p class="text-muted">Subscription starts immediately after payment is confirmed and is valid for 12 months.</p>
                </div>
                <div class="col-md-6">
                    <h6 class="text-semibold">How do I pay?</h6>
                    <p class="text-muted">You'll receive a payment reference number. Pay via GePG, mobile money, or bank transfer.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-semibold">Can I upgrade my plan?</h6>
                    <p class="text-muted">Yes, you can upgrade anytime. Your new plan takes effect once payment is confirmed.</p>
                </div>
                <div class="col-md-6">
                    <h6 class="text-semibold">What if I don't find matches?</h6>
                    <p class="text-muted">You can set up to 5 sectors on Premium, which significantly increases your match opportunities.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection