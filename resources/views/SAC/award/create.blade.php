
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4>New Award</h4>
                </div>

                <div class="card-body">
                    {{-- Success message --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">
            &times;
        </button>
    </div>
@endif

{{-- Failure message --}}
@if(session('fail'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('fail') }}
        <button type="button" class="close" data-dismiss="alert">
            &times;
        </button>
    </div>
@endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('award.store') }}"
                          enctype="multipart/form-data">
                        @csrf

                        {{-- Company --}}
                        <div class="form-group">
                            <label>Company <span class="text-danger">*</span></label>
                            <select name="companyID" class="form-control" required>
                                <option value="">-- Select Company --</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->companyID }}"
                                        {{ old('companyID') == $company->companyID ? 'selected' : '' }}>
                                        {{ $company->companyName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Exhibition Year --}}
                        <div class="form-group">
                            <label>Exhibition Year <span class="text-danger">*</span></label>
                            <select name="exhibition_year" class="form-control" required>
                                <option value="">-- Select Exhibition Year --</option>

                                @for($year = date('Y'); $year >= 2000; $year--)
                                    <option value="{{ $year }}"
                                        {{ old('exhibition_year', date('Y')) == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        {{-- Award Name --}}
                        
<div class="form-group">
    <label for="award_category_id">Award Category <span class="text-danger">*</span></label>

    <select name="award_category_id"
            id="award_category_id"
            class="form-control @error('award_category_id') is-invalid @enderror"
            required>

        <option value="">-- Select Award Category --</option>

        @foreach($categories as $category)
            <option value="{{ $category->award_category_id }}"
                {{ old('award_category_id') == $category->award_category_id ? 'selected' : '' }}>
                {{ $category->category_name }}
            </option>
        @endforeach

    </select>

    @error('award_category_id')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>


                        {{-- Award Position --}}
                        <div class="form-group">
                            <label>Award Position <span class="text-danger">*</span></label>
                            <select name="award_position" class="form-control" required>
                                <option value="">-- Select Position --</option>

                                @foreach(['1st Winner', '2nd Winner', '3rd Winner', 'Certificate of Participation'] as $position)
                                    <option value="{{ $position }}"
                                        {{ old('award_position') == $position ? 'selected' : '' }}>
                                        {{ $position }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Description --}}
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="award_description"
                                      class="form-control"
                                      rows="3">{{ old('award_description') }}</textarea>
                        </div>

                        {{-- Certificate --}}
                        <div class="form-group">
                            <label>Certificate Template (PDF, JPG, PNG)</label>
                            <input type="file" name="certificate_file"
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   class="form-control">

                            <small class="text-muted">
                                This template will be used to generate certificates
                                with the company name automatically filled in.
                            </small>
                        </div>

                        {{-- Award Photo --}}
                        <div class="form-group">
                            <label>Award Photo (JPG, PNG)</label>
                            <input type="file" name="award_photo"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png">
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                Create Award
                            </button>

                            <a href="{{ route('award.index') }}"
                               class="btn btn-secondary">Cancel</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
