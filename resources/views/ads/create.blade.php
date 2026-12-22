<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Post Your Ad — TanTrade</title>
    <link rel="icon" href="{{ asset('images/nembo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root { --navy:#1e3a8a; --navy-light:#3b82f6; --gold:#c9a227; --gray-50:#f9fafb; --gray-200:#e5e7eb; --gray-500:#6b7280; --gray-900:#111827; }
        body { font-family:'Inter',sans-serif; background: var(--gray-50); color: var(--gray-900); }
        .page-wrap { max-width: 900px; margin: 0 auto; padding: 40px 20px; }
        .page-card { background:#fff; border-radius:18px; padding:40px; box-shadow:0 10px 40px rgba(30,58,138,0.06); border:1px solid var(--gray-200); }
        .page-eyebrow { font-size:12px; color:var(--gold); text-transform:uppercase; letter-spacing:2px; font-weight:700; margin-bottom:8px; }
        .page-title { font-size:32px; font-weight:800; margin-bottom:8px; }
        .page-subtitle { color:var(--gray-500); margin-bottom:32px; }
        .form-label { font-weight:600; font-size:13px; color:var(--gray-900); margin-bottom:6px; }
        .form-control, .form-select { border:2px solid var(--gray-200); border-radius:10px; padding:12px 14px; font-size:14px; }
        .form-control:focus, .form-select:focus { border-color:var(--navy); box-shadow:0 0 0 4px rgba(30,58,138,0.08); }
        .pkg-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:32px; }
        .pkg-option { border:2px solid var(--gray-200); border-radius:14px; padding:20px; cursor:pointer; transition:all .2s; text-align:center; position:relative; }
        .pkg-option:hover { border-color:var(--navy-light); }
        .pkg-option.selected { border-color:var(--navy); background:#eff6ff; }
        .pkg-option.selected::after { content:'✓'; position:absolute; top:8px; right:12px; color:var(--navy); font-weight:900; font-size:18px; }
        .pkg-option h5 { font-size:14px; text-transform:uppercase; letter-spacing:1.5px; color:var(--gray-500); font-weight:700; margin-bottom:6px; }
        .pkg-option .pkg-price { font-size:26px; font-weight:900; color:var(--navy); margin-bottom:4px; }
        .pkg-option .pkg-duration { font-size:12px; color:var(--gray-500); }
        .btn-submit { background:var(--navy); color:#fff; font-weight:700; padding:14px 32px; border-radius:10px; border:none; font-size:15px; transition:all .2s; }
        .btn-submit:hover { background:var(--navy-light); color:#fff; }
        .btn-outline { border:2px solid var(--gray-200); background:#fff; color:var(--gray-900); font-weight:600; padding:12px 24px; border-radius:10px; }
        .btn-outline:hover { border-color:var(--navy); color:var(--navy); }
        @media(max-width:768px) { .pkg-grid { grid-template-columns:1fr; } .page-card { padding:24px; } }
    </style>
</head>
<body>

<div class="page-wrap">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ url('/') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> {{ __('ads.common.back_to_home') }}
        </a>
        <a href="{{ route('ads.my') }}" class="text-decoration-none" style="color:var(--navy); font-weight:600;">
            <i class="bi bi-list-ul me-1"></i> {{ __('ads.common.my_ads') }}
        </a>
    </div>

    <div class="page-card">
        <div class="page-eyebrow"><i class="bi bi-megaphone-fill me-1"></i> {{ __('ads.create.eyebrow') }}</div>
        <h1 class="page-title">{{ __('ads.create.title') }}</h1>
        <p class="page-subtitle">{{ __('ads.create.subtitle') }}</p>

        @if($errors->any())
            <div class="alert alert-danger mb-4">
                <strong>{{ __('ads.create.errors_title') }}</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('ads.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- Package --}}
            <div class="mb-4">
                <label class="form-label">{{ __('ads.create.choose_package') }}</label>
                <div class="pkg-grid">
                    @foreach($packages as $key => $p)
                        <label class="pkg-option @if(old('package_type') === $key) selected @endif" data-pkg="{{ $key }}">
                            <input type="radio" name="package_type" value="{{ $key }}" class="d-none" {{ old('package_type') === $key ? 'checked' : '' }} required>
                            <h5>{{ $p['label'] }}</h5>
                            <div class="pkg-price">TSh {{ number_format($p['price']) }}</div>
                            <div class="pkg-duration">/ {{ $p['duration_days'] }} {{ __('ads.common.days') }}</div>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Title --}}
            <div class="mb-3">
                <label class="form-label">{{ __('ads.create.ad_title') }} <span class="text-danger">*</span></label>
                <input type="text" name="advertisement_title" class="form-control" value="{{ old('advertisement_title') }}" placeholder="{{ __('ads.create.ad_title_placeholder') }}" required maxlength="150">
            </div>

            {{-- Description --}}
            <div class="mb-3">
                <label class="form-label">Description <span class="text-danger">*</span></label>
                <textarea name="imageDescription" class="form-control" rows="4" placeholder="{{ __('ads.create.description_placeholder') }}" required maxlength="2000">{{ old('imageDescription') }}</textarea>
            </div>

            {{-- Link --}}
            <div class="mb-3">
                <label class="form-label">{{ __('ads.create.website_optional') }}</label>
                <input type="url" name="advertisement_link" class="form-control" value="{{ old('advertisement_link') }}" placeholder="https://your-company.co.tz">
            </div>

            {{-- {{ __('ads.create.category_label') }} + {{ __('ads.create.region_label') }} --}}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">{{ __('ads.create.category_label') }} <span class="text-danger">*</span></label>
                    <select name="category" class="form-select" required>
                        <option value="">{{ __('ads.create.select_placeholder') }}</option>
                        @foreach(['Agriculture','Manufacturing','Mining','Tourism','Fisheries','Energy','Construction','Services','Technology','Textile','Food & Beverage','Other'] as $c)
                            <option value="{{ $c }}" {{ old('category') === $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">{{ __('ads.create.region_label') }} <span class="text-danger">*</span></label>
                    <select name="region" class="form-select" required>
                        <option value="">{{ __('ads.create.select_placeholder') }}</option>
                        @foreach(['Dar es Salaam','Arusha','Mwanza','Dodoma','Zanzibar','Mbeya','Tanga','Morogoro','Kilimanjaro','Mtwara','Other'] as $r)
                            <option value="{{ $r }}" {{ old('region') === $r ? 'selected' : '' }}>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Contact --}}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">{{ __('ads.create.contact_email') }} <span class="text-danger">*</span></label>
                    <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', auth()->user()->email ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">{{ __('ads.create.contact_phone') }} <span class="text-danger">*</span></label>
                    <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone') }}" placeholder="{{ __('ads.create.phone_placeholder') }}" required>
                </div>
            </div>

            {{-- Image --}}
            <div class="mb-4">
                <label class="form-label">{{ __('ads.create.ad_image') }} <span class="text-danger">*</span></label>
                <input type="file" name="image" class="form-control" accept="image/*" required>
                <small class="text-muted">{{ __('ads.create.image_help') }}</small>
            </div>

            <div class="d-flex gap-3 flex-wrap">
                <button type="submit" class="btn-submit">
                    <i class="bi bi-send me-2"></i>{{ __('ads.create.submit_button') }}
                </button>
                <a href="{{ url('/') }}" class="btn-outline">{{ __('ads.common.cancel') }}</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Package card selection
    document.querySelectorAll('.pkg-option').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.pkg-option').forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            this.querySelector('input[type=radio]').checked = true;
        });
    });
</script>
</body>
</html>