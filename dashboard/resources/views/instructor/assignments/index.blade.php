@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">{{ __('instructor.your_course_assignments') }}</h3>
            <p class="text-muted mb-0 small">{{ __('instructor.assignments_subtitle') }}</p>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="row g-2 g-md-3 mb-4">
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-blue p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.assignments') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                        <i class="hgi-stroke hgi-task-01"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">{{ $summary['total_assignments'] }}</div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-purple p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.total_submissions') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff);">
                        <i class="hgi-stroke hgi-inbox"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">{{ $summary['total_submissions'] }}</div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-peach p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.pending_review') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                        <i class="hgi-stroke hgi-time-02"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">{{ $summary['pending_submissions'] }}</div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-mint p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.graded') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                        <i class="hgi-stroke hgi-checkmark-circle-01"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">{{ $summary['graded_submissions'] }}</div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-3 p-md-4 mb-4" style="border: 1px solid #eef2f6 !important;">
        <form method="GET" action="{{ route('instructor.assignments.index') }}" class="row g-3 align-items-end">
            <div class="col-md-9 col-12">
                <label for="course-filter" class="form-label small fw-bold text-secondary mb-1">{{ __('instructor.course') }}</label>
                <select id="course-filter" name="course_id" class="form-select eduex-form-input" style="border-radius: 10px;">
                    <option value="">All Courses</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" {{ $selectedCourseId === $course->id ? 'selected' : '' }}>
                            {{ $course->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-12 d-flex gap-2">
                <button type="submit" class="eduex-filter-btn flex-grow-1" style="border-radius: 10px;">
                    <i class="hgi-stroke hgi-filter"></i> <span>{{ __('instructor.apply') }}</span>
                </button>
                @if ($selectedCourseId)
                    <a href="{{ route('instructor.assignments.index') }}" class="eduex-reset-btn" style="border-radius: 10px;">
                        <i class="hgi-stroke hgi-refresh"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Assignments Grid -->
    <div class="row g-4">
        @forelse($assignments as $assignment)
            <div class="col-xl-6 col-12">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 h-100 d-flex flex-column" style="border: 1px solid #eef2f6 !important;">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="flex-shrink-0" style="width: 44px; height: 44px; border-radius: 12px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 20px;">
                            <i class="hgi-stroke hgi-task-01"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <span class="badge rounded-pill bg-light text-secondary mb-1 px-2 py-1" style="font-size: 11px;">
                                <i class="hgi-stroke hgi-book-open-01 me-1"></i> {{ optional($assignment->topic->course)->title ?? __('instructor.unknown_course') }}
                            </span>
                            <h4 class="fw-bold text-dark mb-1" style="font-size: 16px;">{{ $assignment->title }}</h4>
                        </div>
                    </div>

                    @if($assignment->short_description)
                        <p class="text-secondary small mb-3 text-truncate-2" style="font-size: 12.5px; line-height: 1.5;">
                            {{ $assignment->short_description }}
                        </p>
                    @endif

                    <!-- Submissions Counter Badges -->
                    <div class="d-flex flex-wrap gap-2 my-auto py-2">
                        <span class="badge rounded-pill bg-light text-dark px-2 py-1" style="font-size: 11px;">
                            Total: <strong>{{ $assignment->submissions_count }}</strong>
                        </span>
                        <span class="badge rounded-pill bg-warning-subtle text-warning px-2 py-1" style="font-size: 11px;">
                            Pending: <strong>{{ $assignment->pending_submissions_count }}</strong>
                        </span>
                        <span class="badge rounded-pill bg-success-subtle text-success px-2 py-1" style="font-size: 11px;">
                            Graded: <strong>{{ $assignment->graded_submissions_count }}</strong>
                        </span>
                    </div>

                    <div class="mt-3 pt-3 border-top">
                        <a href="{{ route('instructor.assignments.show', $assignment->id) }}" class="eduex-filter-btn w-100 text-center py-2" style="border-radius: 10px; font-size: 13px;">
                            <i class="hgi-stroke hgi-view"></i> <span>{{ __('instructor.view_submissions') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm text-center py-5 rounded-4 bg-white" style="border: 1px solid #eef2f6 !important;">
                    <div class="card-body">
                        <div class="empty-icon-circle mb-3 mx-auto" style="width: 56px; height: 56px; border-radius: 50%; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                            <i class="hgi-stroke hgi-task-01"></i>
                        </div>
                        <h5 class="fw-bold text-dark">{{ __('instructor.no_assignments_found') }}</h5>
                        <p class="text-muted small mb-0">{{ __('instructor.create_assignments_desc') }}</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($assignments->hasPages())
        <div class="mt-4 pt-3">
            {{ $assignments->links() }}
        </div>
    @endif
</div>
@endsection
