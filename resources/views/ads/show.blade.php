<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ad Details — TanTrade</title>
    <link rel="icon" href="{{ asset('images/nembo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root { --navy:#1e3a8a; --navy-light:#3b82f6; --gold:#c9a227; --gold-dark:#a88718; --gray-50:#f9fafb; --gray-200:#e5e7eb; --gray-500:#6b7280; --gray-900:#111827; --green:#16a34a; }
        body { font-family:'Inter',sans-serif; background:var(--gray-50); }
        .page-wrap { max-width: 900px; margin: 0 auto; padding: 40px 20px; }
        .page-card { background:#fff; border-radius:18px; padding:40px; box-shadow:0 10px 40px rgba(30,58,138,0.06); border:1px solid var(--gray-200); }
        .status-badge { display:inline-flex; align-items:center; gap:6px; padding:6px 14px; border-radius:999px; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; }
        .status-pending { background:#fef3c7; color:#92400e; }
        .status-paid { background:#dbeafe; color:#1e40af; }
        .status-live { background:#dcfce7; color:#166534; }
        .status-rejected { background:#fee2e2; color:#991b1b; }
        .ad-thumb { width:100%; max-height:280px; object-fit:cover; border-radius:12px; }
        .detail-row { padding:12px 0; border-bottom:1px solid var(--gray-200); }
        .detail-row:last-child { border-bottom:none; }
        .detail-label { font-size:12px; text-transform:uppercase; color:var(--gray-500); font-weight:600; letter-spacing:0.5px; }
        .detail-value { font-size:15px; font-weight:600; color:var(--gray-900); margin-top:4px; }
        .btn-primary-cta { background:var(--navy); color:#fff; font-weight:700; padding:12px 26px; border-radius:10px; border:none; }
        .btn-primary-cta:hover { background:var(--navy-light); color:#fff; }
        .btn-gold-cta { background:var(--gold); color:#fff; font-weight:700; padding:14px 32px; border-radius:10px; border:none; font-size:16px; }
        .btn-gold-cta:hover { background:var(--gold-dark); color:#fff; }
        .alert-warn { background:#fef2f2; color:#991b1b; border:1px solid #fecaca; padding:14px; border-radius:10px; margin-bottom:20px; }

        /* Control Number Box */
        .control-box {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: #fff;
            border-radius: 16px;
            padding: 32px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
        }
        .control-box::before {
            content: '';
            position: absolute; top:-50%; right:-30%;
            width:300px; height:300px;
            background: radial-gradient(circle, rgba(201,162,39,0.3) 0%, transparent 70%);
            border-radius: 50%;
        }
        .control-box .inner { position: relative; z-index: 1; }
        .control-box .label { font-size:11px; text-transform:uppercase; letter-spacing:2px; opacity:0.85; font-weight:700; }
        .control-box .number {
            font-size: 38px;
            font-weight: 900;
            letter-spacing: 4px;
            margin: 12px 0;
            font-family: 'Courier New', monospace;
            color: var(--gold);
        }
        .control-box .meta { font-size: 14px; opacity: 0.9; }
        .control-box .meta strong { color: var(--gold); font-size: 18px; }

        /* How-to-pay steps */
        .howto-card {
            background: #f8fafc;
            border-radius: 14px;
            padding: 24px;
            border: 1px solid var(--gray-200);
            margin-bottom: 20px;
        }
        .howto-card h6 { font-weight: 800; margin-bottom: 16px; color: var(--gray-900); }
        .step { display: flex; gap: 14px; margin-bottom: 14px; }
        .step:last-child { margin-bottom: 0; }
        .step .num {
            width: 28px; height: 28px;
            background: var(--navy); color:#fff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 13px; flex-shrink: 0;
        }
        .step .text { font-size: 14px; color: var(--gray-900); line-height: 1.5; }

        /* Providers strip */
        .providers-strip {
            display: flex; gap: 8px; flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .provider-pill {
            background: #fff; border: 1px solid var(--gray-200);
            padding: 8px 14px; border-radius: 999px;
            font-size: 12px; font-weight: 700; color: var(--gray-900);
        }
        .provider-pill i { color: var(--navy); margin-right: 4px; }

        /* Sandbox badge */
        .sandbox-badge {
            display: inline-block;
            background: #fbbf24; color: #78350f;
            padding: 3px 10px; border-radius: 999px;
            font-size: 10px; font-weight: 800;
            letter-spacing: 1px; margin-left: 8px;
        }
    </style>
</head>
<body>

<div class="page-wrap">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('ads.my') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> My Ads
        </a>
        <a href="{{ url('/') }}" class="text-decoration-none" style="color:var(--navy); font-weight:600;">
            Home <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mb-4"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info mb-4"><i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}</div>
    @endif

    <div class="page-card">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h1 style="font-size:26px; font-weight:800;">{{ $ad->advertisement_title }}</h1>
                <p class="text-muted mb-0">{{ __('ads.common.ad_id') }}: <code>{{ $ad->advertisement_id }}</code></p>
            </div>
            <div>
                @if($ad->status == 1)
                    <span class="status-badge status-live"><i class="bi bi-check-circle-fill"></i> Live</span>
                @elseif($ad->rejection_reason)
                    <span class="status-badge status-rejected"><i class="bi bi-x-circle-fill"></i> Rejected</span>
                @elseif($ad->payment_status === 'paid')
                    <span class="status-badge status-paid"><i class="bi bi-check-circle-fill"></i> {{ __('ads.common.status_paid') }}</span>
                @else
                    <span class="status-badge status-pending"><i class="bi bi-clock-fill"></i> >{{ __('ads.common.status_pending') }}</span>
                @endif
            </div>
        </div>

        @if($ad->rejection_reason)
            <div class="alert-warn">
                <strong><i class="bi bi-x-circle-fill me-1"></i>{{ __('ads.show.status_rejected') }}</strong><br>
                {{ $ad->rejection_reason }}
            </div>
        @endif

        @if($ad->image_url)
            <img src="{{ $ad->image_url }}" alt="{{ $ad->advertisement_title }}" class="ad-thumb mb-4">
        @endif

        <div class="row mb-4">
            <div class="col-md-6"><div class="detail-row"><div class="detail-label">{{ __(''ads.common.package'') }}</div><div class="detail-value">{{ ucfirst($ad->package_type) }} — TSh {{ number_format($ad->amount_paid) }}</div></div></div>
            <div class="col-md-6"><div class="detail-row"><div class="detail-label">{{ __(''ads.common.duration'') }}</div><div class="detail-value">{{ $ad->advertising_days }} days</div></div></div>
            <div class="col-md-6"><div class="detail-row"><div class="detail-label">{{ __(''ads.common.category'') }}</div><div class="detail-value">{{ $ad->category }}</div></div></div>
            <div class="col-md-6"><div class="detail-row"><div class="detail-label">{{ __(''ads.common.region'') }}</div><div class="detail-value">{{ $ad->region }}</div></div></div>
            <div class="col-md-6"><div class="detail-row"><div class="detail-label">{{ __(''ads.common.contact_email'') }}</div><div class="detail-value">{{ $ad->contact_email }}</div></div></div>
            <div class="col-md-6"><div class="detail-row"><div class="detail-label">{{ __(''ads.common.contact_phone'') }}</div><div class="detail-value">{{ $ad->contact_phone }}</div></div></div>
        </div>

        <div class="mb-4">
            <div class="detail-label">{{ __(''ads.common.description'') }}</div>
            <p style="margin-top:8px;">{{ $ad->imageDescription }}</p>
        </div>

        {{-- ==================== PAYMENT SECTION (GePG) ==================== --}}
        @if($ad->payment_status === 'pending' && !$ad->control_number)
            {{-- No control number yet — generate button --}}
            <div style="background:#eff6ff;border:2px dashed #3b82f6;border-radius:14px;padding:32px;text-align:center;">
                <i class="bi bi-credit-card-2-front" style="font-size:56px;color:var(--navy);"></i>
                <h4 style="font-weight:800;margin-top:16px;">{{ __('ads.show.get_control_number') }}</h4>
                <p style="color:var(--gray-500);margin-bottom:24px;">
                    We will generate a unique control number that works with all payment channels:
                    M-Pesa, Mixx by Yas (Tigo Pesa), Airtel Money, and Bank Transfer.
                </p>
                <div class="providers-strip" style="justify-content:center;">
                    <span class="provider-pill"><i class="bi bi-phone"></i> M-Pesa</span>
                    <span class="provider-pill"><i class="bi bi-phone"></i> Mixx by Yas</span>
                    <span class="provider-pill"><i class="bi bi-phone"></i> Airtel Money</span>
                    <span class="provider-pill"><i class="bi bi-bank"></i> Bank Transfer</span>
                </div>
                <form method="POST" action="{{ route('ads.gepg.generate', $ad->advertisement_id) }}">
                    @csrf
                    <button type="submit" class="btn-gold-cta">
                        <i class="bi bi-key-fill me-2"></i>Generate Control Number
                    </button>
                </form>
            </div>

        @elseif($ad->payment_status === 'pending' && $ad->control_number)
            {{-- Control number generated — show it --}}
            <div class="control-box">
                <div class="inner">
                    <div class="label">
                        <i class="bi bi-key-fill me-1"></i> {{ __('ads.show.your_control_number') }}
                        @if(config('gepg.enabled') === false)
                            <span class="sandbox-badge">{{ __('ads.show.sandbox_badge') }}</span>
                        @endif
                    </div>
                    <div class="number">{{ $ad->control_number }}</div>
                    <div class="meta">
                        {{ __('ads.show.amount_to_pay') }}: <strong>TSh {{ number_format($ad->amount_paid) }}</strong>
                    </div>
                </div>
            </div>

            <div class="howto-card">
                <h6><i class="bi bi-info-circle-fill me-1" style="color:var(--navy);"></i>{{ __('ads.show.how_to_pay_title') }}</h6>
                <div class="step">
                    <div class="num">1</div>
                    <div class="text">{{ __('ads.show.how_to_step_1') }}</div>
                </div>
                <div class="step">
                    <div class="num">2</div>
                    <div class="text">{{ __('ads.show.how_to_step_2') }} <strong style="color:var(--navy);">{{ $ad->control_number }}</strong></div>
                </div>
                <div class="step">
                    <div class="num">3</div>
                    <div class="text">{{ __('ads.show.how_to_step_3') }} <strong>TSh {{ number_format($ad->amount_paid) }}</strong></div>
                </div>
                <div class="step">
                    <div class="num">4</div>
                    <div class="text">{{ __('ads.show.how_to_step_4') }}</div>
                </div>
            </div>

            <div class="providers-strip">
                <span class="provider-pill"><i class="bi bi-phone"></i> M-Pesa</span>
                <span class="provider-pill"><i class="bi bi-phone"></i> Mixx by Yas</span>
                <span class="provider-pill"><i class="bi bi-phone"></i> Airtel Money</span>
                <span class="provider-pill"><i class="bi bi-bank"></i> Bank Transfer</span>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('ads.gepg.status', $ad->advertisement_id) }}" class="btn btn-primary-cta">
                    <i class="bi bi-arrow-clockwise me-2"></i>{{ __('ads.show.check_status_btn') }}
                </a>
                <form method="POST" action="{{ route('ads.gepg.generate', $ad->advertisement_id) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-repeat me-1"></i>{{ __('ads.show.regenerate_btn') }}
                    </button>
                </form>
            </div>

            <div class="mt-3" style="font-size:12px;color:var(--gray-500);">
                <i class="bi bi-shield-check"></i>
                {{ __('ads.show.payment_info') }}
            </div>

        @elseif($ad->payment_status === 'paid' && $ad->status == 0)
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>
                <strong>{{ __('ads.show.payment_received') }}</strong> {{ __('ads.show.payment_received_desc') }}
            </div>
        @elseif($ad->status == 1)
            <div class="alert alert-success">
                <i class="bi bi-broadcast me-2"></i>
                <strong>{{ __('ads.show.ad_live_title') }}</strong>
                Runs from {{ $ad->starts_at?->format('d M Y') }} to {{ $ad->ends_at?->format('d M Y') }}.
                <a href="{{ url('/#ads') }}" class="alert-link">{{ __('ads.show.view_on_homepage') }}</a>
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>