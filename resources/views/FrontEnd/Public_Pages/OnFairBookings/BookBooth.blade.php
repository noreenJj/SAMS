@extends('layouts.app')

@section('title', 'Book Booth — ' . ($pavilion->pavilionName ?? 'Pavilion'))

@section('content')
<style>
    .back-nav { margin-bottom: 18px; }
    .back-nav a {
        color: #1e3c72; text-decoration: none; font-weight: 600;
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 18px; background: #f0f9ff; border-radius: 10px;
        transition: all 0.3s ease;
    }
    .back-nav a:hover { background: #e0f2fe; color: #1e3c72; transform: translateX(-4px); text-decoration: none; }
    .booking-hero {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7db9e8 100%);
        color: #fff; padding: 40px; border-radius: 16px;
        margin-bottom: 30px; position: relative; overflow: hidden;
        box-shadow: 0 10px 30px rgba(30, 60, 114, 0.25);
    }
    .booking-hero::before {
        content: ''; position: absolute; top: -50%; right: -20%;
        width: 450px; height: 450px;
        background: rgba(255, 255, 255, 0.06); border-radius: 50%;
    }
    .booking-hero-content { position: relative; z-index: 1; }
    .booking-hero h1 { font-size: 1.9rem; font-weight: 700; margin-bottom: 8px; }
    .booking-hero p { font-size: 1rem; opacity: 0.95; margin: 0; }
    .form-card {
        background: #fff; border: 1px solid #e2e8f0; border-radius: 14px;
        padding: 30px; margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }
    .form-card h3 {
        font-size: 1.15rem; font-weight: 700; color: #1e293b;
        margin-bottom: 20px; padding-bottom: 12px;
        border-bottom: 2px solid #e2e8f0;
        display: flex; align-items: center; gap: 10px;
    }
    .form-card h3 i { color: #1e3c72; }
    .booth-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 12px; margin-top: 15px;
    }
    .booth-option { position: relative; cursor: pointer; }
    .booth-option input[type="checkbox"] { position: absolute; opacity: 0; pointer-events: none; }
    .booth-option-content {
        padding: 15px 12px; border: 2px solid #e2e8f0;
        border-radius: 10px; text-align: center;
        transition: all 0.2s ease; background: #fff;
    }
    .booth-option-content:hover { border-color: #7db9e8; background: #f0f9ff; transform: translateY(-2px); }
    .booth-option input[type="checkbox"]:checked + .booth-option-content {
        border-color: #1e3c72;
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: #fff; box-shadow: 0 6px 20px rgba(30, 60, 114, 0.3);
    }
    .booth-option-content .booth-no { font-size: 1.1rem; font-weight: 700; margin-bottom: 4px; }
    .booth-option-content .booth-size { font-size: 0.78rem; opacity: 0.85; }
    .booth-option-content .booth-price { font-size: 0.85rem; font-weight: 600; margin-top: 6px; color: #1e3c72; }
    .booth-option input[type="checkbox"]:checked + .booth-option-content .booth-price { color: #ffd700; }
    .product-list { display: flex; flex-direction: column; gap: 10px; margin-top: 15px; }
    .product-option {
        display: flex; align-items: center; gap: 12px;
        padding: 12px 16px; border: 1px solid #e2e8f0;
        border-radius: 10px; cursor: pointer; transition: all 0.2s ease;
    }
    .product-option:hover { background: #f8fafc; border-color: #7db9e8; }
    .product-option input[type="checkbox"] { width: 20px; height: 20px; cursor: pointer; accent-color: #1e3c72; }
    .product-name { font-weight: 600; color: #1e293b; flex-grow: 1; }
    .summary-card {
        background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%);
        border: 2px solid #7db9e8; border-radius: 14px;
        padding: 25px; position: sticky; top: 20px;
    }
    .summary-card h3 {
        font-size: 1.15rem; font-weight: 700; color: #1e3c72;
        margin-bottom: 18px; padding-bottom: 12px;
        border-bottom: 2px solid #7db9e8;
    }
    .summary-row { display: flex; justify-content: space-between; padding: 10px 0; font-size: 0.92rem; }
    .summary-row .label { color: #475569; }
    .summary-row .value { font-weight: 600; color: #1e293b; }
    .summary-row.total { border-top: 2px solid #cbd5e1; padding-top: 15px; margin-top: 10px; font-size: 1.1rem; color: #1e3c72; }
    .summary-row.total .value { color: #1e3c72; font-weight: 700; }
    .btn-submit {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: #fff; border: none; padding: 14px 24px;
        border-radius: 12px; font-weight: 700; font-size: 1rem;
        width: 100%; margin-top: 20px; cursor: pointer;
        transition: all 0.3s ease;
        display: flex; align-items: center; justify-content: center; gap: 10px;
    }
    .btn-submit:hover { background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%); box-shadow: 0 8px 25px rgba(30, 60, 114, 0.35); transform: translateY(-2px); }
    .btn-submit:disabled { background: #cbd5e1; cursor: not-allowed; transform: none; }
    .empty-state {
        text-align: center; padding: 50px 20px;
        background: #f8fafc; border-radius: 14px;
        border: 2px dashed #cbd5e1;
    }
    .empty-state i { font-size: 56px; color: #94a3b8; margin-bottom: 15px; }
    .empty-state h4 { color: #475569; margin-bottom: 8px; }
    .empty-state p { color: #94a3b8; margin: 0; }
    .alert-info-soft {
        background: #eff6ff; border-left: 4px solid #3b82f6;
        padding: 14px 18px; border-radius: 8px;
        color: #1e40af; font-size: 0.9rem; margin-bottom: 20px;
    }
    .alert-info-soft i { margin-right: 8px; }
</style>

<div class="content-wrapper">
    <div class="content">

        {{-- BACK NAV --}}
        <div class="back-nav">
            <a href="{{ route('exhibition_space_booking.show', ['exhibition_space_booking' => $pavilion->pavilionCategory]) }}">
                <i class="fas fa-arrow-left"></i>
                Back to {{ $category->category_name ?? 'Spaces' }}
            </a>
        </div>

        {{-- HERO --}}
        <div class="booking-hero">
            <div class="booking-hero-content">
                <h1>
                    <i class="fas fa-building" style="opacity: 0.85;"></i>
                    {{ $pavilion->pavilionName }}
                </h1>
                <p>
                    <i class="fas fa-info-circle"></i>
                    Select booths and products for your exhibition. Review the summary before submitting.
                </p>
            </div>
        </div>

        @if(session('fail'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('fail') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(count($booths) === 0)
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h4>No Booths Available</h4>
                <p>All booths in this pavilion are currently booked. Please check back later.</p>
            </div>
        @else
            <form action="{{ route('customer_spaces.store') }}" method="POST" id="bookingForm">
                @csrf
                <input type="hidden" name="pavilionID" value="{{ $pavilion->pavilionID }}">
                <input type="hidden" name="booth" value="1">

                <div class="row">
                    <div class="col-lg-8">

                        {{-- BOOTHS --}}
                        <div class="form-card">
                            <h3>
                                <i class="fas fa-cube"></i>
                                Select Booth(s)
                                <span class="badge badge-info ml-auto" style="font-size: 0.85rem;">
                                    {{ count($booths) }} available
                                </span>
                            </h3>
                            <div class="alert-info-soft">
                                <i class="fas fa-info-circle"></i>
                                Click on booths to select them. You can select multiple booths.
                            </div>
                            <div class="booth-grid" id="boothGrid">
                                @foreach($booths as $booth)
                                    <label class="booth-option">
                                        <input type="checkbox"
                                               name="booth_name[]"
                                               value="{{ $booth->boothID }}"
                                               data-price="{{ $booth->boothCost ?? 0 }}"
                                               data-size="{{ $booth->boothSize ?? 0 }}"
                                               class="booth-checkbox">
                                        <div class="booth-option-content">
                                            <div class="booth-no">{{ $booth->boothNo }}</div>
                                            <div class="booth-size">{{ $booth->boothSize ?? '—' }} M&sup2;</div>
                                            <div class="booth-price">
                                                {{ number_format($booth->boothCost ?? $category->cost_one_msq ?? 0, 0) }}
                                                {{ $category->type_of_currency ?? 'TZS' }}
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- PRODUCTS --}}
                        @if(isset($products) && count($products) > 0)
                            <div class="form-card">
                                <h3>
                                    <i class="fas fa-box-open"></i>
                                    Select Products to Display
                                </h3>
                                <div class="alert-info-soft">
                                    <i class="fas fa-info-circle"></i>
                                    Choose products you will display at the exhibition. This is required.
                                </div>
                                <div class="product-list">
                                    @foreach($products as $product)
                                        <label class="product-option">
                                            <input type="checkbox" name="product[]" value="{{ $product->product_id }}">
                                            <span class="product-name">{{ $product->product_name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="form-card">
                                <h3><i class="fas fa-box-open"></i> Products</h3>
                                <div class="alert-info-soft">
                                    <i class="fas fa-info-circle"></i>
                                    You have no products registered yet.
                                    <a href="{{ url('/products/create') }}" style="color: #1e40af; text-decoration: underline;">Add products first</a>
                                    before booking a booth.
                                </div>
                                <input type="hidden" name="no_products" value="1">
                            </div>
                        @endif

                    </div>

                    {{-- SUMMARY --}}
                    <div class="col-lg-4">
                        <div class="summary-card">
                            <h3><i class="fas fa-receipt"></i> Booking Summary</h3>
                            <div class="summary-row">
                                <span class="label">Pavilion</span>
                                <span class="value">{{ $pavilion->pavilionName }}</span>
                            </div>
                            <div class="summary-row">
                                <span class="label">Category</span>
                                <span class="value">{{ $category->category_name ?? '—' }}</span>
                            </div>
                            <div class="summary-row">
                                <span class="label">Booths Selected</span>
                                <span class="value" id="boothCount">0</span>
                            </div>
                            <div class="summary-row">
                                <span class="label">Total Size</span>
                                <span class="value" id="totalSize">0 M&sup2;</span>
                            </div>
                            <div class="summary-row total">
                                <span class="label">Estimated Total</span>
                                <span class="value" id="totalCost">0 TZS</span>
                            </div>
                            <button type="submit" class="btn-submit" id="submitBtn" disabled>
                                <i class="fas fa-check-circle"></i>
                                Confirm Booking
                            </button>
                            <p class="text-muted small mt-3" style="font-size: 0.8rem;">
                                <i class="fas fa-info-circle"></i>
                                By confirming, you agree to the exhibition rules and terms.
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        @endif

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.booth-checkbox');
    const boothCount = document.getElementById('boothCount');
    const totalSize = document.getElementById('totalSize');
    const totalCost = document.getElementById('totalCost');
    const submitBtn = document.getElementById('submitBtn');
    const currency = @json($category->type_of_currency ?? 'TZS');

    function updateSummary() {
        let count = 0, size = 0, cost = 0;
        checkboxes.forEach(cb => {
            if (cb.checked) {
                count++;
                size += parseFloat(cb.dataset.size || 0);
                cost += parseFloat(cb.dataset.price || 0);
            }
        });
        boothCount.textContent = count;
        totalSize.innerHTML = size.toFixed(2) + ' M&sup2;';
        totalCost.textContent = cost.toLocaleString(undefined, {minimumFractionDigits: 0, maximumFractionDigits: 0}) + ' ' + currency;
        submitBtn.disabled = count === 0;
    }

    checkboxes.forEach(cb => cb.addEventListener('change', updateSummary));
    updateSummary();
});
</script>
@endsection