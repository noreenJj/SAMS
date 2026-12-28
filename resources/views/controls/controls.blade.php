<x-app-layout>
    <title>{{ env('APP_NAME') }} | User Roles</title>
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('roles.index') }}"><i class="icon-accessibility position-left"></i> USER ROLES</a></li>
                <li class="active">View all user roles</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    <div class="content">
        <div class="panel panel-white">
            <div class="panel-body">
                <span class="text-danger">@error('role_name') {{ $message }} @enderror</span>

                <div class="roles-toolbar form-group">
                    <div>
                        <h4 class="roles-title">Registered user roles</h4>
                        <p class="text-muted roles-subtitle">Search updates the list as you type.</p>
                    </div>
                    @can('manage-roles')
                        <a href="{{ route('roles.create') }}" class="btn btn-primary">
                            Add Role <i class="icon-add-to-list"></i>
                        </a>
                    @endcan
                </div>

                <table class="table sams-table" id="rolesTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Role name</th>
                            <th>Permissions</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td class="text-semibold">{{ $item->name }}</td>
                                <td>{{ (int) ($item->permissions_count ?? 0) }}</td>
                                <td class="text-center">
                                    <ul class="icons-list">
                                        <li class="dropdown">
                                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-label="Actions" title="Actions">
                                                <i class="icon-menu9"></i>
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-right">
                                                <li>
                                                    <a href="{{ route('roles.show', ['role' => $item->id]) }}">
                                                        <i class="icon-plus2"></i> Assign Permission
                                                    </a>
                                                </li>
                                                @if ($item->name !== 'Super Admin')
                                                    @can('delete-roles')
                                                        <li>
                                                            <a data-toggle="modal" data-target="#delete_role{{ $item->id }}" class="text-danger">
                                                                <i class="icon-bin"></i> Delete
                                                            </a>
                                                        </li>
                                                    @endcan
                                                @endif
                                            </ul>
                                        </li>
                                    </ul>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No roles registered yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @foreach ($roles as $item)
        @if ($item->name !== 'Super Admin')
            <div id="delete_role{{ $item->id }}" class="modal fade" aria-modal="true">
                <div class="modal-dialog modal-md">
                    <div class="modal-content">
                        <div class="modal-header bg-danger">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h5 class="modal-title">Delete role {{ $item->name }}?</h5>
                        </div>
                        <div class="modal-body">
                            <p>This removes the role and its permission assignments. Users currently on this role will lose it.</p>
                            <form action="{{ route('roles.destroy', ['role' => $item->id]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <div class="text-right">
                                    <button type="button" data-dismiss="modal" class="btn btn-default">Close</button>
                                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
</x-app-layout>

<style>
    .content {
        padding-bottom: 72px;
    }
    .roles-toolbar {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 16px;
    }
    .roles-title {
        margin: 0 0 4px;
        font-weight: 600;
    }
    .roles-subtitle {
        margin: 0;
    }
    @media (max-width: 767px) {
        .roles-toolbar {
            flex-direction: column;
        }
        .roles-toolbar .btn {
            width: 100%;
        }
    }
</style>
