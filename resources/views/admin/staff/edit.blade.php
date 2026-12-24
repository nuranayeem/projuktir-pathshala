@extends('layouts.admin')

@section('title', 'Edit Staff Member: ' . $staff->name)

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.staff.index') }}">Staff Management</a></div>
        <div class="breadcrumb-item">Edit Staff</div>
    </div>
@endsection

@section('main-content')
    <div class="card card-primary">
        <div class="card-header">
            <h4>Edit Staff Member</h4>
        </div>
        <form action="{{ route('admin.staff.update', $staff) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="name">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $staff->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="email">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $staff->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="role_name">Assigned Role <span class="text-danger">*</span></label>
                            <select name="role_name" id="role_name" class="form-control select2 @error('role_name') is-invalid @enderror" required>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}" {{ old('role_name', $currentRole) === $role->name ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('-', ' ', $role->name)) }} ({{ $role->permissions_count ?? $role->permissions()->count() }} permissions)
                                    </option>
                                @endforeach
                            </select>
                            @error('role_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="is_approved">Account Status <span class="text-danger">*</span></label>
                            <select name="is_approved" id="is_approved" class="form-control @error('is_approved') is-invalid @enderror">
                                <option value="1" {{ old('is_approved', (string)$staff->is_approved) == '1' ? 'selected' : '' }}>Active (Can log in)</option>
                                <option value="0" {{ old('is_approved', (string)$staff->is_approved) == '0' ? 'selected' : '' }}>Inactive / Suspended</option>
                            </select>
                            @error('is_approved')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $staff->phone) }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="profile_photo">Profile Photo</label>
                            <div class="d-flex align-items-center mb-2">
                                @if ($staff->profile_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($staff->profile_photo))
                                    <img alt="image" src="{{ asset('storage/' . $staff->profile_photo) }}" class="rounded-circle mr-3" width="40" height="40" style="object-fit: cover;">
                                @endif
                                <div class="custom-file flex-grow-1">
                                    <input type="file" name="profile_photo" id="profile_photo" class="custom-file-input @error('profile_photo') is-invalid @enderror" accept="image/*">
                                    <label class="custom-file-label" for="profile_photo">Choose new photo</label>
                                </div>
                            </div>
                            @error('profile_photo')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="password">New Password</label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Leave blank to keep current password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Only fill this if you want to reset this staff member's password.</small>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="password_confirmation">Confirm New Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Re-enter new password">
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label for="bio">Bio / Administrative Notes</label>
                            <textarea name="bio" id="bio" rows="2" class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $staff->bio) }}</textarea>
                            @error('bio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-whitesmoke text-right">
                <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary mr-2">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Update Staff Member
                </button>
            </div>
        </form>
    </div>
@endsection
