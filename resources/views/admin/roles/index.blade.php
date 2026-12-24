@extends('layouts.admin')

@section('title', 'Roles & Permissions')

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item">Roles & Permissions</div>
    </div>
@endsection

@section('main-content')
    <div class="card">
        <div class="card-header">
            <h4>Roles Management</h4>
            <div class="card-header-action">
                @can('roles.manage')
                    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create New Role
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-body">
            @if ($roles->count())
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Role Name</th>
                                <th>Type</th>
                                <th>Assigned Users</th>
                                <th>Assigned Permissions</th>
                                <th>Created Date</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $role)
                                @php
                                    $isSystem = in_array($role->name, ['super-admin', 'admin'], true);
                                @endphp
                                <tr>
                                    <td>
                                        <div class="font-weight-bold text-dark text-capitalize">
                                            {{ str_replace('-', ' ', $role->name) }}
                                        </div>
                                        <span class="text-muted small"><code>{{ $role->name }}</code></span>
                                    </td>
                                    <td>
                                        @if ($role->name === 'super-admin')
                                            <span class="badge badge-primary">System Role</span>
                                        @elseif ($role->name === 'admin' || $role->name === 'staff' || $role->name === 'support-agent')
                                            <span class="badge badge-info">Default Role</span>
                                        @else
                                            <span class="badge badge-light border">Custom Role</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-light border">
                                            <i class="fas fa-users text-primary mr-1"></i> {{ $role->users_count }} user(s)
                                        </span>
                                    </td>
                                    <td>
                                        @if ($role->name === 'super-admin')
                                            <span class="badge badge-success">
                                                <i class="fas fa-shield-alt mr-1"></i> Full Unrestricted Access (All)
                                            </span>
                                        @else
                                            <span class="badge badge-warning">
                                                <i class="fas fa-key mr-1"></i> {{ $role->permissions_count }} permission(s)
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $role->created_at ? $role->created_at->format('M d, Y') : 'System' }}
                                    </td>
                                    <td class="text-right">
                                        @can('roles.manage')
                                            @if ($role->name !== 'super-admin')
                                                <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-outline-primary mr-1" title="Edit Role & Permissions">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                            @endif

                                            @if (!$isSystem)
                                                <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this role?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Role" {{ $role->users_count > 0 ? 'disabled' : '' }}>
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $roles->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <p class="text-muted">No roles found.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
