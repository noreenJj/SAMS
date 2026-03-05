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
