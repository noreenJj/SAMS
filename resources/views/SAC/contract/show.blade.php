@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <h4>Contract Details: {{ $contract->version_number }}
                        @if($contract->is_active)
                            <span class="badge badge-success float-right">Active</span>
                        @else
                            <span class="badge badge-secondary float-right">Inactive</span>
                        @endif
                    </h4>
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
                            <strong>Version:</strong> {{ $contract->version_number }}
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            @if($contract->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-secondary">Inactive</span>
                            @endif
                            <br>
                            <strong>Created:</strong> {{ $contract->created_at ? $contract->created_at->format('d M Y H:i') : 'N/A' }}<br>
                            <strong>Effective From:</strong> {{ $contract->effective_from ? $contract->effective_from->format('d M Y') : 'N/A' }}
                        </div>
                    </div>

                    <!-- Contract Content (Rendered Template) -->
                    <div class="form-group">
                        <label><strong>Contract Content:</strong></label>
                        <div class="border p-4" style="max-height: 500px; overflow-y: auto; background-color: #ffffff; font-family: 'Times New Roman', serif; line-height: 1.8;">
                            @php
                                // Get all signatures for this contract
                                $signatures = \App\Models\SAC\ContractSignature::where('version_id', $contract->version_id)->get();
                                
                                // Render template with the first signature's company (if any)
                                $firstSignature = $signatures->first();
                                if ($firstSignature) {
                                    $company = $firstSignature->company ?? \App\Models\companies::find($firstSignature->companyID);
                                    $user = $firstSignature->user ?? \App\Models\User::find($firstSignature->userID);
                                    $renderedContent = $contract->renderTemplate($company, $user);
                                } else {
                                    $renderedContent = $contract->template_content ?? $contract->content ?? 'No content available.';
                                }
                            @endphp
                            {!! nl2br($renderedContent) !!}
                        </div>
                    </div>

                    <!-- Signatures Section -->
                    @if($signatures->count() > 0)
                        <div style="margin-top: 30px; padding: 30px; border: 3px double #000; background-color: #ffffff; border-radius: 8px;">
                            <h4 style="text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px;">
                                <strong>SIGNATURES OF ALL PARTIES</strong>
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

                            <!-- ALL EXHIBITORS WHO SIGNED -->
                            @foreach($signatures as $signature)
                                <div style="margin-bottom: 30px; padding: 15px; border: 1px solid #ccc; background-color: #f9f9f9;">
                                    <h5><strong>FOR AND ON BEHALF OF EXHIBITOR ({{ $signature->company->companyName ?? 'N/A' }}):</strong></h5>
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
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="icon-info22"></i>
                            <strong>No signatures yet.</strong> This contract has not been signed by any exhibitor.
                        </div>
                    @endif

                    <hr>
                    <div class="form-group">
                        @if($signatures->count() > 0)
                            @php
                                $firstSignature = $signatures->first();
                            @endphp
                            <a href="{{ route('contract.download-pdf-admin', [$contract->version_id, $firstSignature->companyID]) }}" class="btn btn-success btn-lg">
                                <i class="icon-download"></i> Download Contract (PDF)
                            </a>
                        @endif
                        <a href="{{ route('contract.index') }}" class="btn btn-secondary btn-lg">Back to Contracts</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection