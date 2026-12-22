@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4>New Withholding Tax Rule</h4>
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

                    <form method="POST" action="{{ route('wht.store') }}">
                        @csrf

                        <div class="form-group">
                            <label>Rule Name <span class="text-danger">*</span></label>
                            <select name="name" class="form-control" required>
                                <option value="">-- Select Rule Type --</option>
                                @foreach(\App\Helpers\SAC\WhtRuleTypes::all() as $key => $label)
                                    <option value="{{ $label }}" {{ old('name') == $label ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Choose the type of WHT rule</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Client Type</label>
                                    <select name="client_type" class="form-control">
                                        <option value="">-- Select --</option>
                                        @foreach(\App\Helpers\SAC\WhtRuleTypes::clientTypes() as $key => $label)
                                            <option value="{{ $key }}" {{ old('client_type') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Client Category</label>
                                    <select name="client_category" class="form-control">
                                        <option value="">-- Select --</option>
                                        @foreach(\App\Helpers\SAC\WhtRuleTypes::clientCategories() as $key => $label)
                                            <option value="{{ $key }}" {{ old('client_category') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>WHT Type <span class="text-danger">*</span></label>
                                    <select name="wht_type" class="form-control" required>
                                        <option value="PERCENTAGE" {{ old('wht_type') == 'PERCENTAGE' ? 'selected' : '' }}>Percentage</option>
                                        <option value="FIXED" {{ old('wht_type') == 'FIXED' ? 'selected' : '' }}>Fixed Amount</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>WHT Rate (%)</label>
                                    <input type="number" name="wht_rate" class="form-control" value="{{ old('wht_rate', 0) }}" step="0.01" min="0" max="100">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>WHT Fixed Amount (TZS)</label>
                                    <input type="number" name="wht_fixed_amount" class="form-control" value="{{ old('wht_fixed_amount', 0) }}" step="0.01" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Applies To <span class="text-danger">*</span></label>
                                    <select name="applies_to" class="form-control" required>
                                        @foreach(\App\Helpers\SAC\WhtRuleTypes::appliesTo() as $key => $label)
                                            <option value="{{ $key }}" {{ old('applies_to', 'ALL') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Create WHT Rule</button>
                            <a href="{{ route('wht.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection