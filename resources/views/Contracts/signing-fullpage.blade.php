<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ env('APP_NAME') }} | Contract Signing</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}"/>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        #flutter-container {
            width: 100vw;
            height: 100vh;
            position: relative;
        }
        #flutter-app-frame {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }
        #back-button {
            position: fixed;
            top: 10px;
            left: 10px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 8px 16px;
            text-decoration: none;
            color: #333;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 14px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.2s;
        }
        #back-button:hover {
            background: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            transform: translateY(-1px);
        }
        #back-button svg {
            vertical-align: middle;
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <!-- Back button (role-aware: admins → contracts table, customers → dashboard) -->
    @php
        $backUrl = auth()->user()->can('view-contracts') ? route('contracts.index') : route('dashboard');
        $backText = auth()->user()->can('view-contracts') ? 'Back to Contracts' : 'Back to Dashboard';
        $backTitle = auth()->user()->can('view-contracts') ? 'Back to Contracts Management' : 'Back to Dashboard';
    @endphp
    <a href="{{ $backUrl }}"
       id="back-button"
       title="{{ $backTitle }}">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
            <path d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
        </svg>
        {{ $backText }}
    </a>

    <!-- Server-side payment banner (visible when Flutter doesn't show payment status) -->
    <div id="payment-banner" style="display:none; width:100%; box-sizing:border-box; padding:12px 16px; font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica,Arial,sans-serif; font-size:14px;">
        <strong id="payment-banner-title" style="margin-right:8px"></strong>
        <span id="payment-banner-msg"></span>
        <a id="payment-banner-action" style="margin-left:12px; display:inline-block; text-decoration:underline; color:#0366d6"></a>
    </div>

    <!-- Flutter App Container -->
    <div id="flutter-container">
        @php
            $appHost = parse_url(config('app.url') ?? '', PHP_URL_HOST) ?: null;
            $requestHost = request()->getHost();
            // If configured app URL host differs from current request host (e.g. localhost vs 127.0.0.1),
            // use a same-origin relative path to avoid X-Frame-Options / SAMEORIGIN issues when testing locally.
            $iframeBase = ($appHost && $appHost !== $requestHost)
                ? '/flutter/contract-signing/index.html'
                : asset('flutter/contract-signing/index.html');
        @endphp

        <iframe
            id="flutter-app-frame"
            src="{{ $iframeBase }}{{ $registrationID ? '?registrationID=' . $registrationID : '' }}"
            title="Contract Signing Application"
            allow="clipboard-read; clipboard-write"
        ></iframe>
    </div>

    <script>
        // Fetch payment status for the current registration and show a banner
        (function(){
            try{
                var regId = "<?php echo e($registrationID ?? ''); ?>";
                if(!regId) return;
                var banner = document.getElementById('payment-banner');
                var title = document.getElementById('payment-banner-title');
                var msg = document.getElementById('payment-banner-msg');
                var action = document.getElementById('payment-banner-action');
                fetch('<?php echo e(url('/api/contract/get-company')); ?>?registrationID='+encodeURIComponent(regId), {
                    headers: {
                        'X-API-Key': '<?php echo e(env('CONTRACT_API_KEY')); ?>',
                        'Content-Type': 'application/json'
                    },
                    credentials: 'same-origin'
                }).then(function(r){ return r.json(); }).then(function(json){
                    if(!json || json.status !== 1) return;
                    var data = json.data || {};
                    if(data.latest_invoice){
                        var inv = data.latest_invoice;
                        if(data.is_paid === true || (inv.balance !== undefined && Number(inv.balance) === 0)){
                            title.textContent = 'Payment: PAID';
                            banner.style.background = '#e6ffed'; banner.style.border = '1px solid #b7f5c6';
                            msg.textContent = 'Control No: ' + (inv.control_number || 'N/A') + ' — Balance: ' + (inv.balance || 0);
                            action.style.display = 'none';
                        } else {
                            title.textContent = 'Payment: OUTSTANDING';
                            banner.style.background = '#fff4f4'; banner.style.border = '1px solid #f5c6c6';
                            msg.textContent = 'Control No: ' + (inv.control_number || 'N/A') + ' — Balance: ' + (inv.balance || 0) + '. Payment must be cleared before signing.';
                            action.textContent = 'View invoice';
                            action.href = '/contract-invoices?registrationID='+encodeURIComponent(regId);
                            action.style.display = 'inline-block';
                        }
                    } else {
                        title.textContent = 'Payment: Unknown';
                        banner.style.background = '#fff8e6'; banner.style.border = '1px solid #f5e7c6';
                        msg.textContent = 'No recent invoice found for this registration. If you have paid, wait a few minutes and reload or contact support.';
                        action.textContent = 'Contact support';
                        action.href = '/support';
                        action.style.display = 'inline-block';
                    }
                    banner.style.display = 'block';
                }).catch(function(){ /* ignore */ });
            }catch(e){/* ignore */}
        })();
        const iframe = document.getElementById('flutter-app-frame');
        const backButton = document.getElementById('back-button');

        // Fade out back button after iframe loads
        iframe.addEventListener('load', function() {
            setTimeout(function() {
                if (backButton) {
                    backButton.style.opacity = '0.3';
                    backButton.addEventListener('mouseenter', function() {
                        this.style.opacity = '1';
                    });
                    backButton.addEventListener('mouseleave', function() {
                        this.style.opacity = '0.3';
                    });
                }
            }, 3000);
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                var confirmMsg = @json(auth()->user()->can('view-contracts') ? 'Exit and return to contracts list?' : 'Exit and return to dashboard?');
                var redirectUrl = @json($backUrl);
                if (confirm(confirmMsg)) {
                    window.location.href = redirectUrl;
                }
            }
        });

        window.addEventListener('message', function(event) {
            if (event.data.type === 'signature_complete') {
                setTimeout(function() {
                    var confirmMsg = @json(auth()->user()->can('view-contracts') ? 'Contract signed successfully! Return to contracts list?' : 'Contract signed successfully! Return to dashboard?');
                    var redirectUrl = @json($backUrl);
                    if (confirm(confirmMsg)) {
                        window.location.href = redirectUrl;
                    }
                }, 1000);
            }
        });
    </script>
</body>
</html>
