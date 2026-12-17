@extends('layouts.app')

@section('title', 'SAC Search')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Search</h4>
        <ul class="breadcrumb breadcrumb-caret position-right">
            <li><a href="/home">Home</a></li>
            <li><a href="#">SAC</a></li>
            <li class="active">Search</li>
        </ul>
    </div>
</div>

<div class="content">
    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Search Exhibitors, Booths, Pavilions</h5>
        </div>
        <div class="panel-body">
            <form method="GET" action="{{ route('map.search') }}">
                <div class="input-group">
                    <input type="text" name="q" class="form-control" placeholder="Search by company name, booth no, or pavilion name..." value="{{ $query }}" required minlength="2">
                    <span class="input-group-btn">
                        <button type="submit" class="btn btn-primary"><i class="icon-search4"></i> Search</button>
                    </span>
                </div>
            </form>
        </div>
    </div>

    @if(strlen($query) >= 2)
        <div class="panel panel-flat">
            <div class="panel-heading">
                <h5 class="panel-title">Results for "{{ $query }}" ({{ $results->count() }} found)</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Type</th>
                            <th>Name</th>
                            <th>Company / Details</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($results as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if($item->type == 'BOOTH')
                                        <span class="label label-primary">Booth</span>
                                    @elseif($item->type == 'PAVILION')
                                        <span class="label label-warning">Pavilion</span>
                                    @else
                                        <span class="label label-info">Company</span>
                                    @endif
                                </td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->company ?? '-' }}</td>
                                <td>{{ $item->status ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">No results found for "{{ $query }}"</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            <i class="icon-info22"></i> Enter at least 2 characters to search.
        </div>
    @endif
</div>
@endsection