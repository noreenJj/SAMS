<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register | {{ env('APP_NAME', 'SAMS') }} — TANTRADE</title>
    <link rel="icon" href="{{ asset('images/tanzania-coat-of-arms.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @include('auth.partials.auth-shell-styles')
</head>
<body>
    <a class="skip-link" href="#registerForm">{{ __('auth.register_title') }}</a>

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
            <div class="auth-shell register-shell">
                <aside class="auth-aside">
                    <div>
                        <h1>{{ __('auth.register_eyebrow') }} <span>TanTrade</span></h1>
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
                        <div class="auth-kicker">{{ __('auth.register_eyebrow') }}</div>
                        <h2 class="auth-title-accent">{{ __('auth.register_title') }}</h2>
                        <p>{{ __('auth.register_subtitle') }}</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                            <div>
                                <strong>{{ __('auth.fix_errors') }}</strong>
                                <ul>
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success" role="status">
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(session('fail'))
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-x-circle-fill" aria-hidden="true"></i>
                            <span>{{ session('fail') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" id="registerForm">
                        @csrf

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="firstName">{{ __('auth.first_name') }} <span class="required">*</span></label>
                                <input type="text" id="firstName" name="firstName" value="{{ old('firstName') }}" required autofocus maxlength="100" autocomplete="given-name" class="{{ $errors->has('firstName') ? 'is-invalid' : '' }}">
                                @error('firstName')<small class="field-error">{{ $message }}</small>@enderror
                            </div>

                            <div class="form-group">
                                <label for="lastName">{{ __('auth.last_name') }} <span class="required">*</span></label>
                                <input type="text" id="lastName" name="lastName" value="{{ old('lastName') }}" required maxlength="100" autocomplete="family-name" class="{{ $errors->has('lastName') ? 'is-invalid' : '' }}">
                                @error('lastName')<small class="field-error">{{ $message }}</small>@enderror
                            </div>

                            <div class="form-group">
                                <label for="middleName">{{ __('auth.middle_name') }} <span class="optional">({{ __('auth.optional') }})</span></label>
                                <input type="text" id="middleName" name="middleName" value="{{ old('middleName') }}" maxlength="100" autocomplete="additional-name" class="{{ $errors->has('middleName') ? 'is-invalid' : '' }}">
                                @error('middleName')<small class="field-error">{{ $message }}</small>@enderror
                            </div>

                            <div class="form-group">
                                <label for="phoneNumber">{{ __('auth.phone_number') }} <span class="required">*</span></label>
                                <input type="tel" id="phoneNumber" name="phoneNumber" value="{{ old('phoneNumber') }}" required maxlength="13" autocomplete="tel" inputmode="tel" placeholder="+255712345678" class="{{ $errors->has('phoneNumber') ? 'is-invalid' : '' }}">
                                <small class="field-hint">{{ __('auth.phone_hint') }}</small>
                                @error('phoneNumber')<small class="field-error">{{ $message }}</small>@enderror
                            </div>

                            <div class="form-group">
                                <label for="userEmail">{{ __('auth.email') }} <span class="required">*</span></label>
                                <input type="email" id="userEmail" name="userEmail" value="{{ old('userEmail') }}" required maxlength="100" autocomplete="email" inputmode="email" placeholder="{{ __('auth.email_placeholder') }}" class="{{ $errors->has('userEmail') ? 'is-invalid' : '' }}">
                                @error('userEmail')<small class="field-error">{{ $message }}</small>@enderror
                            </div>

                            <div class="form-group">
                                <label for="password">{{ __('auth.password') }} <span class="required">*</span></label>
                                <div class="input-wrap has-toggle">
                                    <i class="bi bi-lock input-icon" aria-hidden="true"></i>
                                    <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password" class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                                    <button type="button" class="toggle-password" data-target="password" aria-label="{{ __('auth.show_password') }}" aria-pressed="false" data-show="{{ __('auth.show_password') }}" data-hide="{{ __('auth.hide_password') }}">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                                @error('password')<small class="field-error">{{ $message }}</small>@enderror
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation">{{ __('auth.confirm_password') }} <span class="required">*</span></label>
                                <div class="input-wrap has-toggle">
                                    <i class="bi bi-lock input-icon" aria-hidden="true"></i>
                                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password">
                                    <button type="button" class="toggle-password" data-target="password_confirmation" aria-label="{{ __('auth.show_password') }}" aria-pressed="false" data-show="{{ __('auth.show_password') }}" data-hide="{{ __('auth.hide_password') }}">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <small class="field-error" id="passwordMatchError" hidden>{{ __('auth.password_mismatch') }}</small>
                            </div>
                        </div>

                        <ul class="password-rules" id="passwordRules">
                            <li data-rule="length"><i class="bi bi-circle" aria-hidden="true"></i>{{ __('auth.rule_length') }}</li>
                            <li data-rule="case"><i class="bi bi-circle" aria-hidden="true"></i>{{ __('auth.rule_case') }}</li>
                            <li data-rule="number"><i class="bi bi-circle" aria-hidden="true"></i>{{ __('auth.rule_number') }}</li>
                        </ul>

                        <button type="submit" class="btn-submit" id="submitBtn">
                            <i class="bi bi-person-plus-fill" aria-hidden="true"></i>
                            {{ __('auth.create_account') }}
                        </button>
                    </form>

                    <div class="auth-switch">
                        {{ __('auth.already_have_account') }}
                        <a href="{{ route('login') }}" class="text-link">{{ __('auth.sign_in_link') }}</a>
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
            var form = document.getElementById('registerForm');
            var password = document.getElementById('password');
            var confirm = document.getElementById('password_confirmation');
            var matchError = document.getElementById('passwordMatchError');
            var submitBtn = document.getElementById('submitBtn');
            var rules = {
                length: function (value) { return value.length >= 8; },
                case: function (value) { return /[a-z]/.test(value) && /[A-Z]/.test(value); },
                number: function (value) { return /\d/.test(value); }
            };

            function updateRules() {
                var value = password.value;
                Object.keys(rules).forEach(function (key) {
                    var item = document.querySelector('#passwordRules [data-rule="' + key + '"]');
                    var icon = item.querySelector('i');
                    var met = rules[key](value);
                    item.classList.toggle('met', met);
                    icon.classList.toggle('bi-circle', !met);
                    icon.classList.toggle('bi-check-circle-fill', met);
                });
            }

            function passwordsMatch() {
                var matched = password.value === confirm.value;
                matchError.hidden = matched || confirm.value === '';
                confirm.classList.toggle('is-invalid', !matched && confirm.value !== '');
                return matched;
            }

            document.querySelectorAll('.toggle-password').forEach(function (button) {
                button.addEventListener('click', function () {
                    var input = document.getElementById(button.getAttribute('data-target'));
                    var icon = button.querySelector('i');
                    var showing = input.type === 'password';
                    input.type = showing ? 'text' : 'password';
                    icon.classList.toggle('bi-eye', !showing);
                    icon.classList.toggle('bi-eye-slash', showing);
                    button.setAttribute('aria-pressed', showing ? 'true' : 'false');
                    button.setAttribute('aria-label', showing ? button.getAttribute('data-hide') : button.getAttribute('data-show'));
                });
            });

            password.addEventListener('input', function () {
                updateRules();
                passwordsMatch();
            });
            confirm.addEventListener('input', passwordsMatch);

            form.addEventListener('submit', function (event) {
                updateRules();
                var rulesOk = rules.length(password.value) && rules.case(password.value) && rules.number(password.value);
                if (!form.checkValidity() || !rulesOk || !passwordsMatch() || confirm.value === '') {
                    event.preventDefault();
                    if (!passwordsMatch() || confirm.value === '') {
                        matchError.hidden = false;
                        confirm.classList.add('is-invalid');
                    }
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
