<!-- ===================== Footer ===================== -->
<style>
    .sams-footer {
        background: #111827;
        color: rgba(255,255,255,0.82);
        padding: 18px 0 12px;
        margin-top: 28px;
    }
    .sams-footer h3 {
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin: 0 0 8px;
    }
    .sams-footer p {
        margin: 0;
        font-size: 13px;
        line-height: 1.45;
        color: rgba(255,255,255,0.82);
    }
    .sams-footer a {
        color: rgba(255,255,255,0.82);
        text-decoration: none;
        font-size: 13px;
        line-height: 1.5;
    }
    .sams-footer a:hover { color: #fff; }
    .sams-footer-links {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2px 16px;
    }
    .sams-footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.12);
        margin-top: 12px;
        padding-top: 10px;
        font-size: 12px;
        color: rgba(255,255,255,0.7);
    }
    .sams-footer .row > [class*="col-"] {
        margin-bottom: 8px;
    }
    @media (min-width: 768px) {
        .sams-footer .row > [class*="col-"] {
            margin-bottom: 0;
        }
    }
    @media (max-width: 767px) {
        .sams-footer {
            padding: 14px 0 10px;
        }
    }

    .back-to-top {
        position: fixed;
        right: 18px;
        bottom: 18px;
        width: 44px;
        height: 44px;
        padding: 0;
        border: 0;
        border-radius: 50%;
        background: rgb(0, 143, 245);
        color: #fff;
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 4000;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.22);
        cursor: pointer;
    }
    .back-to-top.is-visible {
        display: inline-flex;
    }
    .back-to-top:hover,
    .back-to-top:focus {
        background: rgb(16, 140, 230);
        color: #fff;
    }
    .back-to-top svg {
        display: block;
    }
</style>

<footer class="sams-footer">
    <div class="container">
        <div class="row align-items-start">
            <div class="col-6 col-md-4">
                <h3>TanTrade SAMS</h3>
                <p>Tanzania Trade Development Authority<br>P.O. Box 5402, Dar es Salaam</p>
            </div>
            <div class="col-6 col-md-3">
                <h3>Contact</h3>
                <a href="mailto:dtp@tantrade.go.tz">dtp@tantrade.go.tz</a><br>
                <a href="tel:+255733002014">+255 733 002 014</a><br>
                <a href="https://www.tantrade.go.tz/" target="_blank" rel="noopener">tantrade.go.tz</a>
            </div>
            <div class="col-12 col-md-5">
                <h3>Quick links</h3>
                <div class="sams-footer-links">
                    <a href="{{ route('exhibition_space_booking.index') }}">Book exhibition space</a>
                    <a href="{{ url('/ePermit') }}">Apply event permit</a>
                    <a href="{{ route('discover_exhibitor.index') }}">Discover exhibitors</a>
                    <a href="{{ route('About_ditf') }}">Understanding SabaSaba</a>
                    <a href="{{ route('login') }}">SAMS login</a>
                    <a href="{{ route('registration') }}">Create an account</a>
                </div>
            </div>
        </div>
        <div class="sams-footer-bottom">
            &copy; {{ date('Y') }} Tanzania Trade Development Authority. All rights reserved.
        </div>
    </div>
</footer>
<!-- =================== End Footer =================== -->

<button type="button" class="back-to-top" id="samsBackToTop" aria-label="Back to top">
    <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
        <path fill="currentColor" d="M12 4.5 5.5 11l1.4 1.4L11 8.3V20h2V8.3l4.1 4.1L18.5 11z"/>
    </svg>
</button>
<script>
    (function () {
        var button = document.getElementById('samsBackToTop');
        if (!button) {
            return;
        }

        function currentScroll() {
            return window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
        }

        function toggleButton() {
            if (currentScroll() > 240) {
                button.classList.add('is-visible');
            } else {
                button.classList.remove('is-visible');
            }
        }

        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
            document.documentElement.scrollTop = 0;
            document.body.scrollTop = 0;
            toggleButton();
        }

        button.addEventListener('click', function (event) {
            event.preventDefault();
            scrollToTop();
        });

        window.addEventListener('scroll', toggleButton, { passive: true });
        document.addEventListener('scroll', toggleButton, { passive: true });
        toggleButton();
    })();
</script>
