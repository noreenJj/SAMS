@extends('layouts.app')

@section('title', 'QR Code — Public Map')

@section('content')
<style>
    @media print {
        /* Ficha kila kitu */
        body * {
            visibility: hidden;
        }
        /* Onyesha QR code pekee */
        #qrcode, #qrcode * {
            visibility: visible;
        }
        #qrcode {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            padding: 20px;
            background: white;
        }
        /* Ficha header, sidebar, buttons */
        .navbar, .sidebar, .page-header, .breadcrumb, .btn, .heading-elements {
            display: none !important;
        }
        /* Weka ukurasa safi */
        @page {
            margin: 0;
            size: auto;
        }
        body {
            margin: 0;
            padding: 0;
        }
    }
</style>

<div class="page-header no-print">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — QR Code</h4>
    </div>
</div>

<div class="content">
    <div class="panel panel-flat no-print">
        <div class="panel-heading">
            <h5 class="panel-title">QR Code — Public Map & Search</h5>
        </div>
        <div class="panel-body text-center">
            <p class="text-muted">{{ __('sac.qrcode_hint') }}</p>

            <div id="qrcode" style="display: inline-block; padding: 20px; background: white; border-radius: 8px;"></div>

            <br><br>
            <h4>Public URLs:</h4>
            <p><strong>Map:</strong> <a href="{{ route('public.map') }}" target="_blank">{{ route('public.map') }}</a></p>
            <p><strong>Search:</strong> <a href="{{ route('public.search') }}" target="_blank">{{ route('public.search') }}</a></p>

            <br>
            <button onclick="window.print()" class="btn btn-primary btn-lg no-print">
                <i class="icon-printer"></i> Print QR Code
            </button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var qrEl = document.getElementById("qrcode");
        if (qrEl && typeof QRCode !== 'undefined') {
            new QRCode(qrEl, {
                text: "{{ route('public.map') }}",
                width: 300,
                height: 300,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });
        } else {
            console.error('QRCode library not loaded or #qrcode not found');
        }
    });
</script>
@endsection