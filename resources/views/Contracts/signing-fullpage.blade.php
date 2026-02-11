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
        #loading-indicator {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            z-index: 10;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .spinner {
            border: 4px solid rgba(33, 150, 243, 0.1);
            border-top: 4px solid #2196F3;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        #loading-text {
            margin-top: 15px;
            color: #666;
            font-size: 14px;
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
    <!-- Back button -->
    <a href="{{ route('contracts.index') }}" id="back-button" title="Back to Contracts Management">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
            <path d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
        </svg>
        Back
    </a>

    <!-- Flutter App Container -->
    <div id="flutter-container">
        <div id="loading-indicator">
            <div class="spinner"></div>
            <div id="loading-text">Loading Contract Signing App...</div>
        </div>

        <iframe
            id="flutter-app-frame"
            src="/{{ $flutterAppPath }}/index.html"
            title="Contract Signing Application"
            allow="clipboard-read; clipboard-write"
        ></iframe>
    </div>

    <script>
        const iframe = document.getElementById('flutter-app-frame');
        const loadingIndicator = document.getElementById('loading-indicator');
        const backButton = document.getElementById('back-button');

        iframe.addEventListener('load', function() {
            setTimeout(function() {
                if (loadingIndicator) {
                    loadingIndicator.style.display = 'none';
                }
            }, 500);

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

        iframe.addEventListener('error', function() {
            if (loadingIndicator) {
                loadingIndicator.innerHTML = '<div style="color: #f44336; font-size: 18px; font-weight: bold;">Error Loading App</div><div style="margin-top: 10px; color: #666; font-size: 14px;">Please <a href="javascript:location.reload()" style="color: #2196F3;">reload the page</a> or <a href="{{ route("contracts.index") }}" style="color: #2196F3;">go back</a></div>';
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                if (confirm('Exit and return to contracts list?')) {
                    window.location.href = "{{ route('contracts.index') }}";
                }
            }
        });

        window.addEventListener('message', function(event) {
            if (event.data.type === 'signature_complete') {
                setTimeout(function() {
                    if (confirm('Contract signed successfully! Return to contracts list?')) {
                        window.location.href = "{{ route('contracts.index') }}";
                    }
                }, 1000);
            }
        });
    </script>
</body>
</html>
