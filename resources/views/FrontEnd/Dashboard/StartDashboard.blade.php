@extends('layouts.app')

@section('content')
<style>
    .module-selector {
        max-width: 900px;
        margin: 30px auto;
        padding: 0 15px;
    }
    .module-header {
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        color: #fff;
        padding: 30px;
        border-radius: 12px;
        text-align: center;
        margin-bottom: 30px;
    }
    .module-header h1 {
        margin: 0 0 10px;
        font-size: 28px;
        font-weight: 700;
    }
    .module-header p {
        margin: 0;
        opacity: 0.9;
        font-size: 14px;
    }
    .module-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }
    .module-card {
        display: block;
        background: #fff;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 30px 20px;
        text-align: center;
        text-decoration: none;
        color: #111827;
        transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .module-card:hover {
        border-color: #1e3a8a;
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(30, 58, 138, 0.15);
        color: #1e3a8a;
        text-decoration: none;
    }
    .module-card .icon {
        font-size: 56px;
        color: #1e3a8a;
        margin-bottom: 15px;
        display: block;
    }
    .module-card .title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .module-card .desc {
        font-size: 13px;
        color: #6b7280;
        line-height: 1.5;
    }
    .module-card.active .icon { color: #c9a227; }
    .module-card.active:hover { border-color: #c9a227; color: #c9a227; }
</style>

<div class="module-selector">
    <div class="module-header">
        <h1>Karibu, {{ auth()->user()->first_name ?? auth()->user()->email }}!</h1>
        <p>Chagua moduli unayotaka kufanya kazi nayo</p>
    </div>

    <div class="module-grid">
        {{-- SAMS Module (Space Allocation Management System) --}}
        <a href="{{ url('/dashboard') }}" class="module-card" onclick="event.preventDefault(); fetch('{{ url('/startApp/select') }}/1', {method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}}).then(() => window.location.href = '{{ url('/dashboard') }}')">
            <i class="icon-office icon"></i>
            <div class="title">SAMS</div>
            <div class="desc">
                Space Allocation Management System<br>
                Book space, manage invoices, view certificates, n.k.
            </div>
        </a>

        {{-- ePermit Module (kama user ana access) --}}
        @if(auth()->user()->account_type == 1)
            <a href="{{ url('/ePermit/permitDashboard') }}" class="module-card" onclick="event.preventDefault(); fetch('{{ url('/startApp/select') }}/2', {method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}}).then(() => window.location.href = '{{ url('/ePermit/permitDashboard') }}')">
                <i class="icon-newspaper icon"></i>
                <div class="title">ePermit</div>
                <div class="desc">
                    Electronic Permit System<br>
                    Apply, review, and manage permits
                </div>
            </a>
        @endif

        {{-- Exhibitor B2B (kama exhibitor) --}}
        @if(auth()->user()->account_type == 2)
            <a href="{{ url('/exhibitor/b2b') }}" class="module-card">
                <i class="icon-users2 icon"></i>
                <div class="title">B2B Networking</div>
                <div class="desc">
                    Connect with other exhibitors<br>
                    Request meetings, view matches
                </div>
            </a>

            <a href="{{ url('/sac/certificate/my-certificates') }}" class="module-card">
                <i class="icon-certificate icon"></i>
                <div class="title">My Certificates</div>
                <div class="desc">
                    View & download your certificates<br>
                    and participation awards
                </div>
            </a>

            <a href="{{ url('/live-map') }}" class="module-card">
                <i class="icon-location3 icon"></i>
                <div class="title">Live Map</div>
                <div class="desc">
                    Navigate the fairground<br>
                    Find booths and companies
                </div>
            </a>
        @endif
    </div>
</div>
@endsection
