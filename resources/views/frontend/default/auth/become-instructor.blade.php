@extends('layouts.instructor')

@section('content')
<div class="become-instructor-page py-5 px-3" style="background: linear-gradient(180deg, #f8fafc 0%, #edf2f7 100%); min-height: 100vh;">
    <!-- Top Navigation Bar -->
    <div class="container mb-4" style="max-width: 960px;">
        <div class="d-flex align-items-center justify-content-between py-2">
            <a href="{{ route('home') }}" class="d-inline-flex align-items-center text-decoration-none">
                <img src="{{ branding_asset(['dark_logo_path', 'logos.secondary', 'primary_logo_path', 'logos.primary'], 'assets/front/img/logo/black-logo.svg') }}" alt="{{ site_name() }}" style="max-height: 40px; height: auto;">
            </a>
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1 fw-semibold back-home-btn">
                <i class="hgi-stroke hgi-arrow-left-01 fs-6"></i> <span>{{ __('frontend.home') ?? 'Home' }}</span>
            </a>
        </div>
    </div>

    <div class="container" style="max-width: 960px;">
        <!-- Header -->
        <div class="text-center mb-5">
           
            <h1 class="fw-bold text-dark mb-2" style="letter-spacing: -0.02em; font-size: clamp(26px, 4vw, 36px);">{{ __('instructor.become_instructor') }}</h1>
            <p class="text-muted fs-6 mx-auto mb-0" style="max-width: 580px;">{{ __('instructor.become_instructor_subtitle') }}</p>
        </div>

        <!-- Main Form Card -->
        <div class="become-instructor-card bg-white p-4 p-md-5 rounded-4 shadow-sm border border-slate-200 mb-4">
            <form action="{{ route('instructor.register.submit') }}" method="POST" class="instructor-form" enctype="multipart/form-data">
                @csrf

                <!-- Section 1: Personal Information -->
                <div class="form-section-header d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div class="section-icon-badge rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(99, 91, 255, 0.1); color: var(--eduex-primary, #635bff); font-size: 20px;">
                        <i class="hgi-stroke hgi-user"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark" style="font-size: 17px;">{{ __('instructor.personal_info') }}</h5>
                        <p class="text-muted small mb-0">{{ __('auth.enter_personal_details') ?? 'Provide your personal details' }}</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="first_name" class="form-label fw-semibold small text-slate-700">{{ __('instructor.first_name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" placeholder="{{ __('instructor.enter_first_name') }}" class="form-control @error('first_name') is-invalid @enderror" required autocomplete="given-name" autofocus>
                        @error('first_name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="last_name" class="form-label fw-semibold small text-slate-700">{{ __('instructor.last_name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" placeholder="{{ __('instructor.enter_last_name') }}" class="form-control @error('last_name') is-invalid @enderror" required autocomplete="family-name">
                        @error('last_name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold small text-slate-700">{{ __('instructor.email_address') }} <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="{{ __('instructor.enter_email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold small text-slate-700">{{ __('instructor.phone_number') }} <span class="text-danger">*</span></label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="{{ __('instructor.enter_phone') }}" class="form-control @error('phone') is-invalid @enderror" required autocomplete="tel">
                        @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold small text-slate-700">{{ __('instructor.password') }} <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" placeholder="{{ __('instructor.enter_password') }}" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                            <button class="btn btn-outline-input-addon" type="button" id="togglePassword" aria-label="Toggle password visibility">
                                <i class="hgi-stroke hgi-view"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted small mt-1">{{ __('instructor.password_hint') }}</div>
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold small text-slate-700">{{ __('instructor.confirm_password') }} <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="{{ __('instructor.confirm_password_placeholder') }}" class="form-control" required autocomplete="new-password">
                            <button class="btn btn-outline-input-addon" type="button" id="togglePasswordConfirm" aria-label="Toggle password confirmation visibility">
                                <i class="hgi-stroke hgi-view"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="bio" class="form-label fw-semibold small text-slate-700">{{ __('instructor.bio') }} <span class="text-danger">*</span></label>
                        <textarea name="bio" id="bio" placeholder="{{ __('instructor.bio_placeholder') }}" class="form-control @error('bio') is-invalid @enderror" rows="4" required>{{ old('bio') }}</textarea>
                        @error('bio')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Section 2: Professional Experience -->
                <div class="form-section-header d-flex align-items-center gap-3 mb-4 pb-3 border-bottom pt-3">
                    <div class="section-icon-badge rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(245, 158, 11, 0.12); color: #d97706; font-size: 20px;">
                        <i class="hgi-stroke hgi-briefcase-02"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark" style="font-size: 17px;">{{ __('instructor.professional_experience') }}</h5>
                        <p class="text-muted small mb-0">{{ __('instructor.professional_experience_desc') ?? 'Tell us about your industry and teaching expertise' }}</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="years_experience" class="form-label fw-semibold small text-slate-700 d-block">{{ __('instructor.years_experience') }} <span class="text-danger">*</span></label>
                        <select name="years_experience" id="years_experience" class="form-select @error('years_experience') is-invalid @enderror" required>
                            <option value="">{{ __('instructor.select_years') }}</option>
                            <option value="0-1" {{ old('years_experience') == '0-1' ? 'selected' : '' }}>{{ __('instructor.years_0_1') }}</option>
                            <option value="2-5" {{ old('years_experience') == '2-5' ? 'selected' : '' }}>{{ __('instructor.years_2_5') }}</option>
                            <option value="6-10" {{ old('years_experience') == '6-10' ? 'selected' : '' }}>{{ __('instructor.years_6_10') }}</option>
                            <option value="10+" {{ old('years_experience') == '10+' ? 'selected' : '' }}>{{ __('instructor.years_10_plus') }}</option>
                        </select>
                        @error('years_experience')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="specialization" class="form-label fw-semibold small text-slate-700">{{ __('instructor.specialization') }} <span class="text-danger">*</span></label>
                        <input type="text" name="specialization" id="specialization" value="{{ old('specialization') }}" placeholder="{{ __('instructor.specialization_placeholder') }}" class="form-control @error('specialization') is-invalid @enderror" required>
                        @error('specialization')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="previous_experience" class="form-label fw-semibold small text-slate-700">{{ __('instructor.previous_experience') }} <span class="text-danger">*</span></label>
                        <textarea name="previous_experience" id="previous_experience" placeholder="{{ __('instructor.previous_experience_placeholder') }}" class="form-control @error('previous_experience') is-invalid @enderror" rows="3" required>{{ old('previous_experience') }}</textarea>
                        @error('previous_experience')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Section 3: Education Background -->
                <div class="form-section-header d-flex align-items-center gap-3 mb-4 pb-3 border-bottom pt-3">
                    <div class="section-icon-badge rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(37, 99, 235, 0.12); color: #2563eb; font-size: 20px;">
                        <i class="hgi-stroke hgi-graduation-scroll"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark" style="font-size: 17px;">{{ __('instructor.education_background') }}</h5>
                        <p class="text-muted small mb-0">{{ __('instructor.education_background_desc') ?? 'Your academic qualifications and credentials' }}</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="highest_degree" class="form-label fw-semibold small text-slate-700 d-block">{{ __('instructor.highest_degree') }} <span class="text-danger">*</span></label>
                        <select name="highest_degree" id="highest_degree" class="form-select @error('highest_degree') is-invalid @enderror" required>
                            <option value="">{{ __('instructor.select_degree') }}</option>
                            <option value="High School" {{ old('highest_degree') == 'High School' ? 'selected' : '' }}>{{ __('instructor.degree_high_school') }}</option>
                            <option value="Bachelor's" {{ old('highest_degree') == "Bachelor's" ? 'selected' : '' }}>{{ __('instructor.degree_bachelors') }}</option>
                            <option value="Master's" {{ old('highest_degree') == "Master's" ? 'selected' : '' }}>{{ __('instructor.degree_masters') }}</option>
                            <option value="PhD" {{ old('highest_degree') == 'PhD' ? 'selected' : '' }}>{{ __('instructor.degree_phd') }}</option>
                            <option value="Other" {{ old('highest_degree') == 'Other' ? 'selected' : '' }}>{{ __('instructor.degree_other') }}</option>
                        </select>
                        @error('highest_degree')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="field_of_study" class="form-label fw-semibold small text-slate-700">{{ __('instructor.field_of_study') }} <span class="text-danger">*</span></label>
                        <input type="text" name="field_of_study" id="field_of_study" value="{{ old('field_of_study') }}" placeholder="{{ __('instructor.field_of_study_placeholder') }}" class="form-control @error('field_of_study') is-invalid @enderror" required>
                        @error('field_of_study')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="certifications" class="form-label fw-semibold small text-slate-700">{{ __('instructor.certifications') }}</label>
                        <textarea name="certifications" id="certifications" placeholder="{{ __('instructor.certifications_placeholder') }}" class="form-control" rows="3">{{ old('certifications') }}</textarea>
                        <div class="form-text text-muted small mt-1">{{ __('instructor.certifications_hint') }}</div>
                    </div>
                </div>

                <!-- Section 4: Documents & Attachments -->
                <div class="form-section-header d-flex align-items-center gap-3 mb-4 pb-3 border-bottom pt-3">
                    <div class="section-icon-badge rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(139, 92, 246, 0.12); color: #7c3aed; font-size: 20px;">
                        <i class="hgi-stroke hgi-attachment"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark" style="font-size: 17px;">{{ __('instructor.documents_profile') }}</h5>
                        <p class="text-muted small mb-0">{{ __('instructor.resume_cv_desc') ?? 'Upload your verified identification documents' }}</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-slate-700">{{ __('instructor.profile_photo') }} <span class="text-danger">*</span></label>
                        <div class="upload-box-wrapper p-3 rounded-3 border border-slate-200 bg-slate-50 text-center">
                            <i class="hgi-stroke hgi-image-01 text-muted fs-3 mb-2 d-block"></i>
                            <input type="file" name="profile_photo" id="profile_photo" accept="image/*" class="form-control form-control-sm @error('profile_photo') is-invalid @enderror" required>
                            <span class="form-text text-muted d-block small mt-2">{{ __('instructor.photo_upload_hint') ?? 'PNG, JPG up to 5MB' }}</span>
                        </div>
                        @error('profile_photo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-slate-700">{{ __('instructor.resume_cv') }} <span class="text-danger">*</span></label>
                        <div class="upload-box-wrapper p-3 rounded-3 border border-slate-200 bg-slate-50 text-center">
                            <i class="hgi-stroke hgi-document-attachment text-muted fs-3 mb-2 d-block"></i>
                            <input type="file" name="resume" id="resume" accept=".pdf,.doc,.docx" class="form-control form-control-sm @error('resume') is-invalid @enderror" required>
                            <span class="form-text text-muted d-block small mt-2">{{ __('instructor.resume_upload_hint') ?? 'PDF, DOC, DOCX up to 10MB' }}</span>
                        </div>
                        @error('resume')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mt-3">
                        <x-recaptcha-widget class="mb-2" action="instructor_register" />
                    </div>

                    <div class="col-12">
                        <div class="form-check p-3 rounded-3 bg-slate-50 border border-slate-200">
                            <input class="form-check-input ms-0 me-2" type="checkbox" name="terms" id="terms" required style="width: 18px; height: 18px; cursor: pointer;">
                            <label class="form-check-label small fw-medium text-slate-700" for="terms" style="cursor: pointer;">
                                {{ __('instructor.i_agree_to') }} <a href="#" class="text-primary fw-semibold text-decoration-none">{{ __('instructor.terms_of_service') }}</a> {{ __('instructor.and') }}
                                <a href="#" class="text-primary fw-semibold text-decoration-none">{{ __('instructor.privacy_policy') }}</a> <span class="text-danger">*</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center pt-4 border-top">
                    <button type="submit" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-bold shadow-sm d-inline-flex align-items-center gap-2 justify-content-center" style="background: var(--eduex-primary, #635bff); border-color: var(--eduex-primary, #635bff); min-width: 240px;" id="instructorSubmitBtn">
                        <span>{{ __('instructor.submit_application') }}</span>
                        <i class="hgi-stroke hgi-arrow-right-01 fs-5"></i>
                    </button>
                    <p class="mt-3 mb-0 small text-muted">
                        {{ __('instructor.already_have_account') }}
                        <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none ms-1">{{ __('instructor.sign_in') }}</a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Info Highlights Card -->
        <div class="become-instructor-highlights bg-white p-4 p-md-5 rounded-4 border border-slate-200 shadow-sm">
            <div class="text-center mb-4">
                <h5 class="fw-bold text-dark mb-1 d-flex align-items-center justify-content-center gap-2">
                   {{ __('instructor.why_become_instructor') }}
                </h5>
                <p class="text-muted small mb-0">{{ __('instructor.join_instructors_desc') }}</p>
            </div>

            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <div class="p-3 rounded-3 bg-slate-50 border border-slate-100 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px; background: rgba(99, 91, 255, 0.1); color: var(--eduex-primary, #635bff);">
                            <i class="hgi-stroke hgi-globe-02 fs-5"></i>
                        </div>
                        <span class="fw-semibold text-slate-800 small">{{ __('instructor.reach_students') }}</span>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="p-3 rounded-3 bg-slate-50 border border-slate-100 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px; background: rgba(16, 185, 129, 0.1); color: #10b981;">
                            <i class="hgi-stroke hgi-calendar-03 fs-5"></i>
                        </div>
                        <span class="fw-semibold text-slate-800 small">{{ __('instructor.set_schedule') }}</span>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="p-3 rounded-3 bg-slate-50 border border-slate-100 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px; background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                            <i class="hgi-stroke hgi-coins-swap fs-5"></i>
                        </div>
                        <span class="fw-semibold text-slate-800 small">{{ __('instructor.earn_money') }}</span>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="p-3 rounded-3 bg-slate-50 border border-slate-100 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px; background: rgba(236, 72, 153, 0.1); color: #ec4899;">
                            <i class="hgi-stroke hgi-medal-star fs-5"></i>
                        </div>
                        <span class="fw-semibold text-slate-800 small">{{ __('instructor.build_brand') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .bg-slate-50 {
        background-color: #f8fafc !important;
    }
    .text-slate-700 {
        color: #334155 !important;
    }
    .text-slate-800 {
        color: #1e293b !important;
    }
    .border-slate-100 {
        border-color: #f1f5f9 !important;
    }
    .border-slate-200 {
        border-color: #e2e8f0 !important;
    }

    .become-instructor-page .form-control,
    .become-instructor-page .form-select {
        border-radius: 12px;
        height: 48px;
        border: 1.5px solid #e2e8f0;
        font-size: 14px;
        font-weight: 500;
        color: #1e293b;
        background-color: #ffffff;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .become-instructor-page textarea.form-control {
        height: auto;
        min-height: 100px;
    }

    .become-instructor-page .form-control:focus,
    .become-instructor-page .form-select:focus {
        border-color: var(--eduex-primary, #635bff);
        box-shadow: 0 0 0 3px rgba(99, 91, 255, 0.12);
        background-color: #ffffff;
    }

    /* Force nice-select to be 100% full width and aligned */
    .become-instructor-page .nice-select {
        width: 100% !important;
        float: none !important;
        display: flex !important;
        align-items: center !important;
        height: 48px !important;
        line-height: 46px !important;
        border-radius: 12px !important;
        border: 1.5px solid #e2e8f0 !important;
        padding-left: 14px !important;
        padding-right: 34px !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        color: #1e293b !important;
        background-color: #ffffff !important;
        box-sizing: border-box !important;
    }

    .become-instructor-page .nice-select:focus,
    .become-instructor-page .nice-select.open {
        border-color: var(--eduex-primary, #635bff) !important;
        box-shadow: 0 0 0 3px rgba(99, 91, 255, 0.12) !important;
        z-index: 1050 !important;
    }

    .become-instructor-page .nice-select .list {
        width: 100% !important;
        border-radius: 12px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 15px 35px rgba(15, 23, 42, 0.14) !important;
        z-index: 1060 !important;
        margin-top: 6px !important;
    }

    .become-instructor-page .input-group > .form-control {
        border-top-right-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }

    .btn-outline-input-addon {
        border: 1.5px solid #e2e8f0;
        border-left: none;
        border-top-right-radius: 12px !important;
        border-bottom-right-radius: 12px !important;
        color: #64748b;
        background: #f8fafc;
        padding: 0 16px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-outline-input-addon:hover {
        background: #f1f5f9;
        color: #1e293b;
        border-color: #cbd5e1;
    }

    .back-home-btn {
        border-color: #e2e8f0;
        color: #475569;
        background: #ffffff;
        transition: all 0.2s ease;
    }

    .back-home-btn:hover {
        background: #f8fafc;
        color: #0f172a;
        border-color: #cbd5e1;
        transform: translateX(-2px);
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
        const passwordConfirm = document.getElementById('password_confirmation');

        function setupToggle(btn, input) {
            if (btn && input) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const isPassword = input.getAttribute('type') === 'password';
                    input.setAttribute('type', isPassword ? 'text' : 'password');
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('hgi-view', !isPassword);
                        icon.classList.toggle('hgi-view-off-slash', isPassword);
                    }
                });
            }
        }

        setupToggle(togglePassword, password);
        setupToggle(togglePasswordConfirm, passwordConfirm);

        const instructorForm = document.querySelector('.instructor-form');
        const submitBtn = document.getElementById('instructorSubmitBtn');
        if (instructorForm && submitBtn) {
            instructorForm.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span>{{ __('instructor.submitting') }}</span> <i class="hgi-stroke hgi-loading fa-spin ms-1"></i>';
            });
        }
    });
</script>
@endpush

