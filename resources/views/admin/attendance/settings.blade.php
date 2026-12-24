@extends('layouts.admin')

@section('title', 'Attendance Settings')

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.attendance.index') }}">Attendance</a></div>
        <div class="breadcrumb-item active">Settings</div>
    </div>
@endsection

@section('main-content')
<div class="row">
    <div class="col-12 col-md-10 col-lg-8">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white border-bottom py-3">
                <h4 class="mb-0 text-dark font-weight-bold" style="font-size: 1.25rem;">Attendance Settings</h4>
            </div>

            <form action="{{ route('admin.attendance.settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body p-4">
                    {{-- 1. Active Switch --}}
                    <div class="form-group mb-4 pb-3 border-bottom">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <label class="font-weight-bold text-dark mb-1 d-block" style="font-size: 1rem;">Active</label>
                                <span class="text-muted small">Enable/Disable Attendance Feature</span>
                            </div>
                            <div class="custom-control custom-switch custom-switch-lg">
                                <input type="hidden" name="attendance_enabled" value="0">
                                <input type="checkbox" class="custom-control-input" id="attendance_enabled" name="attendance_enabled" value="1"
                                    {{ old('attendance_enabled', $settings['attendance_enabled'] ?? true) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="attendance_enabled" style="cursor: pointer;"></label>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Allowed Attendance Time --}}
                    <div class="form-group mb-4">
                        <label for="attendance_allowed_time" class="font-weight-bold text-dark mb-1">
                            Allowed attendance time (Minutes) <span class="text-danger">*</span>
                        </label>
                        <input type="number" min="1" max="180" id="attendance_allowed_time" name="attendance_allowed_time"
                            class="form-control form-control-lg @error('attendance_allowed_time') is-invalid @enderror"
                            value="{{ old('attendance_allowed_time', $settings['attendance_allowed_time'] ?? 10) }}"
                            placeholder="10" required style="border-radius: 8px;">
                        @error('attendance_allowed_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted mt-1">Attendance time limit (minutes)</small>
                    </div>

                    {{-- 3. Allowed Delay Time --}}
                    <div class="form-group mb-4">
                        <label for="attendance_delay_time" class="font-weight-bold text-dark mb-1">
                            Allowed delay time (Minutes) <span class="text-danger">*</span>
                        </label>
                        <input type="number" min="1" max="360" id="attendance_delay_time" name="attendance_delay_time"
                            class="form-control form-control-lg @error('attendance_delay_time') is-invalid @enderror"
                            value="{{ old('attendance_delay_time', $settings['attendance_delay_time'] ?? 20) }}"
                            placeholder="20" required style="border-radius: 8px;">
                        @error('attendance_delay_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted mt-1">Delay time limit (minutes)</small>
                    </div>

                    {{-- 4. Allow Instructors to Change Attendance Status --}}
                    <div class="form-group mb-4 pt-2">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <label class="font-weight-bold text-dark mb-1 d-block" style="font-size: 1rem;">
                                    Allow instructors to change attendance status
                                </label>
                                <span class="text-muted small">Allow instructors to manually change students attendance status.</span>
                            </div>
                            <div class="custom-control custom-switch custom-switch-lg">
                                <input type="hidden" name="attendance_instructor_can_edit" value="0">
                                <input type="checkbox" class="custom-control-input" id="attendance_instructor_can_edit" name="attendance_instructor_can_edit" value="1"
                                    {{ old('attendance_instructor_can_edit', $settings['attendance_instructor_can_edit'] ?? true) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="attendance_instructor_can_edit" style="cursor: pointer;"></label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light px-4 py-3 d-flex justify-content-end border-top">
                    <button type="submit" class="btn btn-success px-4 py-2 font-weight-bold" style="border-radius: 8px; min-width: 120px;">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

