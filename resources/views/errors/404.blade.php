@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
<div class="content-wrapper">
    <div class="content">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-exclamation-triangle text-warning" style="font-size: 80px;"></i>
                        </div>
                        <h1 class="display-1 font-weight-bold text-primary">404</h1>
                        <h2 class="mb-3">Page Not Found</h2>
                        <p class="text-muted mb-4">
                            The page you are looking for might have been removed,
                            had its name changed, or is temporarily unavailable.
                        </p>
                        <div class="mt-4">
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                                <i class="fas fa-home"></i> Go to Dashboard
                            </a>
                            <a href="{{ url()->previous() }}" class="btn btn-secondary ml-2">
                                <i class="fas fa-arrow-left"></i> Go Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection