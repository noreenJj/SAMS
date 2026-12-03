@extends('layouts.app')

@section('title', 'B2B Matches')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">B2B</span> — Find Partners</h4>
        <div class="heading-elements">
            <span class="label label-{{ $tier == 'BASIC' ? 'default' : ($tier == 'PREMIUM' ? 'warning' : 'success') }}">
                <i class="icon-crown"></i> {{ ucfirst(strtolower($tier)) }} Plan
            </span>
        </div>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('fail'))
        <div class="alert alert-danger">{{ session('fail') }}</div>
    @endif

    {{-- BASIC Plan Upsell --}}
    @if($tier == 'BASIC')
        <div class="alert alert-warning alert-styled-left alert-arrow-left">
            <h5><i class="icon-trophy"></i> You're on FREE Plan</h5>
            <p class="no-margin">
                Unlock <strong>ALL matches</strong>, <strong>contact details</strong>, and <strong>10 meeting requests/month</strong> 
                for only <strong>TZS 50,000/year</strong>.
                <a href="{{ route('exhibitor.b2b.pricing') }}" class="btn btn-sm btn-warning" style="margin-left: 10px;">
                    <i class="icon-arrow-up"></i> Upgrade Now
                </a>
            </p>
        </div>
    @endif

    {{-- Filters --}}
    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title"><i class="icon-search4"></i> Search & Filter</h5>
            <div class="heading-elements">
                @if($canExport)
                    <a href="{{ route('exhibitor.b2b.export-matches') }}" class="btn btn-sm btn-success">
                        <i class="icon-file-excel"></i> Export CSV
                    </a>
                @else
                    <button class="btn btn-sm btn-default" onclick="alert('Export CSV available on Premium+ plans. Upgrade to unlock.')">
                        <i class="icon-lock2"></i> Export CSV (Premium)
                    </button>
                @endif
                <a href="{{ route('exhibitor.b2b.dashboard') }}" class="btn btn-sm btn-default">
                    <i class="icon-arrow-left13"></i> Back
                </a>
            </div>
        </div>
        <div class="panel-body">
            <form method="GET" action="{{ route('exhibitor.b2b.matches') }}" class="form-inline">
                <input type="text" name="search" class="form-control" placeholder="Company name..." value="{{ request('search') }}">
                <input type="text" name="country" class="form-control" placeholder="Country..." value="{{ request('country') }}">
                <select name="sector_id" class="form-control">
                    <option value="">All Sectors</option>
                    @foreach($mySectorsList as $sector)
                        <option value="{{ $sector->sectorID }}" {{ request('sector_id') == $sector->sectorID ? 'selected' : '' }}>
                            {{ $sector->sectorName }}
                        </option>
                    @endforeach
                </select>
                <select name="min_score" class="form-control">
                    <option value="">All Scores</option>
                    <option value="80" {{ request('min_score') == 80 ? 'selected' : '' }}>Excellent (80+)</option>
                    <option value="60" {{ request('min_score') == 60 ? 'selected' : '' }}>Good (60+)</option>
                    <option value="40" {{ request('min_score') == 40 ? 'selected' : '' }}>Fair (40+)</option>
                </select>
                <button type="submit" class="btn btn-primary"><i class="icon-search4"></i> Search</button>
                <a href="{{ route('exhibitor.b2b.matches') }}" class="btn btn-default">Reset</a>
            </form>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row">
        <div class="col-md-3">
            <div class="panel panel-flat bg-blue-400">
                <div class="panel-body text-center">
                    <h3 class="no-margin text-white">{{ number_format($total) }}</h3>
                    <p class="no-margin text-white">Total Matches</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body text-center">
                    <h3 class="no-margin text-white">{{ number_format($stats['excellent']) }}</h3>
                    <p class="no-margin text-white">Excellent</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-info-400">
                <div class="panel-body text-center">
                    <h3 class="no-margin text-white">{{ number_format($stats['good']) }}</h3>
                    <p class="no-margin text-white">Good</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body text-center">
                    <h3 class="no-margin text-white">{{ number_format($stats['fair']) }}</h3>
                    <p class="no-margin text-white">Fair</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Matches Table --}}
    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Matches ({{ $total }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Company</th>
                        <th>Match Score</th>
                        <th>Country</th>
                        <th>Institution</th>
                        <th>Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($matches as $index => $match)
                        <tr>
                            <td>{{ ($page - 1) * $perPage + $index + 1 }}</td>
                            <td>
                                <strong>{{ $match->companyName }}</strong>
                                @if($match->is_featured ?? false)
                                    <span class="label label-warning"><i class="icon-star-full2"></i> FEATURED</span>
                                @endif
                                @if($match->country)
                                    <br><small class="text-muted"><i class="icon-location4"></i> {{ $match->country }}</small>
                                @endif
                            </td>
                            <td>
                                @if($match->match_level == 'EXCELLENT')
                                    <span class="label label-success">{{ $match->score }}% Excellent</span>
                                @elseif($match->match_level == 'GOOD')
                                    <span class="label label-info">{{ $match->score }}% Good</span>
                                @elseif($match->match_level == 'FAIR')
                                    <span class="label label-warning">{{ $match->score }}% Fair</span>
                                @else
                                    <span class="label label-default">{{ $match->score }}%</span>
                                @endif
                            </td>
                            <td>{{ $match->country ?? '-' }}</td>
                            <td>
                                @if($match->institution_type == 'PUBLIC')
                                    <span class="label label-info">Public</span>
                                @elseif($match->institution_type == 'PRIVATE')
                                    <span class="label label-success">Private</span>
                                @elseif($match->institution_type == 'JOINT_VENTURE')
                                    <span class="label label-warning">Joint Venture</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($showContact)
                                    @if($match->companyEmail)
                                        <a href="mailto:{{ $match->companyEmail }}" class="text-primary">
                                            <i class="icon-envelop"></i> {{ $match->companyEmail }}
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                @else
                                    <button class="btn btn-xs btn-default" onclick="showUpgradeModal()">
                                        <i class="icon-lock2"></i> Locked
                                    </button>
                                @endif
                            </td>
                            <td>
                                @if($showContact)
                                    <button class="btn btn-xs btn-primary" onclick="requestMeeting('{{ $match->companyID }}', '{{ addslashes($match->companyName) }}')">
                                        <i class="icon-bubbles4"></i> Request Meeting
                                    </button>
                                @else
                                    <button class="btn btn-xs btn-default" onclick="showUpgradeModal()">
                                        <i class="icon-lock2"></i> Upgrade
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                <i class="icon-info22"></i> No matches found. Try adjusting filters or adding more sectors.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Limited Matches Notice (Basic Plan) --}}
        @if($isLimited)
            <div class="panel-body">
                <div class="alert alert-warning text-center">
                    <h4><i class="icon-lock2"></i> You're seeing only {{ $limits['max_matches_shown'] }} of {{ $totalHidden + $limits['max_matches_shown'] }} matches</h4>
                    <p><strong>{{ $totalHidden }} more potential partners</strong> are hidden from you.</p>
                    <a href="{{ route('exhibitor.b2b.pricing') }}" class="btn btn-warning btn-lg">
                        <i class="icon-arrow-up"></i> Upgrade to Premium — See All Matches
                    </a>
                </div>
            </div>
        @endif

        {{-- Pagination --}}
        @if($total > $perPage)
            <div class="panel-body text-center">
                @php
                    $totalPages = ceil($total / $perPage);
                @endphp
                <ul class="pagination">
                    @if($page > 1)
                        <li><a href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}">« Prev</a></li>
                    @endif
                    @for($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++)
                        <li class="{{ $i == $page ? 'active' : '' }}">
                            <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}">{{ $i }}</a>
                        </li>
                    @endfor
                    @if($page < $totalPages)
                        <li><a href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}">Next »</a></li>
                    @endif
                </ul>
            </div>
        @endif
    </div>
