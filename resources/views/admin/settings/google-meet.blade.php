@extends('layouts.admin')

@section('title', 'Google Meet Configuration')

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.settings.index') }}">Settings</a></div>
        <div class="breadcrumb-item active">Google Meet Configuration</div>
    </div>
@endsection

@section('main-content')
    <div class="row">
        {{-- Left Column: Google Meet Integration Settings --}}
        <div class="col-lg-6 col-md-12">
            <div class="card shadow-sm border-0" style="border-radius: 8px;">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 font-weight-bold" style="color: #1e293b;">Google Meet Integration</h5>
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>
                </div>

                <form action="{{ route('admin.settings.google_meet.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card-body px-4 py-3">
                        {{-- Enable Switch --}}
                        <div class="form-group mb-4">
                            <label class="d-block font-weight-bold mb-2" style="color: #475569; font-size: 13px;">Enabled / Disabled</label>
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="google_meet_enabled"
                                    name="google_meet_enabled" value="1"
                                    {{ old('google_meet_enabled', $settings['google_meet_enabled']) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold text-dark" for="google_meet_enabled">
                                    {{ old('google_meet_enabled', $settings['google_meet_enabled']) ? 'Enabled' : 'Disabled' }}
                                </label>
                            </div>
                        </div>

                        {{-- Client ID --}}
                        <div class="form-group mb-3">
                            <label for="google_meet_client_id" class="font-weight-bold" style="color: #334155; font-size: 13px;">
                                Client ID <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="google_meet_client_id" id="google_meet_client_id"
                                class="form-control @error('google_meet_client_id') is-invalid @enderror"
                                value="{{ old('google_meet_client_id', $settings['google_meet_client_id']) }}"
                                placeholder="e.g. 1234567890-abcdefg.apps.googleusercontent.com"
                                style="background-color: #f1f5f9; border: 1px solid #e2e8f0; height: 44px; border-radius: 6px;">
                            @error('google_meet_client_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Client Secret Key --}}
                        <div class="form-group mb-3">
                            <label for="google_meet_client_secret" class="font-weight-bold" style="color: #334155; font-size: 13px;">
                                Client Secret Key <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" name="google_meet_client_secret" id="google_meet_client_secret"
                                    class="form-control @error('google_meet_client_secret') is-invalid @enderror"
                                    value="{{ old('google_meet_client_secret', $settings['google_meet_client_secret']) }}"
                                    placeholder="Enter your Google OAuth Client Secret Key"
                                    style="background-color: #f1f5f9; border: 1px solid #e2e8f0; height: 44px; border-radius: 6px 0 0 6px;">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="btnToggleSecret" style="border: 1px solid #e2e8f0; background: #fff;">
                                        <i class="fas fa-eye" id="iconToggleSecret"></i>
                                    </button>
                                </div>
                            </div>
                            @error('google_meet_client_secret')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- App Name --}}
                        <div class="form-group mb-3">
                            <label for="google_meet_app_name" class="font-weight-bold" style="color: #334155; font-size: 13px;">
                                App Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="google_meet_app_name" id="google_meet_app_name"
                                class="form-control @error('google_meet_app_name') is-invalid @enderror"
                                value="{{ old('google_meet_app_name', $settings['google_meet_app_name']) }}"
                                placeholder="e.g. EduEx LMS"
                                style="background-color: #f1f5f9; border: 1px solid #e2e8f0; height: 44px; border-radius: 6px;">
                            @error('google_meet_app_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Authorized Redirect URI --}}
                        <div class="form-group mb-4">
                            <label class="font-weight-bold" style="color: #334155; font-size: 13px;">
                                Authorized Redirect URI (OAuth 2.0)
                            </label>
                            <div class="input-group">
                                <input type="text" id="redirectUriInput" class="form-control font-monospace"
                                    value="{{ $settings['redirect_uri'] }}" readonly
                                    style="background-color: #f8fafc; font-size: 12px; height: 44px; border-radius: 6px 0 0 6px;">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-dark" id="btnCopyRedirect" style="border-radius: 0 6px 6px 0;">
                                        <i class="fas fa-copy mr-1"></i> Copy
                                    </button>
                                </div>
                            </div>
                            <small class="text-muted d-block mt-1">
                                Copy this URL and add it under <strong>Authorized redirect URIs</strong> in your Google Cloud Console OAuth 2.0 Client ID.
                            </small>
                        </div>

                        {{-- OAuth Account Connection Status --}}
                        <div class="p-3 mb-4" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
                                <div>
                                    <div class="font-weight-bold" style="font-size: 13px; color: #1e293b;">
                                        <i class="fab fa-google text-danger mr-1"></i> Google Account Authorization:
                                    </div>
                                    @if($settings['is_connected'])
                                        <div class="mt-1" style="font-size: 13px; color: #16a34a; font-weight: 600;">
                                            <i class="fas fa-check-circle mr-1"></i> Connected as: {{ $settings['google_meet_account_email'] ?: 'Authorized Google Account' }}
                                        </div>
                                    @else
                                        <div class="mt-1 text-muted" style="font-size: 12px;">
                                            Save your Client ID & Secret above, then click Connect to grant permission.
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    @if($settings['is_connected'])
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="document.getElementById('disconnectGoogleForm').submit();">
                                            <i class="fas fa-unlink mr-1"></i> Disconnect
                                        </button>
                                    @elseif(!empty($settings['google_meet_client_id']) && !empty($settings['google_meet_client_secret']))
                                        <a href="{{ route('admin.settings.google_meet.connect') }}" class="btn btn-sm btn-primary" style="background-color: #2563eb; border: none;">
                                            <i class="fab fa-google mr-1"></i> Connect with Google
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-flex justify-content-between align-items-center flex-wrap mt-4" style="gap: 10px;">
                            <button type="submit" class="btn btn-primary px-4 py-2" style="background-color: #2b3a8f; border: none; font-weight: 600; border-radius: 6px;">
                                <i class="fas fa-save mr-1"></i> Save
                            </button>

                            <button type="button" id="btnTestConnection" class="btn btn-outline-info px-3 py-2" style="font-weight: 600; border-radius: 6px;">
                                <i class="fas fa-plug mr-1"></i> Test Connection
                            </button>
                        </div>

                        {{-- Live Test Status Alert --}}
                        <div id="testStatusAlert" class="alert mt-3 d-none" role="alert" style="font-size: 13px;"></div>
                    </div>
                </form>

                {{-- Disconnect Hidden Form --}}
                <form id="disconnectGoogleForm" action="{{ route('admin.settings.google_meet.disconnect') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>

        {{-- Right Column: Step-by-Step Setup Guide --}}
        <div class="col-lg-6 col-md-12">
            <div class="card shadow-sm border-0" style="border-radius: 8px;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 font-weight-bold" style="color: #1e293b;">Guide to setup Google Meet.</h5>
                </div>

                <div class="card-body px-4 py-3" style="background-color: #ffffff;">
                    {{-- Step 1 --}}
                    <div class="mb-3" style="background-color: #e8ebf8; border-radius: 6px; overflow: hidden;">
                        <div class="px-3 py-2 font-weight-bold" style="color: #2b3a8f; font-size: 13px; border-bottom: 1px solid #d8ddf3;">
                            Step 1: Create a Project
                        </div>
                        <div class="p-3 bg-white" style="font-size: 13px; color: #475569; line-height: 1.6;">
                            <div class="mb-1">
                                Go to <a href="https://console.cloud.google.com/" target="_blank" class="font-weight-bold" style="color: #2563eb;">Google Cloud Console</a>.
                            </div>
                            <div class="mb-1">
                                Click the project drop-down at the top bar and select <strong>"New Project"</strong>.
                            </div>
                            <div>
                                Enter your project name (e.g. <code>EduEx Platform</code>) and click <strong>"Create"</strong>.
                            </div>
                        </div>
                    </div>

                    {{-- Step 2 --}}
                    <div class="mb-3" style="background-color: #e8ebf8; border-radius: 6px; overflow: hidden;">
                        <div class="px-3 py-2 font-weight-bold" style="color: #2b3a8f; font-size: 13px; border-bottom: 1px solid #d8ddf3;">
                            Step 2: Enable Google Meet API
                        </div>
                        <div class="p-3 bg-white" style="font-size: 13px; color: #475569; line-height: 1.6;">
                            <div class="mb-1">
                                In the Cloud Console, go to <span class="text-danger font-weight-bold">APIs & Services > Library</span>.
                            </div>
                            <div class="mb-1">
                                Search for <strong>"Google Calendar API"</strong> (and "Google Meet API").
                            </div>
                            <div>
                                Click the API and then click <strong>"Enable"</strong>.
                            </div>
                        </div>
                    </div>

                    {{-- Step 3 --}}
                    <div class="mb-3" style="background-color: #e8ebf8; border-radius: 6px; overflow: hidden;">
                        <div class="px-3 py-2 font-weight-bold" style="color: #2b3a8f; font-size: 13px; border-bottom: 1px solid #d8ddf3;">
                            Step 3: Create OAuth Credentials
                        </div>
                        <div class="p-3 bg-white" style="font-size: 13px; color: #475569; line-height: 1.6;">
                            <div class="mb-1">
                                Go to <span class="text-danger font-weight-bold">APIs & Services > Credentials</span>.
                            </div>
                            <div class="mb-1">
                                First, configure the <strong>OAuth consent screen</strong> (User Type: <code>External</code>, add App name and Support Email).
                            </div>
                            <div class="mb-1">
                                Click <strong>"Create Credentials"</strong> and select <strong>"OAuth 2.0 Client IDs"</strong>.
                            </div>
                            <div class="mb-1">
                                Set Application Type to <strong>"Web application"</strong>.
                            </div>
                            <div>
                                Under <strong>"Authorized redirect URIs"</strong>, click <em>+ Add URI</em> and paste:
                                <div class="mt-1 p-2 font-monospace" style="background: #f1f5f9; border-radius: 4px; font-size: 11px; word-break: break-all; color: #0f172a;">
                                    {{ $settings['redirect_uri'] }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Step 4 --}}
                    <div class="mb-3" style="background-color: #e8ebf8; border-radius: 6px; overflow: hidden;">
                        <div class="px-3 py-2 font-weight-bold" style="color: #2b3a8f; font-size: 13px; border-bottom: 1px solid #d8ddf3;">
                            Step 4: Use Credentials in Your Application
                        </div>
                        <div class="p-3 bg-white" style="font-size: 13px; color: #475569; line-height: 1.6;">
                            <div class="mb-1">
                                Copy the <strong>Client ID</strong> and <strong>Client Secret</strong> from Google Cloud and paste them in the form on the left.
                            </div>
                            <div class="mb-1">
                                Click <strong>"Save"</strong>.
                            </div>
                            <div>
                                Once saved, click <strong>"Connect with Google"</strong> to authorize your Google account and enable automated Google Meet creation!
                            </div>
                        </div>
                    </div>

                    {{-- Troubleshooting Note for Unverified App / Testing Mode --}}
                    <div class="p-3 mt-3" style="background-color: #fffbeb; border: 1px solid #fef3c7; border-left: 4px solid #f59e0b; border-radius: 6px;">
                        <div class="font-weight-bold mb-1" style="font-size: 13px; color: #92400e;">
                            <i class="fas fa-exclamation-triangle mr-1"></i> Seeing <em>"App has not completed verification"</em> or <em>"Developer-approved testers only"</em>?
                        </div>
                        <div style="font-size: 12.5px; color: #78350f; line-height: 1.5;">
                            Google displays this notice when an OAuth app is in testing mode. You can solve this in 10 seconds:
                            <ul class="mb-0 mt-1 pl-3" style="font-size: 12px; color: #78350f;">
                                <li><strong>Option A (Recommended):</strong> In Google Cloud Console &rarr; <strong>OAuth consent screen &rarr; Test users</strong> &rarr; click <strong>+ Add Users</strong> &rarr; enter your Google email &rarr; Save.</li>
                                <li><strong>Option B:</strong> Click <strong>"Publish App"</strong> on the OAuth consent screen. When logging in, click <strong>Advanced &rarr; Go to (unsafe)</strong>.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Copy Redirect URI Button
    const btnCopy = document.getElementById('btnCopyRedirect');
    const redirectInput = document.getElementById('redirectUriInput');
    if (btnCopy && redirectInput) {
        btnCopy.addEventListener('click', function () {
            navigator.clipboard.writeText(redirectInput.value).then(() => {
                const origHtml = btnCopy.innerHTML;
                btnCopy.innerHTML = '<i class="fas fa-check mr-1"></i> Copied!';
                btnCopy.classList.remove('btn-dark');
                btnCopy.classList.add('btn-success');
                setTimeout(() => {
                    btnCopy.innerHTML = origHtml;
                    btnCopy.classList.remove('btn-success');
                    btnCopy.classList.add('btn-dark');
                }, 2000);
            });
        });
    }

    // Toggle Secret Key Visibility
    const btnToggleSecret = document.getElementById('btnToggleSecret');
    const secretInput = document.getElementById('google_meet_client_secret');
    const iconToggle = document.getElementById('iconToggleSecret');
    if (btnToggleSecret && secretInput && iconToggle) {
        btnToggleSecret.addEventListener('click', function () {
            if (secretInput.type === 'password') {
                secretInput.type = 'text';
                iconToggle.classList.remove('fa-eye');
                iconToggle.classList.add('fa-eye-slash');
            } else {
                secretInput.type = 'password';
                iconToggle.classList.remove('fa-eye-slash');
                iconToggle.classList.add('fa-eye');
            }
        });
    }

    // Enabled switch label toggle
    const enabledSwitch = document.getElementById('google_meet_enabled');
    if (enabledSwitch) {
        enabledSwitch.addEventListener('change', function () {
            const label = document.querySelector('label[for="google_meet_enabled"]');
            if (label) {
                label.textContent = this.checked ? 'Enabled' : 'Disabled';
            }
        });
    }

    // Live Test Connection Button
    const btnTest = document.getElementById('btnTestConnection');
    const alertBox = document.getElementById('testStatusAlert');

    if (btnTest && alertBox) {
        btnTest.addEventListener('click', function () {
            btnTest.disabled = true;
            btnTest.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Testing...';
            alertBox.className = 'alert mt-3 alert-info';
            alertBox.classList.remove('d-none');
            alertBox.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Validating Google Meet connection...';

            fetch('{{ route("admin.settings.google_meet.test") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({})
            })
            .then(res => res.json())
            .then(data => {
                btnTest.disabled = false;
                btnTest.innerHTML = '<i class="fas fa-plug mr-1"></i> Test Connection';

                if (data.success) {
                    alertBox.className = 'alert mt-3 alert-success';
                    alertBox.innerHTML = '<i class="fas fa-check-circle mr-1"></i> <strong>Success:</strong> ' + data.message;
                } else {
                    alertBox.className = 'alert mt-3 alert-danger';
                    alertBox.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i> <strong>Failed:</strong> ' + data.message;
                }
            })
            .catch(err => {
                btnTest.disabled = false;
                btnTest.innerHTML = '<i class="fas fa-plug mr-1"></i> Test Connection';
                alertBox.className = 'alert mt-3 alert-danger';
                alertBox.innerHTML = '<i class="fas fa-times-circle mr-1"></i> <strong>Request Error:</strong> ' + err.message;
            });
        });
    }
});
</script>
@endpush
