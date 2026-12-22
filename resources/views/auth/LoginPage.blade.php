<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In | {{ env('APP_NAME', 'SAMS') }} - TANTRADE</title>
    
    <link rel="icon" href="{{ asset('images/tantrade-logo-v2.jpg') . '?v=20261110185250' }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --navy: #1e3a8a;
            --navy-light: #3b82f6;
            --navy-dark: #172554;
            --gold: #c9a227;
            --gold-light: #eab308;
            --gold-dark: #a88718;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-500: #6b7280;
            --gray-700: #374151;
            --gray-900: #111827;
        }
        
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy) 50%, var(--navy-light) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(201, 162, 39, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(59, 130, 246, 0.2) 0%, transparent 40%);
            pointer-events: none;
        }
        
        .login-container {
            position: relative;
            width: 100%;
            max-width: 1000px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
            z-index: 1;
        }
        
        .login-branding {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            padding: 60px 45px;
            color: #fff;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }
        
        .login-branding::before {
            content: '';
            position: absolute;
            top: -50%; right: -30%;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(201, 162, 39, 0.2) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .brand-logo {
            display: flex; align-items: center; gap: 14px;
            position: relative; z-index: 1;
        }
        
        .brand-logo .logo-icon {
            width: 48px; height: 48px;
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; color: var(--gold-light);
            backdrop-filter: blur(10px);
        }
        
        .brand-logo .logo-text {
            font-size: 20px; font-weight: 800; letter-spacing: 1px;
        }
        
        .brand-logo .logo-text small {
            display: block; font-size: 10px; font-weight: 500;
            opacity: 0.8; letter-spacing: 0.5px; margin-top: 2px;
        }
        
        .brand-hero {
            position: relative; z-index: 1; margin-top: 40px;
        }
        
        .brand-hero h1 {
            font-size: 32px; font-weight: 800;
            line-height: 1.2; margin-bottom: 16px;
        }
        
        .brand-hero h1 span { color: var(--gold-light); }
        
        .brand-hero p {
            font-size: 14px; line-height: 1.6; opacity: 0.85;
        }
        
        .brand-features {
            position: relative; z-index: 1;
            margin-top: auto; padding-top: 40px;
        }
        
        .feature-item {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 14px; font-size: 13px; opacity: 0.9;
        }
        
        .feature-item .feature-icon {
            width: 28px; height: 28px;
            background: rgba(201, 162, 39, 0.2);
            border: 1px solid rgba(201, 162, 39, 0.4);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: var(--gold-light); font-size: 14px; flex-shrink: 0;
        }
        
        .login-form-panel {
            padding: 60px 45px;
            display: flex; flex-direction: column; justify-content: center;
            background: #fff;
        }

        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            align-self: flex-start;
            margin-bottom: 20px;
            padding: 8px 14px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            background: #fff;
            color: var(--navy);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-home:hover {
            border-color: var(--navy);
            background: var(--gray-50);
            color: var(--navy);
            text-decoration: none;
        }
        
        .login-form-header { margin-bottom: 32px; }
        
        .login-form-header .welcome-text {
            font-size: 13px; color: var(--gold-dark);
            font-weight: 600; text-transform: uppercase;
            letter-spacing: 1.5px; margin-bottom: 8px;
        }
        
        .login-form-header h2 {
            font-size: 28px; font-weight: 800;
            color: var(--gray-900); margin-bottom: 8px;
        }
        
        .login-form-header p { font-size: 14px; color: var(--gray-500); }
        
        .alert {
            padding: 12px 16px; border-radius: 10px;
            font-size: 13px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 8px;
        }
        
        .alert-danger {
            background: #fef2f2; color: #991b1b;
            border: 1px solid #fecaca;
        }
        
        .alert-success {
            background: #f0fdf4; color: #166534;
            border: 1px solid #bbf7d0;
        }
        
        .form-group { margin-bottom: 20px; }
        
        .form-group label {
            display: block; font-size: 13px; font-weight: 600;
            color: var(--gray-700); margin-bottom: 8px;
        }
        
        .form-group label .required { color: #dc2626; margin-left: 2px; }
        
        .input-wrapper { position: relative; }
        
        .input-wrapper .input-icon {
            position: absolute; left: 16px; top: 50%;
            transform: translateY(-50%);
            color: var(--gray-500); font-size: 18px;
            pointer-events: none; transition: color 0.2s;
        }
        
        .input-wrapper input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 2px solid var(--gray-200);
            border-radius: 10px;
            font-size: 14px; font-family: inherit;
            transition: all 0.2s;
            background: var(--gray-50);
        }
        
        .input-wrapper input:focus {
            outline: none;
            border-color: var(--navy);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.1);
        }
        
        .input-wrapper .toggle-password {
            position: absolute; right: 16px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            color: var(--gray-500); cursor: pointer;
            font-size: 18px; padding: 0; transition: color 0.2s;
        }
        
        .input-wrapper .toggle-password:hover { color: var(--navy); }
        
        .form-options {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 24px; font-size: 13px;
        }
        
        .checkbox-wrapper {
            display: flex; align-items: center; gap: 8px; cursor: pointer;
        }
        
        .checkbox-wrapper input[type="checkbox"] {
            width: 16px; height: 16px;
            accent-color: var(--navy); cursor: pointer;
        }
        
        .checkbox-wrapper span { color: var(--gray-700); }
        
        .forgot-link {
            color: var(--navy); text-decoration: none;
            font-weight: 600; transition: color 0.2s;
        }
        
        .forgot-link:hover {
            color: var(--navy-light); text-decoration: underline;
        }
        
        .btn-submit {
            width: 100%; padding: 15px;
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            color: #fff; border: none; border-radius: 10px;
            font-size: 15px; font-weight: 700; font-family: inherit;
            cursor: pointer; transition: all 0.2s;
            display: flex; align-items: center; justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(30, 58, 138, 0.3);
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30, 58, 138, 0.4);
        }
        
        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 24px 0; font-size: 12px; color: var(--gray-500);
        }
        
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: var(--gray-200);
        }
        
        .register-link {
            text-align: center; font-size: 14px; color: var(--gray-500);
        }
        
        .register-link a {
            color: var(--gold-dark); text-decoration: none;
            font-weight: 700; transition: color 0.2s;
        }
        
        .register-link a:hover {
            color: var(--gold); text-decoration: underline;
        }
        
        .login-footer {
            text-align: center; margin-top: 32px;
            font-size: 11px; color: var(--gray-500);
        }
        
        .login-footer strong { color: var(--gray-700); }
        
        .btn-submit.loading {
            opacity: 0.7;
            pointer-events: none;
        }
        
        .btn-submit.loading::after {
            content: '';
            width: 16px; height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            margin-left: 8px;
        }
        
        @keyframes spin { to { transform: rotate(360deg); } }
        
        @media (max-width: 768px) {
            .login-container { grid-template-columns: 1fr; max-width: 450px; }
            .login-branding { padding: 40px 30px; }
            .brand-hero { margin-top: 20px; }
            .brand-hero h1 { font-size: 24px; }
            .brand-features { display: none; }
            .login-form-panel { padding: 40px 30px; }
        }
    
        /* TANTRADE Logo Image */
        .brand-logo .logo-img {
            max-height: 64px;
            max-width: 240px;
            width: auto;
            height: auto;
            object-fit: contain;
            background: #ffffff;
            padding: 8px 14px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        }
    </style>
