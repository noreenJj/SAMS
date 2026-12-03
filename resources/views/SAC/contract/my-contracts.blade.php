@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>My Contracts</h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('fail'))
                        <div class="alert alert-danger">{{ session('fail') }}</div>
                    @endif

                    @if(isset($message))
                        <div class="alert alert-info">{{ $message }}</div>
                    @endif

                    <h5>Available Contracts</h5>
                    @if($contracts->count() > 0)
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Year</th>
                                        <th>Type</th>
                                        <th>Version</th>
                                        <th>Signed</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($contracts as $contract)
                                        @php
                                            $signed = $signedContracts->firstWhere('version_id', $contract->version_id);
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $contract->exhibition_year }}</td>
                                            <td>{{ $contract->document_type }}</td>
                                            <td>{{ $contract->version_number }}</td>
                                            <td>
                                                @if($signed)
                                                    <span class="badge badge-success">
                                                        Signed on {{ $signed->accepted_at->format('d M Y') }}
                                                    </span>
                                                @else
                                                    <span class="badge badge-warning">Not Signed</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if(!$signed)
                                                    <a href="{{ route('contract.sign', [$contract->version_id, auth()->user()->myCompany]) }}" class="btn btn-sm btn-primary">
                                                        <i class="icon-pen"></i> Read & Sign
                                                    </a>
                                                @else
                                                    @if(auth()->user()->account_type == 1)
                                                        <a href="{{ route('contract.admin-view', [$contract->version_id, $signed->companyID]) }}" class="btn btn-sm btn-info">
                                                            <i class="icon-eye"></i> View
                                                        </a>
                                                    @else
                                                        <a href="{{ route('contract.sign', [$contract->version_id, auth()->user()->myCompany]) }}" class="btn btn-sm btn-info">
                                                            <i class="icon-eye"></i> View
                                                        </a>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">No contracts available</p>
                    @endif

                    <h5>Signed Contracts History</h5>
                    @if($signedContracts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Contract</th>
                                        <th>Signed Date</th>
                                        <th>IP Address</th>
                                        <th>Signature</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($signedContracts as $signed)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $signed->version->version_number ?? 'N/A' }}</td>
                                            <td>{{ $signed->accepted_at ? $signed->accepted_at->format('d M Y H:i') : 'N/A' }}</td>
                                            <td>{{ $signed->ip_address ?? 'N/A' }}</td>
                                            <td>
                                                @if($signed->signature_data)
                                                    <img src="{{ $signed->signature_data }}" alt="Signature" style="max-width: 150px; max-height: 60px; border: 1px solid #ddd;">
                                                @else
                                                    <span class="text-muted">No signature</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">No signed contracts</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection