@extends('layouts.admin')

@section('title', 'Zoom Configuration')

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.settings.index') }}">Settings</a></div>
        <div class="breadcrumb-item active">Zoom Configuration</div>
    </div>
@endsection

@section('main-content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-video mr-2 text-primary"></i> Zoom Server-to-Server OAuth Configuration</h4>
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>

                <form action="{{ route('admin.settings.zoom.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        {{-- Enable Switch --}}
                        <div class="form-group mb-4">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="zoom_enabled"
                                    name="zoom_enabled" value="1"
                                    {{ old('zoom_enabled', $settings['zoom_enabled']) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold text-dark" for="zoom_enabled">
                                    Enable Zoom Automatic Meeting Integration
                                </label>
                            </div>
                            <small class="text-muted d-block mt-1">
                                When enabled, instructors can schedule live classes and automatically create Zoom meetings with host start URLs, student join links, and passcodes.
                            </small>
                        </div>

                        <hr>

                        <h6 class="font-weight-bold text-dark mb-3"><i class="fas fa-key mr-1"></i> OAuth Credentials</h6>

                        {{-- Account ID --}}
                        <div class="form-group">
                            <label for="zoom_account_id" class="font-weight-bold">Zoom Account ID <span class="text-danger">*</span></label>
                            <input type="text" name="zoom_account_id" id="zoom_account_id"
                                class="form-control font-monospace @error('zoom_account_id') is-invalid @enderror"
                                value="{{ old('zoom_account_id', $settings['zoom_account_id']) }}"
                                placeholder="e.g. abCdeFG1234567890">
                            @error('zoom_account_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Found in your Zoom Marketplace Server-to-Server OAuth App credentials.</small>
                        </div>

                        {{-- Client ID --}}
                        <div class="form-group">
                            <label for="zoom_client_id" class="font-weight-bold">Zoom Client ID <span class="text-danger">*</span></label>
                            <input type="text" name="zoom_client_id" id="zoom_client_id"
                                class="form-control font-monospace @error('zoom_client_id') is-invalid @enderror"
                                value="{{ old('zoom_client_id', $settings['zoom_client_id']) }}"
                                placeholder="e.g. kLmNoPqRsTuVwXyZ123456">
                            @error('zoom_client_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Client Secret --}}
                        <div class="form-group">
                            <label for="zoom_client_secret" class="font-weight-bold">Zoom Client Secret <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="zoom_client_secret" id="zoom_client_secret"
                                    class="form-control font-monospace @error('zoom_client_secret') is-invalid @enderror"
                                    value="{{ old('zoom_client_secret', $settings['zoom_client_secret']) }}"
                                    placeholder="{{ !empty($settings['zoom_client_secret']) ? '••••••••••••••••••••••••' : 'Paste Client Secret' }}">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="toggleSecretBtn" onclick="toggleSecret()">
                                        <i class="fas fa-eye" id="toggleSecretIcon"></i>
                                    </button>
                                </div>
                            </div>
                            @error('zoom_client_secret')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Stored encrypted in the database.</small>
                        </div>

                        {{-- Default Host Email --}}
                        <div class="form-group">
                            <label for="zoom_host_email" class="font-weight-bold">Default Zoom Host Email (Optional)</label>
                            <input type="email" name="zoom_host_email" id="zoom_host_email"
                                class="form-control @error('zoom_host_email') is-invalid @enderror"
                                value="{{ old('zoom_host_email', $settings['zoom_host_email']) }}"
                                placeholder="e.g. host@yourorganization.com (Leave empty to use 'me' or instructor's email)">
                            <small class="form-text text-muted">If specified, meetings will be created under this licensed Zoom user.</small>
                        </div>

                        <hr>

                        <h6 class="font-weight-bold text-dark mb-3"><i class="fas fa-cogs mr-1"></i> Meeting Default Settings</h6>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="zoom_auto_recording" class="font-weight-bold">Automatic Recording</label>
                                <select name="zoom_auto_recording" id="zoom_auto_recording" class="form-control" required>
                                    <option value="none" {{ old('zoom_auto_recording', $settings['zoom_auto_recording']) === 'none' ? 'selected' : '' }}>None (Disabled)</option>
                                    <option value="local" {{ old('zoom_auto_recording', $settings['zoom_auto_recording']) === 'local' ? 'selected' : '' }}>Record Locally on Host Computer</option>
                                    <option value="cloud" {{ old('zoom_auto_recording', $settings['zoom_auto_recording']) === 'cloud' ? 'selected' : '' }}>Record to Zoom Cloud (Requires Zoom Pro)</option>
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label class="font-weight-bold d-block">Meeting Security & Audio</label>
                                <div class="mt-2">
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" id="zoom_mute_upon_entry" name="zoom_mute_upon_entry" value="1"
                                            {{ old('zoom_mute_upon_entry', $settings['zoom_mute_upon_entry']) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="zoom_mute_upon_entry">Mute participants upon entry</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="zoom_waiting_room" name="zoom_waiting_room" value="1"
                                            {{ old('zoom_waiting_room', $settings['zoom_waiting_room']) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="zoom_waiting_room">Enable Waiting Room</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="zoom_host_video" name="zoom_host_video" value="1"
                                        {{ old('zoom_host_video', $settings['zoom_host_video']) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="zoom_host_video">Start video when host joins</label>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="zoom_participant_video" name="zoom_participant_video" value="1"
                                        {{ old('zoom_participant_video', $settings['zoom_participant_video']) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="zoom_participant_video">Start video when participants join</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <button type="button" class="btn btn-outline-info" id="btnTestZoom" onclick="testZoomApi()">
                            <i class="fas fa-bolt mr-1"></i> Test Zoom API Connection
                        </button>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Save Configuration
                        </button>
                    </div>
                </form>
            </div>

            {{-- Connection Test Result Card --}}
            <div id="testResultBox" style="display: none;" class="card mt-3">
                <div class="card-body py-3" id="testResultContent">
                </div>
            </div>
        </div>

        {{-- Guide Sidebar --}}
        <div class="col-lg-4">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0 text-white"><i class="fas fa-info-circle mr-1"></i> Zoom Setup Instructions</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted" style="font-size: 13px;">
                        To generate Server-to-Server OAuth credentials:
                    </p>
                    <ol style="font-size: 13px; padding-left: 20px;">
                        <li class="mb-2">Visit <a href="https://marketplace.zoom.us/" target="_blank" class="font-weight-bold">Zoom App Marketplace <i class="fas fa-external-link-alt"></i></a> and sign in with your Zoom account.</li>
                        <li class="mb-2">Click <strong>Develop &rarr; Build App</strong>.</li>
                        <li class="mb-2">Choose <strong>Server-to-Server OAuth</strong> and click <strong>Create</strong>.</li>
                        <li class="mb-2">Enter an App Name (e.g. <code>EduEx Live Classes</code>).</li>
                        <li class="mb-2">Under <strong>App Credentials</strong>, copy your <strong>Account ID</strong>, <strong>Client ID</strong>, and <strong>Client Secret</strong>.</li>
                        <li class="mb-2">Under <strong>Scopes</strong>, click <strong>Add Scopes</strong> and check:
                            <ul class="mt-1">
                                <li><code>meeting:write:admin</code></li>
                                <li><code>meeting:read:admin</code></li>
                                <li><code>user:read:admin</code></li>
                            </ul>
                        </li>
                        <li class="mb-2">Click <strong>Continue</strong> and activate the app.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function toggleSecret() {
    const input = document.getElementById('zoom_client_secret');
    const icon = document.getElementById('toggleSecretIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
    }
}

function testZoomApi() {
    const btn = document.getElementById('btnTestZoom');
    const resultBox = document.getElementById('testResultBox');
    const resultContent = document.getElementById('testResultContent');

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm mr-1"></span> Testing connection...';

    const payload = {
        _token: '{{ csrf_token() }}',
        zoom_account_id: document.getElementById('zoom_account_id').value,
        zoom_client_id: document.getElementById('zoom_client_id').value,
        zoom_client_secret: document.getElementById('zoom_client_secret').value,
    };

    fetch('{{ route("admin.settings.zoom.test") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-bolt mr-1"></i> Test Zoom API Connection';
        resultBox.style.display = 'block';

        if (data.success) {
            resultContent.innerHTML = `
                <div class="alert alert-success mb-0">
                    <h6 class="alert-heading font-weight-bold mb-1"><i class="fas fa-check-circle mr-1"></i> Connection Successful!</h6>
                    <p class="mb-0 font-size-sm">${data.message}</p>
                </div>
            `;
        } else {
            resultContent.innerHTML = `
                <div class="alert alert-danger mb-0">
                    <h6 class="alert-heading font-weight-bold mb-1"><i class="fas fa-exclamation-triangle mr-1"></i> Connection Failed</h6>
                    <p class="mb-0 font-size-sm">${data.message}</p>
                </div>
            `;
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-bolt mr-1"></i> Test Zoom API Connection';
        resultBox.style.display = 'block';
        resultContent.innerHTML = `
            <div class="alert alert-danger mb-0">
                <h6 class="alert-heading font-weight-bold mb-1"><i class="fas fa-exclamation-triangle mr-1"></i> Request Error</h6>
                <p class="mb-0 font-size-sm">${err.message}</p>
            </div>
        `;
    });
}
</script>
@endpush
