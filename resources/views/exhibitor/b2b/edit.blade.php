@extends('layouts.app')

@section('title', 'Edit B2B Profile')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">B2B</span> — Edit Profile</h4>
    </div>
</div>

<div class="content">
    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('exhibitor.b2b.update') }}">
        @csrf

        <div class="row">
            <div class="col-md-8">
                <div class="panel panel-flat">
                    <div class="panel-heading">
                        <h5 class="panel-title">Company Profile</h5>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Country</label>
                                    <input type="text" name="country" class="form-control" value="{{ old('country', $company->country) }}" placeholder="e.g., Tanzania, Kenya, China">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Region</label>
                                    <input type="text" class="form-control" value="{{ $company->region ?? '' }}" disabled>
                                    <small class="text-muted">Inabadilishwa kwenye company profile</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Council (Halmashauri)</label>
                                    <input type="text" name="council" class="form-control" value="{{ old('council', $company->council) }}" placeholder="e.g., Kinondoni, Ilala">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Institution Type</label>
                                    <select name="institution_type" class="form-control">
                                        <option value="">-- Select --</option>
                                        <option value="PUBLIC" {{ old('institution_type', $company->institution_type) == 'PUBLIC' ? 'selected' : '' }}>Public (Taasisi ya Umma)</option>
                                        <option value="PRIVATE" {{ old('institution_type', $company->institution_type) == 'PRIVATE' ? 'selected' : '' }}>Private (Taasisi Binafsi)</option>
                                        <option value="JOINT_VENTURE" {{ old('institution_type', $company->institution_type) == 'JOINT_VENTURE' ? 'selected' : '' }}>Joint Venture</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel panel-flat">
                    <div class="panel-heading">
                        <h5 class="panel-title">B2B Sectors</h5>
                    </div>
                    <div class="panel-body">
                        <p class="text-muted">
                            <i class="icon-info22"></i> 
                            {!! __('b2b.sectors_hint') !!}
                            Sector ya kwanza unayochagua itakuwa <strong>Primary sector</strong> yako.
                        </p>

                        <div class="row">
                            @foreach($sectors as $sector)
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="sector_ids[]" value="{{ $sector->sectorID }}"
                                                {{ $selectedSectors->contains('sectorID', $sector->sectorID) ? 'checked' : '' }}>
                                            {{ $sector->sectorName }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="text-right">
                    <a href="{{ route('exhibitor.b2b.dashboard') }}" class="btn btn-default">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="icon-checkmark3"></i> Save Profile</button>
                </div>
            </div>

            <div class="col-md-4">
                <div class="panel panel-flat bg-info-400">
                    <div class="panel-body">
                        <h5 class="text-white"><i class="icon-lightbulb"></i> Kwa Nini B2B?</h5>
                        <ul class="text-white" style="padding-left: 20px;">
                            <li>Pata B2B partners wanaofaa</li>
                            <li>Network na companies nyingine</li>
                            <li>{{ __('b2b.grow_your_business') }}</li>
                            <li>Pata machapisho ya fursa</li>
                        </ul>
                    </div>
                </div>

                <div class="panel panel-flat">
                    <div class="panel-body">
                        <h6 class="text-semibold">Sectors zilizochaguliwa:</h6>
                        <p id="selected-count" class="text-muted">0 / 5</p>
                        <div id="selected-list">
                            <p class="text-muted">{{ __('b2b.choose_sectors') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var checkboxes = document.querySelectorAll('input[name="sector_ids[]"]');
    var countEl = document.getElementById('selected-count');
    var listEl = document.getElementById('selected-list');

    function updateCount() {
        var checked = document.querySelectorAll('input[name="sector_ids[]"]:checked');
        countEl.textContent = checked.length + ' / 5';

        if (checked.length > 5) {
            countEl.style.color = 'red';
        } else {
            countEl.style.color = '';
        }

        // Update list
        if (checked.length === 0) {
            listEl.innerHTML = '<p class="text-muted">{{ __('b2b.choose_sectors') }}</p>';
        } else {
            var html = '';
            checked.forEach(function(cb, idx) {
                var label = cb.parentElement.textContent.trim();
                html += '<span class="label ' + (idx === 0 ? 'label-warning' : 'label-default') + '" style="display: block; margin-bottom: 5px;">' 
                    + (idx === 0 ? '⭐ ' : '') + label + '</span>';
            });
            listEl.innerHTML = html;
        }
    }

    checkboxes.forEach(function(cb) {
        cb.addEventListener('change', updateCount);
    });

    updateCount();
});
</script>
@endsection