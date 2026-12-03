@extends('layouts.app')

@section('title', 'My Awards')

@section('content')
<style>
    .awards-hero {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7db9e8 100%);
        color: #fff;
        padding: 50px 40px;
        border-radius: 16px;
        margin-bottom: 35px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(30, 60, 114, 0.25);
    }
    .awards-hero::before {
        content: '';
        position: absolute;
        top: -50%; right: -20%;
        width: 450px; height: 450px;
        background: rgba(255,215,0,0.08);
        border-radius: 50%;
    }
    .awards-hero::after {
        content: '';
        position: absolute;
        bottom: -50%; left: -15%;
        width: 350px; height: 350px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .awards-hero-content { position: relative; z-index: 1; }
    .awards-hero h1 {
        font-size: 2.1rem; font-weight: 700; margin-bottom: 12px;
        display: flex; align-items: center; gap: 15px;
    }
    .awards-hero h1 .trophy-icon {
        width: 60px; height: 60px;
        background: linear-gradient(135deg, #ffd700, #ffed4e);
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: #7c5a00;
        box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
    }
    .awards-hero p {
        font-size: 1.05rem; opacity: 0.95; margin: 0 0 18px;
        max-width: 700px;
    }
    .hero-stats {
        display: flex; gap: 15px; flex-wrap: wrap;
        position: relative; z-index: 1;
    }
    .stat-pill {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 20px; border-radius: 50px;
        background: rgba(255,215,0,0.2);
        border: 1px solid rgba(255,215,0,0.5);
        color: #ffd700; font-weight: 600;
    }
    .stat-pill.white {
        background: rgba(255,255,255,0.15);
        border-color: rgba(255,255,255,0.3);
        color: #fff;
    }
    .info-alert {
        background: #eff6ff;
        border-left: 4px solid #3b82f6;
        padding: 16px 20px;
        border-radius: 10px;
        color: #1e40af;
        font-size: 0.92rem;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .info-alert i { font-size: 22px; flex-shrink: 0; }
    .info-alert.locked {
        background: #fef3c7;
        border-left-color: #f59e0b;
        color: #92400e;
    }
    .award-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        position: relative;
    }
    .award-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ffd700, #ffed4e, #ffd700);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .award-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 45px rgba(30, 60, 114, 0.15);
        border-color: #ffd700;
    }
    .award-card:hover::before { opacity: 1; }
    .award-image-wrap {
        position: relative;
        background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%);
        padding: 30px;
        text-align: center;
        border-bottom: 1px solid #e2e8f0;
        min-height: 160px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .award-image-wrap img {
        max-height: 140px;
        max-width: 100%;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .award-icon-large {
        width: 80px; height: 80px;
        background: linear-gradient(135deg, #ffd700, #ffed4e);
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #7c5a00;
        font-size: 38px;
        box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
    }
    .award-position-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: #fff;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 12px rgba(30, 60, 114, 0.3);
    }
    .award-body {
        padding: 24px 22px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .award-name {
        font-size: 1.15rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 10px;
        line-height: 1.35;
    }
    .award-meta {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .award-year {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        background: #f1f5f9;
        color: #475569;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .award-desc {
        color: #64748b;
        font-size: 0.9rem;
        line-height: 1.6;
        margin-bottom: 18px;
        flex-grow: 1;
    }
    .award-footer {
        border-top: 1px dashed #cbd5e1;
        padding-top: 16px;
        margin-top: auto;
    }
    .btn-download {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 20px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.88rem;
        width: 100%;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    .btn-download:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.35);
        text-decoration: none;
    }
    .btn-download.locked {
        background: #e2e8f0;
        color: #64748b;
        cursor: not-allowed;
        pointer-events: none;
    }
    .btn-download.locked:hover {
        transform: none;
        box-shadow: none;
    }
    .no-cert {
        display: block;
        text-align: center;
        color: #94a3b8;
        font-size: 0.85rem;
        font-style: italic;
        padding: 10px;
    }
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: #f8fafc;
        border-radius: 16px;
        border: 2px dashed #cbd5e1;
    }
    .empty-state .empty-icon {
        width: 100px; height: 100px;
        background: linear-gradient(135deg, #ffd700, #ffed4e);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #7c5a00;
        font-size: 48px;
        margin-bottom: 25px;
        box-shadow: 0 10px 30px rgba(255, 215, 0, 0.3);
        opacity: 0.6;
    }
    .empty-state h3 {
        font-size: 1.4rem;
        color: #475569;
        margin-bottom: 10px;
        font-weight: 700;
    }
    .empty-state p {
        color: #94a3b8;
        margin: 0;
        font-size: 0.95rem;
    }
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
</style>

<div class="content-wrapper">
    <div class="content">

        {{-- BACK NAV --}}
        <div class="back-nav">
            <a href="{{ url('/dashboard') }}">
                <i class="fas fa-arrow-left"></i>
                Back to Dashboard
            </a>
        </div>

        {{-- HERO --}}
        <div class="awards-hero">
            <div class="awards-hero-content">
                <h1>
                    <span class="trophy-icon">
                        <i class="icon-trophy2"></i>
                    </span>
                    My Awards
                </h1>
                <p>Awards and recognitions earned by your company at Trade Fair exhibitions.</p>
                <div class="hero-stats">
                    <span class="stat-pill">
                        <i class="icon-medal"></i>
                        {{ count($awards ?? []) }} Award{{ count($awards ?? []) != 1 ? 's' : '' }}
                    </span>
                    @if(count($awards ?? []) > 0)
                        <span class="stat-pill white">
                            <i class="icon-calendar"></i>
                            {{ count(collect($awards ?? [])->pluck('exhibition_year')->unique()) }} Year{{ count(collect($awards ?? [])->pluck('exhibition_year')->unique()) != 1 ? 's' : '' }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="icon-checkmark3"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if(session('fail'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="icon-warning22"></i> {{ session('fail') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- DOWNLOAD NOTICE --}}
        @if(isset($canDownload) && !$canDownload)
            <div class="info-alert locked">
                <i class="icon-lock2"></i>
                <div>
                    <strong>Award certificates are not yet available.</strong><br>
                    <span style="font-size: 0.88rem;">Certificates will be available 1 day before the fair closes.</span>
                </div>
            </div>
        @endif

        {{-- AWARDS GRID --}}
        @if(isset($awards) && count($awards) > 0)
            <div class="row">
                @foreach($awards as $award)
                    <div class="col-lg-6 mb-4">
                        <div class="award-card">
                            <div class="award-image-wrap">
                                @if($award->award_photo_path && file_exists(public_path($award->award_photo_path)))
                                    <img src="{{ asset($award->award_photo_path) }}" alt="{{ $award->award_name }}">
                                @else
                                    <div class="award-icon-large">
                                        <i class="icon-trophy2"></i>
                                    </div>
                                @endif
                                @if($award->award_position)
                                    <span class="award-position-badge">{{ $award->award_position }}</span>
                                @endif
                            </div>
                            <div class="award-body">
                                <h3 class="award-name">
                                    <i class="icon-medal-star" style="color: #ffd700;"></i>
                                    {{ $award->award_name }}
                                </h3>
                                <div class="award-meta">
                                    @if($award->exhibition_year)
                                        <span class="award-year">
                                            <i class="icon-calendar"></i>
                                            {{ $award->exhibition_year }}
                                        </span>
                                    @endif
                                </div>
                                @if($award->award_description)
                                    <p class="award-desc">{{ $award->award_description }}</p>
                                @endif
                                <div class="award-footer">
                                    @if($award->certificate_path)
                                        @if(isset($canDownload) && $canDownload)
                                            <a href="{{ route('award.download', $award->award_id) }}" class="btn-download">
                                                <i class="icon-download4"></i>
                                                Download Certificate
                                            </a>
                                        @else
                                            <a href="javascript:void(0)" class="btn-download locked"
                                               onclick="alert('Award certificate will be available 1 day before the fair closes.')">
                                                <i class="icon-lock2"></i>
                                                Certificate Locked
                                            </a>
                                        @endif
                                    @else
                                        <span class="no-cert">
                                            <i class="icon-file-empty"></i> No certificate file uploaded yet
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="icon-trophy2"></i>
                </div>
                <h3>No Awards Yet</h3>
                <p>Your company has not received any awards at Trade Fair exhibitions yet.<br>
                   Awards will be announced during the judging process.</p>
            </div>
        @endif

    </div>
</div>
@endsection