<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>{{ __('emails.payment_verified.subject') }}</title></head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,sans-serif;">
<div style="max-width:600px;margin:0 auto;background:#fff;">
    <div style="background:#1e3a8a;padding:24px 32px;">
        <h1 style="color:#fff;font-size:20px;margin:0;">TANTRADE · SAMS</h1>
    </div>
    <div style="padding:32px;">
        <h2 style="color:#2563eb;margin-top:0;">&#128179; {{ __('emails.payment_verified.title') }}</h2>
        <p>{{ __('emails.payment_verified.greeting') }} {{ $ad->company_name }},</p>
        <p>{{ __('emails.payment_verified.intro') }}</p>
        <div style="background:#eff6ff;border-left:4px solid #2563eb;padding:16px;margin:20px 0;">
            <strong>{{ $ad->advertisement_title }}</strong><br>
            {{ __('emails.payment_verified.amount') }}: <strong>TSh {{ number_format($ad->amount_paid) }}</strong><br>
            {{ __('emails.payment_verified.ref') }}: {{ $ad->payment_reference }}
        </div>
        <p>{{ __('emails.payment_verified.next_step') }}</p>
    </div>
</div>
</body></html>