<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Ad — Admin</title>
    <link rel="icon" href="{{ asset('images/nembo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --navy:#1e3a8a; --navy-light:#3b82f6; --gold:#c9a227; --gray-50:#f9fafb; --gray-200:#e5e7eb; --gray-500:#6b7280; --gray-900:#111827; --green:#16a34a; --red:#dc2626; }
        body { font-family:'Inter',sans-serif; background:var(--gray-50); }
        .page-wrap { max-width: 1000px; margin: 0 auto; padding: 30px 20px; }
        .page-card { background:#fff; border-radius:14px; padding:32px; box-shadow:0 6px 20px rgba(30,58,138,0.04); border:1px solid var(--gray-200); }
        .ad-thumb { width:100%; max-height:320px; object-fit:cover; border-radius:12px; margin-bottom:24px; }
        .detail-row { padding:10px 0; border-bottom:1px solid var(--gray-200); }
        .detail-label { font-size:11px; text-transform:uppercase; color:var(--gray-500); font-weight:600; letter-spacing:0.5px; }
        .detail-value { font-size:14px; font-weight:600; color:var(--gray-900); }
        .btn-action { padding:11px 24px; border-radius:10px; border:none; font-weight:700; font-size:14px; }
        .btn-verify { background:#2563eb; color:#fff; }
        .btn-approve { background:#16a34a; color:#fff; }
        .btn-reject { background:#dc2626; color:#fff; }
        .btn-action:hover { opacity:0.9; color:#fff; }
        .badge-pill { display:inline-block; padding:6px 14px; border-radius:999px; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; }
        .badge-live { background:#dcfce7; color:#166534; }
        .badge-pending { background:#fef3c7; color:#92400e; }
        .badge-paid { background:#dbeafe; color:#1e40af; }
        .badge-rejected { background:#fee2e2; color:#991b1b; }
    </style>
</head>
<body>
<div class="page-wrap">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('admin.ads.index') }}" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>{{ __('ads.admin_show.back_to_ads') }}</a>
        @if($ad->status == 1)
            <span class="badge-pill badge-live">Live</span>
        @elseif($ad->rejection_reason)
            <span class="badge-pill badge-rejected">Rejected</span>
        @elseif($ad->payment_status === 'paid')
            <span class="badge-pill badge-paid">Paid · Awaiting Approval</span>
        @else
            <span class="badge-pill badge-pending">Awaiting Payment</span>
        @endif
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <div class="page-card">
        <h1 style="font-size:24px; font-weight:800;">{{ $ad->advertisement_title }}</h1>
        <p class="text-muted">Ad ID: <code>{{ $ad->advertisement_id }}</code> · Company: <strong>{{ $ad->company_name ?? '-' }}</strong></p>

        @if($ad->image_url)<img src="{{ $ad->image_url }}" alt="" class="ad-thumb">@endif

        <div class="row mb-4">
            <div class="col-md-4"><div class="detail-row"><div class="detail-label">{{ __(''ads.common.package'') }}</div><div class="detail-value">{{ ucfirst($ad->package_type) }}</div></div></div>
            <div class="col-md-4"><div class="detail-row"><div class="detail-label">{{ __(''ads.show.amount_to_pay'') }}</div><div class="detail-value">TSh {{ number_format($ad->amount_paid) }}</div></div></div>
            <div class="col-md-4"><div class="detail-row"><div class="detail-label">{{ __(''ads.common.duration'') }}</div><div class="detail-value">{{ $ad->advertising_days }} days</div></div></div>
            <div class="col-md-4"><div class="detail-row"><div class="detail-label">{{ __(''ads.common.category'') }}</div><div class="detail-value">{{ $ad->category }}</div></div></div>
            <div class="col-md-4"><div class="detail-row"><div class="detail-label">{{ __(''ads.common.region'') }}</div><div class="detail-value">{{ $ad->region }}</div></div></div>
            <div class="col-md-4"><div class="detail-row"><div class="detail-label">{{ __(''ads.common.status_paid'') }}</div><div class="detail-value">{{ ucfirst($ad->payment_status) }}</div></div></div>
            <div class="col-md-4"><div class="detail-row"><div class="detail-label">{{ __(''ads.common.contact_email'') }}</div><div class="detail-value">{{ $ad->contact_email }}</div></div></div>
            <div class="col-md-4"><div class="detail-row"><div class="detail-label">{{ __(''ads.common.contact_phone'') }}</div><div class="detail-value">{{ $ad->contact_phone }}</div></div></div>
            <div class="col-md-4"><div class="detail-row"><div class="detail-label">Ref</div><div class="detail-value"><code>{{ $ad->payment_reference }}</code></div></div></div>
        </div>

        <div class="mb-4">
            <div class="detail-label mb-2">{{ __(''ads.common.description'') }}</div>
            <p>{{ $ad->imageDescription }}</p>
        </div>

        {{-- Payment Proof --}}
        @if($ad->payment_proof)
            <div class="mb-4 p-3" style="background:#f0f9ff;border-radius:10px;border:1px solid #bae6fd;">
                <strong><i class="bi bi-receipt me-1"></i>{{ __('ads.admin_show.payment_proof_title') }}</strong>
                @if($ad->payment_proof_uploaded_at)
                    <small class="text-muted d-block">on {{ $ad->payment_proof_uploaded_at->format('d M Y H:i') }}</small>
                @endif
                @php $proofUrl = str_starts_with($ad->payment_proof, 'storage/') ? asset($ad->payment_proof) : asset('storage/'.$ad->payment_proof); @endphp
                <a href="{{ $proofUrl }}" target="_blank" class="d-inline-block mt-2 btn btn-sm btn-primary">
                    <i class="bi bi-eye me-1"></i>View Proof
                </a>
            </div>
        @endif

        {{-- ANALYTICS --}}
        <div class="mb-4 p-3" style="background:#f9fafb;border-radius:10px;border:1px solid #e5e7eb;">
            <div style="font-size:12px;text-transform:uppercase;color:#6b7280;font-weight:600;letter-spacing:0.5px;margin-bottom:12px;">{{ __(''ads.admin_show.performance_title'') }}</div>
            <div class="row">
                <div class="col-md-4 mb-2">
                    <div style="font-size:24px;font-weight:900;color:#1e3a8a;">{{ number_format($ad->views_count ?? 0) }}</div>
                    <div style="font-size:11px;color:#6b7280;">{{ __('ads.admin_show.views_label') }}</div>
                </div>
                <div class="col-md-4 mb-2">
                    <div style="font-size:24px;font-weight:900;color:#c9a227;">{{ number_format($ad->clicks_count ?? 0) }}</div>
                    <div style="font-size:11px;color:#6b7280;">{{ __('ads.admin_show.clicks_label') }}</div>
                </div>
                <div class="col-md-4 mb-2">
                    <div style="font-size:24px;font-weight:900;color:#16a34a;">{{ $ad->views_count > 0 ? round(($ad->clicks_count / $ad->views_count) * 100, 1) : 0 }}%</div>
                    <div style="font-size:11px;color:#6b7280;">{{ __('ads.admin_show.ctr_label') }}</div>
                </div>
            </div>
            @if($ad->last_viewed_at || $ad->last_clicked_at)
                <div style="font-size:11px;color:#9ca3af;margin-top:6px;">
                    {{ __(''ads.admin_show.last_activity'') }}: {{ ($ad->last_viewed_at ?? $ad->last_clicked_at)?->diffForHumans() }}
                </div>
            @endif
        </div>

        {{-- CONTROL NUMBER / GePG --}}
        @if($ad->control_number)
            <div class="mb-4 p-3" style="background:#eff6ff;border-radius:10px;border:1px solid #bfdbfe;">
                <div style="font-size:12px;text-transform:uppercase;color:#1e40af;font-weight:700;letter-spacing:0.5px;margin-bottom:8px;">
                    <i class="bi bi-key-fill me-1"></i>{{ __('ads.admin_show.control_number_title') }}
                </div>
                <div style="font-family:monospace;font-size:20px;font-weight:800;color:#1e3a8a;letter-spacing:2px;">{{ $ad->control_number }}</div>
                <div style="font-size:12px;color:#6b7280;margin-top:6px;">
                    {{ __('ads.admin_show.gepg_status') }}: <strong>{{ $ad->gepg_status ?? 'n/a' }}</strong>
                    @if($ad->gepg_receipt)
                        · {{ __('ads.admin_show.receipt') }}: <code>{{ $ad->gepg_receipt }}</code>
                    @endif
                    @if($ad->gepg_paid_at)
                        · {{ __('ads.admin_show.paid_on') }}: {{ $ad->gepg_paid_at->format('d M Y H:i') }}
                    @endif
                </div>
            </div>
        @endif

        {{-- ACTION BUTTONS --}}
        <hr>
        <div class="d-flex gap-2 flex-wrap">
            @if($ad->payment_status === 'pending' && $ad->payment_proof)
                <form method="POST" action="{{ route('admin.ads.verify-payment', $ad->advertisement_id) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn-action btn-verify">
                        <i class="bi bi-check-circle me-1"></i>{{ __('ads.admin_show.action_verify_payment') }}
                    </button>
                </form>
            @endif

            @if($ad->payment_status === 'pending' && $ad->control_number)
                <form method="POST" action="{{ route('admin.ads.gepg.mark-paid', $ad->advertisement_id) }}" class="d-inline" onsubmit="return confirm('{{ __('ads.admin_show.confirm_mark_paid') }}')">
                    @csrf
                    <input type="text" name="receipt_number" placeholder="{{ __('ads.admin_show.receipt_placeholder') }}" style="padding:9px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;margin-right:6px;">
                    <button type="submit" class="btn-action btn-verify">
                        <i class="bi bi-check2-circle me-1"></i>{{ __('ads.admin_show.action_mark_paid_manual') }}
                    </button>
                </form>
            @endif

            @if($ad->payment_status === 'paid' && $ad->status == 0)
                <form method="POST" action="{{ route('admin.ads.approve', $ad->advertisement_id) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn-action btn-approve" onclick="return confirm('{{ __('ads.admin_show.confirm_approve') }}')">
                        <i class="bi bi-broadcast me-1"></i>{{ __('ads.admin_show.action_approve') }}
                    </button>
                </form>
            @endif

            @if($ad->status != 1 && !$ad->rejection_reason)
                <form method="POST" action="{{ route('admin.ads.reject', $ad->advertisement_id) }}" class="d-inline" onsubmit="return confirm('{{ __('ads.admin_show.confirm_reject') }}')">
                    @csrf
                    <input type="hidden" name="rejection_reason" id="rejection_reason_hidden">
                    <button type="button" class="btn-action btn-reject" onclick="if(prompt('{{ __('ads.admin_show.reject_reason_prompt') }}')){document.getElementById('rejection_reason_hidden').value=prompt('{{ __('ads.admin_show.reject_reason_prompt') }}');this.form.submit();}">
                        <i class="bi bi-x-circle me-1"></i>{{ __('ads.admin_show.action_reject') }}
                    </button>
                </form>
            @endif

            @if($ad->status == 1)
                <span class="badge-pill badge-live"><i class="bi bi-broadcast me-1"></i>Live since {{ $ad->approved_at?->format('d M Y') }}</span>
            @endif
        </div>
    </div>
</div>
</body>
</html>