</head>
<body>

<div class="login-container">
    {{-- Left Panel â€” Branding --}}
    <div class="login-branding">
        <div class="brand-logo">
            <img src="{{ asset('images/tantrade-logo-v2.jpg') . '?v=20261110185250' }}" alt="TANTRADE SAMS Trade Fair" class="logo-img">
        </div>

        <div class="brand-hero">
            <h1>{{ __('auth.hero_title_1') }}<span>SAMS</span></h1>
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

    {{-- Right Panel â€” Form --}}
    <div class="login-form-panel">
        <a href="{{ route('index') }}" class="btn-home">
            <i class="bi bi-house-door"></i>
            {{ __('common.back_to_home') }}
        </a>
        <div class="login-form-header">
            <div class="welcome-text">{{ __('auth.welcome_back') }}</div>
            <h2>{{ __('auth.sign_in_title') }}</h2>
            <p>{{ __('auth.sign_in_subtitle') }}</p>
        </div>

        {{-- Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if (session('fail'))
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ session('fail') }}</span>
            </div>
        @endif

        {{-- Login Form --}}
        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf
            
            {{-- Email --}}
            <div class="form-group">
                <label for="email">{{ __('auth.email') }} <span class="required">*</span></label>
                <div class="input-wrapper">
                    <input type="email" 
                           id="email" 
                           name="user_name" 
                           value="{{ old('email') }}" 
                           placeholder="{{ __('auth.email_placeholder') }}"
                           required 
                           autofocus
                           autocomplete="email">
                    <i class="bi bi-envelope input-icon"></i>
                </div>
            </div>

            {{-- {{ __('auth.password') }} --}}
            <div class="form-group">
                <label for="password">{{ __('auth.password') }} <span class="required">*</span></label>
                <div class="input-wrapper">
                    <input type="password" 
                           id="password" 
                           name="password" 
                           placeholder="{{ __('auth.password_placeholder') }}"
                           required
                           autocomplete="current-password">
                    <i class="bi bi-lock input-icon"></i>
                    <button type="button" class="toggle-password" onclick="togglePassword()" tabindex="-1">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            {{-- Options --}}
            <div class="form-options">
                <label class="checkbox-wrapper">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>{{ __('auth.remember_me') }}</span>
                </label>
                
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">
                        {{ __('auth.forgot_password') }}
                    </a>
                @endif
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn-submit" id="submitBtn">
                <i class="bi bi-box-arrow-in-right"></i>
                {{ __('auth.sign_in_button') }}
            </button>
        </form>

        {{-- Register --}}
        @if (Route::has('register'))
            <div class="divider">or</div>
            <div class="register-link">
                {{ __('auth.no_account') }} <a href="{{ route('register') }}">{{ __('auth.sign_up') }}</a>
            </div>
        @endif

        {{-- Footer --}}
        <div class="login-footer">
            &copy; 2022 - {{ date('Y') }} <strong>{{ __('auth.copyright') }}</strong>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
    
    document.getElementById('loginForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.classList.add('loading');
        btn.disabled = true;
    });
</script>

</body>
</html>