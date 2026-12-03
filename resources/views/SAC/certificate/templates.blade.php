@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Certificate Templates</h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('fail'))
                        <div class="alert alert-danger">{{ session('fail') }}</div>
                    @endif

                    <form method="POST" action="{{ route('certificate.upload') }}" enctype="multipart/form-data" class="mb-4">
                        @csrf
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" name="template_name" class="form-control" placeholder="Template Name" required>
                            </div>
                            <div class="col-md-2">
                                <select name="certificate_type" class="form-control" required>
                                    <option value="">Type</option>
                                    <option value="PARTICIPATION">Participation</option>
                                    <option value="WINNER">Winner</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="exhibition_year" class="form-control" value="{{ date('Y') }}" required>
                            </div>
                            <div class="col-md-3">
                                <input type="file" name="template_file" class="form-control" required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">Upload</button>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Year</th>
                                    <th>Active</th>
                                    <th>Uploaded</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($templates as $template)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $template->template_name }}</td>
                                        <td>{{ $template->certificate_type }}</td>
                                        <td>{{ $template->exhibition_year }}</td>
                                        <td>
                                            @if($template->is_active)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $template->created_at->format('d M Y') }}</td>
                                        <td>
                                            <a href="{{ route('certificate.preview', $template->getKey()) }}" target="_blank" class="btn btn-sm btn-info">
                                                <i class="icon-file-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No templates found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $templates->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection