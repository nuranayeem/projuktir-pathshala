@extends('layouts.student')

@section('content')
<div class="eduex-mycourses-container">
    <!-- Top Greeting / Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('student.my_courses') }}</h2>
                <span class="eduex-badge-count-pill">{{ $totalCount }}</span>
            </div>
            <p class="eduex-greeting-subtitle mb-0">{{ __('student.enrolled_courses_subtitle') }}</p>
        </div>

        <div>
            <a href="{{ route('courses') }}" class="eduex-browse-btn">
                <i class="hgi-stroke hgi-search-01 me-1"></i> {{ __('student.browse_courses') }}
            </a>
        </div>
    </div>

    <!-- Filter Pills & Search Bar -->
    <div class="eduex-filter-bar mb-4">
        <div class="eduex-tabs-group">
            <a href="{{ route('student.my-courses', ['filter' => 'all', 'search' => $searchQuery]) }}"
               class="eduex-filter-tab {{ $statusFilter === 'all' ? 'active' : '' }}">
                <i class="hgi-stroke hgi-layers-01"></i> All Courses
                <span class="tab-counter">{{ $totalCount }}</span>
            </a>
            <a href="{{ route('student.my-courses', ['filter' => 'in_progress', 'search' => $searchQuery]) }}"
               class="eduex-filter-tab {{ $statusFilter === 'in_progress' ? 'active' : '' }}">
                <i class="hgi-stroke hgi-play-circle"></i> In Progress
                <span class="tab-counter">{{ $inProgressCount }}</span>
            </a>
            <a href="{{ route('student.my-courses', ['filter' => 'completed', 'search' => $searchQuery]) }}"
               class="eduex-filter-tab {{ $statusFilter === 'completed' ? 'active' : '' }}">
                <i class="hgi-stroke hgi-checkmark-circle-02"></i> Completed
                <span class="tab-counter">{{ $completedCount }}</span>
            </a>
        </div>

        <form action="{{ route('student.my-courses') }}" method="GET" class="eduex-course-search-form">
            <input type="hidden" name="filter" value="{{ $statusFilter }}">
            <i class="hgi-stroke hgi-search-01 search-icon"></i>
            <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Filter your courses..." class="eduex-course-search-input">
            @if(!empty($searchQuery))
                <a href="{{ route('student.my-courses', ['filter' => $statusFilter]) }}" class="clear-search-btn" title="Clear search">
                    <i class="hgi-stroke hgi-cancel-01"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- Courses Grid -->
    @if($enrollments->isEmpty())
        <div class="eduex-empty-card text-center">
            <div class="empty-icon-circle mb-3">
                <i class="hgi-stroke hgi-book-open-01"></i>
            </div>
            <h4 class="empty-title mb-2">
                @if(!empty($searchQuery))
                    No courses match "{{ $searchQuery }}"
                @elseif($statusFilter === 'completed')
                    No completed courses yet
                @elseif($statusFilter === 'in_progress')
                    No courses currently in progress
                @else
                    {{ __('student.no_courses_enrolled') }}
                @endif
            </h4>
            <p class="empty-desc mb-4">
                @if(!empty($searchQuery))
                    Try searching with another keyword or clear the search filter.
                @else
                    {{ __('student.no_courses_enrolled_desc') }}
                @endif
            </p>
            <div class="d-flex justify-content-center gap-2">
                @if(!empty($searchQuery))
                    <a href="{{ route('student.my-courses', ['filter' => $statusFilter]) }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Clear Search
                    </a>
                @endif
                <a href="{{ route('courses') }}" class="eduex-primary-pill-btn">
                    <i class="hgi-stroke hgi-search-01 me-1"></i> {{ __('student.browse_courses') }}
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($enrollments as $enrollment)
                @php
                    $courseImage = $enrollment['featured_image_url'] ?? asset('assets/front/img/home-1/courses/courses-01.jpg');
                    $accessUrl = $enrollment['course_id']
                        ? route('student.courses.access', $enrollment['course_id'])
                        : '#';
                    $detailsUrl = route('courses.show', $enrollment['course_slug']);
                    $progress = $enrollment['progress_percentage'];
                    $isCompleted = $enrollment['is_completed'];
                @endphp
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="eduex-course-card h-100">
                        <!-- Thumbnail Header -->
                        <div class="eduex-card-thumb">
                            <a href="{{ $accessUrl }}" class="d-block w-100 h-100">
                                <img src="{{ $courseImage }}" 
                                     alt="{{ $enrollment['course_title'] }}" 
                                     class="thumb-img"
                                     onerror="this.onerror=null;this.src='{{ asset('assets/front/img/home-1/courses/courses-01.jpg') }}';">
                            </a>

                            <!-- Category Badge -->
                            @if($enrollment['course_category'])
                                <span class="eduex-category-badge">
                                    {{ $enrollment['course_category'] }}
                                </span>
                            @endif

                            <!-- Status Badge -->
                            <div class="eduex-card-status-wrap">
                                @if($enrollment['is_live_course'])
                                    <span class="eduex-live-badge">
                                        <span class="live-dot"></span> LIVE
                                    </span>
                                @endif

                                @if($isCompleted)
                                    <span class="eduex-status-tag tag-completed">
                                        <i class="hgi-stroke hgi-checkmark-circle-02 me-1"></i> Completed
                                    </span>
                                @else
                                    <span class="eduex-status-tag tag-inprogress">
                                        <i class="hgi-stroke hgi-play me-1"></i> In Progress
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="eduex-card-body">
                            <!-- Instructor & Lesson Header -->
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="eduex-card-instructor">
                                    <div class="inst-avatar">
                                        @if($enrollment['instructor_avatar'] && file_exists(public_path('storage/' . $enrollment['instructor_avatar'])))
                                            <img src="{{ asset('storage/' . $enrollment['instructor_avatar']) }}" alt="{{ $enrollment['instructor_name'] }}">
                                        @else
                                            <img src="{{ asset('assets/front/img/home-1/courses/client-01.png') }}" alt="{{ $enrollment['instructor_name'] }}">
                                        @endif
                                    </div>
                                    <span class="inst-name">{{ $enrollment['instructor_name'] }}</span>
                                </div>

                                <span class="eduex-lesson-badge">
                                    <i class="hgi-stroke hgi-book-open-01 me-1"></i> {{ $enrollment['lesson_count'] }} Lessons
                                </span>
                            </div>

                            <!-- Course Title -->
                            <h3 class="eduex-card-title">
                                <a href="{{ $accessUrl }}" title="{{ $enrollment['course_title'] }}">
                                    {{ $enrollment['course_title'] }}
                                </a>
                            </h3>

                            <!-- Minimal Progress Bar Section -->
                            <div class="eduex-progress-wrap mt-auto pt-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="progress-label">Progress</span>
                                    <span class="progress-percent {{ $isCompleted ? 'text-success' : 'text-primary' }}">{{ $progress }}%</span>
                                </div>
                                <div class="progress eduex-bar-container">
                                    <div class="progress-bar {{ $isCompleted ? 'bg-success' : 'bg-primary' }}"
                                         role="progressbar"
                                         style="width: {{ $progress }}%;"
                                         aria-valuenow="{{ $progress }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100"></div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    <span class="progress-sub">{{ $enrollment['completed_lessons'] }}/{{ $enrollment['lesson_count'] }} lessons</span>
                                    @if($enrollment['enrolled_at'])
                                        <span class="progress-sub"><i class="hgi-stroke hgi-calendar-03 me-1"></i> {{ $enrollment['enrolled_at']->format('M d, Y') }}</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Card Footer / Actions -->
                            <div class="eduex-card-footer mt-3 pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                                @if($isCompleted)
                                    <a href="{{ route('student.certificates') }}" class="eduex-btn-continue btn-completed flex-grow-1">
                                        <i class="hgi-stroke hgi-award-01 me-1"></i> View Certificate
                                    </a>
                                @else
                                    <a href="{{ $accessUrl }}" class="eduex-btn-continue flex-grow-1">
                                        <i class="hgi-stroke hgi-play me-1"></i> Continue Learning
                                    </a>
                                @endif

                                <a href="{{ $detailsUrl }}" class="eduex-card-circle-btn" title="View Course Details">
                                    <i class="hgi-stroke hgi-view"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($enrollments->hasPages())
            <div class="eduex-pagination-wrap mt-5 d-flex justify-content-center">
                {{ $enrollments->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
