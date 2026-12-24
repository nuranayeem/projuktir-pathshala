@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Top Greeting / Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('instructor.account_settings') }}</h2>
            </div>
            <p class="eduex-greeting-subtitle mb-0">Manage your instructor profile details, password security, notification preferences, and account privacy.</p>
        </div>
    </div>

    <!-- Section 1: Profile Information -->
    <div class="eduex-settings-card">
        <div class="eduex-settings-header">
            <h4 class="eduex-settings-title">
                <i class="hgi-stroke hgi-user text-primary" style="font-size: 20px;"></i>
                <span>{{ __('instructor.profile_info') }}</span>
            </h4>
            <p class="eduex-settings-subtitle">{{ __('instructor.profile_info_desc') }}</p>
        </div>

        <form id="profileForm" action="{{ route('instructor.settings.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Avatar Upload Row -->
            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3 mb-4 pb-3 border-bottom">
                <div class="eduex-avatar-upload-box" onclick="document.getElementById('avatarInput').click();">
                    <img src="{{ $profile['avatar'] }}" alt="{{ $profile['name'] }}" id="avatarPreview">
                    <div class="eduex-avatar-overlay">
                        <i class="hgi-stroke hgi-camera-01" style="font-size: 20px;"></i>
                        <span>{{ __('instructor.change_photo') }}</span>
                    </div>
                </div>
                <input type="file" name="avatar" id="avatarInput" accept="image/*" class="d-none">

                <div>
                    <label class="eduex-input-label mb-1">{{ __('instructor.profile_picture') }}</label>
                    <p class="text-muted small mb-2" style="font-size: 12px; line-height: 1.4;">
                        {{ __('instructor.avatar_hint') ?? 'JPG, PNG or WebP. Max 5MB (recommended 500x500px).' }}
                    </p>
                    <button type="button" class="eduex-filter-btn px-3 py-1.5" onclick="document.getElementById('avatarInput').click();" style="font-size: 12px; border-radius: 8px;">
                        <i class="hgi-stroke hgi-upload-01"></i>
                        <span>Upload Photo</span>
                    </button>
                </div>
                @error('avatar')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Basic Information Fields -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="eduex-input-label">
                        {{ __('instructor.full_name') }} <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" class="eduex-input-text @error('name') is-invalid @enderror"
                           value="{{ old('name', $profile['name']) }}" required placeholder="{{ __('instructor.enter_full_name') }}">
                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="eduex-input-label">
                        {{ __('instructor.email_address') }} <span class="text-danger">*</span>
                    </label>
                    <input type="email" name="email" class="eduex-input-text @error('email') is-invalid @enderror"
                           value="{{ old('email', $profile['email']) }}" required placeholder="{{ __('instructor.enter_email') }}">
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label class="eduex-input-label">
                        {{ __('instructor.phone_number') }}
                    </label>
                    <input type="tel" name="phone" class="eduex-input-text @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $profile['phone']) }}" placeholder="{{ __('instructor.enter_phone') }}">
                    @error('phone')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="eduex-input-label">
                        {{ __('instructor.bio_label') }}
                    </label>
                    <textarea name="bio" class="eduex-input-text @error('bio') is-invalid @enderror" rows="4" style="height: auto; min-height: 100px;" placeholder="{{ __('instructor.bio_placeholder') }}">{{ old('bio', $profile['bio']) }}</textarea>
                    <div class="form-text text-muted small" style="font-size: 11.5px;">{{ __('instructor.bio_hint') }}</div>
                    @error('bio')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Professional Experience Section -->
            <div class="pt-3 border-top mb-3">
                <h6 class="fw-bold mb-1 text-dark" style="font-size: 15px;">
                    <i class="hgi-stroke hgi-briefcase-02 text-primary me-1"></i>
                    {{ __('instructor.professional_experience') }}
                </h6>
                <p class="text-muted small mb-3">{{ __('instructor.professional_experience_desc') ?? 'Highlight your professional background, specialization, and teaching experience.' }}</p>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="eduex-input-label">
                        {{ __('instructor.specialization') }}
                    </label>
                    <input type="text" name="specialization" class="eduex-input-text @error('specialization') is-invalid @enderror"
                           value="{{ old('specialization', $profile['specialization']) }}" placeholder="{{ __('instructor.specialization_placeholder') }}">
                    @error('specialization')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="eduex-input-label">
                        {{ __('instructor.years_experience') }}
                    </label>
                    @php
                        $currentYears = old('years_experience', $profile['years_experience']);
                        $standardYears = ['0-1', '2-5', '6-10', '10+'];
                    @endphp
                    <select name="years_experience" class="eduex-input-text @error('years_experience') is-invalid @enderror" style="height: 44px;">
                        <option value="">{{ __('instructor.select_years') }}</option>
                        <option value="0-1" {{ $currentYears === '0-1' ? 'selected' : '' }}>{{ __('instructor.years_0_1') }}</option>
                        <option value="2-5" {{ $currentYears === '2-5' ? 'selected' : '' }}>{{ __('instructor.years_2_5') }}</option>
                        <option value="6-10" {{ $currentYears === '6-10' ? 'selected' : '' }}>{{ __('instructor.years_6_10') }}</option>
                        <option value="10+" {{ $currentYears === '10+' ? 'selected' : '' }}>{{ __('instructor.years_10_plus') }}</option>
                        @if ($currentYears && !in_array($currentYears, $standardYears))
                            <option value="{{ $currentYears }}" selected>{{ $currentYears }} {{ is_numeric($currentYears) ? 'Years' : '' }}</option>
                        @endif
                    </select>
                    @error('years_experience')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="eduex-input-label">
                        {{ __('instructor.previous_experience') }}
                    </label>
                    <textarea name="previous_experience" class="eduex-input-text @error('previous_experience') is-invalid @enderror" rows="3" style="height: auto; min-height: 85px;" placeholder="{{ __('instructor.previous_experience_placeholder') }}">{{ old('previous_experience', $profile['previous_experience']) }}</textarea>
                    @error('previous_experience')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Education & Qualifications Section -->
            <div class="pt-3 border-top mb-3">
                <h6 class="fw-bold mb-1 text-dark" style="font-size: 15px;">
                    <i class="hgi-stroke hgi-graduation-scroll text-primary me-1"></i>
                    {{ __('instructor.education_background') }}
                </h6>
                <p class="text-muted small mb-3">{{ __('instructor.education_background_desc') ?? 'Your academic background, degrees, and professional certifications.' }}</p>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="eduex-input-label">
                        {{ __('instructor.highest_degree') }}
                    </label>
                    @php
                        $currentDegree = old('highest_degree', $profile['highest_degree']);
                        $standardDegrees = ['High School', "Bachelor's", "Master's", 'PhD', 'Other'];
                    @endphp
                    <select name="highest_degree" class="eduex-input-text @error('highest_degree') is-invalid @enderror" style="height: 44px;">
                        <option value="">{{ __('instructor.select_degree') }}</option>
                        <option value="High School" {{ $currentDegree === 'High School' ? 'selected' : '' }}>{{ __('instructor.degree_high_school') }}</option>
                        <option value="Bachelor's" {{ $currentDegree === "Bachelor's" ? 'selected' : '' }}>{{ __('instructor.degree_bachelors') }}</option>
                        <option value="Master's" {{ $currentDegree === "Master's" ? 'selected' : '' }}>{{ __('instructor.degree_masters') }}</option>
                        <option value="PhD" {{ $currentDegree === 'PhD' ? 'selected' : '' }}>{{ __('instructor.degree_phd') }}</option>
                        <option value="Other" {{ $currentDegree === 'Other' ? 'selected' : '' }}>{{ __('instructor.degree_other') }}</option>
                        @if ($currentDegree && !in_array($currentDegree, $standardDegrees))
                            <option value="{{ $currentDegree }}" selected>{{ $currentDegree }}</option>
                        @endif
                    </select>
                    @error('highest_degree')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="eduex-input-label">
                        {{ __('instructor.field_of_study') }}
                    </label>
                    <input type="text" name="field_of_study" class="eduex-input-text @error('field_of_study') is-invalid @enderror"
                           value="{{ old('field_of_study', $profile['field_of_study']) }}" placeholder="{{ __('instructor.field_of_study_placeholder') }}">
                    @error('field_of_study')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="eduex-input-label">
                        {{ __('instructor.certifications') }}
                    </label>
                    <textarea name="certifications" class="eduex-input-text @error('certifications') is-invalid @enderror" rows="3" style="height: auto; min-height: 85px;" placeholder="{{ __('instructor.certifications_placeholder') }}">{{ old('certifications', $profile['certifications']) }}</textarea>
                    <div class="form-text text-muted small" style="font-size: 11.5px;">{{ __('instructor.certifications_hint') }}</div>
                    @error('certifications')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Resume / CV Section -->
            <div class="pt-3 border-top mb-3">
                <h6 class="fw-bold mb-1 text-dark" style="font-size: 15px;">
                    <i class="hgi-stroke hgi-file-attachment text-primary me-1"></i>
                    {{ __('instructor.resume_cv') }}
                </h6>
                <p class="text-muted small mb-3">{{ __('instructor.resume_cv_desc') ?? 'Upload or update your CV / Resume document (PDF, DOC, DOCX up to 10MB).' }}</p>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12">
                    @if ($profile['resume'])
                        <div class="d-flex flex-wrap align-items-center justify-content-between p-3 rounded-3 mb-3" style="background: rgba(37, 99, 235, 0.05); border: 1px solid rgba(37, 99, 235, 0.15);">
                            <div class="d-flex align-items-center gap-2">
                                <div class="d-flex align-items-center justify-content-center rounded-2" style="width: 36px; height: 36px; background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                                    <i class="hgi-stroke hgi-file-01" style="font-size: 20px;"></i>
                                </div>
                                <div>
                                    <span class="fw-semibold text-dark d-block" style="font-size: 13.5px;">Current Resume</span>
                                    <span class="text-muted small" style="font-size: 11.5px;">{{ $profile['resume_filename'] }}</span>
                                </div>
                            </div>
                            <a href="{{ $profile['resume'] }}" target="_blank" class="eduex-filter-btn px-3 py-1.5" style="font-size: 12px; border-radius: 8px;">
                                <i class="hgi-stroke hgi-eye"></i>
                                <span>View / Download</span>
                            </a>
                        </div>
                    @endif

                    <label class="eduex-input-label">
                        {{ $profile['resume'] ? __('instructor.upload_new_resume') ?? 'Upload New Resume / CV' : __('instructor.resume_cv') }}
                    </label>
                    <input type="file" name="resume" accept=".pdf,.doc,.docx" class="eduex-input-text @error('resume') is-invalid @enderror" style="height: auto; padding: 10px 14px;">
                    <div class="form-text text-muted small" style="font-size: 11.5px;">Supported formats: PDF, DOC, DOCX (Max 10MB)</div>
                    @error('resume')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Social Media Profiles Section -->
            <div class="pt-3 border-top mb-3">
                <h6 class="fw-bold mb-1 text-dark" style="font-size: 15px;">{{ __('instructor.social_links') }}</h6>
                <p class="text-muted small mb-3">{{ __('instructor.social_links_desc') }}</p>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="eduex-input-label">LinkedIn</label>
                    <input type="url" name="linkedin" class="eduex-input-text @error('linkedin') is-invalid @enderror" value="{{ old('linkedin', $profile['linkedin']) }}" placeholder="https://linkedin.com/in/username">
                    @error('linkedin')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="eduex-input-label">Twitter / X</label>
                    <input type="url" name="twitter" class="eduex-input-text @error('twitter') is-invalid @enderror" value="{{ old('twitter', $profile['twitter']) }}" placeholder="https://twitter.com/username">
                    @error('twitter')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="eduex-input-label">Facebook</label>
                    <input type="url" name="facebook" class="eduex-input-text @error('facebook') is-invalid @enderror" value="{{ old('facebook', $profile['facebook']) }}" placeholder="https://facebook.com/username">
                    @error('facebook')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="eduex-input-label">YouTube</label>
                    <input type="url" name="youtube" class="eduex-input-text @error('youtube') is-invalid @enderror" value="{{ old('youtube', $profile['youtube']) }}" placeholder="https://youtube.com/@username">
                    @error('youtube')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="d-flex align-items-center gap-2 pt-2 border-top">
                <button type="submit" class="eduex-filter-btn px-4">
                    <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                    <span>{{ __('instructor.save_changes') }}</span>
                </button>
                <button type="button" class="eduex-reset-btn" onclick="document.getElementById('profileForm').reset();">
                    <i class="hgi-stroke hgi-reload"></i>
                    <span>{{ __('instructor.cancel_btn') }}</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Section 2: Password & Security -->
    <div class="eduex-settings-card">
        <div class="eduex-settings-header">
            <h4 class="eduex-settings-title">
                <i class="hgi-stroke hgi-lock-password text-primary" style="font-size: 20px;"></i>
                <span>{{ __('instructor.change_password') }}</span>
            </h4>
            <p class="eduex-settings-subtitle">{{ __('instructor.change_password_desc') }}</p>
        </div>

        <form id="passwordForm" action="{{ route('instructor.settings.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-4">
                <div class="col-md-12">
                    <label class="eduex-input-label">{{ __('instructor.current_password') }} <span class="text-danger">*</span></label>
                    <div class="eduex-password-wrapper">
                        <input type="password" name="current_password" id="currentPassword"
                               class="eduex-input-text @error('current_password') is-invalid @enderror"
                               required placeholder="{{ __('instructor.enter_current_password') }}">
                        <button type="button" class="eduex-password-toggle" onclick="togglePassword('currentPassword', this)" title="Toggle password visibility">
                            <i class="hgi-stroke hgi-view"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="eduex-input-label">{{ __('instructor.new_password') }} <span class="text-danger">*</span></label>
                    <div class="eduex-password-wrapper">
                        <input type="password" name="new_password" id="newPassword"
                               class="eduex-input-text @error('new_password') is-invalid @enderror"
                               required placeholder="{{ __('instructor.enter_new_password') }}">
                        <button type="button" class="eduex-password-toggle" onclick="togglePassword('newPassword', this)" title="Toggle password visibility">
                            <i class="hgi-stroke hgi-view"></i>
                        </button>
                    </div>
                    <small class="text-muted" style="font-size: 11.5px;">{{ __('instructor.min_8_chars') }}</small>
                    @error('new_password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="eduex-input-label">{{ __('instructor.confirm_password') }} <span class="text-danger">*</span></label>
                    <div class="eduex-password-wrapper">
                        <input type="password" name="new_password_confirmation" id="confirmPassword"
                               class="eduex-input-text"
                               required placeholder="{{ __('instructor.confirm_password') }}">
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
                    <span>{{ __('instructor.update_password') }}</span>
                </button>
                <button type="button" class="eduex-reset-btn" onclick="document.getElementById('passwordForm').reset();">
                    <i class="hgi-stroke hgi-reload"></i>
                    <span>{{ __('instructor.cancel_btn') }}</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Section 3: Notification Preferences -->
    <div class="eduex-settings-card">
        <div class="eduex-settings-header">
            <h4 class="eduex-settings-title">
                <i class="hgi-stroke hgi-notification-02 text-primary" style="font-size: 20px;"></i>
                <span>{{ __('instructor.account_settings') ?? 'Notification Preferences' }}</span>
            </h4>
            <p class="eduex-settings-subtitle">{{ __('instructor.account_settings_desc') }}</p>
        </div>

        <form action="{{ route('instructor.settings.notifications.update') }}" method="POST" id="instructorNotificationForm">
            @csrf
            @method('PUT')

            <div class="eduex-switch-row">
                <div>
                    <h5 class="eduex-switch-title">{{ __('instructor.email_notifications') }}</h5>
                    <p class="eduex-switch-desc">{{ __('instructor.email_notifications_desc') }}</p>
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
                    <h5 class="eduex-switch-title">{{ __('instructor.course_updates') }}</h5>
                    <p class="eduex-switch-desc">{{ __('instructor.course_updates_desc') }}</p>
                </div>
                <label class="eduex-switch-toggle">
                    <input type="hidden" name="course_updates" value="0">
                    <input type="checkbox" class="notification-toggle" name="course_updates" value="1"
                        {{ data_get($notificationSettings, 'course_updates', true) ? 'checked' : '' }}>
                    <span class="eduex-switch-slider"></span>
                </label>
            </div>

            <div class="eduex-switch-row">
                <div>
                    <h5 class="eduex-switch-title">{{ __('instructor.review_notifications') }}</h5>
                    <p class="eduex-switch-desc">{{ __('instructor.review_notifications_desc') }}</p>
                </div>
                <label class="eduex-switch-toggle">
                    <input type="hidden" name="review_notifications" value="0">
                    <input type="checkbox" class="notification-toggle" name="review_notifications" value="1"
                        {{ data_get($notificationSettings, 'review_notifications', true) ? 'checked' : '' }}>
                    <span class="eduex-switch-slider"></span>
                </label>
            </div>

            <div class="eduex-switch-row">
                <div>
                    <h5 class="eduex-switch-title">{{ __('instructor.message_notifications') }}</h5>
                    <p class="eduex-switch-desc">{{ __('instructor.message_notifications_desc') }}</p>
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
                    <h5 class="eduex-switch-title">{{ __('instructor.marketing_emails') }}</h5>
                    <p class="eduex-switch-desc">{{ __('instructor.marketing_emails_desc') }}</p>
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
                <i class="hgi-stroke hgi-alert-02 text-danger" style="font-size: 20px;"></i>
                <span>{{ __('instructor.danger_zone') }}</span>
            </h4>
            <p class="eduex-settings-subtitle">{{ __('instructor.danger_zone_desc') }}</p>
        </div>

        @isset($latestDeletionRequest)
            @php($deletionStatus = $latestDeletionRequest->status)
            <div class="alert {{ $deletionStatus === 'pending' ? 'alert-warning' : ($deletionStatus === 'rejected' ? 'alert-danger' : 'alert-success') }} mb-3"
                style="border-radius: 12px;" role="alert">
                @if ($deletionStatus === 'pending')
                    <strong>{{ __('instructor.awaiting_approval_label') }}:</strong> {{ __('instructor.deletion_request_submitted', ['date' => $latestDeletionRequest->created_at->format('M d, Y')]) }}
                @elseif($deletionStatus === 'rejected')
                    <strong>{{ __('instructor.request_rejected_label') }}:</strong> {{ $latestDeletionRequest->note ?? __('instructor.contact_support_note') }}
                @elseif($deletionStatus === 'approved')
                    <strong>{{ __('instructor.approved_label') }}:</strong> {{ __('instructor.request_processed') }}
                @endif
            </div>
        @endisset

        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 pt-2">
            <div>
                <h5 class="fw-bold mb-1 text-dark" style="font-size: 14px;">{{ __('instructor.delete_account') }}</h5>
                <p class="text-muted small mb-0" style="font-size: 12.5px; max-width: 480px; line-height: 1.4;">
                    {{ __('instructor.delete_account_desc') }}
                </p>
            </div>

            @if (isset($deletionStatus) && $deletionStatus === 'pending')
                <button type="button" class="btn btn-warning fw-bold px-4 py-2 d-inline-flex align-items-center gap-2" style="border-radius: 10px; font-size: 13px;" disabled>
                    <i class="hgi-stroke hgi-time-02"></i>
                    <span>{{ __('instructor.awaiting_approval') }}</span>
                </button>
            @else
                <button type="button" class="btn btn-outline-danger fw-bold px-4 py-2 d-inline-flex align-items-center gap-2" style="border-radius: 10px; font-size: 13px;" onclick="confirmDeleteAccount()">
                    <i class="hgi-stroke hgi-delete-02"></i>
                    <span>{{ __('instructor.delete_account') }}</span>
                </button>
            @endif
        </div>

        <form id="instructor-delete-account-form" action="{{ route('instructor.settings.account.destroy') }}" method="POST" class="d-none">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
@endsection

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
        const notificationForm = document.getElementById('instructorNotificationForm');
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
        const form = document.getElementById('instructor-delete-account-form');
        if (!form) return;

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: "{{ __('instructor.delete_account_confirm_title') }}",
                text: "{{ __('instructor.delete_account_confirm_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: "{{ __('instructor.yes_delete_it') }}",
                cancelButtonText: "{{ __('instructor.cancel_btn') }}",
                confirmButtonColor: '#ef4444',
                cancelButtonColor: getComputedStyle(document.documentElement).getPropertyValue('--eduex-primary').trim() || '#635bff'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Submitting request...",
                        text: "Please wait while we submit your account deletion request for admin approval.",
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
