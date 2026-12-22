@extends('layouts.app')

@section('content')
<style>
    .module-selector {
        max-width: 980px;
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
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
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
        height: 100%;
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
</style>

<div class="module-selector">
    <div class="module-header">
        <h1>Welcome, {{ auth()->user()->first_name ?? auth()->user()->email }}</h1>
        <p>Choose the module you want to work in</p>
    </div>

    <div class="module-grid">
        <a href="{{ route('startApp.select', 'tradefair') }}" class="module-card">
            <i class="icon-office icon"></i>
            <div class="title">Tradefair</div>
            <div class="desc">Space allocation, invoices, companies, and exhibition management</div>
        </a>

        <a href="{{ route('startApp.select', 'etac') }}" class="module-card">
            <i class="icon-ticket icon"></i>
            <div class="title">eTAC</div>
            <div class="desc">Gate collections and ticket management</div>
        </a>

        <a href="{{ route('startApp.select', 'epermit') }}" class="module-card">
            <i class="icon-certificate icon"></i>
            <div class="title">e-Permit</div>
            <div class="desc">Apply for and manage electronic permits</div>
        </a>
    </div>
</div>
@endsection
