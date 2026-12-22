@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <h4>New Contract Template</h4>
                </div>

                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contract.store') }}" enctype="multipart/form-data" id="contract-form">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Exhibition Year <span class="text-danger">*</span></label>
                                    <input type="text" name="exhibition_year" class="form-control" value="{{ old('exhibition_year', date('Y')) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Document Type <span class="text-danger">*</span></label>
                                    <select name="document_type" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="RULES" {{ old('document_type') == 'RULES' ? 'selected' : '' }}>Rules</option>
                                        <option value="CONTRACT" {{ old('document_type') == 'CONTRACT' ? 'selected' : '' }}>Contract</option>
                                        <option value="TERMS" {{ old('document_type') == 'TERMS' ? 'selected' : '' }}>Terms</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Version Number <span class="text-danger">*</span></label>
                            <input type="text" name="version_number" class="form-control" value="{{ old('version_number', 'v1.0') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Template Content <span class="text-danger">*</span></label>
                            <textarea name="template_content" class="form-control" rows="20" required>UNITED REPUBLIC OF TANZANIA
TANZANIA TRADE DEVELOPMENT AUTHORITY (TANTRADE)

DAR ES SALAAM INTERNATIONAL TRADE FAIR (DITF) @{{ exhibition_year }}
PARTICIPATION CONTRACT

SECTION 1: INTRODUCTION

This contract is made on this day @{{ current_date }} between:
(a) TANZANIA TRADE DEVELOPMENT AUTHORITY (TANTRADE), a government institution established under Act No. 19 of 2009, with its headquarters at TanTrade Building, Nyerere Road, P.O. Box 9042, Dar es Salaam, Tanzania (hereinafter referred to as the "Coordinator"), and
(b) @{{ company_name }} (Name of Participant), with address @{{ company_address }}, email @{{ company_email }}, phone @{{ company_phone }}, TIN @{{ company_tin }}, and registration @{{ company_registration }} (hereinafter referred to as the "Participant").

SECTION 2: PURPOSE

2.1 This contract aims to govern the participation of the Participant in the Dar es Salaam International Trade Fair (DITF) @{{ exhibition_year }}.

2.2 The Participant has applied for space to showcase their products/services at the exhibition.

2.3 The Coordinator has accepted the Participant application on the terms and conditions set out in this contract.

SECTION 3: RULES AND REGULATIONS

3.1 The Participant shall comply with all rules, regulations, and directives set by the Coordinator for the exhibition.

3.2 The Participant shall ensure that the products/services displayed are legal and permitted under Tanzanian law.

3.3 The Participant shall not display counterfeit, stolen, or unlicensed products.

3.4 The Participant shall be responsible for the security of their products during the exhibition.

SECTION 4: EXHIBITION SPACE

4.1 The Coordinator shall allocate exhibition space to the Participant as specified in the space allocation document.

4.2 The Participant shall not change, sublet, or sell the allocated space without written consent from the Coordinator.

4.3 The Participant shall ensure that their space is well-presented and attractive to customers.

4.4 The Participant shall remove their equipment within 24 hours after the exhibition ends.

SECTION 5: PAYMENT

5.1 The Participant shall pay all fees required in accordance with the rates set by the Coordinator.

5.2 All payments shall be made before the exhibition begins.

5.3 The Participant shall pay interest of 5% for each day of late payment.

5.4 The Coordinator has the right to cancel the Participant participation if payment is not made on time.

SECTION 6: LIABILITY

6.1 The Coordinator shall not be liable for any loss or damage to the Participant property during the exhibition.

6.2 The Participant shall be liable for any damage to the Coordinator property or that of other participants caused by their employees.

6.3 The Participant is advised to obtain insurance for their property before the exhibition.

6.4 The Coordinator shall not be liable for theft, fire, or natural disasters.

SECTION 7: CANCELLATION

7.1 The Participant may cancel their participation by writing to the Coordinator.

7.2 Cancellation more than 30 days before the exhibition: 50% of payment will be refunded.

7.3 Cancellation less than 30 days before the exhibition: no payment will be refunded.

7.4 The Coordinator may cancel the Participant participation for security reasons or violation of rules.

SECTION 8: CODE OF CONDUCT

8.1 The Participant shall observe business ethics during the exhibition.

8.2 The Participant shall not engage in any illegal activities within the exhibition area.

8.3 The Participant shall comply with safety and health regulations.

8.4 The Participant shall respect the rights of other participants and visitors.

8.5 Violation of the code of conduct may result in expulsion from the exhibition without refund of payment.

SECTION 9: INTELLECTUAL PROPERTY

9.1 The Participant shall not display counterfeit or stolen products.

9.2 The Participant shall respect all intellectual property rights.

9.3 The Coordinator shall not be liable for any intellectual property disputes.

SECTION 10: GOVERNING LAW

10.1 This contract is governed by the laws of the United Republic of Tanzania.

10.2 Any disputes shall be resolved through arbitration.

10.3 This contract constitutes the entire agreement between both parties.

10.4 Any amendments shall be made in writing and signed by both parties.

SECTION 11: ACCEPTANCE

By signing this contract, the Participant acknowledges that they have read, understood, and accepted all terms and conditions set out in this contract.

The Participant also agrees to comply with all rules and regulations set by the Coordinator for DITF @{{ exhibition_year }}.</textarea>
                            <small class="text-muted">
                                <strong>Placeholders:</strong>
                                @{{ company_name }}, @{{ company_address }}, @{{ company_email }}, @{{ company_phone }},
                                @{{ company_tin }}, @{{ company_registration }},
                                @{{ signer_name }}, @{{ signer_email }}, @{{ signer_phone }},
                                @{{ exhibition_year }}, @{{ current_date }},
                                @{{ tantrade_signer_name }}, @{{ tantrade_signer_position }}
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Content (optional — legacy)</label>
                            <textarea name="content" class="form-control" rows="3">{{ old('content') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Upload File (PDF, DOC, DOCX)</label>
                            <input type="file" name="contract_file" class="form-control" accept=".pdf,.doc,.docx">
                            <small class="text-muted">Max 10MB</small>
                        </div>

                        <hr>
                        <h5><strong>TANTRADE OFFICIAL SIGNATURE</strong></h5>
                        <p class="text-muted"><small>The Coordinator (TanTrade) signs first before the contract goes to the Exhibitor.</small></p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="tantrade_signer_name" id="tantrade_signer_name" class="form-control" value="{{ old('tantrade_signer_name', auth()->user()->first_name . ' ' . auth()->user()->last_name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Position / Title <span class="text-danger">*</span></label>
                                    <input type="text" name="tantrade_signer_position" class="form-control" placeholder="e.g., Director General" required>
                                </div>
                            </div>
                        </div>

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

                            <input type="hidden" name="tantrade_signature_data" id="tantrade_signature_data" required>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary" id="sign-btn">
                                <i class="icon-pen"></i> Create & Sign Contract
                            </button>
                            <a href="{{ route('contract.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('signature-pad');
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
            document.getElementById('tantrade_signature_data').value = '';
        });

        signaturePad.addEventListener("endStroke", () => {
            if (!signaturePad.isEmpty()) {
                document.getElementById('tantrade_signature_data').value = signaturePad.toDataURL();
            }
        });
    });
</script>

<style>
    .signature-wrapper {
        position: relative;
        border: 2px solid #ced4da;
        border-radius: 8px;
        background-color: #ffffff;
        padding: 5px;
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
</style>
@endsection