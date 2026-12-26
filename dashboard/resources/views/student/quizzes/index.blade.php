@extends('layouts.student')

@section('content')
<div class="eduex-assignments-container">
    <!-- Top Greeting / Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('student.my_quiz_attempts') }}</h2>
                <span class="eduex-badge-count-pill">{{ $attempts->total() }}</span>
            </div>
            <p class="eduex-greeting-subtitle mb-0">Track test performances, review scores, and monitor quiz progress across all enrolled courses.</p>
        </div>
    </div>

    <!-- 4 Modern KPI Stat Cards -->
    <div class="eduex-kpi-row">
        <!-- Card 1: Total Attempts (Indigo Gradient) -->
        <div class="eduex-kpi-card kpi-card-indigo">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-help-circle"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.total_attempts') }}</h6>
                    <span class="eduex-kpi-subtitle">All tests taken</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $summary['total_attempts'] }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-file-02"></i> {{ $summary['total_attempts'] }} Attempts
                </div>
            </div>
        </div>

        <!-- Card 2: Passed Tests (Mint Gradient) -->
        <div class="eduex-kpi-card kpi-card-mint">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.passed_label') }}</h6>
                    <span class="eduex-kpi-subtitle">Met passing grade</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $summary['passed_attempts'] }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-checkmark-circle-02"></i> {{ $summary['total_attempts'] > 0 ? round(($summary['passed_attempts'] / $summary['total_attempts']) * 100) : 0 }}% Pass Rate
                </div>
            </div>
        </div>

        <!-- Card 3: Failed Tests (Peach Gradient) -->
        <div class="eduex-kpi-card kpi-card-peach">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-cancel-circle"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.failed_label') }}</h6>
                    <span class="eduex-kpi-subtitle">Below pass score</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $summary['failed_attempts'] }}</div>
                <div class="eduex-kpi-trend trend-neutral">
                    <i class="hgi-stroke hgi-reload"></i> {{ $summary['failed_attempts'] }} Retakes Needed
                </div>
            </div>
        </div>

        <!-- Card 4: Average Score (Purple Gradient) -->
        <div class="eduex-kpi-card kpi-card-purple">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-award-01"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.avg_score') }}</h6>
                    <span class="eduex-kpi-subtitle">Overall test average</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $summary['average_score'] !== null ? $summary['average_score'] . '%' : '—' }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-chart-bar-line"></i> Overall Score
                </div>
            </div>
        </div>
    </div>

    <!-- Glassmorphic Filter Card -->
    <div class="eduex-assignment-filter-card mb-4">
        <form method="GET" action="{{ route('student.quiz-attempts') }}" class="eduex-filter-grid">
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
                    <i class="hgi-stroke hgi-filter"></i> {{ __('student.result') }}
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
                    value="{{ $searchTerm }}" placeholder="{{ __('student.search_quiz_title') }}">
            </div>

            <div class="filter-actions-group">
                <button type="submit" class="eduex-filter-btn">
                    <i class="hgi-stroke hgi-filter"></i>
                    <span>{{ __('student.apply') }}</span>
                </button>
                @if ($selectedCourseId || $statusFilter || $searchTerm)
                    <a href="{{ route('student.quiz-attempts') }}" class="eduex-reset-btn" title="Reset Filters">
                        <i class="hgi-stroke hgi-reload"></i>
                        <span>{{ __('student.reset_label') }}</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Quiz Attempts Grid -->
    @if($attempts->isEmpty())
        <div class="eduex-empty-card text-center">
            <div class="empty-icon-circle mb-3">
                <i class="hgi-stroke hgi-help-circle"></i>
            </div>
            <h4 class="empty-title mb-2">{{ __('student.no_quiz_attempts') }}</h4>
            <p class="empty-desc mb-4">
                @if(!empty($searchTerm) || !empty($selectedCourseId) || !empty($statusFilter))
                    No quiz attempts matched your selected filter criteria. Try resetting filters.
                @else
                    {{ __('student.no_quiz_attempts_desc') }}
                @endif
            </p>
            @if(!empty($searchTerm) || !empty($selectedCourseId) || !empty($statusFilter))
                <div class="d-flex justify-content-center">
                    <a href="{{ route('student.quiz-attempts') }}" class="eduex-primary-pill-btn">
                        <i class="hgi-stroke hgi-reload me-1"></i> Clear Filters
                    </a>
                </div>
            @endif
        </div>
    @else
        <div class="row g-4 mb-4">
            @foreach($attempts as $attempt)
                @php
                    $courseTitle = $attempt->course_title ?? __('student.unknown_course');
                    $courseId = optional($attempt->quiz->topic)->course_id;
                    $accessUrl = $courseId ? route('student.courses.access', $courseId) : '#';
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

                                @if($attempt->passed)
                                    <span class="status-pill-graded">
                                        <i class="hgi-stroke hgi-checkmark-circle-02"></i> {{ __('student.passed') }}
                                    </span>
                                @else
                                    <span class="status-pill-returned">
                                        <i class="hgi-stroke hgi-cancel-circle"></i> {{ __('student.failed') }}
                                    </span>
                                @endif
                            </div>

                            <!-- Quiz Title -->
                            <h3 class="assignment-title">
                                <a href="{{ $accessUrl }}">{{ $attempt->quiz_title }}</a>
                            </h3>
                        </div>

                        <div>
                            <!-- Meta Details Box -->
                            <div class="assignment-meta-box">
                                <div class="meta-item">
                                    <span class="meta-item-label">{{ __('student.score_label') }}</span>
                                    <span class="meta-item-value {{ $attempt->passed ? 'grade-value' : 'text-danger' }}">
                                        <i class="hgi-stroke {{ $attempt->passed ? 'hgi-award-01 text-success' : 'hgi-cancel-circle text-danger' }}"></i> {{ $attempt->score }}%
                                    </span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-item-label">{{ __('student.time_taken') }}</span>
                                    <span class="meta-item-value">
                                        <i class="hgi-stroke hgi-time-02"></i> {{ $attempt->time_taken_formatted ?? '—' }}
                                    </span>
                                </div>
                                <div class="meta-item" style="grid-column: span 2;">
                                    <span class="meta-item-label">{{ __('student.completed_status') }}</span>
                                    <span class="meta-item-value text-muted" style="font-size: 11.5px; font-weight: 500;">
                                        <i class="hgi-stroke hgi-calendar-03"></i> {{ $attempt->completed_at_formatted ?? '—' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Action Button -->
                            <a href="{{ $accessUrl }}" class="eduex-assignment-submit-btn">
                                <span>{{ $attempt->passed ? __('student.review_quiz') ?? 'View Course & Quiz' : __('student.retake_quiz') ?? 'Retake in Course' }}</span>
                                <i class="hgi-stroke hgi-arrow-right-01"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Modern Pagination -->
        @if ($attempts->hasPages())
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 pt-3">
                <div class="text-muted small">
                    Showing {{ $attempts->firstItem() }} to {{ $attempts->lastItem() }} of {{ $attempts->total() }} attempts
                </div>
                <div class="eduex-pagination-wrap">
                    {{ $attempts->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    @endif
</div>
@endsection

