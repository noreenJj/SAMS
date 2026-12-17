
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-12">
            <h4>Award Category Management</h4>
            <p class="text-muted">
                Add, update and manage award categories.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                &times;
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                &times;
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        {{-- Add / Edit Form --}}
        <div class="col-md-4">
            <div class="card">

                <div class="card-header">
                    <strong>
                        {{ isset($category) ? 'Update Award Category' : 'Add New Award Category' }}
                    </strong>
                </div>

                <div class="card-body">

                    <form method="POST"
                        action="{{ isset($category)
                            ? route('sac.award-categories.update', $category->award_category_id)
                            : route('sac.award-categories.store') }}">

                        @csrf

                        @if(isset($category))
                            @method('PUT')
                        @endif

                        <div class="form-group">
                            <label for="category_name">Category Name</label>

                            <input
                                type="text"
                                name="category_name"
                                id="category_name"
                                class="form-control @error('category_name') is-invalid @enderror"
                                placeholder="Enter award category name"
                                value="{{ old('category_name', isset($category) ? $category->category_name : '') }}"
                                required
                            >

                            @error('category_name')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            {{ isset($category) ? 'Update Category' : 'Save Category' }}
                        </button>

                        @if(isset($category))
                            <a href="{{ route('sac.award-categories.index') }}"
                               class="btn btn-secondary">
                                Cancel
                            </a>
                        @endif

                    </form>

                </div>
            </div>
        </div>

        {{-- Award Categories Table --}}
        <div class="col-md-8">
            <div class="card">

                <div class="card-header">
                    <strong>Existing Award Categories</strong>

                    <span class="badge badge-info float-right">
                        {{ $categories->count() }} Categories
                    </span>
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="10%">S/N</th>
                                <th>Category Name</th>
                                <th width="30%">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($categories as $key => $item)

                                <tr>
                                    <td>{{ $key + 1 }}</td>

                                    <td>{{ $item->category_name }}</td>

                                    <td>
                                        <a href="{{ route('sac.award-categories.edit', $item->award_category_id) }}"
                                           class="btn btn-sm btn-info">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>

                                        <form
                                            action="{{ route('sac.award-categories.destroy', $item->award_category_id) }}"
                                            method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Are you sure you want to delete this award category?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>

                                        </form>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3" class="text-center">
                                        No award categories found.
                                    </td>
                                </tr>

                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection
