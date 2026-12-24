@extends('layouts.student')

@section('content')
<div class="eduex-assignments-container">
    <!-- Top Greeting / Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('student.account_settings') }}</h2>
            </div>
            <p class="eduex-greeting-subtitle mb-0">Manage your profile details, password security, notification preferences, and account privacy.</p>
        </div>
    </div>

    <!-- Section 1: Profile Information -->
    <div class="eduex-settings-card">
        <div class="eduex-settings-header">
            <h4 class="eduex-settings-title">
                <i class="hgi-stroke hgi-user text-primary" style="font-size: 20px;"></i>
                <span>{{ __('student.profile_information') }}</span>
            </h4>
            <p class="eduex-settings-subtitle">{{ __('student.update_profile_desc') }}</p>
        </div>

        <form id="profileForm" action="{{ route('student.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Avatar Upload Row -->
            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3 mb-4 pb-3 border-bottom">
                <div class="eduex-avatar-upload-box" onclick="document.getElementById('avatarInput').click();">
                    <img src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('assets/front/img/home-1/courses/client-01.png') }}"
                         alt="{{ $user->name }}" id="avatarPreview">
                    <div class="eduex-avatar-overlay">
                        <i class="hgi-stroke hgi-camera-01" style="font-size: 20px;"></i>
                        <span>{{ __('student.change_photo') }}</span>
                    </div>
                </div>
                <input type="file" name="profile_photo" id="avatarInput" accept="image/*" class="d-none">

                <div>
                    <label class="eduex-input-label mb-1">{{ __('student.profile_picture') }}</label>
                    <p class="text-muted small mb-2" style="font-size: 12px; line-height: 1.4;">
                        {{ __('student.recommended_size') ?? 'JPG, PNG or WebP. Max 2MB (recommended 500x500px).' }}
                    </p>
                    <button type="button" class="eduex-btn-view-ticket" onclick="document.getElementById('avatarInput').click();" style="font-size: 12px; padding: 5px 12px;">
                        <i class="hgi-stroke hgi-upload-01"></i>
                        <span>Upload Photo</span>
                    </button>
                </div>
                @error('profile_photo')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Basic Information Fields -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="eduex-input-label">
                        {{ __('student.full_name') }} <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" class="eduex-input-text @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required placeholder="{{ __('student.enter_full_name') }}">
                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="eduex-input-label">
                        {{ __('student.email') ?? __('auth.email_address') ?? 'Email Address' }} <span class="text-danger">*</span>
                    </label>
                    <input type="email" name="email" class="eduex-input-text @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required placeholder="{{ __('student.enter_email') ?? 'Enter your email address' }}">
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="eduex-input-label">
                        {{ __('student.phone_number') }}
                    </label>
                    <input type="tel" name="phone" class="eduex-input-text @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $user->phone) }}" placeholder="{{ __('instructor.enter_phone') ?? 'Enter phone number' }}">
                    @error('phone')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="d-flex align-items-center gap-2">
                <button type="submit" class="eduex-filter-btn px-4">
                    <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                    <span>{{ __('student.save_changes') }}</span>
                </button>
                <button type="button" class="eduex-reset-btn" onclick="document.getElementById('profileForm').reset();">
                    <i class="hgi-stroke hgi-reload"></i>
                    <span>{{ __('frontend.cancel') }}</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Section 2: Password & Security -->
    <div class="eduex-settings-card">
        <div class="eduex-settings-header">
            <h4 class="eduex-settings-title">
                <i class="hgi-stroke hgi-lock-password text-primary" style="font-size: 20px;"></i>
                <span>{{ __('student.change_password') }}</span>
            </h4>
            <p class="eduex-settings-subtitle">{{ __('student.update_password_desc') }}</p>
        </div>

        <form id="passwordForm" action="{{ route('student.settings.update') }}" method="POST">
            @csrf

            <div class="row g-3 mb-4">
                <div class="col-md-12">
                    <label class="eduex-input-label">{{ __('student.current_password') }}</label>
                    <div class="eduex-password-wrapper">
                        <input type="password" name="current_password" id="currentPassword"
                               class="eduex-input-text @error('current_password') is-invalid @enderror"
                               placeholder="{{ __('student.enter_current_password') }}">
                        <button type="button" class="eduex-password-toggle" onclick="togglePassword('currentPassword', this)" title="Toggle password visibility">
                            <i class="hgi-stroke hgi-view"></i>
                        </button>
                    </div>
                    <small class="text-muted" style="font-size: 11.5px;">{{ __('student.leave_blank_password') }}</small>
                    @error('current_password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="eduex-input-label">{{ __('student.new_password') }}</label>
                    <div class="eduex-password-wrapper">
                        <input type="password" name="password" id="newPassword"
                               class="eduex-input-text @error('password') is-invalid @enderror"
                               placeholder="{{ __('student.enter_new_password') }}">
                        <button type="button" class="eduex-password-toggle" onclick="togglePassword('newPassword', this)" title="Toggle password visibility">
                            <i class="hgi-stroke hgi-view"></i>
                        </button>
                    </div>
                    <small class="text-muted" style="font-size: 11.5px;">{{ __('student.min_password_length') }}</small>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="eduex-input-label">{{ __('student.confirm_new_password') }}</label>
                    <div class="eduex-password-wrapper">
                        <input type="password" name="password_confirmation" id="confirmPassword"
                               class="eduex-input-text"
                               placeholder="{{ __('student.confirm_new_password') }}">
                        <button type="button" class="eduex-password-toggle" onclick="togglePassword('confirmPassword', this)" title="Toggle password visibility">
                            <i class="hgi-stroke hgi-view"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="d-flex align-items-center gap-2">
                <button type="submit" class="eduex-filter-btn px-4">
                    <i class="hgi-stroke hgi-key-01"></i>
                    <span>{{ __('student.update_password_btn') }}</span>
                </button>
                <button type="button" class="eduex-reset-btn" onclick="document.getElementById('passwordForm').reset();">
                    <i class="hgi-stroke hgi-reload"></i>
                    <span>{{ __('frontend.cancel') }}</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Section 3: Notification Preferences -->
    <div class="eduex-settings-card">
        <div class="eduex-settings-header">
            <h4 class="eduex-settings-title">
                <i class="hgi-stroke hgi-notification-02 text-primary" style="font-size: 20px;"></i>
                <span>{{ __('student.notifications') ?? 'Notification Preferences' }}</span>
            </h4>
            <p class="eduex-settings-subtitle">{{ __('student.manage_preferences') }}</p>
        </div>

        <form action="{{ route('student.settings.notifications.update') }}" method="POST" id="studentNotificationForm">
            @csrf
            @method('PUT')

            <div class="eduex-switch-row">
                <div>
                    <h5 class="eduex-switch-title">{{ __('student.email_notifications') }}</h5>
                    <p class="eduex-switch-desc">{{ __('student.email_notifications_desc') }}</p>
                </div>
                <label class="eduex-switch-toggle">
                    <input type="hidden" name="email_notifications" value="0">
                    <input type="checkbox" class="notification-toggle" name="email_notifications" value="1"
                        {{ data_get($notificationSettings, 'email_notifications', true) ? 'checked' : '' }}>
                    <span class="eduex-switch-slider"></span>
                </label>
            </div>

            <div class="eduex-switch-row">
                <div>
                    <h5 class="eduex-switch-title">{{ __('student.course_reminders') }}</h5>
                    <p class="eduex-switch-desc">{{ __('student.course_reminders_desc') }}</p>
                </div>
                <label class="eduex-switch-toggle">
                    <input type="hidden" name="course_reminders" value="0">
                    <input type="checkbox" class="notification-toggle" name="course_reminders" value="1"
                        {{ data_get($notificationSettings, 'course_reminders', true) ? 'checked' : '' }}>
                    <span class="eduex-switch-slider"></span>
                </label>
            </div>

            <div class="eduex-switch-row">
                <div>
                    <h5 class="eduex-switch-title">{{ __('student.progress_reports') }}</h5>
                    <p class="eduex-switch-desc">{{ __('student.progress_reports_desc') }}</p>
                </div>
                <label class="eduex-switch-toggle">
                    <input type="hidden" name="progress_reports" value="0">
                    <input type="checkbox" class="notification-toggle" name="progress_reports" value="1"
                        {{ data_get($notificationSettings, 'progress_reports', true) ? 'checked' : '' }}>
                    <span class="eduex-switch-slider"></span>
                </label>
            </div>

            <div class="eduex-switch-row">
                <div>
                    <h5 class="eduex-switch-title">{{ __('student.message_notifications') }}</h5>
                    <p class="eduex-switch-desc">{{ __('student.message_notifications_desc') }}</p>
                </div>
                <label class="eduex-switch-toggle">
                    <input type="hidden" name="message_notifications" value="0">
                    <input type="checkbox" class="notification-toggle" name="message_notifications" value="1"
                        {{ data_get($notificationSettings, 'message_notifications', true) ? 'checked' : '' }}>
                    <span class="eduex-switch-slider"></span>
                </label>
            </div>

            <div class="eduex-switch-row">
                <div>
                    <h5 class="eduex-switch-title">{{ __('student.marketing_emails') }}</h5>
                    <p class="eduex-switch-desc">{{ __('student.marketing_emails_desc') }}</p>
                </div>
                <label class="eduex-switch-toggle">
                    <input type="hidden" name="marketing_emails" value="0">
                    <input type="checkbox" class="notification-toggle" name="marketing_emails" value="1"
                        {{ data_get($notificationSettings, 'marketing_emails', false) ? 'checked' : '' }}>
                    <span class="eduex-switch-slider"></span>
                </label>
            </div>
        </form>
    </div>

    <!-- Section 4: Danger Zone -->
    <div class="eduex-settings-card danger-card">
        <div class="eduex-settings-header border-0 pb-0 mb-3">
            <h4 class="eduex-settings-title text-danger">
                <i class="hgi-stroke hgi-alert-triangle text-danger" style="font-size: 20px;"></i>
                <span>{{ __('student.danger_zone') }}</span>
            </h4>
            <p class="eduex-settings-subtitle">{{ __('student.destructive_actions') }}</p>
        </div>

        @isset($latestDeletionRequest)
            @php($deletionStatus = $latestDeletionRequest->status)
            <div class="alert {{ $deletionStatus === 'pending' ? 'alert-warning' : ($deletionStatus === 'rejected' ? 'alert-danger' : 'alert-success') }} mb-3"
                style="border-radius: 12px;" role="alert">
                @if ($deletionStatus === 'pending')
                    <strong>{{ __('student.awaiting_approval') }}:</strong> Your account deletion request was submitted on
                    {{ $latestDeletionRequest->created_at->format('M d, Y') }}. We'll notify you once an admin reviews it.
                @elseif($deletionStatus === 'rejected')
                    <strong>Request rejected:</strong>
                    {{ $latestDeletionRequest->note ?? 'Please contact support for more details.' }}
                @elseif($deletionStatus === 'approved')
                    <strong>Approved:</strong> This request has already been processed.
                @endif
            </div>
        @endisset

        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 pt-2">
            <div>
                <h5 class="fw-bold mb-1 text-dark" style="font-size: 14px;">{{ __('student.delete_account') }}</h5>
                <p class="text-muted small mb-0" style="font-size: 12.5px; max-width: 480px; line-height: 1.4;">
                    {{ __('student.delete_account_desc') }}
                </p>
            </div>

            @if (isset($deletionStatus) && $deletionStatus === 'pending')
                <button type="button" class="btn btn-warning fw-bold px-4 py-2 d-inline-flex align-items-center gap-2" style="border-radius: 10px; font-size: 13px;" disabled>
                    <i class="hgi-stroke hgi-time-02"></i>
                    <span>{{ __('student.awaiting_approval') }}</span>
                </button>
            @else
                <button type="button" class="btn btn-outline-danger fw-bold px-4 py-2 d-inline-flex align-items-center gap-2" style="border-radius: 10px; font-size: 13px;" onclick="confirmDeleteAccount()">
                    <i class="hgi-stroke hgi-delete-02"></i>
                    <span>{{ __('student.delete_account') }}</span>
                </button>
            @endif
        </div>

        <form id="student-delete-account-form" action="{{ route('student.settings.account.destroy') }}" method="POST" class="d-none">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Avatar Live Preview
        const avatarInput = document.getElementById('avatarInput');
        const avatarPreview = document.getElementById('avatarPreview');

        if (avatarInput && avatarPreview) {
            avatarInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        avatarPreview.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Notification Preferences Auto-Save on change
        const notificationForm = document.getElementById('studentNotificationForm');
        if (notificationForm) {
            notificationForm.addEventListener('change', function(event) {
                if (event.target.classList.contains('notification-toggle')) {
                    notificationForm.submit();
                }
            });
        }
    });

    // Password Toggle Functionality
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            if (icon) {
                icon.className = 'hgi-stroke hgi-view-off-slash';
            }
        } else {
            input.type = 'password';
            if (icon) {
                icon.className = 'hgi-stroke hgi-view';
            }
        }
    }

    // SweetAlert2 Confirmation for Account Deletion
    function confirmDeleteAccount() {
        const form = document.getElementById('student-delete-account-form');
        if (!form) return;

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: "{{ __('student.delete_account_title') }}",
                text: "{{ __('student.delete_account_desc') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: "{{ __('student.yes_delete_it') }}",
                cancelButtonText: "{{ __('frontend.cancel') }}",
                confirmButtonColor: '#ef4444',
                cancelButtonColor: getComputedStyle(document.documentElement).getPropertyValue('--eduex-primary').trim() || '#635bff'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "{{ __('student.submitting_request') }}",
                        text: "{{ __('student.please_wait_deletion') }}",
                        icon: 'info',
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                            form.submit();
                        }
                    });
                }
            });
        } else {
            if (confirm("Are you sure you want to delete your account? This action cannot be undone.")) {
                form.submit();
            }
        }
    }
</script>
@endpush
@endsection

