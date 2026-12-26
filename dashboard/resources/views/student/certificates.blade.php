@extends('layouts.student')

@section('content')
<div class="eduex-assignments-container">
    <!-- Top Greeting / Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('student.my_certificates') }}</h2>
                <span class="eduex-badge-count-pill">{{ count($completedEnrollments) }}</span>
            </div>
            <p class="eduex-greeting-subtitle mb-0">{{ __('student.download_certificates_desc') }}</p>
        </div>

        <div>
            <a href="{{ route('student.my-courses') }}" class="eduex-browse-btn">
                <i class="hgi-stroke hgi-book-02 me-1"></i> {{ __('student.view_my_courses') }}
            </a>
        </div>
    </div>

    <!-- 3 KPI Stat Cards -->
    <div class="eduex-kpi-row-3 mb-4">
        <!-- Card 1: Total Certificates (Indigo Gradient) -->
        <div class="eduex-kpi-card kpi-card-indigo">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-award-01"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">Earned Certificates</h6>
                    <span class="eduex-kpi-subtitle">Course completions</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ count($completedEnrollments) }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-award-01"></i> {{ count($completedEnrollments) }} {{ Str::plural('Credential', count($completedEnrollments)) }}
                </div>
            </div>
        </div>

        <!-- Card 2: Verified Credentials (Mint Gradient) -->
        <div class="eduex-kpi-card kpi-card-mint">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-shield-check"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">Verified Authenticity</h6>
                    <span class="eduex-kpi-subtitle">QR & reference verified</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ count($completedEnrollments) }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-checkmark-circle-02"></i> 100% Authentic
                </div>
            </div>
        </div>

        <!-- Card 3: Completed Courses (Purple Gradient) -->
        <div class="eduex-kpi-card kpi-card-purple">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-book-02"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">Completed Courses</h6>
                    <span class="eduex-kpi-subtitle">Graduated curriculums</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ count($completedEnrollments) }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-checkmark-circle-02"></i> Graduated
                </div>
            </div>
        </div>
    </div>

    <!-- Certificates Grid -->
    <div class="row g-3">
        @forelse($completedEnrollments as $index => $enrollment)
            <div class="col-xl-6 col-lg-6 col-md-12">
                <div class="eduex-certificate-card">
                    <div>
                        <!-- Top Row: Icon Badge & Status -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="eduex-cert-badge-box">
                                <i class="hgi-stroke hgi-award-01"></i>
                            </div>
                            <span class="badge bg-success-subtle text-success fw-bold px-3 py-1 rounded-pill font-inter" style="font-size: 11.5px;">
                                <i class="hgi-stroke hgi-checkmark-circle-02 me-1"></i> Verified
                            </span>
                        </div>

                        <!-- Course Title -->
                        <h4 class="fw-bold text-dark mb-2" style="font-size: 16px; line-height: 1.4;">
                            {{ $enrollment['course_title'] }}
                        </h4>

                        <!-- Meta Info -->
                        <div class="d-flex flex-wrap align-items-center gap-3 text-muted mb-3" style="font-size: 12.5px;">
                            <span class="d-inline-flex align-items-center gap-1">
                                <i class="hgi-stroke hgi-user" style="font-size: 14px;"></i>
                                <span>{{ $enrollment['instructor_name'] }}</span>
                            </span>
                            <span class="d-inline-flex align-items-center gap-1">
                                <i class="hgi-stroke hgi-calendar-03" style="font-size: 14px;"></i>
                                <span>{{ __('student.completed_on') }} {{ optional($enrollment['completed_at'])->format('M d, Y') }}</span>
                            </span>
                        </div>

                        <!-- Credential Code Box -->
                        <div class="eduex-cert-code-box">
                            <span class="text-secondary small font-inter fw-semibold" style="font-size: 12px;">
                                {{ __('student.certificate_number') }}
                            </span>
                            <code class="px-2 py-1 bg-white border rounded text-dark font-monospace fw-bold" style="font-size: 11.5px; letter-spacing: 0.5px;">
                                {{ $enrollment['certificate_number'] }}
                            </code>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex align-items-center gap-2 pt-2" style="border-top: 1px solid #f1f5f9;">
                        <a href="{{ $enrollment['course_id'] ? route('student.courses.certificate.download', $enrollment['course_id']) : '#' }}"
                           class="eduex-filter-btn flex-grow-1 justify-content-center shadow-none" 
                           style="border-radius: 10px; height: 40px; font-size: 13px; text-decoration: none;">
                            <i class="hgi-stroke hgi-download-02"></i>
                            <span>{{ __('student.download_certificate') }}</span>
                        </a>
                        <a href="{{ route('verify-certificate', ['code' => $enrollment['certificate_number']]) }}"
                           target="_blank"
                           class="eduex-reset-btn px-3" 
                           style="border-radius: 10px; height: 40px;" 
                           title="Verify Certificate Authenticity">
                            <i class="hgi-stroke hgi-shield-check text-primary" style="font-size: 16px;"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5 px-4 my-2" style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 16px;">
                    <div class="mb-3 d-inline-flex align-items-center justify-content-center" 
                         style="width: 56px; height: 56px; border-radius: 50%; background: var(--eduex-primary-light); color: var(--eduex-primary);">
                        <i class="hgi-stroke hgi-award-01" style="font-size: 28px;"></i>
                    </div>
                    <h5 style="font-weight: 700; color: #1e293b; font-size: 16px;" class="mb-1">
                        {{ __('student.no_certificates_title') }}
                    </h5>
                    <p class="text-muted mb-3 mx-auto" style="max-width: 400px; font-size: 13.5px; line-height: 1.5;">
                        {{ __('student.no_certificates_desc') }}
                    </p>
                    <a href="{{ route('student.my-courses') }}" class="eduex-filter-btn px-4 d-inline-flex align-items-center gap-2">
                        <i class="hgi-stroke hgi-book-02"></i>
                        <span>{{ __('student.view_my_courses') }}</span>
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
