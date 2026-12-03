<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>{{ __('emails.ad_rejected.subject') }}</title></head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,sans-serif;">
<div style="max-width:600px;margin:0 auto;background:#fff;">
    <div style="background:#1e3a8a;padding:24px 32px;">
        <h1 style="color:#fff;font-size:20px;margin:0;">TANTRADE · SAMS</h1>
    </div>
    <div style="padding:32px;">
        <h2 style="color:#dc2626;margin-top:0;">&#10008; {{ __('emails.ad_rejected.title') }}</h2>
        <p>{{ __('emails.ad_rejected.greeting') }} {{ $ad->company_name }},</p>
        <p>{{ __('emails.ad_rejected.intro') }}</p>
        <div style="background:#fef2f2;border-left:4px solid #dc2626;padding:16px;margin:20px 0;">
            <strong>{{ __('emails.ad_rejected.reason') }}:</strong><br>
            {{ $ad->rejection_reason ?: __('emails.ad_rejected.no_reason') }}
        </div>
        <p style="color:#6b7280;font-size:13px;margin-top:32px;">{{ __('emails.ad_rejected.contact_hint') }} info@tantrade.go.tz</p>
    </div>
</div>
</body></html>