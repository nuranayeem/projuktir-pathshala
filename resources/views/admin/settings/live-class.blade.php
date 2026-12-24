@extends('layouts.admin')

@section('title', 'Live Class Configuration')

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.settings.index') }}">Settings</a></div>
        <div class="breadcrumb-item active">Live Class Configuration</div>
    </div>
@endsection

@section('main-content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-video mr-2"></i> Live Class Module Settings</h4>
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Settings
                    </a>
                </div>
                <form action="{{ route('admin.settings.live_class.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        {{-- Live Class Enable Toggle --}}
                        <div class="form-group mb-4">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="live_class_enabled"
                                    name="live_class_enabled" value="1"
                                    {{ old('live_class_enabled', $settings['live_class_enabled']) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold text-dark" for="live_class_enabled">Enable Live Class Module</label>
                            </div>
                            <small class="text-muted d-block mt-1">
                                Globally enable or disable live streaming features (Zoom/Meet schedules, countdown banners, and live curriculum indicators) across the student and instructor panels.
                            </small>
                        </div>

                        <hr>

                        {{-- Provider Configuration --}}
                        <h6 class="font-weight-bold text-dark mb-3"><i class="fas fa-network-wired mr-1"></i> Meeting Provider Configuration</h6>
                        <p class="text-muted">Choose the default meeting engine and specify which providers instructors are permitted to use when scheduling live classes.</p>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="live_class_default_provider" class="font-weight-bold">Default Meeting Provider</label>
                                <select name="live_class_default_provider" id="live_class_default_provider" class="form-control" required>
                                    <option value="custom" {{ old('live_class_default_provider', $settings['live_class_default_provider']) === 'custom' ? 'selected' : '' }}>Custom Meeting Link (Manual)</option>
                                    <option value="zoom" {{ old('live_class_default_provider', $settings['live_class_default_provider']) === 'zoom' ? 'selected' : '' }}>Zoom Meeting (Automatic)</option>
                                    <option value="google_meet" {{ old('live_class_default_provider', $settings['live_class_default_provider']) === 'google_meet' ? 'selected' : '' }}>Google Meet (Automatic)</option>
                                </select>
                                <small class="form-text text-muted">
                                    Pre-selected option on the instructor's live class scheduling form.
                                </small>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold d-block">Allowed Providers for Instructors</label>
                                <div class="d-flex flex-wrap align-items-center mt-2" style="gap: 15px;">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="provider_zoom" name="live_class_allowed_providers[]" value="zoom"
                                            {{ in_array('zoom', old('live_class_allowed_providers', $settings['live_class_allowed_providers'])) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold text-primary" for="provider_zoom">
                                            <i class="fas fa-video mr-1"></i> Zoom (Automatic)
                                        </label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="provider_google_meet" name="live_class_allowed_providers[]" value="google_meet"
                                            {{ in_array('google_meet', old('live_class_allowed_providers', $settings['live_class_allowed_providers'])) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold text-danger" for="provider_google_meet">
                                            <i class="fas fa-handshake mr-1"></i> Google Meet (Automatic)
                                        </label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="provider_custom" name="live_class_allowed_providers[]" value="custom"
                                            {{ in_array('custom', old('live_class_allowed_providers', $settings['live_class_allowed_providers'])) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold text-dark" for="provider_custom">
                                            <i class="fas fa-link mr-1"></i> Custom Link (Manual)
                                        </label>
                                    </div>
                                </div>
                                <small class="form-text text-muted mt-2">
                                    Instructors will only see the providers enabled above.
                                </small>
                            </div>
                        </div>

                        <div class="alert alert-light border d-flex justify-content-between align-items-center mb-4 mt-2">
                            <div>
                                <strong><i class="fas fa-key text-warning mr-1"></i> Provider API Credentials:</strong>
                                <span class="text-muted ml-2">Configure credentials for automatic meeting generators:</span>
                            </div>
                            <div>
                                <a href="{{ route('admin.settings.zoom') }}" class="btn btn-outline-primary btn-sm mr-2">
                                    <i class="fas fa-video mr-1"></i> Zoom Settings
                                </a>
                                <a href="{{ route('admin.settings.google_meet') }}" class="btn btn-outline-danger btn-sm">
                                    <i class="fas fa-handshake mr-1"></i> Google Meet Settings
                                </a>
                            </div>
                        </div>

                        <hr>

                        {{-- Reminders configuration --}}
                        <h6 class="font-weight-bold text-dark mb-3"><i class="fas fa-bell mr-1"></i> Live Class Reminders</h6>
                        <p class="text-muted">Send automatic alert notifications to enrolled students before a live class starts.</p>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="live_class_reminder_minutes" class="font-weight-bold">Reminder Time (minutes before class)</label>
                                <input type="number" name="live_class_reminder_minutes" id="live_class_reminder_minutes"
                                    class="form-control @error('live_class_reminder_minutes') is-invalid @enderror"
                                    value="{{ old('live_class_reminder_minutes', $settings['live_class_reminder_minutes']) }}"
                                    min="5" max="1440" required>
                                @error('live_class_reminder_minutes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    Students will receive dashboard alerts and push notifications this many minutes before the live class starts. Recommended: 15 to 30 minutes.
                                </small>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Notification Targets</label>
                                <input type="text" class="form-control" value="Enrolled Course Students (Web & Mobile Push)" disabled>
                                <small class="form-text text-muted">
                                    Reminders will be dispatched to all students currently enrolled in the corresponding course.
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Save Configuration
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
