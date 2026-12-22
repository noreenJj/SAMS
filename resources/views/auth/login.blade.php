<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — {{ env('APP_NAME', 'SAMS') }} | TANTRADE</title>
    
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
            --gray-300: #d1d5db;
            --gray-500: #6b7280;
            --gray-700: #374151;
            --gray-900: #111827;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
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
        
        /* Decorative background pattern */
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(201, 162, 39, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(59, 130, 246, 0.2) 0%, transparent 40%);
            pointer-events: none;
        }
        
        body::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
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
            box-shadow: 
                0 25px 50px -12px rgba(0, 0, 0, 0.4),
                0 0 0 1px rgba(255, 255, 255, 0.1);
            z-index: 1;
        }
        
        /* Left Panel — Branding */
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
            top: -50%;
            right: -30%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(201, 162, 39, 0.2) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .login-branding::after {
            content: '';
            position: absolute;
            bottom: -40%;
            left: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 1;
        }
        
        .brand-logo .logo-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--gold-light);
            backdrop-filter: blur(10px);
        }
        
        .brand-logo .logo-text {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 1px;
        }
        
        .brand-logo .logo-text small {
            display: block;
            font-size: 10px;
            font-weight: 500;
            opacity: 0.8;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }
        
        .brand-hero {
            position: relative;
            z-index: 1;
            margin-top: 40px;
        }
        
        .brand-hero h1 {
            font-size: 32px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 16px;
        }
        
        .brand-hero h1 span {
            color: var(--gold-light);
        }
        
        .brand-hero p {
            font-size: 14px;
            line-height: 1.6;
            opacity: 0.85;
        }
        
        .brand-features {
            position: relative;
            z-index: 1;
            margin-top: auto;
            padding-top: 40px;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
            font-size: 13px;
            opacity: 0.9;
        }
        
        .feature-item .feature-icon {
            width: 28px;
            height: 28px;
            background: rgba(201, 162, 39, 0.2);
            border: 1px solid rgba(201, 162, 39, 0.4);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold-light);
            font-size: 14px;
            flex-shrink: 0;
        }
        
        /* Right Panel — Login Form */
        .login-form-panel {
            padding: 60px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
        }
        
        .login-form-header {
            margin-bottom: 32px;
        }
        
        .login-form-header .welcome-text {
            font-size: 13px;
            color: var(--gold-dark);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
        }
        
        .login-form-header h2 {
            font-size: 28px;
            font-weight: 800;
            color: var(--gray-900);
            margin-bottom: 8px;
        }
        
        .login-form-header p {
            font-size: 14px;
            color: var(--gray-500);
        }
        
        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        
        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        
        /* Form fields */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
        }
        
        .form-group label .required {
            color: #dc2626;
            margin-left: 2px;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-wrapper .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-500);
            font-size: 18px;
            pointer-events: none;
            transition: color 0.2s;
        }
        
        .input-wrapper input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 2px solid var(--gray-200);
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.2s;
            background: var(--gray-50);
        }
        
        .input-wrapper input:focus {
            outline: none;
            border-color: var(--navy);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.1);
        }
        
        .input-wrapper input:focus + .input-icon,
        .input-wrapper input:focus ~ .input-icon {
            color: var(--navy);
        }
        
        .input-wrapper .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray-500);
            cursor: pointer;
            font-size: 18px;
            padding: 0;
            transition: color 0.2s;
        }
        
        .input-wrapper .toggle-password:hover {
            color: var(--navy);
        }
        
        /* Form options */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            font-size: 13px;
        }
        
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        
        .checkbox-wrapper input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--navy);
            cursor: pointer;
        }
        
        .checkbox-wrapper span {
            color: var(--gray-700);
        }
        
        .forgot-link {
            color: var(--navy);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }
        
        .forgot-link:hover {
            color: var(--navy-light);
            text-decoration: underline;
        }
        
        /* Submit button */
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(30, 58, 138, 0.3);
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30, 58, 138, 0.4);
        }
        
        .btn-submit:active {
            transform: translateY(0);
        }
        
        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0;
            font-size: 12px;
            color: var(--gray-500);
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--gray-200);
        }
        
        /* Register link */
        .register-link {
            text-align: center;
            font-size: 14px;
            color: var(--gray-500);
        }
        
        .register-link a {
            color: var(--gold-dark);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.2s;
        }
        
        .register-link a:hover {
            color: var(--gold);
            text-decoration: underline;
        }
        
        /* Footer */
        .login-footer {
            text-align: center;
            margin-top: 32px;
            font-size: 11px;
            color: var(--gray-500);
        }
        
        .login-footer strong {
            color: var(--gray-700);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }
            
            .login-branding {
                padding: 40px 30px;
            }
            
            .brand-hero {
                margin-top: 20px;
            }
            
            .brand-hero h1 {
                font-size: 24px;
            }
            
            .brand-features {
                display: none;
            }
            
            .login-form-panel {
                padding: 40px 30px;
            }
        }
        
        /* Loading spinner */
        .btn-submit.loading::after {
            content: '';
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            margin-left: 8px;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div class="login-container">
    {{-- Left Panel — Branding --}}
    <div class="login-branding">
        <div class="brand-logo">
            <div class="logo-icon">
                <i class="bi bi-shield-check"></i>
            </div>
            <div class="logo-text">
                TANTRADE
                <small>SAMS — TRADE FAIR</small>
            </div>
        </div>
        
        <div class="brand-hero">
            <h1>Karibu kwenye <span>SAMS</span></h1>
            <p>Space Allocation Management System — Usimamizi wa Maonesho ya Biashara ya Kimataifa, Tanzania.</p>
        </div>
        
        <div class="brand-features">
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-check-lg"></i></div>
                <span>Usimamizi wa maeneo na mabanda</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-check-lg"></i></div>
                <span>Vyeti vya ushiriki na tuzo</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-check-lg"></i></div>
                <span>Ramani ya uwanja na urambazaji</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-check-lg"></i></div>
                <span>B2B Networking na mikutano</span>
            </div>
        </div>
    </div>

    {{-- Right Panel — Login Form --}}
    <div class="login-form-panel">
        <div class="login-form-header">
            <div class="welcome-text">Karibu Tena</div>
            <h2>Ingia kwenye Akaunti</h2>
            <p>Weka barua pepe na neno la siri kuingia</p>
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

        {{-- Login Form --}}
        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf
            
            {{-- Email --}}
            <div class="form-group">
                <label for="email">Barua Pepe <span class="required">*</span></label>
                <div class="input-wrapper">
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           placeholder="jina@kampuni.co.tz"
                           required 
                           autofocus
                           autocomplete="email">
                    <i class="bi bi-envelope input-icon"></i>
                </div>
            </div>

            {{-- Password --}}
            <div class="form-group">
                <label for="password">Neno la Siri <span class="required">*</span></label>
                <div class="input-wrapper">
                    <input type="password" 
                           id="password" 
                           name="password" 
                           placeholder="••••••••"
                           required
                           autocomplete="current-password">
                    <i class="bi bi-lock input-icon"></i>
                    <button type="button" class="toggle-password" onclick="togglePassword()">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            {{-- Options --}}
            <div class="form-options">
                <label class="checkbox-wrapper">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Nikumbuke</span>
                </label>
                
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">
                        Umesahau neno la siri?
                    </a>
                @endif
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn-submit" id="submitBtn">
                <i class="bi bi-box-arrow-in-right"></i>
                Ingia
            </button>
        </form>

        {{-- Divider + Register --}}
        @if (Route::has('register'))
            <div class="divider">au</div>
            <div class="register-link">
                Huna akaunti? <a href="{{ route('register') }}">Jisajili Sasa</a>
            </div>
        @endif

        {{-- Footer --}}
        <div class="login-footer">
            © 2022 — {{ date('Y') }} <strong>Tanzania Trade Development Authority</strong>
        </div>
    </div>
</div>

<script>
    // Toggle password visibility
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
    
    // Show loading state on submit
    document.getElementById('loginForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.classList.add('loading');
        btn.disabled = true;
    });
</script>

</body>
</html>