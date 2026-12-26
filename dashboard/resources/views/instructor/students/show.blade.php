@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Back Link -->
    <div class="mb-3">
        <a href="{{ route('instructor.students') }}" 
           class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold font-inter" 
           style="font-size: 13px; transition: color 0.15s ease;">
            <i class="hgi-stroke hgi-arrow-left-01" style="font-size: 16px;"></i>
            <span>Back to Students</span>
        </a>
    </div>

    <!-- Student Profile Header Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4" style="border: 1px solid #eef2f6 !important;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ $student['avatar'] }}" alt="{{ $student['name'] }}" class="rounded-circle shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h3 class="fw-bold text-dark mb-0" style="font-size: 18px;">{{ $student['name'] }}</h3>
                        <span class="badge rounded-pill bg-success-subtle text-success px-2 py-0" style="font-size: 11px;">{{ ucfirst($student['status']) }}</span>
                    </div>
                    <div class="d-flex flex-wrap gap-3 text-muted small" style="font-size: 12px;">
                        <span><i class="hgi-stroke hgi-mail-01 me-1"></i> {{ $student['email'] }}</span>
                        @if(!empty($student['phone']))
                            <span><i class="hgi-stroke hgi-call me-1"></i> {{ $student['phone'] }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <div>
                <a href="{{ route('instructor.messages', ['student_id' => $student['id']]) }}" class="eduex-filter-btn" style="border-radius: 30px;">
                    <i class="hgi-stroke hgi-comment-01"></i> <span>Send Direct Message</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Student KPI Summary (2 columns on mobile, 4 columns on desktop) -->
    <div class="row g-2 g-md-3 mb-4">
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-blue p-3 rounded-4 h-100">
                <span class="eduex-kpi-label mb-1">Total Courses</span>
                <div class="eduex-kpi-value mb-0">{{ $stats['total_courses'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-mint p-3 rounded-4 h-100">
                <span class="eduex-kpi-label mb-1">Completed</span>
                <div class="eduex-kpi-value mb-0">{{ $stats['completed'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-purple p-3 rounded-4 h-100">
                <span class="eduex-kpi-label mb-1">Completion Rate</span>
                <div class="eduex-kpi-value mb-0">{{ $stats['completion_rate'] }}%</div>
            </div>
        </div>
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-peach p-3 rounded-4 h-100">
                <span class="eduex-kpi-label mb-1">Average Quiz Score</span>
                <div class="eduex-kpi-value mb-0">{{ $stats['average_score'] }}%</div>
            </div>
        </div>
    </div>

    <!-- Enrolled Courses Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4" style="border: 1px solid #eef2f6 !important;">
        <h4 class="fw-bold text-dark mb-4" style="font-size: 17px;">
            <i class="hgi-stroke hgi-book-open-01 text-primary me-2"></i> Enrolled Courses ({{ count($enrolledCourses) }})
        </h4>

        <div class="row g-3">
            @forelse($enrolledCourses as $course)
                <div class="col-md-6">
                    <div class="p-3 rounded-4 h-100 d-flex flex-column" style="background: #fafbfc; border: 1px solid #edf2f7;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <img src="{{ $course['image'] }}" alt="{{ $course['title'] }}" class="rounded-3 shadow-sm" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.onerror=null;this.src='{{ default_course_image() }}';">
                            <div class="flex-grow-1 min-w-0">
                                <h6 class="fw-bold text-dark mb-1 text-truncate" style="font-size: 13.5px;" title="{{ $course['title'] }}">
                                    {{ $course['title'] }}
                                </h6>
                                <span class="badge rounded-pill bg-light text-secondary" style="font-size: 10.5px;">
                                    Enrolled: {{ $course['enrollment_date'] ?? 'N/A' }}
                                </span>
                            </div>
                        </div>

                        <div class="mt-auto">
                            <div class="d-flex align-items-center justify-content-between small text-muted mb-1" style="font-size: 11px;">
                                <span>Progress</span>
                                <span class="fw-bold text-dark">{{ $course['progress'] ?? 0 }}%</span>
                            </div>
                            <div class="progress" style="height: 6px; border-radius: 10px; background: #e2e8f0;">
                                <div class="progress-bar" style="width: {{ $course['progress'] ?? 0 }}%; background: var(--eduex-primary, #635bff); border-radius: 10px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4 text-muted">
                    No active course enrollments found for this student.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
