@extends('layouts.instructor')

@section('content')
    <div class="course-builder-wrapper">
        <!-- Top Sticky Header -->
        <header class="course-builder-topbar">
            <div class="container-fluid px-3 px-md-4">
                <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap py-3">
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ route('instructor.courses') }}" class="btn-builder-back" title="Back to Courses">
                            <i class="hgi-stroke hgi-arrow-left-01"></i>
                        </a>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h1 class="builder-main-title mb-0">
                                    @isset($course)
                                        Edit Course
                                    @else
                                        Course Studio
                                    @endisset
                                </h1>
                                @isset($course)
                                    <span class="badge-status-pill {{ $course->status === 'published' ? 'bg-success-soft text-success' : 'bg-warning-soft text-warning' }}">
                                        {{ ucfirst($course->status ?? 'Draft') }}
                                    </span>
                                @else
                                    <span class="badge-status-pill bg-primary-soft text-primary">New Course</span>
                                @endisset
                            </div>
                            <p class="text-muted small mb-0 d-none d-sm-block">Design, structure, and publish your course in 3 simple steps</p>
                        </div>
                    </div>

                    <!-- Wizard Stepper Navigation -->
                    <div class="builder-stepper-nav d-none d-md-flex align-items-center gap-2">
                        <button type="button" class="stepper-step active" data-step="1" onclick="changeStep(1)">
                            <span class="step-badge">1</span>
                            <span class="step-info">
                                <span class="step-name">Basics</span>
                                <span class="step-sub">General & Media</span>
                            </span>
                        </button>
                        <div class="stepper-divider"><i class="hgi-stroke hgi-arrow-right-01"></i></div>
                        <button type="button" class="stepper-step" data-step="2" onclick="changeStep(2)">
                            <span class="step-badge">2</span>
                            <span class="step-info">
                                <span class="step-name">Curriculum</span>
                                <span class="step-sub">Topics & Lessons</span>
                            </span>
                        </button>
                        <div class="stepper-divider"><i class="hgi-stroke hgi-arrow-right-01"></i></div>
                        <button type="button" class="stepper-step" data-step="3" onclick="changeStep(3)">
                            <span class="step-badge">3</span>
                            <span class="step-info">
                                <span class="step-name">Publish</span>
                                <span class="step-sub">Settings & Review</span>
                            </span>
                        </button>
                    </div>

                    <!-- Top Action Buttons -->
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2 d-none d-lg-inline-flex align-items-center gap-2" onclick="submitForm(false)">
                            <i class="hgi-stroke hgi-bookmark-02"></i>
                            <span>Save Draft</span>
                        </button>
                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 shadow-sm" id="publishBtnTop" onclick="submitForm(true)">
                            <i class="hgi-stroke hgi-sent"></i>
                            <span>Submit for Review</span>
                        </button>
                    </div>
                </div>

                <!-- Mobile Stepper Tab Bar -->
                <div class="builder-stepper-mobile d-flex d-md-none justify-content-between pt-2 pb-3 border-top">
                    <button type="button" class="mobile-step active flex-grow-1" data-step="1" onclick="changeStep(1)">
                        <span class="mobile-step-num">1</span> Basics
                    </button>
                    <button type="button" class="mobile-step flex-grow-1" data-step="2" onclick="changeStep(2)">
                        <span class="mobile-step-num">2</span> Curriculum
                    </button>
                    <button type="button" class="mobile-step flex-grow-1" data-step="3" onclick="changeStep(3)">
                        <span class="mobile-step-num">3</span> Publish
                    </button>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="course-builder-body py-4 py-md-5">
            <div class="container-fluid px-3 px-md-4 max-w-1400">
                <form id="courseBuilderForm" class="course-builder-form" method="POST"
                    action="@isset($course){{ route('instructor.courses.update', $course->id) }}@else{{ route('instructor.courses.store') }}@endisset"
                    enctype="multipart/form-data">
                    @csrf
                    @isset($course)
                        @method('PUT')
                    @endisset

                    <!-- ========================================== -->
                    <!-- STEP 1: BASICS & MEDIA                     -->
                    <!-- ========================================== -->
                    <div class="builder-step active" data-step="1">
                        <div class="row g-4">
                            <!-- Left Column: Content & Description -->
                            <div class="col-lg-7 col-xl-8">
                                <!-- Card: Basic Information -->
                                <div class="builder-card mb-4">
                                    <div class="builder-card-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="card-icon-pill bg-primary-soft text-primary">
                                                <i class="hgi-stroke hgi-book-open-01"></i>
                                            </div>
                                            <div>
                                                <h3 class="builder-card-title mb-0">Course Information</h3>
                                                <p class="builder-card-desc mb-0">Enter the essential details that describe your course.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="builder-card-body">
                                        <!-- Course Title -->
                                        <div class="form-group mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="form-label-styled mb-0">
                                                    Course Title <span class="text-danger">*</span>
                                                </label>
                                                <span class="ai-badge-hint">Keep it catchy & concise</span>
                                            </div>
                                            <div class="input-with-icon">
                                                <input type="text" name="title" id="course_title_input" class="form-control form-control-styled"
                                                    placeholder="Enter course title"
                                                    value="@isset($course){{ old('title', $course->title) }}@else{{ old('title') }}@endisset"
                                                    required>
                                            </div>
                                        </div>

                                        <!-- Course Description -->
                                        <div class="form-group mb-0">
                                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                                <label class="form-label-styled mb-0">
                                                    Detailed Description <span class="text-danger">*</span>
                                                </label>
                                                <button type="button" class="btn btn-ai-sparkle" id="generateDescriptionBtn">
                                                    <i class="hgi-stroke hgi-magic-wand-01"></i>
                                                    <span>Generate with AI</span>
                                                </button>
                                            </div>
                                            
                                            <!-- Rich Editor Container -->
                                            <div class="rich-editor-wrapper">
                                                <div class="rich-editor-toolbar">
                                                    <div class="toolbar-group">
                                                        <select class="format-select">
                                                            <option value="Paragraph">Paragraph</option>
                                                            <option value="Heading 1">Heading 1</option>
                                                            <option value="Heading 2">Heading 2</option>
                                                            <option value="Heading 3">Heading 3</option>
                                                        </select>
                                                        <button type="button" class="toolbar-btn" data-command="bold" title="Bold"><i class="hgi-stroke hgi-text-bold"></i></button>
                                                        <button type="button" class="toolbar-btn" data-command="italic" title="Italic"><i class="hgi-stroke hgi-text-italic"></i></button>
                                                        <button type="button" class="toolbar-btn" data-command="underline" title="Underline"><i class="hgi-stroke hgi-text-underline"></i></button>
                                                        <button type="button" class="toolbar-btn" data-command="link" title="Link"><i class="hgi-stroke hgi-link-01"></i></button>
                                                    </div>
                                                    <div class="toolbar-divider"></div>
                                                    <div class="toolbar-group">
                                                        <button type="button" class="toolbar-btn" data-command="align" data-value="" title="Align Left"><i class="hgi-stroke hgi-text-align-left"></i></button>
                                                        <button type="button" class="toolbar-btn" data-command="align" data-value="center" title="Align Center"><i class="hgi-stroke hgi-text-align-center"></i></button>
                                                        <button type="button" class="toolbar-btn" data-command="align" data-value="right" title="Align Right"><i class="hgi-stroke hgi-text-align-right"></i></button>
                                                        <button type="button" class="toolbar-btn" data-command="align" data-value="justify" title="Justify"><i class="hgi-stroke hgi-text-align-justify"></i></button>
                                                    </div>
                                                    <div class="toolbar-divider"></div>
                                                    <div class="toolbar-group">
                                                        <button type="button" class="toolbar-btn" data-command="list" data-value="bullet" title="Bullet List"><i class="hgi-stroke hgi-list-view"></i></button>
                                                        <button type="button" class="toolbar-btn" data-command="list" data-value="ordered" title="Numbered List"><i class="hgi-stroke hgi-ordered-list"></i></button>
                                                    </div>
                                                </div>
                                                <div class="rich-editor"></div>
                                                <textarea name="description" class="rich-editor-textarea" style="display: none;">@isset($course){{ old('description', $course->description) }}@else{{ old('description') }}@endisset</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card: General Settings -->
                                <div class="builder-card">
                                    <div class="builder-card-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="card-icon-pill bg-info-soft text-info">
                                                <i class="hgi-stroke hgi-sliders-horizontal"></i>
                                            </div>
                                            <div>
                                                <h3 class="builder-card-title mb-0">Class & Enrollment Settings</h3>
                                                <p class="builder-card-desc mb-0">Configure student capacity, level of difficulty, and format.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="builder-card-body">
                                        <div class="row g-4">
                                            <div class="col-md-6">
                                                <label class="form-label-styled">Difficulty Level</label>
                                                <div class="difficulty-picker">
                                                    <select name="difficulty" class="form-select form-control-styled nice-select-init w-100">
                                                        <option value="beginner" @isset($course){{ old('difficulty', $course->difficulty) === 'beginner' ? 'selected' : '' }}@else{{ old('difficulty') === 'beginner' ? 'selected' : '' }}@endisset>
                                                            Beginner
                                                        </option>
                                                        <option value="intermediate" @isset($course){{ old('difficulty', $course->difficulty) === 'intermediate' ? 'selected' : '' }}@else{{ old('difficulty') === 'intermediate' ? 'selected' : '' }}@endisset>
                                                            Intermediate
                                                        </option>
                                                        <option value="advanced" @isset($course){{ old('difficulty', $course->difficulty) === 'advanced' ? 'selected' : '' }}@else{{ old('difficulty') === 'advanced' ? 'selected' : '' }}@endisset>
                                                            Advanced
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label-styled">Maximum Students Capacity</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light border-end-0 text-muted">
                                                        <i class="hgi-stroke hgi-user-multiple"></i>
                                                    </span>
                                                    <input type="number" name="max_students" id="max_students" class="form-control form-control-styled border-start-0"
                                                        value="@isset($course){{ old('max_students', $course->max_students) }}@else{{ old('max_students', '20') }}@endisset"
                                                        min="1" placeholder="20">
                                                </div>
                                                <small class="text-muted mt-1 d-block" style="font-size: 11.5px;">Disabled when set to Public Course (unlimited seats).</small>
                                            </div>

                                            <!-- Toggle: Public Course -->
                                            <div class="col-md-6">
                                                <div class="feature-toggle-card">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <div class="me-3">
                                                            <div class="d-flex align-items-center gap-2">
                                                                <i class="hgi-stroke hgi-global text-primary"></i>
                                                                <span class="toggle-title">Public Course</span>
                                                            </div>
                                                            <p class="toggle-subtitle mb-0">Allow unrestricted public enrollments.</p>
                                                        </div>
                                                        <div class="form-check form-switch custom-switch-styled m-0">
                                                            <input class="form-check-input" type="checkbox" role="switch" name="public_course" id="public_course"
                                                                @isset($course){{ old('public_course', $course->public_course) ? 'checked' : '' }}@else{{ old('public_course') ? 'checked' : '' }}@endisset>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Toggle: Live Course Badge -->
                                            <div class="col-md-6">
                                                <div class="feature-toggle-card live-card-accent">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <div class="me-3">
                                                            <div class="d-flex align-items-center gap-2">
                                                                <span class="badge-live-pulse">LIVE</span>
                                                                <span class="toggle-title">Live Course</span>
                                                            </div>
                                                            <p class="toggle-subtitle mb-0">Displays interactive live badge across apps.</p>
                                                        </div>
                                                        <div class="form-check form-switch custom-switch-styled m-0">
                                                            <input class="form-check-input" type="checkbox" role="switch" name="is_live_course" id="is_live_course"
                                                                @isset($course){{ old('is_live_course', $course->is_live_course) ? 'checked' : '' }}@else{{ old('is_live_course') ? 'checked' : '' }}@endisset>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Media, Visibility & Pricing -->
                            <div class="col-lg-5 col-xl-4">
                                <!-- Card: Visibility & Schedule -->
                                <div class="builder-card mb-4">
                                    <div class="builder-card-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="card-icon-pill bg-success-soft text-success">
                                                <i class="hgi-stroke hgi-view"></i>
                                            </div>
                                            <div>
                                                <h3 class="builder-card-title mb-0">Visibility</h3>
                                                <p class="builder-card-desc mb-0">Manage course publication status.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="builder-card-body">
                                        <div class="form-group mb-3">
                                            <label class="form-label-styled">Course Availability</label>
                                            <select name="visibility" class="form-select form-control-styled nice-select-init w-100">
                                                <option value="public" @isset($course){{ old('visibility', $course->visibility) === 'public' ? 'selected' : '' }}@else{{ old('visibility') === 'public' ? 'selected' : '' }}@endisset>
                                                    Public
                                                </option>
                                                <option value="private" @isset($course){{ old('visibility', $course->visibility) === 'private' ? 'selected' : '' }}@else{{ old('visibility') === 'private' ? 'selected' : '' }}@endisset>
                                                    Private
                                                </option>
                                                <option value="draft" @isset($course){{ old('visibility', $course->visibility) === 'draft' ? 'selected' : '' }}@else{{ old('visibility') === 'draft' ? 'selected' : '' }}@endisset>
                                                    Draft
                                                </option>
                                            </select>
                                        </div>

                                        <!-- Schedule Publishing -->
                                        @php
                                            $scheduleDisplayStyle = 'none';
                                            $scheduleDateValue = old('schedule_date', '');
                                            if (isset($course)) {
                                                $scheduleEnabled = old('schedule_enabled', $course->schedule_enabled);
                                                $scheduleDisplayStyle = $scheduleEnabled ? 'block' : 'none';
                                                if ($course->schedule_date) {
                                                    $scheduleDateValue = old('schedule_date', $course->schedule_date->format('Y-m-d\TH:i'));
                                                }
                                            } else {
                                                $scheduleEnabled = old('schedule_enabled', false);
                                                $scheduleDisplayStyle = $scheduleEnabled ? 'block' : 'none';
                                            }
                                        @endphp

                                        <div class="schedule-box p-3 rounded-3 bg-light border">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <label class="custom-control custom-control--checkbox mb-0">
                                                    <input type="checkbox" name="schedule_enabled" id="schedule_enabled"
                                                        @isset($course){{ old('schedule_enabled', $course->schedule_enabled) ? 'checked' : '' }}@else{{ old('schedule_enabled') ? 'checked' : '' }}@endisset>
                                                    <span class="control-indicator"></span>
                                                    <span class="control-label fw-semibold text-dark small">Schedule Launch Date</span>
                                                </label>
                                                <i class="hgi-stroke hgi-calendar-03 text-muted"></i>
                                            </div>
                                            <div id="schedule-date-picker" style="display: {{ $scheduleDisplayStyle }};">
                                                <input type="datetime-local" name="schedule_date" id="schedule_date"
                                                    class="form-control form-control-styled mt-2" value="{{ $scheduleDateValue }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card: Featured Image & Intro Video -->
                                <div class="builder-card mb-4">
                                    <div class="builder-card-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="card-icon-pill bg-purple-soft text-purple">
                                                <i class="hgi-stroke hgi-image-01"></i>
                                            </div>
                                            <div>
                                                <h3 class="builder-card-title mb-0">Course Media</h3>
                                                <p class="builder-card-desc mb-0">Thumbnail and promotional video.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="builder-card-body">
                                        <!-- Thumbnail Upload -->
                                        <div class="form-group mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <label class="form-label-styled mb-0">Thumbnail Image</label>
                                                <span class="badge bg-light text-muted border" style="font-size: 10px;">16:9 (1280×720)</span>
                                            </div>
                                            <label for="featuredImage" class="media-upload-dropzone w-100 d-block cursor-pointer mb-0" id="featuredImagePreview">
                                                <input type="file" name="featured_image" id="featuredImage" accept="image/*" class="d-none">
                                                <div id="featuredImagePreviewContent">
                                                    <div class="dropzone-empty-state">
                                                        <div class="dropzone-icon-circle">
                                                            <i class="hgi-stroke hgi-upload-04"></i>
                                                        </div>
                                                        <div class="dropzone-text">
                                                            <span class="fw-semibold text-dark d-block">Click to upload thumbnail</span>
                                                            <span class="text-muted small">JPG, PNG or WebP (Max 5MB)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>

                                        <!-- Intro Video Upload -->
                                        <div class="form-group mb-0">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <label class="form-label-styled mb-0">Intro / Promo Video</label>
                                                <span class="badge bg-light text-muted border" style="font-size: 10px;">Optional</span>
                                            </div>
                                            <label for="introVideo" class="media-upload-dropzone w-100 d-block cursor-pointer mb-0" id="introVideoPreview">
                                                <input type="file" name="intro_video" id="introVideo" accept="video/*" class="d-none">
                                                <div id="introVideoPreviewContent">
                                                    <div class="dropzone-empty-state">
                                                        <div class="dropzone-icon-circle video-circle">
                                                            <i class="hgi-stroke hgi-video-01"></i>
                                                        </div>
                                                        <div class="dropzone-text">
                                                            <span class="fw-semibold text-dark d-block">Upload Promo Video</span>
                                                            <span class="text-muted small">MP4, MOV, WEBM (Max 500MB)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card: Pricing Model -->
                                <div class="builder-card">
                                    <div class="builder-card-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="card-icon-pill bg-amber-soft text-warning">
                                                <i class="hgi-stroke hgi-tag-01"></i>
                                            </div>
                                            <div>
                                                <h3 class="builder-card-title mb-0">Pricing & Monetization</h3>
                                                <p class="builder-card-desc mb-0">Set course pricing and special discounts.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="builder-card-body">
                                        <!-- Radio Card Selector -->
                                        <div class="pricing-card-selector mb-3">
                                            <label class="pricing-radio-card {{ (old('pricing_model', $course->pricing_model ?? 'free') === 'free') ? 'active' : '' }}">
                                                <input type="radio" name="pricing_model" value="free"
                                                    @isset($course){{ old('pricing_model', $course->pricing_model) === 'free' ? 'checked' : '' }}@else{{ old('pricing_model', 'free') === 'free' ? 'checked' : '' }}@endisset>
                                                <div class="pricing-card-content">
                                                    <i class="hgi-stroke hgi-gift text-success"></i>
                                                    <div>
                                                        <span class="pricing-card-label">Free Course</span>
                                                        <span class="pricing-card-sub">No charge for students</span>
                                                    </div>
                                                </div>
                                            </label>

                                            <label class="pricing-radio-card {{ (old('pricing_model', $course->pricing_model ?? '') === 'paid') ? 'active' : '' }}">
                                                <input type="radio" name="pricing_model" value="paid"
                                                    @isset($course){{ old('pricing_model', $course->pricing_model) === 'paid' ? 'checked' : '' }}@else{{ old('pricing_model') === 'paid' ? 'checked' : '' }}@endisset>
                                                <div class="pricing-card-content">
                                                    <i class="hgi-stroke hgi-credit-card text-primary"></i>
                                                    <div>
                                                        <span class="pricing-card-label">Paid Course</span>
                                                        <span class="pricing-card-sub">One-time purchase</span>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>

                                        <!-- Paid Price Inputs -->
                                        <div class="pricing-fields" id="pricingFields"
                                            style="display: @isset($course){{ old('pricing_model', $course->pricing_model) === 'paid' ? 'block' : 'none' }}@else{{ old('pricing_model') === 'paid' ? 'block' : 'none' }}@endisset;">
                                            <div class="row g-3">
                                                <div class="col-6">
                                                    <label class="form-label-styled small">Regular Price</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light border-end-0 fw-bold text-muted">$</span>
                                                        <input type="number" name="regular_price" id="regular_price" class="form-control form-control-styled border-start-0"
                                                            step="0.01" min="0" placeholder="0.00"
                                                            value="@isset($course){{ old('regular_price', $course->regular_price) }}@else{{ old('regular_price') }}@endisset">
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label-styled small">Sale Price</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light border-end-0 fw-bold text-muted">$</span>
                                                        <input type="number" name="sale_price" id="sale_price" class="form-control form-control-styled border-start-0"
                                                            step="0.01" min="0" placeholder="0.00"
                                                            value="@isset($course){{ old('sale_price', $course->sale_price) }}@else{{ old('sale_price') }}@endisset">
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="priceDiscountBadge" class="mt-2 text-center" style="display: none;">
                                                <span class="badge bg-success-soft text-success px-2 py-1 small rounded-pill">
                                                    <span id="discountPercentageText">0% OFF</span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- STEP 2: CURRICULUM BUILDER                 -->
                    <!-- ========================================== -->
                    <div class="builder-step" data-step="2">
                        <div class="curriculum-builder-wrap">
                            <!-- Curriculum Header Bar -->
                            <div class="curriculum-top-bar d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4 p-3 p-md-4 rounded-4 bg-white border">
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <h3 class="builder-card-title mb-0">Course Curriculum & Syllabus</h3>
                                        <span class="badge bg-primary-soft text-primary rounded-pill px-3 py-1" id="curriculumSummaryBadge">
                                            0 Topics · 0 Lessons
                                        </span>
                                    </div>
                                    <p class="builder-card-desc mb-0 mt-1">Organize your course into sections/topics, then add lessons, live sessions, quizzes, and assignments.</p>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="btn btn-outline-primary rounded-pill px-3 py-2 btn-sm" onclick="expandAllTopics()">
                                        <i class="hgi-stroke hgi-arrow-down-01 me-1"></i> Expand All
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary rounded-pill px-3 py-2 btn-sm" onclick="collapseAllTopics()">
                                        <i class="hgi-stroke hgi-arrow-up-01 me-1"></i> Collapse All
                                    </button>
                                    <button type="button" class="btn btn-primary rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 shadow-sm" onclick="addTopic()">
                                        <i class="hgi-stroke hgi-plus-sign"></i>
                                        <span>Add New Topic</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Curriculum Topics Container -->
                            <div class="curriculum-container" id="curriculumContainer">
                                <!-- Topics will be rendered here dynamically via JS -->
                            </div>

                            <!-- Big Add Topic Trigger -->
                            <div class="add-topic-empty-card" onclick="addTopic()">
                                <div class="add-topic-content">
                                    <div class="add-topic-icon">
                                        <i class="hgi-stroke hgi-layer-01"></i>
                                    </div>
                                    <h4 class="mb-1 fw-bold text-dark">Add Another Section / Topic</h4>
                                    <p class="text-muted small mb-0">Click here to insert a new module and populate it with lessons.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- STEP 3: ADDITIONAL SETTINGS & REVIEW       -->
                    <!-- ========================================== -->
                    <div class="builder-step" data-step="3">
                        <div class="row g-4">
                            <!-- Left Column: Classification & Outcomes -->
                            <div class="col-lg-7 col-xl-8">
                                <!-- Classification Card -->
                                <div class="builder-card mb-4">
                                    <div class="builder-card-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="card-icon-pill bg-primary-soft text-primary">
                                                <i class="hgi-stroke hgi-folder-02"></i>
                                            </div>
                                            <div>
                                                <h3 class="builder-card-title mb-0">Categorization & Language</h3>
                                                <p class="builder-card-desc mb-0">Help students discover your course through accurate filters.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="builder-card-body">
                                        <div class="row g-4">
                                            <div class="col-md-6">
                                                <label class="form-label-styled">Course Category <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light border-end-0 text-muted">
                                                        <i class="hgi-stroke hgi-grid-view"></i>
                                                    </span>
                                                    <select name="course_category_id" id="course_category_id" class="form-select form-control-styled border-start-0 nice-select-init">
                                                        <option value="">Select Category</option>
                                                        @foreach ($categoryOptions as $option)
                                                            <option value="{{ $option->id }}"
                                                                {{ (string) $selectedCategoryId === (string) $option->id ? 'selected' : '' }}>
                                                                {{ $option->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <input type="hidden" name="category_label" id="category_label" value="{{ $selectedCategoryLabel }}">
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label-styled">Course Language <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light border-end-0 text-muted">
                                                        <i class="hgi-stroke hgi-translate"></i>
                                                    </span>
                                                    <select name="course_language_id" id="course_language_id" class="form-select form-control-styled border-start-0 nice-select-init">
                                                        <option value="">Select Language</option>
                                                        @foreach ($languageOptions as $option)
                                                            <option value="{{ $option->id }}"
                                                                {{ (string) $selectedLanguageId === (string) $option->id ? 'selected' : '' }}>
                                                                {{ $option->name }}@if ($option->native_name) ({{ $option->native_name }}) @endif
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <input type="hidden" name="language_label" id="language_label" value="{{ $selectedLanguageLabel }}">
                                            </div>

                                            <div class="col-12">
                                                <label class="form-label-styled">Course Tags / Keywords</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light border-end-0 text-muted">
                                                        <i class="hgi-stroke hgi-tag-02"></i>
                                                    </span>
                                                    <input type="text" name="tags" id="tags_input" class="form-control form-control-styled border-start-0"
                                                        placeholder="Enter tags separated by commas"
                                                        value="@isset($course){{ old('tags', $course->tags) }}@else{{ old('tags') }}@endisset">
                                                </div>
                                                <small class="text-muted mt-1 d-block" style="font-size: 11.5px;">Separate keywords with commas for search optimization.</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Requirements & Objectives Card -->
                                <div class="builder-card">
                                    <div class="builder-card-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="card-icon-pill bg-info-soft text-info">
                                                <i class="hgi-stroke hgi-task-01"></i>
                                            </div>
                                            <div>
                                                <h3 class="builder-card-title mb-0">Prerequisites & Learning Outcomes</h3>
                                                <p class="builder-card-desc mb-0">What should students know before starting and what will they achieve?</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="builder-card-body">
                                        <div class="form-group mb-4">
                                            <label class="form-label-styled">Course Requirements / Prerequisites</label>
                                            <textarea name="requirements" class="form-control form-control-styled" rows="4"
                                                placeholder="List any prerequisites or software required...">@isset($course){{ old('requirements', $course->requirements) }}@else{{ old('requirements') }}@endisset</textarea>
                                            <small class="text-muted mt-1 d-block" style="font-size: 11.5px;">Put each requirement on a new line.</small>
                                        </div>

                                        <div class="form-group mb-0">
                                            <label class="form-label-styled">What Students Will Learn (Objectives)</label>
                                            <textarea name="objectives" class="form-control form-control-styled" rows="4"
                                                placeholder="Highlight the primary skills acquired...">@isset($course){{ old('objectives', $course->objectives) }}@else{{ old('objectives') }}@endisset</textarea>
                                            <small class="text-muted mt-1 d-block" style="font-size: 11.5px;">Put each learning outcome on a new line.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Pre-Publish Summary Card -->
                            <div class="col-lg-5 col-xl-4">
                                <div class="builder-card sticky-top" style="top: 100px; z-index: 5;">
                                    <div class="builder-card-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="card-icon-pill bg-success-soft text-success">
                                                <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                                            </div>
                                            <div>
                                                <h3 class="builder-card-title mb-0">Pre-Publish Checklist</h3>
                                                <p class="builder-card-desc mb-0">Review course completeness before submission.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="builder-card-body">
                                        <div class="checklist-item d-flex align-items-center justify-content-between py-2 border-bottom">
                                            <span class="text-muted small"><i class="hgi-stroke hgi-file-02 me-2"></i> Title & Description</span>
                                            <span id="check-title-status"><i class="hgi-stroke hgi-checkmark-circle-02 text-success"></i></span>
                                        </div>
                                        <div class="checklist-item d-flex align-items-center justify-content-between py-2 border-bottom">
                                            <span class="text-muted small"><i class="hgi-stroke hgi-image-01 me-2"></i> Thumbnail Image</span>
                                            <span id="check-thumb-status"><i class="hgi-stroke hgi-checkmark-circle-02 text-success"></i></span>
                                        </div>
                                        <div class="checklist-item d-flex align-items-center justify-content-between py-2 border-bottom">
                                            <span class="text-muted small"><i class="hgi-stroke hgi-layer-01 me-2"></i> Topics & Lessons</span>
                                            <span id="check-curriculum-status" class="badge bg-primary-soft text-primary small">0 Modules</span>
                                        </div>
                                        <div class="checklist-item d-flex align-items-center justify-content-between py-2 border-bottom">
                                            <span class="text-muted small"><i class="hgi-stroke hgi-tag-02 me-2"></i> Category & Language</span>
                                            <span id="check-category-status"><i class="hgi-stroke hgi-cancel-circle text-muted"></i></span>
                                        </div>
                                        <div class="checklist-item d-flex align-items-center justify-content-between py-2">
                                            <span class="text-muted small"><i class="hgi-stroke hgi-wallet-02 me-2"></i> Pricing</span>
                                            <span id="check-pricing-status" class="fw-bold text-dark small">Free</span>
                                        </div>

                                        <div class="mt-4 pt-3 border-top">
                                            <button type="button" class="btn btn-primary w-100 py-3 rounded-pill fw-bold d-flex align-items-center justify-content-center gap-2 shadow-sm" onclick="submitForm(true)">
                                                <i class="hgi-stroke hgi-sent"></i>
                                                <span>Submit Course for Review</span>
                                            </button>
                                            <p class="text-center text-muted small mt-2 mb-0" style="font-size: 11.5px;">
                                                Reviewed by admin before going live in the directory.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sticky Bottom Navigation Bar -->
                    <footer class="builder-bottom-nav">
                        <div class="d-flex align-items-center justify-content-between gap-3">
                            <div>
                                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2 btn-prev" onclick="previousStep()" style="display: none;">
                                    <i class="hgi-stroke hgi-arrow-left-01 me-1"></i> Previous
                                </button>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2 d-none d-sm-inline-flex" onclick="submitForm(false)">
                                    <i class="hgi-stroke hgi-bookmark-02 me-1"></i> Save Draft
                                </button>
                                <button type="button" class="btn btn-primary rounded-pill px-4 py-2 btn-next" onclick="nextStep()">
                                    Next Step <i class="hgi-stroke hgi-arrow-right-01 ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </footer>
                </form>
            </div>
        </main>
    </div>

    @push('styles')
        <style>
            /* -------------------------------------------------------------
               COURSE BUILDER PREMIUM MODERN DESIGN SYSTEM
            ------------------------------------------------------------- */
            :root {
                --builder-primary: #635bff;
                --builder-primary-hover: #5348eb;
                --builder-primary-light: rgba(99, 91, 255, 0.08);
                --builder-bg: #f8fafc;
                --builder-card-bg: #ffffff;
                --builder-border: #eef2f6;
                --builder-border-focus: #c7d2fe;
                --builder-text-heading: #1e293b;
                --builder-text-body: #64748b;
                --builder-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04), 0 2px 6px -1px rgba(15, 23, 42, 0.02);
            }

            .course-builder-wrapper {
                background-color: var(--builder-bg);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            .max-w-1400 {
                max-width: 1440px;
                margin: 0 auto;
            }

            /* Top Bar */
            .course-builder-topbar {
                background: #ffffff;
                border-bottom: 1px solid var(--builder-border);
                position: sticky;
                top: 0;
                z-index: 1000;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            }

            .btn-builder-back {
                width: 40px;
                height: 40px;
                border-radius: 12px;
                border: 1px solid var(--builder-border);
                background: #f8fafc;
                color: #475569;
                display: flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                transition: all 0.2s ease;
                font-size: 16px;
            }

            .btn-builder-back:hover {
                background: #e2e8f0;
                color: #0f172a;
                transform: translateX(-2px);
            }

            .builder-main-title {
                font-size: 20px;
                font-weight: 800;
                color: var(--builder-text-heading);
                letter-spacing: -0.02em;
            }

            .badge-status-pill {
                font-size: 11px;
                font-weight: 700;
                padding: 4px 10px;
                border-radius: 9999px;
                text-transform: uppercase;
                letter-spacing: 0.04em;
            }

            .bg-primary-soft { background: rgba(99, 91, 255, 0.1); }
            .bg-success-soft { background: rgba(16, 185, 129, 0.1); }
            .bg-warning-soft { background: rgba(245, 158, 11, 0.1); }
            .bg-info-soft { background: rgba(14, 165, 233, 0.1); }
            .bg-purple-soft { background: rgba(168, 85, 247, 0.1); color: #a855f7 !important; }
            .bg-amber-soft { background: rgba(245, 158, 11, 0.1); color: #d97706 !important; }

            /* Desktop Stepper Navigation */
            .builder-stepper-nav {
                background: #f1f5f9;
                padding: 4px 6px;
                border-radius: 9999px;
            }

            .stepper-step {
                border: none;
                background: transparent;
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 6px 14px;
                border-radius: 9999px;
                cursor: pointer;
                transition: all 0.2s ease;
                text-align: left;
            }

            .stepper-step .step-badge {
                width: 26px;
                height: 26px;
                border-radius: 50%;
                background: #e2e8f0;
                color: #64748b;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 12px;
                font-weight: 700;
                transition: all 0.2s ease;
            }

            .stepper-step .step-name {
                display: block;
                font-size: 13px;
                font-weight: 700;
                color: #64748b;
                line-height: 1.2;
            }

            .stepper-step .step-sub {
                display: block;
                font-size: 10.5px;
                color: #94a3b8;
                line-height: 1.1;
            }

            .stepper-step.active {
                background: #ffffff;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            }

            .stepper-step.active .step-badge {
                background: var(--builder-primary);
                color: #ffffff;
            }

            .stepper-step.active .step-name {
                color: var(--builder-text-heading);
            }

            .stepper-divider {
                color: #cbd5e1;
                font-size: 11px;
                display: flex;
                align-items: center;
            }

            /* Mobile Stepper */
            .mobile-step {
                border: none;
                background: transparent;
                font-size: 12px;
                font-weight: 600;
                color: #64748b;
                padding: 6px 4px;
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
            }

            .mobile-step.active {
                color: var(--builder-primary);
                background: var(--builder-primary-light);
                font-weight: 700;
            }

            .mobile-step-num {
                width: 18px;
                height: 18px;
                border-radius: 50%;
                background: #cbd5e1;
                color: #ffffff;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 10px;
            }

            .mobile-step.active .mobile-step-num {
                background: var(--builder-primary);
            }

            /* Cards */
            .builder-card {
                background: var(--builder-card-bg);
                border: 1px solid var(--builder-border);
                border-radius: 16px;
                box-shadow: var(--builder-shadow);
                overflow: visible;
                position: relative;
                transition: all 0.25s ease;
            }

            .builder-card-header {
                padding: 18px 24px;
                border-bottom: 1px solid var(--builder-border);
                background: #ffffff;
                border-top-left-radius: 15px;
                border-top-right-radius: 15px;
            }

            .card-icon-pill {
                width: 38px;
                height: 38px;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
                flex-shrink: 0;
            }

            .builder-card-title {
                font-size: 16px;
                font-weight: 700;
                color: var(--builder-text-heading);
            }

            .builder-card-desc {
                font-size: 12.5px;
                color: var(--builder-text-body);
            }

            .builder-card-body {
                padding: 24px;
            }

            /* Form Elements */
            .form-label-styled {
                font-size: 13.5px;
                font-weight: 600;
                color: #334155;
                margin-bottom: 6px;
                display: block;
            }

            .form-control-styled {
                border: 1.5px solid #e2e8f0;
                border-radius: 12px;
                padding: 11px 16px;
                font-size: 14px;
                color: #1e293b;
                background-color: #ffffff;
                transition: all 0.2s ease;
            }

            .form-control-styled:focus {
                border-color: var(--builder-primary);
                box-shadow: 0 0 0 3px var(--builder-primary-light);
                outline: none;
            }

            /* Nice Select Custom Styling */
            .course-builder-wrapper .nice-select {
                width: 100%;
                height: 48px;
                line-height: 46px;
                background-color: #ffffff;
                border: 1.5px solid #e2e8f0;
                border-radius: 12px;
                padding-left: 16px;
                padding-right: 36px;
                font-size: 14px;
                font-weight: 500;
                color: #1e293b;
                box-shadow: none;
                transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
                float: none;
                display: flex;
                align-items: center;
            }

            .course-builder-wrapper .nice-select:hover {
                border-color: #cbd5e1;
                background-color: #ffffff;
            }

            .course-builder-wrapper .nice-select:focus,
            .course-builder-wrapper .nice-select.open {
                border-color: var(--builder-primary);
                box-shadow: 0 0 0 3px rgba(99, 91, 255, 0.12);
                background-color: #ffffff;
                z-index: 1050 !important;
            }

            .course-builder-wrapper .nice-select .current {
                display: block;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                color: #1e293b;
                font-weight: 500;
            }

            .course-builder-wrapper .nice-select:after {
                border-bottom: 2px solid #64748b;
                border-right: 2px solid #64748b;
                height: 6px;
                width: 6px;
                right: 16px;
                margin-top: -4px;
                transition: all 0.2s ease;
            }

            .course-builder-wrapper .nice-select.open:after {
                transform: rotate(-135deg);
                border-color: var(--builder-primary);
            }

            .course-builder-wrapper .nice-select .list {
                background-color: #ffffff;
                border-radius: 12px;
                border: 1px solid #e2e8f0;
                box-shadow: 0 14px 35px -4px rgba(15, 23, 42, 0.18), 0 6px 14px -2px rgba(15, 23, 42, 0.08);
                margin-top: 6px;
                padding: 6px;
                max-height: 260px;
                overflow-y: auto;
                z-index: 1060 !important;
                width: 100%;
                position: absolute;
                left: 0;
                top: 100%;
            }

            .course-builder-wrapper .nice-select .option {
                padding: 8px 14px;
                font-size: 13.5px;
                font-weight: 500;
                color: #334155;
                border-radius: 8px;
                line-height: 1.5;
                min-height: auto;
                transition: all 0.15s ease;
            }

            .course-builder-wrapper .nice-select .option:hover,
            .course-builder-wrapper .nice-select .option.focus {
                background-color: #f8fafc;
                color: var(--builder-primary);
            }

            .course-builder-wrapper .nice-select .option.selected {
                background-color: rgba(99, 91, 255, 0.08);
                color: var(--builder-primary);
                font-weight: 600;
            }

            .course-builder-wrapper .nice-select .option.disabled {
                color: #94a3b8;
                background-color: transparent;
                cursor: default;
            }

            /* Inside input-group */
            .course-builder-wrapper .input-group > .nice-select {
                flex: 1 1 auto;
                width: 1% !important;
                border-top-left-radius: 0 !important;
                border-bottom-left-radius: 0 !important;
            }

            .course-builder-wrapper .input-group-text {
                height: 48px;
                border: 1.5px solid #e2e8f0;
                border-radius: 12px 0 0 12px;
                background-color: #f8fafc;
            }

            /* Elevate parent containers when nice-select is open so it renders above sibling cards */
            .course-builder-wrapper .builder-card:has(.nice-select.open),
            .course-builder-wrapper .form-group:has(.nice-select.open),
            .course-builder-wrapper .difficulty-picker:has(.nice-select.open),
            .course-builder-wrapper .input-group:has(.nice-select.open),
            .course-builder-wrapper .dropdown-elevated {
                position: relative !important;
                z-index: 1050 !important;
            }

            /* AI Buttons & Badges */
            .btn-ai-sparkle {
                background: linear-gradient(135deg, #f59e0b 0%, #ec4899 100%);
                color: #ffffff;
                border: none;
                border-radius: 9999px;
                font-size: 12px;
                font-weight: 600;
                padding: 5px 14px;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                cursor: pointer;
                transition: all 0.25s ease;
                box-shadow: 0 2px 8px rgba(245, 158, 11, 0.25);
            }

            .btn-ai-sparkle:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(245, 158, 11, 0.35);
                color: #ffffff;
            }

            .ai-badge-hint {
                font-size: 12px;
                color: #64748b;
            }

            /* Rich Editor Toolbar */
            .rich-editor-wrapper {
                border: 1.5px solid #e2e8f0;
                border-radius: 12px;
                overflow: hidden;
                background: #ffffff;
                position: relative;
            }

            .rich-editor-toolbar {
                display: flex;
                align-items: center;
                gap: 6px;
                padding: 10px 14px;
                background: #f8fafc;
                border-bottom: 1px solid #e2e8f0;
                flex-wrap: wrap;
            }

            .toolbar-group {
                display: flex;
                align-items: center;
                gap: 4px;
            }

            .toolbar-divider {
                width: 1px;
                height: 20px;
                background: #e2e8f0;
                margin: 0 6px;
            }

            .format-select {
                padding: 5px 10px;
                border: 1px solid #cbd5e1;
                border-radius: 6px;
                font-size: 12px;
                background: #ffffff;
                color: #334155;
            }

            .toolbar-btn {
                width: 32px;
                height: 32px;
                border-radius: 6px;
                border: none;
                background: transparent;
                color: #475569;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 15px;
                cursor: pointer;
                transition: all 0.15s ease;
            }

            .toolbar-btn:hover {
                background: #e2e8f0;
                color: #0f172a;
            }

            .rich-editor {
                min-height: 220px;
            }

            .rich-editor .ql-editor {
                min-height: 220px;
                font-size: 14.5px;
                line-height: 1.7;
                color: #334155;
                padding: 16px;
            }

            /* Feature Toggles */
            .feature-toggle-card {
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                padding: 14px 16px;
                transition: all 0.2s ease;
            }

            .feature-toggle-card:hover {
                border-color: #cbd5e1;
                background: #f1f5f9;
            }

            .live-card-accent {
                border-left: 3px solid #ef4444 !important;
            }

            .toggle-title {
                font-size: 13.5px;
                font-weight: 700;
                color: #1e293b;
            }

            .toggle-subtitle {
                font-size: 11.5px;
                color: #64748b;
            }

            .badge-live-pulse {
                background: #ef4444;
                color: #ffffff;
                font-size: 10px;
                font-weight: 800;
                padding: 2px 6px;
                border-radius: 4px;
                letter-spacing: 0.5px;
                display: inline-flex;
                align-items: center;
            }

            .custom-switch-styled .form-check-input {
                width: 44px;
                height: 24px;
                cursor: pointer;
            }

            .custom-switch-styled .form-check-input:checked {
                background-color: var(--builder-primary);
                border-color: var(--builder-primary);
            }

            /* Media Dropzone */
            .media-upload-dropzone {
                border: 2px dashed #cbd5e1;
                border-radius: 14px;
                background: #f8fafc;
                padding: 24px 16px;
                text-align: center;
                cursor: pointer;
                transition: all 0.25s ease;
                min-height: 140px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .media-upload-dropzone:hover {
                border-color: var(--builder-primary);
                background: var(--builder-primary-light);
            }

            .dropzone-icon-circle {
                width: 48px;
                height: 48px;
                border-radius: 50%;
                background: rgba(99, 91, 255, 0.1);
                color: var(--builder-primary);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 22px;
                margin: 0 auto 10px;
            }

            .dropzone-icon-circle.video-circle {
                background: rgba(168, 85, 247, 0.1);
                color: #a855f7;
            }

            .media-upload-dropzone img {
                max-width: 100%;
                max-height: 180px;
                border-radius: 8px;
                object-fit: cover;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }

            /* Pricing Radio Cards */
            .pricing-card-selector {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .pricing-radio-card {
                border: 1.5px solid #e2e8f0;
                border-radius: 12px;
                padding: 14px;
                cursor: pointer;
                transition: all 0.2s ease;
                background: #ffffff;
                position: relative;
            }

            .pricing-radio-card input {
                position: absolute;
                opacity: 0;
            }

            .pricing-radio-card .pricing-card-content {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .pricing-radio-card .pricing-card-content i {
                font-size: 22px;
            }

            .pricing-radio-card .pricing-card-label {
                font-size: 13.5px;
                font-weight: 700;
                color: #1e293b;
                display: block;
            }

            .pricing-radio-card .pricing-card-sub {
                font-size: 11px;
                color: #64748b;
                display: block;
            }

            .pricing-radio-card.active {
                border-color: var(--builder-primary);
                background: var(--builder-primary-light);
                box-shadow: 0 0 0 2px var(--builder-primary);
            }

            /* Curriculum Topic Cards */
            .curriculum-container {
                display: flex;
                flex-direction: column;
                gap: 20px;
                margin-bottom: 24px;
            }

            .topic-card {
                background: #ffffff;
                border: 1px solid var(--builder-border);
                border-radius: 16px;
                box-shadow: var(--builder-shadow);
                transition: all 0.2s ease;
                overflow: hidden;
            }

            .topic-card:hover {
                border-color: #cbd5e1;
            }

            .topic-header {
                display: flex;
                align-items: center;
                gap: 14px;
                padding: 16px 20px;
                background: #f8fafc;
                border-bottom: 1px solid var(--builder-border);
            }

            .topic-drag-handle {
                cursor: grab;
                color: #94a3b8;
                font-size: 18px;
                padding: 4px;
                display: flex;
                align-items: center;
            }

            .topic-drag-handle:active {
                cursor: grabbing;
            }

            .topic-title-input {
                flex: 1;
                font-size: 15px;
                font-weight: 700;
                color: #1e293b;
                border: 1px solid transparent;
                background: transparent;
                padding: 6px 10px;
                border-radius: 8px;
                transition: all 0.2s ease;
            }

            .topic-title-input:hover {
                background: #ffffff;
                border-color: #e2e8f0;
            }

            .topic-title-input:focus {
                background: #ffffff;
                border-color: var(--builder-primary);
                outline: none;
                box-shadow: 0 0 0 2px var(--builder-primary-light);
            }

            .topic-actions {
                display: flex;
                align-items: center;
                gap: 6px;
            }

            .topic-action-btn {
                width: 32px;
                height: 32px;
                border-radius: 8px;
                border: 1px solid #e2e8f0;
                background: #ffffff;
                color: #64748b;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 15px;
                cursor: pointer;
                transition: all 0.15s ease;
            }

            .topic-action-btn:hover {
                background: #f1f5f9;
                color: var(--builder-text-heading);
            }

            .topic-action-btn.btn-delete:hover {
                background: #fef2f2;
                color: #ef4444;
                border-color: #fecaca;
            }

            .topic-body {
                padding: 20px;
            }

            .topic-actions-row {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
                margin-bottom: 16px;
                padding-bottom: 16px;
                border-bottom: 1px dashed #e2e8f0;
            }

            .btn-add-content {
                border-radius: 9999px;
                padding: 6px 14px;
                font-size: 12.5px;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                border: 1px solid #e2e8f0;
                background: #f8fafc;
                color: #475569;
                cursor: pointer;
                transition: all 0.2s ease;
            }

            .btn-add-content:hover {
                background: #f1f5f9;
                border-color: #cbd5e1;
                transform: translateY(-1px);
            }

            .btn-add-lesson-type { background: rgba(99, 91, 255, 0.08); color: var(--builder-primary); border-color: rgba(99, 91, 255, 0.2); }
            .btn-add-lesson-type:hover { background: rgba(99, 91, 255, 0.15); color: var(--builder-primary); }

            .btn-add-live-type { background: rgba(239, 68, 68, 0.08); color: #ef4444; border-color: rgba(239, 68, 68, 0.2); }
            .btn-add-live-type:hover { background: rgba(239, 68, 68, 0.15); color: #ef4444; }

            .btn-add-quiz-type { background: rgba(245, 158, 11, 0.08); color: #d97706; border-color: rgba(245, 158, 11, 0.2); }
            .btn-add-quiz-type:hover { background: rgba(245, 158, 11, 0.15); color: #d97706; }

            .btn-add-assignment-type { background: rgba(168, 85, 247, 0.08); color: #9333ea; border-color: rgba(168, 85, 247, 0.2); }
            .btn-add-assignment-type:hover { background: rgba(168, 85, 247, 0.15); color: #9333ea; }

            /* Content Item */
            .content-item {
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                margin-bottom: 10px;
                transition: all 0.2s ease;
                overflow: hidden;
            }

            .content-item:hover {
                border-color: #cbd5e1;
                background: #ffffff;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
            }

            .content-item-header {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 16px;
            }

            .content-item-header i.content-type-icon {
                font-size: 18px;
                color: #64748b;
            }

            .content-item-title {
                flex: 1;
                font-size: 13.5px;
                font-weight: 600;
                color: #1e293b;
                border: 1px solid transparent;
                background: transparent;
                padding: 4px 8px;
                border-radius: 6px;
                transition: all 0.15s ease;
            }

            .content-item-title:hover {
                background: #ffffff;
                border-color: #e2e8f0;
            }

            .content-item-title:focus {
                background: #ffffff;
                border-color: var(--builder-primary);
                outline: none;
            }

            .content-item-options {
                padding: 16px;
                border-top: 1px solid #e2e8f0;
                background: #ffffff;
            }

            /* Add Topic Empty Card */
            .add-topic-empty-card {
                border: 2px dashed #cbd5e1;
                border-radius: 16px;
                background: #ffffff;
                padding: 32px 20px;
                text-align: center;
                cursor: pointer;
                transition: all 0.25s ease;
            }

            .add-topic-empty-card:hover {
                border-color: var(--builder-primary);
                background: var(--builder-primary-light);
                transform: translateY(-2px);
            }

            .add-topic-icon {
                width: 52px;
                height: 52px;
                border-radius: 50%;
                background: rgba(99, 91, 255, 0.1);
                color: var(--builder-primary);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                margin: 0 auto 12px;
            }

            /* Sticky Bottom Nav Bar */
            .builder-bottom-nav {
                position: sticky;
                bottom: 0;
                z-index: 1000;
                background: #ffffff;
                border-top: 1px solid var(--builder-border);
                padding: 14px 24px;
                margin-top: 40px;
                box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.04);
            }

            /* Step Display Handling */
            .builder-step {
                display: none;
                animation: fadeInStep 0.3s ease;
            }

            .builder-step.active {
                display: block;
            }

            @keyframes fadeInStep {
                from { opacity: 0; transform: translateY(8px); }
                to { opacity: 1; transform: translateY(0); }
            }

            /* AI Loading Overlay */
            .rich-editor-loading-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(255, 255, 255, 0.85);
                backdrop-filter: blur(4px);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                z-index: 20;
                border-radius: 12px;
            }

            .ai-spinner {
                width: 44px;
                height: 44px;
                border: 4px solid #f1f5f9;
                border-top: 4px solid var(--builder-primary);
                border-radius: 50%;
                animation: spin 1s linear infinite;
                margin-bottom: 12px;
            }

            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }

            .ai-loading-text {
                font-size: 14px;
                font-weight: 700;
                color: #1e293b;
            }
        </style>
    @endpush

    @push('scripts')
        <script src="{{ asset('assets/front/js/quill.js') }}"></script>
        <link href="{{ asset('assets/front/css/quill.snow.css') }}" rel="stylesheet">
        <script src="{{ asset('assets/front/js/sortable.min.js') }}"></script>
        @isset($courseDataArray)
            <script>
                const courseData = {!! json_encode($courseDataArray) !!};
            </script>
        @endisset
        <script src="{{ asset('assets/front/js/instructor/course-builder.js') }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const categorySelect = document.getElementById('course_category_id');
                const categoryLabel = document.getElementById('category_label');
                const languageSelect = document.getElementById('course_language_id');
                const languageLabel = document.getElementById('language_label');

                if (categorySelect && categoryLabel) {
                    categorySelect.addEventListener('change', function () {
                        const selected = this.selectedOptions[0];
                        categoryLabel.value = selected ? selected.text.trim() : '';
                        updateChecklistSummary();
                    });
                }

                if (languageSelect && languageLabel) {
                    languageSelect.addEventListener('change', function () {
                        const selected = this.selectedOptions[0];
                        languageLabel.value = selected ? selected.text.trim() : '';
                        updateChecklistSummary();
                    });
                }

                // Pricing discount calculator
                const regularPriceInput = document.getElementById('regular_price');
                const salePriceInput = document.getElementById('sale_price');
                const discountBadge = document.getElementById('priceDiscountBadge');
                const discountText = document.getElementById('discountPercentageText');

                function calculateDiscount() {
                    const reg = parseFloat(regularPriceInput?.value || 0);
                    const sale = parseFloat(salePriceInput?.value || 0);
                    if (reg > 0 && sale > 0 && sale < reg) {
                        const discount = Math.round(((reg - sale) / reg) * 100);
                        if (discountBadge && discountText) {
                            discountText.textContent = discount + '% OFF';
                            discountBadge.style.display = 'block';
                        }
                    } else if (discountBadge) {
                        discountBadge.style.display = 'none';
                    }
                    updateChecklistSummary();
                }

                if (regularPriceInput) regularPriceInput.addEventListener('input', calculateDiscount);
                if (salePriceInput) salePriceInput.addEventListener('input', calculateDiscount);
                calculateDiscount();

                // Pricing model radio cards active state
                document.querySelectorAll('input[name="pricing_model"]').forEach(radio => {
                    radio.addEventListener('change', function () {
                        document.querySelectorAll('.pricing-radio-card').forEach(card => card.classList.remove('active'));
                        this.closest('.pricing-radio-card').classList.add('active');
                        if (this.value === 'paid') {
                            $('#pricingFields').slideDown(200);
                        } else {
                            $('#pricingFields').slideUp(200);
                        }
                        updateChecklistSummary();
                    });
                });

                // Update Checklist
                function updateChecklistSummary() {
                    const titleVal = document.getElementById('course_title_input')?.value.trim();
                    const checkTitle = document.getElementById('check-title-status');
                    if (checkTitle) {
                        checkTitle.innerHTML = titleVal ? '<i class="hgi-stroke hgi-checkmark-circle-02 text-success"></i>' : '<i class="hgi-stroke hgi-alert-circle text-warning"></i>';
                    }

                    const checkThumb = document.getElementById('check-thumb-status');
                    const hasThumb = $('#featuredImagePreview img').length > 0;
                    if (checkThumb) {
                        checkThumb.innerHTML = hasThumb ? '<i class="hgi-stroke hgi-checkmark-circle-02 text-success"></i>' : '<i class="hgi-stroke hgi-cancel-circle text-muted"></i>';
                    }

                    const checkCat = document.getElementById('check-category-status');
                    const hasCat = Boolean(categorySelect?.value);
                    if (checkCat) {
                        checkCat.innerHTML = hasCat ? '<i class="hgi-stroke hgi-checkmark-circle-02 text-success"></i>' : '<i class="hgi-stroke hgi-cancel-circle text-muted"></i>';
                    }

                    const pricingModel = document.querySelector('input[name="pricing_model"]:checked')?.value;
                    const checkPrice = document.getElementById('check-pricing-status');
                    if (checkPrice) {
                        if (pricingModel === 'paid') {
                            const reg = regularPriceInput?.value || '0';
                            const sale = salePriceInput?.value;
                            checkPrice.textContent = sale ? `$${sale}` : `$${reg}`;
                        } else {
                            checkPrice.textContent = 'Free';
                        }
                    }
                }

                document.getElementById('course_title_input')?.addEventListener('input', updateChecklistSummary);
                updateChecklistSummary();

                // AI Description Generation
                const generateBtn = document.getElementById('generateDescriptionBtn');
                if (generateBtn) {
                    generateBtn.addEventListener('click', function () {
                        const titleInput = document.getElementById('course_title_input');
                        const title = titleInput?.value.trim();

                        if (!title) {
                            alert('Please enter a course title first so AI can generate relevant content.');
                            titleInput?.focus();
                            return;
                        }

                        const originalHtml = generateBtn.innerHTML;
                        generateBtn.innerHTML = '<i class="hgi-stroke hgi-loading-02 fa-spin"></i> Generating...';
                        generateBtn.disabled = true;

                        const editorWrapper = document.querySelector('.rich-editor-wrapper');
                        let overlay = editorWrapper.querySelector('.rich-editor-loading-overlay');
                        if (!overlay) {
                            overlay = document.createElement('div');
                            overlay.className = 'rich-editor-loading-overlay';
                            overlay.innerHTML = `
                                <div class="ai-spinner"></div>
                                <div class="ai-loading-text">Crafting Course Description with AI...</div>
                            `;
                            editorWrapper.appendChild(overlay);
                        }
                        overlay.style.display = 'flex';

                        fetch('{{ route('instructor.courses.generate-description') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ title: title })
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    if (window.quillEditor) {
                                        window.quillEditor.clipboard.dangerouslyPasteHTML(data.description);
                                    } else {
                                        const quill = document.querySelector('.ql-editor');
                                        if (quill) quill.innerHTML = data.description;
                                    }

                                    const textarea = document.querySelector('textarea[name="description"]');
                                    if (textarea) textarea.value = data.description;
                                } else {
                                    alert(data.message || 'Failed to generate description.');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('An error occurred while generating the description.');
                            })
                            .finally(() => {
                                generateBtn.innerHTML = originalHtml;
                                generateBtn.disabled = false;
                                if (overlay) overlay.style.display = 'none';
                            });
                    });
                }
            });

            function expandAllTopics() {
                $('.topic-body').slideDown(200);
            }

            function collapseAllTopics() {
                $('.topic-body').slideUp(200);
            }
        </script>
    @endpush
@endsection