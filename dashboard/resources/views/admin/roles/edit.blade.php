@extends('layouts.admin')

@section('title', 'Edit Role: ' . ucfirst(str_replace('-', ' ', $role->name)))

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles & Permissions</a></div>
        <div class="breadcrumb-item">Edit Role</div>
    </div>
@endsection

@section('main-content')
    <form action="{{ route('admin.roles.update', $role) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-12 col-md-4">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Role Details</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Role Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $role->name) }}" {{ $isSystemRole ? 'readonly' : '' }} required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if ($isSystemRole)
                                <small class="form-text text-muted">System role names cannot be altered.</small>
                            @else
                                <small class="form-text text-muted">Use lowercase alphanumeric characters and hyphens.</small>
                            @endif
                        </div>

                        <hr>

                        <div class="form-group mb-0">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="selectAllMaster">
                                <label class="custom-control-label font-weight-bold text-primary" for="selectAllMaster">
                                    <i class="fas fa-check-double mr-1"></i> Select All Permissions
                                </label>
                            </div>
                            <small class="text-muted d-block mt-1">Check to grant all permissions across all modules.</small>
                        </div>
                    </div>
                    <div class="card-footer bg-whitesmoke text-right">
                        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary mr-1">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Update Role
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Permissions Matrix</h4>
                        <div class="card-header-action">
                            <span class="badge badge-light border"><span id="selectedCount">0</span> selected</span>
                        </div>
                    </div>
                    <div class="card-body">
                        @error('permissions')
                            <div class="alert alert-danger mb-3">{{ $message }}</div>
                        @enderror

                        <div class="row">
                            @foreach ($groupedPermissions as $groupName => $permissions)
                                @php
                                    $groupSlug = \Illuminate\Support\Str::slug($groupName);
                                @endphp
                                <div class="col-12 col-lg-6 mb-4">
                                    <div class="border rounded p-3 h-100 bg-light">
                                        <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                                            <h6 class="mb-0 font-weight-bold text-dark">
                                                <i class="fas fa-folder-open text-primary mr-1"></i> {{ $groupName }}
                                            </h6>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input group-select-all" id="group_{{ $groupSlug }}" data-target="group-item-{{ $groupSlug }}">
                                                <label class="custom-control-label small font-weight-bold" for="group_{{ $groupSlug }}">All</label>
                                            </div>
                                        </div>
                                        <div class="permissions-list">
                                            @foreach ($permissions as $permKey => $permDesc)
                                                @php
                                                    $isChecked = in_array($permKey, old('permissions', $rolePermissions), true);
                                                @endphp
                                                <div class="custom-control custom-checkbox my-2">
                                                    <input type="checkbox" name="permissions[]" value="{{ $permKey }}" class="custom-control-input perm-checkbox group-item-{{ $groupSlug }}" id="perm_{{ \Illuminate\Support\Str::slug($permKey) }}" {{ $isChecked ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="perm_{{ \Illuminate\Support\Str::slug($permKey) }}">
                                                        <span class="font-weight-600 text-dark d-block">{{ $permKey }}</span>
                                                        <span class="text-muted small d-block">{{ $permDesc }}</span>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const permCheckboxes = document.querySelectorAll('.perm-checkbox');
    const groupSelectAlls = document.querySelectorAll('.group-select-all');
    const selectAllMaster = document.getElementById('selectAllMaster');
    const selectedCountEl = document.getElementById('selectedCount');

    function updateState() {
        const checkedPerms = document.querySelectorAll('.perm-checkbox:checked');
        const totalPerms = permCheckboxes.length;
        
        if (selectedCountEl) {
            selectedCountEl.textContent = checkedPerms.length;
        }

        // Update group select-all checkboxes
        groupSelectAlls.forEach(groupCb => {
            const targetClass = groupCb.getAttribute('data-target');
            const groupItems = document.querySelectorAll('.' + targetClass);
            const checkedGroupItems = document.querySelectorAll('.' + targetClass + ':checked');
            groupCb.checked = groupItems.length > 0 && groupItems.length === checkedGroupItems.length;
        });

        // Update master select-all checkbox
        if (selectAllMaster) {
            selectAllMaster.checked = totalPerms > 0 && checkedPerms.length === totalPerms;
        }
    }

    // Master Select All
    if (selectAllMaster) {
        selectAllMaster.addEventListener('change', function() {
            const isChecked = this.checked;
            permCheckboxes.forEach(cb => cb.checked = isChecked);
            groupSelectAlls.forEach(cb => cb.checked = isChecked);
            if (selectedCountEl) {
                selectedCountEl.textContent = isChecked ? permCheckboxes.length : 0;
            }
        });
    }

    // Group Select All
    groupSelectAlls.forEach(groupCb => {
        groupCb.addEventListener('change', function() {
            const targetClass = this.getAttribute('data-target');
            document.querySelectorAll('.' + targetClass).forEach(cb => {
                cb.checked = groupCb.checked;
            });
            updateState();
        });
    });

    // Individual checkboxes
    permCheckboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            updateState();
        });
    });

    // Initial run
    updateState();
});
</script>
@endpush
