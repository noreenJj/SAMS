<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>{{ __('emails.ad_approved.subject') }}</title></head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,sans-serif;">
<div style="max-width:600px;margin:0 auto;background:#fff;">
    <div style="background:#1e3a8a;padding:24px 32px;">
        <h1 style="color:#fff;font-size:20px;margin:0;">TANTRADE · SAMS</h1>
    </div>
    <div style="padding:32px;">
        <h2 style="color:#16a34a;margin-top:0;">&#10004; {{ __('emails.ad_approved.title') }}</h2>
        <p>{{ __('emails.ad_approved.greeting') }} {{ $ad->company_name }},</p>
        <p>{{ __('emails.ad_approved.intro') }}</p>
        <div style="background:#f0fdf4;border-left:4px solid #16a34a;padding:16px;margin:20px 0;">
            <strong>{{ $ad->advertisement_title }}</strong><br>
            <small style="color:#6b7280;">{{ __('emails.ad_approved.ad_id') }}: {{ $ad->advertisement_id }}</small><br>
            <small style="color:#6b7280;">{{ __('emails.ad_approved.live_from') }} {{ $ad->starts_at?->format('d M Y') }} {{ __('emails.ad_approved.to') }} {{ $ad->ends_at?->format('d M Y') }}</small>
        </div>
        <p><a href="{{ url('/#ads') }}" style="display:inline-block;background:#1e3a8a;color:#fff;padding:12px 24px;border-radius:8px;text-decoration:none;font-weight:bold;">{{ __('emails.ad_approved.view_homepage') }}</a></p>
        <p style="color:#6b7280;font-size:13px;margin-top:32px;">{{ __('emails.ad_approved.thanks') }}</p>
    </div>
    <div style="background:#f9fafb;padding:20px;text-align:center;color:#6b7280;font-size:12px;">{{ __('emails.ad_approved.footer') }} · info@tantrade.go.tz</div>
</div>
</body></html>