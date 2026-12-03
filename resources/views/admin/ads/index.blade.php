<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin â€” Ads</title>
    <link rel="icon" href="{{ asset('images/nembo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --navy:#1e3a8a; --navy-light:#3b82f6; --gold:#c9a227; --gray-50:#f9fafb; --gray-200:#e5e7eb; --gray-500:#6b7280; --gray-900:#111827; }
        body { font-family:'Inter',sans-serif; background:var(--gray-50); }
        .page-wrap { max-width: 1200px; margin: 0 auto; padding: 30px 20px; }
        .stat-grid { display:grid; grid-template-columns:repeat(6,1fr); gap:14px; margin-bottom:24px; }
        .stat-card { background:#fff; padding:18px; border-radius:12px; border:1px solid var(--gray-200); text-align:center; }
        .stat-card .num { font-size:26px; font-weight:900; color:var(--navy); }
        .stat-card .lbl { font-size:11px; color:var(--gray-500); text-transform:uppercase; font-weight:600; letter-spacing:0.5px; }
        .page-card { background:#fff; border-radius:14px; padding:24px; box-shadow:0 6px 20px rgba(30,58,138,0.04); border:1px solid var(--gray-200); }
        .filter-bar a { padding:7px 14px; border-radius:8px; text-decoration:none; color:var(--gray-500); font-weight:600; font-size:13px; margin-right:6px; }
        .filter-bar a.active, .filter-bar a:hover { background:var(--navy); color:#fff; }
        .ad-row { display:flex; gap:16px; align-items:center; padding:16px; border:1px solid var(--gray-200); border-radius:12px; margin-bottom:10px; transition:all .2s; text-decoration:none; color:inherit; }
        .ad-row:hover { border-color:var(--navy-light); background:#f8fafc; color:inherit; }
        .ad-row img { width:80px; height:80px; object-fit:cover; border-radius:8px; }
        .badge-pill { display:inline-block; padding:3px 10px; border-radius:999px; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; }
        .badge-live { background:#dcfce7; color:#166534; }
        .badge-pending { background:#fef3c7; color:#92400e; }
        .badge-paid { background:#dbeafe; color:#1e40af; }
        .badge-rejected { background:#fee2e2; color:#991b1b; }
        .badge-await-verify { background:#e0e7ff; color:#3730a3; }
        @media(max-width:768px){ .stat-grid { grid-template-columns:repeat(2,1fr); } }
    </style>
</head>
<body>
<div class="page-wrap">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 style="font-size:26px; font-weight:800; margin:0;">{{ __('ads.admin_index.title') }}</h1>
            <p class="text-muted mb-0">{{ __('ads.admin_index.subtitle') }}</p>
        </div>
        <a href="{{ url('/') }}" class="text-decoration-none" style="color:var(--navy); font-weight:600;"><i class="bi bi-house me-1"></i>Home</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="stat-grid">
        <div class="stat-card"><div class="num">{{ $stats['total'] }}</div><div class="lbl">{{ __('ads.admin_index.stat_total') }}</div></div>
        <div class="stat-card"><div class="num">{{ $stats['awaiting_payment'] }}</div><div class="lbl">{{ __('ads.admin_index.stat_awaiting_payment') }}</div></div>
        <div class="stat-card"><div class="num">{{ $stats['awaiting_verification'] }}</div><div class="lbl">{{ __('ads.admin_index.stat_awaiting_verify') }}</div></div>
        <div class="stat-card"><div class="num">{{ $stats['live'] }}</div><div class="lbl">{{ __('ads.admin_index.stat_live') }}</div></div>
        <div class="stat-card"><div class="num">{{ $stats['rejected'] }}</div><div class="lbl">{{ __('ads.admin_index.stat_rejected') }}</div></div>
        <div class="stat-card"><div class="num">{{ $stats['expired'] ?? 0 }}</div><div class="lbl">{{ __('ads.admin_index.stat_expired') }}</div></div>
    </div>

    <div class="page-card">
        <div class="filter-bar mb-3">
            <a href="{{ route('admin.ads.index', ['filter' => 'all']) }}" class="{{ $filter === 'all' ? 'active' : '' }}">{{ __('ads.admin_index.filter_all') }}</a>
            <a href="{{ route('admin.ads.index', ['filter' => 'awaiting_verification']) }}" class="{{ $filter === 'awaiting_verification' ? 'active' : '' }}">{{ __('ads.admin_index.filter_awaiting_verify') }} ({{ $stats['awaiting_verification'] }})</a>
            <a href="{{ route('admin.ads.index', ['filter' => 'awaiting_payment']) }}" class="{{ $filter === 'awaiting_payment' ? 'active' : '' }}">{{ __('ads.admin_index.filter_awaiting_pay') }}</a>
            <a href="{{ route('admin.ads.index', ['filter' => 'live']) }}" class="{{ $filter === 'live' ? 'active' : '' }}">{{ __('ads.admin_index.filter_live') }}</a>
            <a href="{{ route('admin.ads.index', ['filter' => 'rejected']) }}" class="{{ $filter === 'rejected' ? 'active' : '' }}">{{ __('ads.admin_index.filter_rejected') }}</a>
            <a href="{{ route('admin.ads.index', ['filter' => 'expired']) }}" class="{{ $filter === 'expired' ? 'active' : '' }}">{{ __('ads.admin_index.filter_expired') }}</a>
        </div>

        @forelse($ads as $ad)
            <a href="{{ route('admin.ads.show', $ad->advertisement_id) }}" class="ad-row">
                @if($ad->image_url)
                    <img src="{{ $ad->image_url }}" alt="">
                @else
                    <div style="width:80px;height:80px;background:var(--gray-50);border-radius:8px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-image" style="color:var(--gray-200);font-size:24px;"></i></div>
                @endif
                <div style="flex:1;">
                    <div class="d-flex gap-2 mb-1 align-items-center">
                        @if($ad->status == 1)
                            <span class="badge-pill badge-live">{{ __('ads.admin_index.filter_live') }}</span>
                        @elseif($ad->rejection_reason)
                            <span class="badge-pill badge-rejected">{{ __('ads.admin_index.filter_rejected') }}</span>
                        @elseif($ad->payment_status === 'paid')
                            <span class="badge-pill badge-paid">{{ __('ads.admin_index.badge_paid') }}</span>
                        @elseif($ad->payment_proof)
                            <span class="badge-pill badge-await-verify">{{ __('ads.admin_index.badge_await_verify') }}</span>
                        @else
                            <span class="badge-pill badge-pending">{{ __('ads.admin_index.filter_awaiting_pay') }}</span>
                        @endif
                        <small class="text-muted">{{ ucfirst($ad->package_type) }} Â· TSh {{ number_format($ad->amount_paid) }}</small>
                    </div>
                    <div style="font-weight:700;">{{ $ad->advertisement_title }}</div>
                    <small class="text-muted">{{ $ad->company_name ?? '-' }} Â· {{ $ad->category }} Â· {{ $ad->region }}</small>
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
            </a>
        @empty
            <div class="text-center py-4 text-muted">
                <i class="bi bi-inbox" style="font-size:48px;"></i>
                <p class="mt-2">{{ __('ads.admin_index.empty') }}</p>
            </div>
        @endforelse

        @if($ads->hasPages())<div class="mt-3">{{ $ads->links() }}</div>@endif
    </div>
</div>
</body>
</html>