@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <h4>Sign Contract: {{ $contract->version_number }}</h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('fail'))
                        <div class="alert alert-danger">{{ session('fail') }}</div>
                    @endif

                    <!-- Contract Info -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Year:</strong> {{ $contract->exhibition_year }}<br>
                            <strong>Type:</strong> {{ $contract->document_type }}<br>
                        </div>
                        <div class="col-md-6">
                            <strong>Version:</strong> {{ $contract->version_number }}<br>
                            <strong>Effective From:</strong> {{ $contract->effective_from ? $contract->effective_from->format('d M Y') : 'N/A' }}
                        </div>
                    </div>

                    <!-- STEP 1: Open Document Button -->
                    <div id="step-open-document" class="text-center py-5">
                        <div class="alert alert-info">
                            <i class="icon-info22"></i>
                            <strong>Step 1: Open and Read the Contract</strong>
                            <br>
                            <small>Click the button below to open the contract. You must read to the end before signing.</small>
                        </div>
                        <button type="button" class="btn btn-primary btn-lg" onclick="openDocument()" id="open-doc-btn">
                            <i class="icon-file-text2"></i> Open Contract
                        </button>
                    </div>

                    <!-- STEP 2: Document Content (Hidden Initially) -->
                    <div id="step-document" style="display: none;">
                        <div class="alert alert-warning">
                            <i class="icon-warning22"></i>
                            <strong>Please read the entire contract to the end.</strong>
                            <br>
                            <small>The sign button will only appear once you have finished reading.</small>
                        </div>

                        <!-- Document Content -->
                        <div class="form-group">
                            <label><strong>Contract Content:</strong></label>
                            <div id="contract-content"
                                 class="border p-4"
                                 style="max-height: 500px; overflow-y: auto; background-color: #ffffff; font-family: 'Times New Roman', serif; line-height: 1.8;"
                                 onscroll="checkScroll()">
                                @php
                                    $company = \App\Models\companies::find(auth()->user()->myCompany);
                                    $user = auth()->user();
                                    $renderedContent = $contract->renderTemplate($company, $user);
                                @endphp
                                {!! nl2br($renderedContent) !!}
                            </div>
                        </div>

                        <!-- Scroll Status -->
                        <div id="scroll-status" class="alert alert-warning">
                            <i class="icon-warning22"></i>
                            <strong>You have not finished reading the contract.</strong> Please scroll to the end.
                        </div>

                        <div id="scroll-complete" class="alert alert-success" style="display: none;">
                            <i class="icon-checkmark-circle2"></i>
                            <strong>You have read the entire contract!</strong> You may now proceed to sign.
                        </div>

                        <!-- SIGNATURE SECTION -->
                        <div id="signature-section" style="display: none; margin-top: 30px; padding: 30px; border: 3px double #000; background-color: #ffffff; border-radius: 8px;">
                            <h4 style="text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px;">
                                <strong>SIGNATURES OF BOTH PARTIES</strong>
                            </h4>

                            <!-- MRATIBU (TANTRADE) -->
                            <div style="margin-bottom: 30px; padding: 15px; border: 1px solid #ccc; background-color: #f9f9f9;">
                                <h5><strong>FOR AND ON BEHALF OF TANTRADE (COORDINATOR):</strong></h5>
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-md-6">
                                        <div style="border-bottom: 2px solid #000; min-height: 60px; padding: 10px;">
                                            <span style="font-size: 16px;"><strong>{{ $contract->tantrade_signer_name ?? 'TANTRADE OFFICIAL' }}</strong></span>
                                        </div>
                                        <small class="text-muted"><strong>Name</strong></small>
                                    </div>
                                    <div class="col-md-6">
                                        <div style="border-bottom: 2px solid #000; min-height: 60px; padding: 10px;">
                                            <span style="font-size: 16px;"><strong>{{ $contract->tantrade_signer_position ?? 'Director General' }}</strong></span>
                                        </div>
                                        <small class="text-muted"><strong>Position</strong></small>
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-md-6">
                                        <div style="border-bottom: 2px solid #000; min-height: 60px; padding: 10px; background-color: #fff;">
                                            @if($contract->tantrade_signature_data)
                                                <img src="{{ $contract->tantrade_signature_data }}" alt="TanTrade Signature" style="max-width: 200px; max-height: 60px;">
                                            @else
                                                <span class="text-muted">Not signed</span>
                                            @endif
                                        </div>
                                        <small class="text-muted"><strong>Signature</strong></small>
                                    </div>
                                    <div class="col-md-6">
                                        <div style="border-bottom: 2px solid #000; min-height: 60px; padding: 10px;">
                                            <span style="font-size: 16px;"><strong>{{ $contract->tantrade_signed_at ? $contract->tantrade_signed_at->format('d M Y') : 'N/A' }}</strong></span>
                                        </div>
                                        <small class="text-muted"><strong>Date</strong></small>
                                    </div>
                                </div>
                            </div>

                            <!-- MSHIRIKI (EXHIBITOR) - Placeholder -->
                            <div style="padding: 15px; border: 1px solid #ccc; background-color: #f9f9f9;">
                                <h5><strong>FOR AND ON BEHALF OF EXHIBITOR:</strong></h5>
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-md-6">
                                        <div style="border-bottom: 2px solid #000; min-height: 60px; padding: 10px;">
                                            <span id="signer-name-display" style="font-size: 16px;"><strong>-</strong></span>
                                        </div>
                                        <small class="text-muted"><strong>Name</strong></small>
                                    </div>
                                    <div class="col-md-6">
                                        <div style="border-bottom: 2px solid #000; min-height: 60px; padding: 10px;">
                                            <span id="signer-position-display" style="font-size: 16px;"><strong>-</strong></span>
                                        </div>
                                        <small class="text-muted"><strong>Position</strong></small>
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-md-6">
                                        <div style="border-bottom: 2px solid #000; min-height: 60px; padding: 10px; background-color: #fff;">
                                            <img id="sig-preview-img" src="" alt="Signature" style="max-width: 250px; max-height: 60px; display: none;">
                                            <span id="sig-placeholder">-</span>
                                        </div>
                                        <small class="text-muted"><strong>Signature</strong></small>
                                    </div>
                                    <div class="col-md-6">
                                        <div style="border-bottom: 2px solid #000; min-height: 60px; padding: 10px;">
                                            <span style="font-size: 16px;"><strong>{{ date('d M Y') }}</strong></span>
                                        </div>
                                        <small class="text-muted"><strong>Date</strong></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3: Sign Form (Hidden Initially) -->
                    <div id="step-sign" style="display: none;">
                        <hr>
                        <h5>Step 2: Provide Your Signature</h5>

                        <form method="POST" action="{{ route('contract.sign.post', [$contract->version_id, auth()->user()->myCompany]) }}" id="sign-form" onsubmit="return validateSignature()">
                            @csrf

                            <div class="form-group">
                                <label>
                                    <input type="checkbox" name="accept_terms" id="accept_terms" value="1" required>
                                    <strong>I have read and understood the entire contract.</strong>
                                </label>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name (for signature) <span class="text-danger">*</span></label>
                                        <input type="text" name="signer_name" id="signer_name" class="form-control" value="{{ auth()->user()->first_name . ' ' . auth()->user()->last_name }}" required onkeyup="updateNameDisplay()">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Position / Title <span class="text-danger">*</span></label>
                                        <input type="text" name="signer_position" id="signer_position" class="form-control" placeholder="e.g., Managing Director" required onkeyup="updatePositionDisplay()">
                                    </div>
                                </div>
                            </div>

                            <!-- Signature Pad -->
                            <div class="form-group">
                                <label><strong>Signature <span class="text-danger">*</span></strong></label>
                                <small class="text-muted d-block mb-2">Use your mouse, finger, or stylus to sign below:</small>

                                <div class="signature-wrapper" style="position: relative; border: 2px solid #ced4da; border-radius: 8px; background-color: #ffffff; padding: 5px;">
                                    <canvas id="signature-pad" 
                                            width="800" 
                                            height="200"
                                            style="touch-action: none; width: 100%; height: 200px; cursor: crosshair; display: block;">
                                    </canvas>
                                    
                                    <button type="button" 
                                            id="clear-signature" 
                                            class="btn btn-sm btn-warning"
                                            style="position: absolute; top: 10px; right: 10px; z-index: 10;">
                                        <i class="icon-eraser"></i> Clear
                                    </button>
                                </div>

                                <input type="hidden" name="signature_data" id="signature_data" required>
                            </div>

                            <div class="form-group mt-3">
                                <button type="submit" class="btn btn-primary" id="sign-btn">
                                    <i class="icon-pen"></i> Sign Contract
                                </button>
                                <a href="{{ route('contract.my-contracts') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>

                    <!-- Cancel Button (always visible) -->
                    <div class="form-group mt-3">
                        <a href="{{ route('contract.my-contracts') }}" class="btn btn-secondary">Back to My Contracts</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

