<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Password Recovery | {{ env('APP_NAME', 'SAMS') }} - TANTRADE</title>
    <link rel="icon" href="{{ asset('images/tanzania-coat-of-arms.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @include('auth.partials.auth-shell-styles')
</head>
<body>
    <a class="skip-link" href="#recoveryForm">{{ __('auth.forgot_title') }}</a>

    <div class="auth-page">
        <header class="auth-topbar">
            <div class="auth-topbar-inner">
                <a href="{{ route('index') }}" class="auth-brand">
                    <img class="coat" src="{{ asset('images/tanzania-coat-of-arms.jpg') }}" alt="Tanzania Coat of Arms">
                    <img class="tantrade" src="{{ asset('images/tantrade-logo-v2.jpg') . '?v=20261110185250' }}" alt="TanTrade">
                    <span class="auth-brand-copy">
                        <strong>SAMS</strong>
                        <span>{{ __('auth.copyright') }}</span>
                    </span>
                </a>
                <a href="{{ route('index') }}" class="btn-home">
                    <i class="bi bi-house-door" aria-hidden="true"></i>
                    <span>{{ __('common.back_to_home') }}</span>
                </a>
            </div>
        </header>

        <main class="auth-main">
            <div class="auth-shell">
                <aside class="auth-aside">
                    <div>
                        <h1>{{ __('auth.forgot_eyebrow') }} <span>SAMS</span></h1>
                        <p>{{ __('auth.hero_subtitle') }}</p>
                    </div>
                    <ul class="auth-features">
                        <li><i class="bi bi-check-lg" aria-hidden="true"></i><span>{{ __('auth.feature_spaces') }}</span></li>
                        <li><i class="bi bi-check-lg" aria-hidden="true"></i><span>{{ __('auth.feature_certificates') }}</span></li>
                        <li><i class="bi bi-check-lg" aria-hidden="true"></i><span>{{ __('auth.feature_maps') }}</span></li>
                    </ul>
                </aside>

                <section class="auth-panel">
                    <div class="auth-panel-header">
                        <div class="auth-kicker">{{ __('auth.forgot_eyebrow') }}</div>
                        <h2 class="auth-title-accent">{{ __('auth.forgot_title') }}</h2>
                        <p>{{ __('auth.forgot_subtitle') }}</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    @if (session('status'))
                        <div class="alert alert-success" role="status">
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success" role="status">
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session('fail'))
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                            <span>{{ session('fail') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('auth.resertPassword') }}" id="recoveryForm">
                        @csrf

                        <div class="form-group">
                            <label for="email">{{ __('auth.email') }} <span class="required">*</span></label>
                            <div class="input-wrap">
                                <i class="bi bi-envelope input-icon" aria-hidden="true"></i>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="{{ __('auth.email_placeholder') }}"
                                       required
                                       autofocus
                                       autocomplete="email"
                                       inputmode="email"
                                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                            </div>
                            <small class="field-hint">{{ __('auth.forgot_help') }}</small>
                            @error('email')<small class="field-error">{{ $message }}</small>@enderror
                        </div>

                        <button type="submit" class="btn-submit" id="resetBtn">
                            <i class="bi bi-envelope-check" aria-hidden="true"></i>
                            {{ __('auth.reset_password') }}
                        </button>
                    </form>

                    <div class="auth-switch">
                        <a href="{{ route('login') }}" class="text-link">{{ __('auth.back_to_login') }}</a>
                    </div>
                </section>
            </div>
        </main>

        <footer class="auth-footer">
            &copy; 2022 - {{ date('Y') }} <strong>{{ __('auth.copyright') }}</strong>
        </footer>
    </div>

    <script>
        (function () {
            var form = document.getElementById('recoveryForm');
            var submitBtn = document.getElementById('resetBtn');

            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    form.reportValidity();
                    return;
                }
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
            });
        })();
    </script>
</body>
</html>
