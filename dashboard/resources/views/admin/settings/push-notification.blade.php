@extends('layouts.admin')

@section('title', 'Push Notification Settings')

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.settings.index') }}">Settings</a></div>
        <div class="breadcrumb-item active">Push Notifications</div>
    </div>
@endsection

@section('main-content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>OneSignal Push Notification Configuration</h4>
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Settings
                    </a>
                </div>

                <form action="{{ route('admin.settings.push_notification.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">

                        <!-- Master Enable / Disable Switch -->
                        <div class="form-group d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h6 class="mb-1 text-primary font-weight-bold">Enable Push Notifications System</h6>
                                <small class="text-muted">Master switch to enable or disable all push notifications (Web and Mobile).</small>
                            </div>
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="enabled"
                                    name="enabled" value="1"
                                    {{ old('enabled', $settings['enabled'] ?? false) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="enabled"></label>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Web Push Section -->
                            <div class="col-md-6 mb-4">
                                <div class="card border h-100 shadow-none">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                        <h6 class="mb-0 font-weight-bold"><i class="fas fa-globe mr-2 text-info"></i>Web Push Notification</h6>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="web_enabled"
                                                name="web_enabled" value="1"
                                                {{ old('web_enabled', $settings['web']['enabled'] ?? false) ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="web_enabled"></label>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="web_app_id">OneSignal Web App ID</label>
                                            <input type="text" class="form-control @error('web_app_id') is-invalid @enderror"
                                                id="web_app_id" name="web_app_id"
                                                value="{{ old('web_app_id', $settings['web']['app_id'] ?? '') }}"
                                                placeholder="e.g. xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx">
                                            <small class="text-muted">Found in your OneSignal Web App Settings &rarr; Keys &amp; IDs.</small>
                                            @error('web_app_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group mb-0">
                                            <label for="web_rest_api_key">OneSignal Web REST API Key</label>
                                            <input type="password" class="form-control @error('web_rest_api_key') is-invalid @enderror"
                                                id="web_rest_api_key" name="web_rest_api_key"
                                                value="{{ old('web_rest_api_key', $settings['web']['rest_api_key'] ?? '') }}"
                                                placeholder="Enter Web REST API Key">
                                            <small class="text-muted">Kept secure on server. Leave blank if unchanged.</small>
                                            @error('web_rest_api_key')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Mobile App Push Section -->
                            <div class="col-md-6 mb-4">
                                <div class="card border h-100 shadow-none">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                        <h6 class="mb-0 font-weight-bold"><i class="fas fa-mobile-alt mr-2 text-primary"></i>Mobile App Push Notification</h6>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="app_enabled"
                                                name="app_enabled" value="1"
                                                {{ old('app_enabled', $settings['app']['enabled'] ?? false) ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="app_enabled"></label>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="app_app_id">OneSignal Mobile App ID</label>
                                            <input type="text" class="form-control @error('app_app_id') is-invalid @enderror"
                                                id="app_app_id" name="app_app_id"
                                                value="{{ old('app_app_id', $settings['app']['app_id'] ?? '') }}"
                                                placeholder="e.g. xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx">
                                            <small class="text-muted">Shared App ID for Student and Instructor mobile applications.</small>
                                            @error('app_app_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group mb-0">
                                            <label for="app_rest_api_key">OneSignal Mobile REST API Key</label>
                                            <input type="password" class="form-control @error('app_rest_api_key') is-invalid @enderror"
                                                id="app_rest_api_key" name="app_rest_api_key"
                                                value="{{ old('app_rest_api_key', $settings['app']['rest_api_key'] ?? '') }}"
                                                placeholder="Enter Mobile REST API Key">
                                            <small class="text-muted">Kept secure on server. Leave blank if unchanged.</small>
                                            @error('app_rest_api_key')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Instructions / Help Alert -->
                        <div class="alert alert-info mb-0">
                            <h6 class="alert-heading font-weight-bold mb-2"><i class="fas fa-info-circle mr-1"></i> Quick Setup Guide:</h6>
                            <ul class="mb-0 pl-3">
                                <li>Create your app(s) in the <strong><a href="https://onesignal.com" target="_blank" class="text-white text-underline">OneSignal Dashboard</a></strong>.</li>
                                <li><strong>Web Push</strong>: Configure your domain in OneSignal &rarr; Settings &rarr; Web Push Platforms. Ensure HTTPS is enabled on your site.</li>
                                <li><strong>Mobile Apps</strong>: Configure Firebase Cloud Messaging (FCM) credentials for Android and Apple APNs certificate/p8 key for iOS inside your OneSignal mobile app.</li>
                                <li>Your mobile applications dynamically fetch the <strong>Mobile App ID</strong> from the backend API, so no hardcoded keys are required in the mobile source code.</li>
                            </ul>
                        </div>

                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save mr-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
