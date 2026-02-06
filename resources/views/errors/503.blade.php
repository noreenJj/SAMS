<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>System Under Maintenance</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="{{ asset('images/logo.jpg') }}" type="image/png">

    <!-- Core CSS -->
    <link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons/icomoon/styles.css') }}" rel="stylesheet">

    <style>
        body.login-container {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            background: radial-gradient(circle at top, #0a3d62, #043d3a, #021f1f);
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .maintenance-wrapper {
            width: 100%;
            padding: 20px;
            text-align: center;
        }

        .maintenance-card {
            background: rgba(255,255,255,0.97);
            max-width: 840px;
            margin: auto;
            border-radius: 18px;
            padding: 50px 45px;
            box-shadow: 0 30px 60px rgba(0,0,0,.35);
        }

        .logo {
            margin-bottom: 20px;
        }

        .logo img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
        }

        .status-code {
            font-size: 96px;
            font-weight: 700;
            color: #1e90a8;
            line-height: 1;
            margin-bottom: 10px;
        }

        .maintenance-title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .maintenance-subtitle {
            font-size: 19px;
            font-weight: 500;
            color: #1e90a8;
            margin-bottom: 25px;
        }

        .maintenance-text {
            font-size: 16px;
            color: #555;
            margin-bottom: 12px;
            line-height: 1.7;
        }

        .highlight {
            color: #1e90a8;
            font-weight: 600;
        }

        .reasons-box {
            text-align: left;
            margin: 30px 0;
            padding: 30px;
            background: #f6f9fa;
            border-radius: 14px;
        }

        .reasons-box h5 {
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }

        .reasons-box ul {
            padding-left: 20px;
            margin: 0;
        }

        .reasons-box li {
            margin-bottom: 12px;
            font-size: 15px;
            color: #444;
        }

        .countdown {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 30px 0;
        }

        .countdown-box {
            background: #f4f7f8;
            border-radius: 10px;
            padding: 15px 18px;
            min-width: 90px;
        }

        .countdown-value {
            font-size: 28px;
            font-weight: 700;
            color: #1e90a8;
        }

        .countdown-label {
            font-size: 12px;
            color: #777;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .contact-box {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #eee;
        }

        .contact-box a {
            font-size: 16px;
            color: #1e90a8;
            font-weight: 500;
            text-decoration: none;
        }

        .contact-box i {
            margin-right: 6px;
        }

        .footer-wrapper {
            margin-top: 30px;
            color: #777;
        }

        @media (max-width: 576px) {
            .maintenance-card {
                padding: 35px 25px;
            }

            .status-code {
                font-size: 72px;
            }

            .maintenance-title {
                font-size: 23px;
            }

            .maintenance-subtitle {
                font-size: 16px;
            }

            .countdown-box {
                min-width: 70px;
                padding: 12px;
            }

            .countdown-value {
                font-size: 22px;
            }
        }
    </style>
</head>

<body class="login-container">

<div class="maintenance-wrapper">
    <div class="maintenance-card">

        <!-- Logo -->
        <div class="logo">
            <img src="{{ asset('images/logo.jpg') }}" alt="TanTrade Logo">
        </div>

        <div class="status-code">503</div>

        <div class="maintenance-title">
            We’re Preparing Something Special
        </div>

        <div class="maintenance-subtitle">
            Opening the System for the 50<sup>th</sup> Dar es Salaam International Trade Fair (DITF)
        </div>

        <p class="maintenance-text">
            Thank you for your interest and patience. Our system is temporarily unavailable as we
            prepare for the <span class="highlight">50<sup>th</sup> Dar es Salaam International Trade Fair (DITF)</span>
            — a historic milestone in Tanzania’s trade and exhibition journey.
        </p>

        <p class="maintenance-text">
            This brief maintenance window allows us to ensure a smooth, secure, and reliable experience
            for all exhibitors, partners, and stakeholders.
        </p>

        <!-- Reasons -->
        <div class="reasons-box">
            <h5>What we are preparing for you</h5>
            <ul>
                <li>Opening and configuration of exhibitor registration windows for the 50<sup>th</sup> DITF.</li>
                <li>System enhancements to support higher participation and traffic during the event.</li>
                <li>Activation of new features tailored for the 50<sup>th</sup> anniversary edition.</li>
                <li>Improved performance, data accuracy, and security ahead of peak usage.</li>
                <li>Final preparation of space allocation, billing, and reporting modules.</li>
            </ul>
        </div>

        <p class="maintenance-text">
            We are working diligently to bring the system back online as soon as possible.
        </p>

        <!-- Countdown -->
        <div class="countdown">
            <div class="countdown-box">
                <div class="countdown-value" id="days">0</div>
                <div class="countdown-label">Days</div>
            </div>
            <div class="countdown-box">
                <div class="countdown-value" id="hours">0</div>
                <div class="countdown-label">Hours</div>
            </div>
            <div class="countdown-box">
                <div class="countdown-value" id="minutes">0</div>
                <div class="countdown-label">Minutes</div>
            </div>
            <div class="countdown-box">
                <div class="countdown-value" id="seconds">0</div>
                <div class="countdown-label">Seconds</div>
            </div>
        </div>

        <p class="maintenance-text">
            Estimated time remaining
        </p>

        <div class="contact-box">
            <p class="maintenance-text">
                Need assistance? Our support team is ready to help:
            </p>
            <a href="mailto:ictsupport@tantrade.go.tz">
                <i class="icon-envelop"></i> ictsupport@tantrade.go.tz
            </a>
        </div>

    </div>

    <div class="footer-wrapper text-center">
        @include('layouts.footer')
    </div>
</div>

<script>
    const maintenanceEndTime = new Date("{{ env('MAINTENANCE_END_TIME') }}").getTime();

    function updateCountdown() {
        const now = new Date().getTime();
        const distance = maintenanceEndTime - now;

        if (distance <= 0) {
            document.querySelector('.countdown').innerHTML =
                '<div class="maintenance-text">We are finalizing preparations. Please refresh shortly.</div>';
            return;
        }

        document.getElementById('days').textContent =
            Math.floor(distance / (1000 * 60 * 60 * 24));
        document.getElementById('hours').textContent =
            Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        document.getElementById('minutes').textContent =
            Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        document.getElementById('seconds').textContent =
            Math.floor((distance % (1000 * 60)) / 1000);
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
</script>

</body>
</html>
