@extends('layouts.student')

@section('content')
<div class="eduex-assignments-container">
    <!-- Top Greeting / Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('student.my_assignments_title') }}</h2>
                <span class="eduex-badge-count-pill">{{ $assignments->total() }}</span>
            </div>
            <p class="eduex-greeting-subtitle mb-0">{{ __('student.assignments_desc') }}</p>
        </div>
    </div>

    <!-- 3 KPI Stat Cards (Matching Reference Pastel Gradient Style) -->
    <div class="eduex-kpi-row-3">
        <!-- Card 1: Total Submissions (Periwinkle / Indigo Gradient) -->
        <div class="eduex-kpi-card kpi-card-indigo">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-clipboard-check"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.total_submissions') }}</h6>
                    <span class="eduex-kpi-subtitle">All assignment work</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $summary['total_submissions'] }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-file-02"></i> {{ $summary['total_submissions'] }} Submitted
                </div>
            </div>
        </div>

        <!-- Card 2: Graded & Evaluated (Mint / Green Gradient) -->
        <div class="eduex-kpi-card kpi-card-mint">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-award-01"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.graded_label') }}</h6>
                    <span class="eduex-kpi-subtitle">Evaluated by teachers</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $summary['graded_assignments'] }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-checkmark-circle-02"></i> {{ $summary['total_submissions'] > 0 ? round(($summary['graded_assignments'] / $summary['total_submissions']) * 100) : 0 }}% Evaluated
                </div>
            </div>
        </div>

        <!-- Card 3: Awaiting Feedback (Vanilla / Amber Gradient) -->
        <div class="eduex-kpi-card kpi-card-vanilla">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-time-02"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.awaiting_feedback') }}</h6>
                    <span class="eduex-kpi-subtitle">Under review / revision</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $summary['pending_assignments'] + $summary['returned_assignments'] }}</div>
                <div class="eduex-kpi-trend trend-neutral">
                    <i class="hgi-stroke hgi-hourglass"></i> {{ $summary['pending_assignments'] }} Pending, {{ $summary['returned_assignments'] }} Returned
                </div>
            </div>
        </div>
    </div>

    <!-- Glassmorphic Filter Card -->
    <div class="eduex-assignment-filter-card mb-4">
        <form method="GET" action="{{ route('student.assignments') }}" class="eduex-filter-grid">
            <div class="filter-field-item">
                <label class="filter-field-label">
                    <i class="hgi-stroke hgi-book-02"></i> {{ __('student.course_label') }}
                </label>
                <select name="course_id" class="eduex-form-select">
                    <option value="">{{ __('student.all_courses') }}</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" {{ $selectedCourseId == $course->id ? 'selected' : '' }}>
                            {{ $course->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field-item">
                <label class="filter-field-label">
                    <i class="hgi-stroke hgi-filter"></i> {{ __('student.status_label') }}
                </label>
                <select name="status" class="eduex-form-select">
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" {{ $statusFilter === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field-item search-field">
                <label class="filter-field-label">
                    <i class="hgi-stroke hgi-search-01"></i> {{ __('student.search_label') }}
                </label>
                <input type="text" name="search" class="eduex-form-input"
                    value="{{ $searchTerm }}" placeholder="{{ __('student.search_assignment_title') }}">
            </div>

            <div class="filter-actions-group">
                <button type="submit" class="eduex-filter-btn">
                    <i class="hgi-stroke hgi-filter"></i>
                    <span>{{ __('student.apply') }}</span>
                </button>
                @if ($selectedCourseId || $statusFilter || $searchTerm)
                    <a href="{{ route('student.assignments') }}" class="eduex-reset-btn" title="Reset Filters">
                        <i class="hgi-stroke hgi-reload"></i>
                        <span>{{ __('student.reset_label') }}</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Assignments Grid -->
    @if($assignments->isEmpty())
        <div class="eduex-empty-card text-center">
            <div class="empty-icon-circle mb-3">
                <i class="hgi-stroke hgi-clipboard"></i>
            </div>
            <h4 class="empty-title mb-2">{{ __('student.no_assignments_display') }}</h4>
            <p class="empty-desc mb-4">
                @if(!empty($searchTerm) || !empty($selectedCourseId) || !empty($statusFilter))
                    No assignments matched your selected filter criteria. Try resetting filters.
                @else
                    {{ __('student.no_assignments_desc') }}
                @endif
            </p>
            @if(!empty($searchTerm) || !empty($selectedCourseId) || !empty($statusFilter))
                <div class="d-flex justify-content-center">
                    <a href="{{ route('student.assignments') }}" class="eduex-primary-pill-btn">
                        <i class="hgi-stroke hgi-reload me-1"></i> Clear Filters
                    </a>
                </div>
            @endif
        </div>
    @else
        <div class="row g-4 mb-4">
            @foreach($assignments as $assignment)
                @php
                    $courseTitle = optional($assignment->topic->course)->title ?? __('student.unknown_course');
                    $courseId = optional($assignment->topic)->course_id;
                    $accessUrl = $courseId ? route('student.courses.access', $courseId) : '#';
                    $status = $assignment->student_submission['status'] ?? 'pending';
                    $grade = $assignment->student_submission['grade'];
                @endphp
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="eduex-assignment-card">
                        <div>
                            <!-- Card Top Bar: Course Badge + Status Pill -->
                            <div class="assignment-card-top">
                                <span class="assignment-course-pill" title="{{ $courseTitle }}">
                                    <i class="hgi-stroke hgi-book-02"></i>
                                    {{ Str::limit($courseTitle, 22) }}
                                </span>

                                @if($status === 'graded')
                                    <span class="status-pill-graded">
                                        <i class="hgi-stroke hgi-checkmark-circle-02"></i> Graded
                                    </span>
                                @elseif($status === 'returned')
                                    <span class="status-pill-returned">
                                        <i class="hgi-stroke hgi-alert-circle"></i> Returned
                                    </span>
                                @else
                                    <span class="status-pill-pending">
                                        <i class="hgi-stroke hgi-time-02"></i> Pending
                                    </span>
                                @endif
                            </div>

                            <!-- Assignment Title -->
                            <h3 class="assignment-title">
                                <a href="{{ $accessUrl }}">{{ $assignment->title }}</a>
                            </h3>

                            <!-- Short Description -->
                            <p class="assignment-snippet">
                                {{ $assignment->short_description }}
                            </p>
                        </div>

                        <div>
                            <!-- Meta Details Box -->
                            <div class="assignment-meta-box">
                                <div class="meta-item">
                                    <span class="meta-item-label">{{ __('student.grade_label') }}</span>
                                    <span class="meta-item-value {{ $grade !== null ? 'grade-value' : '' }}">
                                        @if($grade !== null)
                                            <i class="hgi-stroke hgi-award-01 text-success"></i> {{ $grade }}%
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-item-label">{{ __('student.files_label') }}</span>
                                    <span class="meta-item-value">
                                        <i class="hgi-stroke hgi-attachment"></i> {{ $assignment->files_count }} {{ Str::plural('file', $assignment->files_count) }}
                                    </span>
                                </div>
                                <div class="meta-item" style="grid-column: span 2;">
                                    <span class="meta-item-label">{{ __('student.submitted_label') }}</span>
                                    <span class="meta-item-value text-muted" style="font-size: 11.5px; font-weight: 500;">
                                        <i class="hgi-stroke hgi-calendar-03"></i> {{ $assignment->student_submission['submitted_at'] ?? '—' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Action Button -->
                            <a href="{{ $accessUrl }}" class="eduex-assignment-submit-btn">
                                <span>{{ __('student.open_course') }}</span>
                                <i class="hgi-stroke hgi-arrow-right-01"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Modern Pagination -->
        @if ($assignments->hasPages())
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 pt-3">
                <div class="text-muted small">
                    Showing {{ $assignments->firstItem() }} to {{ $assignments->lastItem() }} of {{ $assignments->total() }} assignments
                </div>
                <div class="eduex-pagination-wrap">
                    {{ $assignments->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    @endif
</div>
@endsection
