<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register | {{ env('APP_NAME', 'SAMS') }} — TANTRADE</title>
    <link rel="icon" href="{{ asset('images/nembo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --navy: #1e3a8a; --navy-light: #3b82f6; --navy-dark: #172554;
            --gold: #c9a227; --gold-light: #eab308; --gold-dark: #a88718;
            --gray-50: #f9fafb; --gray-100: #f3f4f6; --gray-200: #e5e7eb;
            --gray-500: #6b7280; --gray-700: #374151; --gray-900: #111827;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy) 50%, var(--navy-light) 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 20px; position: relative;
        }
        body::before {
            content: ''; position: absolute; inset: 0;
            background-image:
                radial-gradient(circle at 20% 30%, rgba(201,162,39,0.15) 0%, transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(59,130,246,0.2) 0%, transparent 40%);
            pointer-events: none;
        }
        .register-container {
            position: relative; width: 100%; max-width: 1100px;
            display: grid; grid-template-columns: 45% 55%;
            background: #fff; border-radius: 24px; overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.4);
            z-index: 1; min-height: 640px;
        }
        .register-branding {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            padding: 50px 40px; color: #fff; position: relative;
            display: flex; flex-direction: column; justify-content: space-between;
            overflow: hidden;
        }
        .register-branding::before {
            content: ''; position: absolute; top: -50%; right: -30%;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(201,162,39,0.2) 0%, transparent 70%);
            border-radius: 50%;
        }
        .brand-logo { position: relative; z-index: 1; }
        .brand-logo-img {
            max-height: 60px; max-width: 220px;
            background: #fff; padding: 8px 14px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
        }
        .brand-hero { position: relative; z-index: 1; margin-top: 40px; }
        .brand-hero h1 { font-size: 32px; font-weight: 800; line-height: 1.2; margin-bottom: 16px; }
        .brand-hero h1 span { color: var(--gold-light); }
        .brand-hero p { font-size: 14px; line-height: 1.6; opacity: 0.85; }
        .brand-features { position: relative; z-index: 1; margin-top: auto; padding-top: 40px; }
        .feature-item { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; font-size: 13px; opacity: 0.9; }
        .feature-item .feature-icon {
            width: 28px; height: 28px;
            background: rgba(201,162,39,0.2); border: 1px solid rgba(201,162,39,0.4);
            border-radius: 8px; display: flex; align-items: center; justify-content: center;
            color: var(--gold-light); font-size: 14px; flex-shrink: 0;
        }
        .register-form-panel {
            padding: 32px 40px; display: flex; flex-direction: column;
            background: #fff; overflow-y: auto;
            scrollbar-width: thin; scrollbar-color: #cbd5e1 #f1f5f9;
        }
        .btn-home {
            display: inline-flex; align-items: center; gap: 8px;
            align-self: flex-start; margin-bottom: 16px;
            padding: 8px 14px; border: 1px solid var(--gray-200);
            border-radius: 8px; background: #fff; color: var(--navy);
            font-size: 13px; font-weight: 600; text-decoration: none;
            transition: all 0.2s;
        }
        .btn-home:hover {
            border-color: var(--navy); background: var(--gray-50);
            color: var(--navy); text-decoration: none;
        }
        .register-form-panel::-webkit-scrollbar { width: 8px; }
        .register-form-panel::-webkit-scrollbar-track { background: #f1f5f9; }
        .register-form-panel::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .register-form-panel::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .login-form-header { margin-bottom: 24px; flex-shrink: 0; }
        .login-form-header .welcome-text {
            font-size: 12px; color: var(--gold-dark); font-weight: 600;
            text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 8px;
        }
        .login-form-header h2 { font-size: 26px; font-weight: 800; color: var(--gray-900); margin-bottom: 8px; }
        .login-form-header p { font-size: 14px; color: var(--gray-500); }

        /* Style form elements from old view */
        .register-form-panel form > div { margin-bottom: 16px; }
        .register-form-panel form label {
            display: block; font-size: 13px; font-weight: 600;
            color: var(--gray-700); margin-bottom: 6px;
        }
        .register-form-panel form input:not([type=checkbox]):not([type=radio]),
        .register-form-panel form select,
        .register-form-panel form textarea {
            width: 100%; padding: 12px 14px;
            border: 2px solid var(--gray-200); border-radius: 10px;
            font-size: 14px; font-family: inherit; transition: all 0.2s;
            background: var(--gray-50); color: var(--gray-900);
        }
        .register-form-panel form input:not([type=checkbox]):not([type=radio]):focus,
        .register-form-panel form select:focus,
        .register-form-panel form textarea:focus {
            outline: none; border-color: var(--navy); background: #fff;
            box-shadow: 0 0 0 4px rgba(30,58,138,0.1);
        }
        .register-form-panel form input[type=checkbox] {
            width: 16px; height: 16px; accent-color: var(--navy);
            margin-right: 8px; vertical-align: middle;
        }
        .register-form-panel form button[type=submit],
        .register-form-panel form .btn-primary,
        .register-form-panel form .btn:not(.btn-link) {
            width: 100%; padding: 14px; margin-top: 16px;
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            color: #fff; border: none; border-radius: 10px;
            font-size: 15px; font-weight: 700; font-family: inherit;
            cursor: pointer; transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(30,58,138,0.3);
        }
        .register-form-panel form button[type=submit]:hover,
        .register-form-panel form .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30,58,138,0.4);
        }
        .register-form-panel .alert,
        .register-form-panel form .alert-danger {
            background: #fef2f2; color: #991b1b; border: 1px solid #fecaca;
            padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 16px;
        }
        .register-form-panel .invalid-feedback,
        .register-form-panel form .error,
        .register-form-panel form .text-danger {
            color: #dc2626 !important; font-size: 12px; margin-top: 4px; display: block;
        }
        .register-form-panel form .form-group { margin-bottom: 16px; }

        /* Form enhancements */
        .row-2col { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .form-group .req { color: #dc2626; margin-left: 2px; }
        .form-group .opt { color: var(--gray-500); font-weight: 400; font-size: 11px; }
        .form-group .err { display: block; color: #dc2626; font-size: 12px; margin-top: 4px; }
        .form-group .hint { display: block; color: var(--gray-500); font-size: 11px; margin-top: 4px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: var(--gray-700); margin-bottom: 6px; }
        .form-group input {
            width: 100%; padding: 12px 14px;
            border: 2px solid var(--gray-200); border-radius: 10px;
            font-size: 14px; font-family: inherit; transition: all 0.2s;
            background: var(--gray-50); color: var(--gray-900);
        }
        .form-group input:focus {
            outline: none; border-color: var(--navy); background: #fff;
            box-shadow: 0 0 0 4px rgba(30,58,138,0.1);
        }
        .btn-submit {
            width: 100%; padding: 14px; margin-top: 20px;
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            color: #fff; border: none; border-radius: 10px;
            font-size: 15px; font-weight: 700; font-family: inherit;
            cursor: pointer; transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(30,58,138,0.3);
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30,58,138,0.4);
        }
        @media (max-width: 600px) { .row-2col { grid-template-columns: 1fr; } }

        .login-footer {
            text-align: center; margin-top: 20px; padding-top: 16px;
            border-top: 1px solid var(--gray-100); font-size: 13px; color: var(--gray-500);
            flex-shrink: 0;
        }
        .login-footer a { color: var(--gold-dark); text-decoration: none; font-weight: 700; }
        .login-footer a:hover { color: var(--gold); text-decoration: underline; }
        .copyright {
            text-align: center; margin-top: 14px;
            font-size: 11px; color: var(--gray-500); line-height: 1.6;
            flex-shrink: 0;
        }
        .copyright strong { color: var(--gray-700); }

        @media (max-width: 900px) {
            .register-container { grid-template-columns: 1fr; max-width: 500px; max-height: none; }
            .register-branding { padding: 32px 24px; }
            .brand-hero h1 { font-size: 24px; }
            .brand-features { display: none; }
            .register-form-panel { padding: 24px 20px; overflow-y: visible; }
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-branding">
        <div class="brand-logo">
            <img src="{{ asset('images/tantrade-logo.jpg') }}" alt="TANTRADE" class="brand-logo-img">
        </div>
        <div class="brand-hero">
            <h1>{{ __('auth.register_eyebrow') }} <span>TanTrade</span></h1>
            <p>{{ __('auth.hero_subtitle') }}</p>
        </div>
        <div class="brand-features">
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-check-lg"></i></div>
                <span>{{ __('auth.feature_spaces') }}</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-check-lg"></i></div>
                <span>{{ __('auth.feature_certificates') }}</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-check-lg"></i></div>
                <span>{{ __('auth.feature_maps') }}</span>
            </div>
        </div>
    </div>

    <div class="register-form-panel">
        <a href="{{ route('index') }}" class="btn-home">
            <i class="bi bi-house-door"></i>
            {{ __('common.back_to_home') }}
        </a>
        <div class="login-form-header">
            <div class="welcome-text">{{ __('auth.register_eyebrow') }}</div>
            <h2>{{ __('auth.register_title') }}</h2>
            <p>{{ __('auth.register_subtitle') }}</p>
        </div>

        @if($errors->any())
            <div class="alert-box" style="background:#fef2f2;color:#991b1b;border:1px solid #fecaca;padding:14px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;">
                <strong style="display:block;margin-bottom:8px;"><i class="bi bi-exclamation-triangle-fill me-1"></i>Please fix the following:</strong>
                <ul style="margin:0;padding-left:20px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert-box" style="background:#f0fdf4;color:#166534;border:1px solid #bbf7d0;padding:14px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;">
                <i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}
            </div>
        @endif

        @if(session('fail'))
            <div class="alert-box" style="background:#fef2f2;color:#991b1b;border:1px solid #fecaca;padding:14px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;">
                <i class="bi bi-x-circle-fill me-1"></i>{{ session('fail') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="row-2col">
                <div class="form-group">
                    <label for="firstName">{{ __('auth.first_name') }} <span class="req">*</span></label>
                    <input type="text" id="firstName" name="firstName" value="{{ old('firstName') }}" required autofocus maxlength="100" placeholder="Nyanda">
                    @error('firstName')<small class="err">{{ $message }}</small>@enderror
                </div>

                <div class="form-group">
                    <label for="lastName">{{ __('auth.last_name') }} <span class="req">*</span></label>
                    <input type="text" id="lastName" name="lastName" value="{{ old('lastName') }}" required maxlength="100" placeholder="Elias">
                    @error('lastName')<small class="err">{{ $message }}</small>@enderror
                </div>
            </div>

            <div class="form-group">
                <label for="middleName">Middle Name <span class="opt">(optional)</span></label>
                <input type="text" id="middleName" name="middleName" value="{{ old('middleName') }}" maxlength="100" placeholder="Middle name (optional)">
                @error('middleName')<small class="err">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="phoneNumber">{{ __('auth.phone_number') }} <span class="req">*</span></label>
                <input type="tel" id="phoneNumber" name="phoneNumber" value="{{ old('phoneNumber') }}" required maxlength="13" placeholder="+255712345678">
                @error('phoneNumber')<small class="err">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="userEmail">{{ __('auth.email') }} <span class="req">*</span></label>
                <input type="email" id="userEmail" name="userEmail" value="{{ old('userEmail') }}" required maxlength="100" placeholder="nyanda@company.co.tz">
                @error('userEmail')<small class="err">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="password">{{ __('auth.password') }} <span class="req">*</span></label>
                <input type="password" id="password" name="password" required minlength="8" placeholder="At least 8 characters">
                <small class="hint">{{ __('auth.password_hint') }}</small>
                @error('password')<small class="err">{{ $message }}</small>@enderror
            </div>

            <button type="submit" class="btn-submit" style="width:100%;padding:16px;margin-top:20px;background:linear-gradient(135deg,#1e3a8a 0%,#3b82f6 100%);color:#fff;border:none;border-radius:10px;font-size:16px;font-weight:700;font-family:inherit;cursor:pointer;box-shadow:0 4px 14px rgba(30,58,138,0.3);transition:all 0.2s;">
                <i class="bi bi-person-plus-fill me-2"></i>{{ __('auth.create_account') }}
            </button>
        </form>

        <div class="login-footer">
            {{ __('auth.already_have_account') }} <a href="{{ route('login') }}">{{ __('auth.sign_in_link') }}</a>
        </div>

        <div class="copyright">
            &copy; 2022 &mdash; {{ date('Y') }} <strong>{{ __('auth.copyright') }}</strong><br>
            The Portal is Designed, Developed and Maintained by TanTrade
        </div>
    </div>
</div>

</body>
</html>