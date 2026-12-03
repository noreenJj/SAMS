@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <h4>Contract: {{ $contract->version_number }}
                        <span class="badge badge-success float-right">SIGNED</span>
                    </h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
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

                    <!-- Company Info -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Company:</strong> {{ $signature->company->companyName ?? 'N/A' }}<br>
                            <strong>Signed By:</strong> {{ $signature->signer_name ?? 'N/A' }}<br>
                            <strong>Position:</strong> {{ $signature->signer_position ?? 'N/A' }}
                        </div>
                        <div class="col-md-6">
                            <strong>Signed Date:</strong> {{ $signature->accepted_at ? $signature->accepted_at->format('d M Y H:i') : 'N/A' }}<br>
                            <strong>IP Address:</strong> {{ $signature->ip_address ?? 'N/A' }}
                        </div>
                    </div>

                    <!-- Contract Content (Rendered Template) -->
                    <div class="form-group">
                        <label><strong>Contract Content:</strong></label>
                        <div class="border p-4" style="max-height: 500px; overflow-y: auto; background-color: #ffffff; font-family: 'Times New Roman', serif; line-height: 1.8;">
                            @php
                                $company = $signature->company ?? \App\Models\companies::find($signature->companyID);
                                $user = $signature->user ?? \App\Models\User::find($signature->userID);
                                $renderedContent = $contract->renderTemplate($company, $user);
                            @endphp
                            {!! nl2br($renderedContent) !!}
                        </div>
                    </div>

                    <!-- SIGNATURE SECTION -->
                    <div style="margin-top: 30px; padding: 30px; border: 3px double #000; background-color: #ffffff; border-radius: 8px;">
                        <h4 style="text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px;">
                            <strong>SIGNATURES OF BOTH PARTIES</strong>
                        </h4>

                        <!-- COORDINATOR (TANTRADE) -->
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

                        <!-- PARTICIPANT (EXHIBITOR) -->
                        <div style="padding: 15px; border: 1px solid #ccc; background-color: #f9f9f9;">
                            <h5><strong>FOR AND ON BEHALF OF EXHIBITOR:</strong></h5>
                            <div class="row" style="margin-top: 15px;">
                                <div class="col-md-6">
                                    <div style="border-bottom: 2px solid #000; min-height: 60px; padding: 10px;">
                                        <span style="font-size: 16px;"><strong>{{ $signature->signer_name ?? 'N/A' }}</strong></span>
                                    </div>
                                    <small class="text-muted"><strong>Name</strong></small>
                                </div>
                                <div class="col-md-6">
                                    <div style="border-bottom: 2px solid #000; min-height: 60px; padding: 10px;">
                                        <span style="font-size: 16px;"><strong>{{ $signature->signer_position ?? 'N/A' }}</strong></span>
                                    </div>
                                    <small class="text-muted"><strong>Position</strong></small>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 15px;">
                                <div class="col-md-6">
                                    <div style="border-bottom: 2px solid #000; min-height: 60px; padding: 10px; background-color: #fff;">
                                        @if($signature->signature_data)
                                            <img src="{{ $signature->signature_data }}" alt="Exhibitor Signature" style="max-width: 250px; max-height: 60px;">
                                        @else
                                            <span class="text-muted">No signature</span>
                                        @endif
                                    </div>
                                    <small class="text-muted"><strong>Signature</strong></small>
                                </div>
                                <div class="col-md-6">
                                    <div style="border-bottom: 2px solid #000; min-height: 60px; padding: 10px;">
                                        <span style="font-size: 16px;"><strong>{{ $signature->accepted_at ? $signature->accepted_at->format('d M Y') : 'N/A' }}</strong></span>
                                    </div>
                                    <small class="text-muted"><strong>Date</strong></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="form-group">
                        <a href="{{ route('contract.download-pdf-admin', [$contract->version_id, $signature->companyID]) }}" class="btn btn-success btn-lg">
                            <i class="icon-download"></i> Download Contract (PDF)
                        </a>
                        <a href="{{ route('contract.index') }}" class="btn btn-secondary btn-lg">Back to Contracts</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection