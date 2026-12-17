<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Ads — TanTrade</title>
    <link rel="icon" href="{{ asset('images/nembo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --navy:#1e3a8a; --navy-light:#3b82f6; --gold:#c9a227; --gray-50:#f9fafb; --gray-200:#e5e7eb; --gray-500:#6b7280; --gray-900:#111827; }
        body { font-family:'Inter',sans-serif; background:var(--gray-50); }
        .page-wrap { max-width: 1100px; margin: 0 auto; padding: 40px 20px; }
        .page-card { background:#fff; border-radius:18px; padding:32px; box-shadow:0 10px 40px rgba(30,58,138,0.06); border:1px solid var(--gray-200); }
        .ad-row { display:flex; gap:20px; align-items:center; padding:20px; border:1px solid var(--gray-200); border-radius:14px; margin-bottom:14px; transition:all .2s; text-decoration:none; color:inherit; }
        .ad-row:hover { border-color:var(--navy-light); box-shadow:0 6px 20px rgba(30,58,138,0.08); color:inherit; }
        .ad-row img { width:100px; height:100px; object-fit:cover; border-radius:10px; }
        .badge-pill { display:inline-block; padding:4px 12px; border-radius:999px; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; }
        .badge-live { background:#dcfce7; color:#166534; }
        .badge-pending { background:#fef3c7; color:#92400e; }
        .badge-paid { background:#dbeafe; color:#1e40af; }
        .badge-rejected { background:#fee2e2; color:#991b1b; }
        .btn-create { background:var(--navy); color:#fff; font-weight:700; padding:11px 26px; border-radius:10px; border:none; text-decoration:none; }
        .btn-create:hover { background:var(--navy-light); color:#fff; }
    </style>
</head>
<body>

<div class="page-wrap">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ url('/') }}" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>{{ __('ads.common.home') }}</a>
            <h1 style="font-size:28px; font-weight:800; margin-top:8px;">{{ __('ads.my.title') }}</h1>
        </div>
        <a href="{{ route('ads.create') }}" class="btn-create"><i class="bi bi-plus-lg me-1"></i>{{ __('ads.my.post_new') }}</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

    <div class="page-card">
        @forelse($ads as $ad)
            <a href="{{ route('ads.show', $ad->advertisement_id) }}" class="ad-row">
                @if($ad->image_url)
                    <img src="{{ $ad->image_url }}" alt="">
                @else
                    <div style="width:100px;height:100px;background:var(--gray-50);border-radius:10px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-image" style="font-size:32px;color:var(--gray-200);"></i></div>
                @endif
                <div style="flex:1;">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        @if($ad->status == 1)
                            <span class="badge-pill badge-live">{{ __('ads.common.status_live') }}</span>
                        @elseif($ad->rejection_reason)
                            <span class="badge-pill badge-rejected">{{ __('ads.common.status_rejected') }}</span>
                        @elseif($ad->payment_status === 'paid')
                            <span class="badge-pill badge-paid">{{ __('ads.common.status_paid') }}</span>
                        @else
                            <span class="badge-pill badge-pending">{{ __('ads.common.status_pending') }}</span>
                        @endif
                        <small class="text-muted">{{ ucfirst($ad->package_type) }} · TSh {{ number_format($ad->amount_paid) }} {{ __('ads.common.days') }} {{ $ad->advertising_days }}</small>
                    </div>
                    <div style="font-weight:700; font-size:16px;">{{ $ad->advertisement_title }}</div>
                    <div style="font-size:13px; color:var(--gray-500);">{{ Str::limit($ad->imageDescription, 100) }}</div>
                </div>
                <i class="bi bi-arrow-right text-muted"></i>
            </a>
        @empty
            <div class="text-center py-5" style="color:var(--gray-500);">
                <i class="bi bi-megaphone" style="font-size:64px; color:var(--gray-200);"></i>
                <h4 class="mt-3">{{ __('ads.my.empty_title') }}</h4>
                <p>{{ __('ads.my.empty_text') }}</p>
                <a href="{{ route('ads.create') }}" class="btn-create mt-3">{{ __('ads.my.empty_cta') }}</a>
            </div>
        @endforelse

        @if($ads->hasPages())
            <div class="mt-4">{{ $ads->links() }}</div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>