</div>

{{-- Upgrade Modal --}}
<div id="upgradeModal" class="modal fade" aria-modal="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h5 class="modal-title"><i class="icon-lock2"></i> Premium Feature</h5>
            </div>
            <div class="modal-body text-center">
                <i class="icon-trophy icon-4x text-warning-400"></i>
                <h3>Unlock Contact Details</h3>
                <p>Upgrade to <strong>Premium</strong> (TZS 50,000/year) to:</p>
                <ul class="text-left" style="display: inline-block;">
                    <li>✅ See ALL match contact details (email, phone)</li>
                    <li>✅ View unlimited matches</li>
                    <li>✅ Send up to 10 meeting requests/month</li>
                    <li>✅ Export matches to CSV</li>
                    <li>✅ Advanced analytics dashboard</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a href="{{ route('exhibitor.b2b.pricing') }}" class="btn btn-warning">
                    <i class="icon-arrow-up"></i> View Plans & Upgrade
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Meeting Modal --}}
<div id="meetingModal" class="modal fade" aria-modal="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h5 class="modal-title"><i class="icon-bubbles4"></i> Request Meeting</h5>
            </div>
            <form method="POST" action="{{ route('exhibitor.b2b.request-meeting') }}">
                @csrf
                <input type="hidden" name="target_company_id" id="targetCompanyId">
                <div class="modal-body">
                    <p>Request meeting with: <strong id="targetCompanyName"></strong></p>
                    <div class="form-group">
                        <label>Message <span class="text-danger">*</span></label>
                        <textarea name="message" class="form-control" rows="4" required placeholder="Hi, I'd like to discuss potential partnership opportunities..."></textarea>
                    </div>
                    <small class="text-muted">You have {{ $limits['max_meetings_per_month'] }} meeting requests per month.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="icon-paperplane"></i> Send Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showUpgradeModal() {
    $('#upgradeModal').modal('show');
}

function requestMeeting(companyId, companyName) {
    document.getElementById('targetCompanyId').value = companyId;
    document.getElementById('targetCompanyName').textContent = companyName;
    $('#meetingModal').modal('show');
}
</script>
@endsection