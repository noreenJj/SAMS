<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>{{ __('emails.ad_expired.subject') }}</title></head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,sans-serif;">
<div style="max-width:600px;margin:0 auto;background:#fff;">
    <div style="background:#1e3a8a;padding:24px 32px;">
        <h1 style="color:#fff;font-size:20px;margin:0;">TANTRADE · SAMS</h1>
    </div>
    <div style="padding:32px;">
        <h2 style="color:#ea580c;margin-top:0;">&#9200; {{ __('emails.ad_expired.title') }}</h2>
        <p>{{ __('emails.ad_expired.greeting') }} {{ $ad->company_name }},</p>
        <p>{{ __('emails.ad_expired.intro') }}</p>
        <div style="background:#fff7ed;border-left:4px solid #ea580c;padding:16px;margin:20px 0;">
            <strong>{{ $ad->advertisement_title }}</strong><br>
            <small>{{ __('emails.ad_expired.ended') }}: {{ $ad->ends_at?->format('d M Y') }}</small>
        </div>
        <p>{{ __('emails.ad_expired.renew_text') }}</p>
        <p><a href="{{ route('ads.create') }}" style="display:inline-block;background:#1e3a8a;color:#fff;padding:12px 24px;border-radius:8px;text-decoration:none;font-weight:bold;">{{ __('emails.ad_expired.post_new') }}</a></p>
    </div>
</div>
</body></html>