<x-app-layout>
    <title>{{ env('APP_NAME') }} | Users</title>
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('users.index') }}"><i class="icon-users2 position-left"></i>Users</a></li>
                <li class="active">View all users</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    <div class="content">
        <div class="panel panel-white">
            <div class="panel-body">
                <div class="users-toolbar form-group">
                    <div>
                        <h4 class="users-title">List of system users</h4>
                        <p class="text-muted users-subtitle">Search updates the list as you type. Filter by internal staff or external exhibitors.</p>
                    </div>
                    @can('create-users')
                        <a href="{{ route('users.create') }}" class="btn btn-primary">
                            Register new user <i class="icon-user-plus"></i>
                        </a>
                    @endcan
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form id="userFilter" method="GET" action="{{ route('users.index') }}">
                    <div class="users-filter-row form-group">
                        <div class="users-search">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="icon-search4"></i></span>
                                <input type="search" name="q" value="{{ $search }}" class="form-control"
                                    placeholder="Search name, email, phone, or role" autocomplete="off">
                            </div>
                        </div>
                        <div class="users-type-filter">
                            <select name="user_type" class="form-control" aria-label="Filter by user type">
                                <option value="">All users</option>
                                <option value="1" {{ $userType === '1' ? 'selected' : '' }}>Internal users</option>
                                <option value="2" {{ $userType === '2' ? 'selected' : '' }}>External users</option>
                            </select>
                        </div>
                        @if ($search !== '' || $userType !== '')
                            <a href="{{ route('users.index') }}" class="btn btn-default">Clear</a>
                        @endif
                    </div>
                </form>

                <table class="table sams-table" id="usersTable">
                    <thead>
                        <tr>
                            <th>User name</th>
                            <th>Phone number</th>
                            <th>Email</th>
                            <th>User type</th>
                            <th>User role</th>
                            <th>Account status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $key => $item)
                            @php
                                $fullName = trim($item->first_name.' '.$item->middle_name.' '.$item->last_name);
                                $isInternal = (string) $item->account_type === '1';
                                $isExternal = (string) $item->account_type === '2';
                            @endphp
                            <tr>
                                <td class="text-semibold">{{ $fullName }}</td>
                                <td>
                                    @if ($item->phone_number)
                                        <a href="tel:{{ $item->phone_number }}">{{ trim(strrev(chunk_split(strrev($item->phone_number), 3, ' '))) }}</a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td><a href="mailto:{{ $item->email }}">{{ $item->email }}</a></td>
                                <td>
                                    @if ($isInternal)
                                        <span class="label label-primary label-block">Internal</span>
                                    @elseif ($isExternal)
                                        <span class="label label-info label-block">External</span>
                                    @else
                                        <span class="label label-default label-block">Unknown</span>
                                    @endif
                                </td>
                                <td>{{ $item->role_name ?: '—' }}</td>
                                <td>
                                    @if ((string) $item->account_status === '1')
                                        <span class="label label-success label-block" title="Active account">Active</span>
                                    @elseif ((string) $item->account_status === '0')
                                        <span class="label label-danger label-block" title="Suspended account">Suspended</span>
                                    @elseif ((string) $item->account_status === '2')
                                        <span class="label label-default label-block" title="Unverified account">Unverified</span>
                                    @else
                                        <span class="label label-default label-block">Unknown</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <ul class="icons-list">
                                        <li class="dropdown">
                                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-label="Actions" title="Actions">
                                                <i class="icon-menu9"></i>
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-right">
                                                @can('update-users')
                                                    <li>
                                                        <a data-toggle="modal" data-target="#editUser{{ $item->id }}" class="text-primary">
                                                            <i class="icon-pencil7"></i> Edit account
                                                        </a>
                                                    </li>
                                                @endcan
                                                @can('resert-password')
                                                    <li>
                                                        <a data-toggle="modal" data-target="#ResertPassword{{ $item->user_uuid }}" class="text-primary">
                                                            <i class="icon-envelop2"></i> Reset password
                                                        </a>
                                                    </li>
                                                @endcan
                                                @if ($isExternal && $item->myCompany != null)
                                                    @can('view-company')
                                                        <li>
                                                            <a href="{{ route('companies.edit', ['company' => $item->myCompany]) }}" class="text-primary">
                                                                <i class="icon-office"></i> View company
                                                            </a>
                                                        </li>
                                                    @endcan
                                                @endif
                                                @can('delete-users')
                                                    <li>
                                                        <a data-toggle="modal" data-target="#delete_user{{ $item->user_uuid }}" class="text-danger">
                                                            <i class="icon-cross2"></i> Suspend account
                                                        </a>
                                                    </li>
                                                @endcan
                                            </ul>
                                        </li>
                                    </ul>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No users match the current search or filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="text-right form-group">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>

    @foreach ($users as $item)
        @php
            $fullName = trim($item->first_name.' '.$item->last_name);
            $isExternal = (string) $item->account_type === '2';
        @endphp

        <div id="editUser{{ $item->id }}" class="modal fade" aria-modal="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h5 class="modal-title">Update {{ $fullName }}</h5>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('users.update', ['user' => $item->id]) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>First name <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" class="form-control" value="{{ $item->first_name }}" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Middle name</label>
                                    <input type="text" name="middle_name" class="form-control" value="{{ $item->middle_name }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Last name <span class="text-danger">*</span></label>
                                    <input type="text" name="last_name" class="form-control" value="{{ $item->last_name }}" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Phone number <span class="text-danger">*</span></label>
                                    <input type="text" name="phone_number" class="form-control" value="{{ $item->phone_number }}" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" value="{{ $item->email }}" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>User type</label>
                                    <input type="text" class="form-control" value="{{ $isExternal ? 'External user (Exhibitor)' : 'Internal user (TanTrade staff)' }}" readonly>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>User role <span class="text-danger">*</span></label>
                                    <select name="role_name" class="form-control" required>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}" {{ (string) $item->role === (string) $role->id ? 'selected' : '' }}>
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Account status <span class="text-danger">*</span></label>
                                    <select name="account_status" class="form-control" required>
                                        <option value="1" {{ (string) $item->account_status === '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ (string) $item->account_status === '0' ? 'selected' : '' }}>Suspended</option>
                                        <option value="2" {{ (string) $item->account_status === '2' ? 'selected' : '' }}>Unverified</option>
                                    </select>
                                </div>
                            </div>
                            @if ($isExternal)
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Linked company</label>
                                        <input type="text" class="form-control" readonly
                                            value="{{ $item->companyName ? $item->companyName.($item->registrationID ? ' ('.$item->registrationID.')' : '') : 'No company linked' }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Map user to company (optional)</label>
                                        <input type="text" name="TSRN" class="form-control" placeholder="Enter TSRN, for example T-025-200-637"
                                            value="{{ $item->registrationID }}">
                                    </div>
                                </div>
                            @endif
                            <div class="text-right">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="delete_user{{ $item->user_uuid }}" class="modal fade" aria-modal="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header bg-danger">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h5 class="modal-title">Suspend {{ $fullName }}?</h5>
                    </div>
                    <div class="modal-body">
                        <p>This account will not be able to sign in until it is activated again.</p>
                        <form action="{{ route('users.destroy', ['user' => $item->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="text-right">
                                <button type="button" data-dismiss="modal" class="btn btn-default">Close</button>
                                <button type="submit" class="btn btn-danger">Yes, suspend</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="ResertPassword{{ $item->user_uuid }}" class="modal fade" aria-modal="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h5 class="modal-title">Reset password for {{ $item->first_name }}</h5>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('resert_password.update', ['resert_password' => $item->id]) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="form-group">
                                <label>User email</label>
                                <input type="text" class="form-control" readonly value="{{ $item->email }}">
                            </div>
                            <div class="form-group">
                                <label>New password</label>
                                <input type="text" name="new_password" class="form-control" readonly value="12345{{ $item->id }}">
                            </div>
                            <div class="text-right">
                                <button type="button" data-dismiss="modal" class="btn btn-default">Close</button>
                                <button type="submit" class="btn btn-primary">Yes, reset</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</x-app-layout>

<style>
    .users-toolbar {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .users-title {
        margin: 0 0 4px;
        font-weight: 600;
    }
    .users-subtitle {
        margin: 0;
    }
    .users-filter-row {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .users-search {
        flex: 1 1 280px;
    }
    .users-type-filter {
        flex: 0 0 220px;
    }
    .users-filter-row .form-control,
    .users-filter-row .input-group-addon,
    .users-filter-row .btn {
        height: 36px;
    }
    #usersTable .label-block {
        display: inline-block;
        min-width: 84px;
    }
</style>

<script>
    (function () {
        var form = document.getElementById('userFilter');
        if (!form) {
            return;
        }
        var search = form.querySelector('[name="q"]');
        var type = form.querySelector('[name="user_type"]');
        var timer = null;

        function submitNow() {
            form.submit();
        }

        type.addEventListener('change', submitNow);
        search.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(submitNow, 350);
        });

        if (search.value) {
            search.focus();
            var length = search.value.length;
            if (search.setSelectionRange) {
                search.setSelectionRange(length, length);
            }
        }
    })();
</script>