<script>
    function openDocument() {
        document.getElementById('step-open-document').style.display = 'none';
        document.getElementById('step-document').style.display = 'block';
        
        setTimeout(function() {
            const content = document.getElementById('contract-content');
            if (content && content.scrollHeight <= content.clientHeight) {
                document.getElementById('scroll-status').style.display = 'none';
                document.getElementById('scroll-complete').style.display = 'block';
                document.getElementById('step-sign').style.display = 'block';
                document.getElementById('signature-section').style.display = 'block';
                initSignaturePad();
            }
        }, 100);
    }

    function checkScroll() {
        const content = document.getElementById('contract-content');
        const status = document.getElementById('scroll-status');
        const complete = document.getElementById('scroll-complete');
        const signStep = document.getElementById('step-sign');
        const signatureSection = document.getElementById('signature-section');

        const isAtBottom = content.scrollTop + content.clientHeight >= content.scrollHeight - 10;

        if (isAtBottom) {
            status.style.display = 'none';
            complete.style.display = 'block';
            signStep.style.display = 'block';
            signatureSection.style.display = 'block';
            initSignaturePad();
        }
    }

    let signaturePadInitialized = false;

    function initSignaturePad() {
        if (signaturePadInitialized) return;
        signaturePadInitialized = true;

        const canvas = document.getElementById('signature-pad');
        if (!canvas) return;

        const signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgba(255, 255, 255, 0)',
            penColor: 'rgb(0, 0, 0)',
            minWidth: 0.5,
            maxWidth: 2.5,
        });

        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            const rect = canvas.getBoundingClientRect();
            canvas.width = rect.width * ratio;
            canvas.height = rect.height * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear();
        }

        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();

        document.getElementById('clear-signature').addEventListener('click', function() {
            signaturePad.clear();
            document.getElementById('signature_data').value = '';
            document.getElementById('sig-preview-img').style.display = 'none';
            document.getElementById('sig-placeholder').style.display = 'block';
        });

        signaturePad.addEventListener("endStroke", () => {
            if (!signaturePad.isEmpty()) {
                const dataURL = signaturePad.toDataURL();
                document.getElementById('signature_data').value = dataURL;
                
                const previewImg = document.getElementById('sig-preview-img');
                previewImg.src = dataURL;
                previewImg.style.display = 'block';
                document.getElementById('sig-placeholder').style.display = 'none';
            }
        });
    }

    function updateNameDisplay() {
        const name = document.getElementById('signer_name').value;
        document.getElementById('signer-name-display').textContent = name || '-';
    }

    function updatePositionDisplay() {
        const position = document.getElementById('signer_position').value;
        document.getElementById('signer-position-display').textContent = position || '-';
    }

    function validateSignature() {
        const signatureData = document.getElementById('signature_data').value;

        if (!signatureData || signatureData === '') {
            alert('Please provide your signature before submitting.');
            return false;
        }

        if (!document.getElementById('accept_terms').checked) {
            alert('Please accept the contract terms.');
            return false;
        }

        return true;
    }
</script>

<style>
    .signature-wrapper {
        position: relative;
        border: 2px solid #ced4da;
        border-radius: 8px;
        background-color: #ffffff;
        padding: 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .signature-wrapper canvas {
        touch-action: none;
        -ms-touch-action: none;
        cursor: crosshair;
    }

    #signature-pad {
        display: block;
        width: 100%;
        height: 200px;
    }

    #signature-section {
        background-color: #ffffff;
        border-radius: 8px;
    }
</style>
@endsection