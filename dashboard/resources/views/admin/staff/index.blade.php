@extends('layouts.admin')

@section('title', 'Staff Management')

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item">Staff Management</div>
    </div>
@endsection

@section('main-content')
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.staff.index') }}">
                <div class="row align-items-center">
                    <div class="col-12 col-md-4 mb-2 mb-md-0">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search staff by name, email or phone..." value="{{ $filters['search'] ?? '' }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 mb-2 mb-md-0">
                        <select name="role" class="form-control select2" onchange="this.form.submit()">
                            <option value="">All Roles</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}" {{ ($filters['role'] ?? '') === $role->name ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('-', ' ', $role->name)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3 mb-2 mb-md-0">
                        <select name="is_approved" class="form-control" onchange="this.form.submit()">
                            <option value="">All Statuses</option>
                            <option value="1" {{ ($filters['is_approved'] ?? '') === '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ ($filters['is_approved'] ?? '') === '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2 text-right">
                        @if (!empty($filters['search']) || !empty($filters['role']) || isset($filters['is_approved']) && $filters['is_approved'] !== '')
                            <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary btn-block">
                                <i class="fas fa-undo"></i> Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>Staff Members</h4>
            <div class="card-header-action">
                @can('staff.manage')
                    <a href="{{ route('admin.staff.create') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Add New Staff
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-body">
            @if ($staffMembers->count())
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Staff Member</th>
                                <th>Assigned Role</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th>Joined Date</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($staffMembers as $staff)
                                @php
                                    $spatieRole = $staff->roles->first();
                                    $isSuperAdmin = $staff->hasRole('super-admin');
                                    $isSelf = auth()->id() === $staff->id;
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="mr-3">
                                                @if ($staff->profile_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($staff->profile_photo))
                                                    <img alt="image" src="{{ asset('storage/' . $staff->profile_photo) }}" class="rounded-circle" width="45" height="45" style="object-fit: cover;">
                                                @else
                                                    <img alt="image" src="{{ asset('assets/images/avatar-1.png') }}" class="rounded-circle" width="45" height="45">
                                                @endif
                                            </div>
                                            <div>
                                                <div class="font-weight-bold text-dark">
                                                    {{ $staff->name }}
                                                    @if ($isSelf)
                                                        <span class="badge badge-light border text-primary ml-1 small">You</span>
                                                    @endif
                                                </div>
                                                <div class="text-muted small">{{ $staff->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($isSuperAdmin)
                                            <span class="badge badge-success">
                                                <i class="fas fa-crown mr-1"></i> Super Admin
                                            </span>
                                        @elseif ($spatieRole)
                                            <span class="badge badge-info text-capitalize">
                                                {{ str_replace('-', ' ', $spatieRole->name) }}
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">Admin</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($staff->phone)
                                            <div><i class="fas fa-phone-alt text-muted small mr-1"></i> {{ $staff->phone }}</div>
                                        @else
                                            <span class="text-muted small">Not provided</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($staff->is_approved)
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $staff->created_at ? $staff->created_at->format('M d, Y') : 'N/A' }}
                                    </td>
                                    <td class="text-right">
                                        @can('staff.manage')
                                            <a href="{{ route('admin.staff.edit', $staff) }}" class="btn btn-sm btn-outline-primary mr-1" title="Edit Staff">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>

                                            @if (!$isSelf && (!$isSuperAdmin || auth()->user()->hasRole('super-admin')))
                                                <form action="{{ route('admin.staff.destroy', $staff) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this staff account?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Staff">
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
                    {{ $staffMembers->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <p class="text-muted">No staff members found matching your search criteria.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
