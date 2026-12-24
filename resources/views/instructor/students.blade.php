@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">{{ __('instructor.my_students') }}</h3>
            <p class="text-muted mb-0 small">{{ __('instructor.all_students_subtitle') }}</p>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="row g-2 g-md-3 mb-4">
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-blue p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.total_students_stat') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                        <i class="hgi-stroke hgi-user-multiple"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">{{ number_format($stats['total_students']) }}</div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-mint p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.active_students_stat') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                        <i class="hgi-stroke hgi-checkmark-circle-01"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">{{ number_format($stats['active_students']) }}</div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-purple p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.total_enrollments') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff);">
                        <i class="hgi-stroke hgi-book-open-01"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">{{ number_format($stats['total_enrollments']) }}</div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-peach p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.avg_course_progress') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                        <i class="hgi-stroke hgi-chart-line-data-01"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">{{ number_format($stats['avg_progress']) }}%</div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4" style="border: 1px solid #eef2f6 !important;">
        <form method="GET" action="{{ route('instructor.students') }}" class="row g-3 align-items-end mb-4 pb-3 border-bottom">
            <div class="col-md-4 col-12">
                <label for="courseFilter" class="form-label small fw-bold text-secondary mb-1">{{ __('instructor.course') }}</label>
                <select id="courseFilter" name="course" class="form-select eduex-form-input" style="border-radius: 10px;">
                    <option value="all">{{ __('instructor.all_courses') }}</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ $selectedCourse == $course->id ? 'selected' : '' }}>
                            {{ $course->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-12">
                <label for="sortFilter" class="form-label small fw-bold text-secondary mb-1">Sort By</label>
                <select id="sortFilter" name="sort" class="form-select eduex-form-input" style="border-radius: 10px;">
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>{{ __('instructor.newest_first') }}</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>{{ __('instructor.oldest_first') }}</option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>{{ __('instructor.name_az') }}</option>
                    <option value="progress_desc" {{ request('sort') == 'progress_desc' ? 'selected' : '' }}>{{ __('instructor.highest_progress') }}</option>
                </select>
            </div>
            <div class="col-md-3 col-12">
                <label for="studentSearch" class="form-label small fw-bold text-secondary mb-1">Search Student</label>
                <input type="text" id="studentSearch" name="search" class="form-control eduex-form-input" value="{{ request('search') }}" placeholder="{{ __('instructor.search_students_placeholder') }}" style="border-radius: 10px;">
            </div>
            <div class="col-md-2 col-12 d-flex gap-2">
                <button type="submit" class="eduex-filter-btn flex-grow-1" style="border-radius: 10px;">
                    <i class="hgi-stroke hgi-filter"></i> <span>Filter</span>
                </button>
                @if (request('course') || request('search') || request('sort'))
                    <a href="{{ route('instructor.students') }}" class="eduex-reset-btn" style="border-radius: 10px;">
                        <i class="hgi-stroke hgi-refresh"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Students Table -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f8fafc; border-bottom: 2px solid #edf2f7;">
                    <tr>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.student_name') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.courses_enrolled') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.enrollment_date') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold" style="width: 180px;">{{ __('instructor.progress') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.last_active') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold text-end">{{ __('instructor.action_col') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td class="py-3 px-3">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $student['avatar'] }}" alt="{{ $student['name'] }}" class="rounded-circle shadow-sm" style="width: 38px; height: 38px; object-fit: cover;">
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $student['name'] }}</div>
                                        <span class="text-muted small" style="font-size: 11px;">{{ $student['email'] }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3">
                                <span class="badge rounded-pill bg-light text-secondary px-2 py-1 fw-bold" style="font-size: 11px;">
                                    {{ $student['enrolled_courses'] }} {{ $student['enrolled_courses'] == 1 ? 'Course' : 'Courses' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-muted small">
                                {{ $student['enrollment_date'] }}
                            </td>
                            <td class="py-3 px-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 6px; border-radius: 10px; background: #e2e8f0;">
                                        <div class="progress-bar" style="width: {{ $student['progress'] }}%; background: var(--eduex-primary, #635bff); border-radius: 10px;"></div>
                                    </div>
                                    <span class="small fw-bold text-dark" style="font-size: 11px;">{{ $student['progress'] }}%</span>
                                </div>
                            </td>
                            <td class="py-3 px-3 text-muted small">
                                {{ $student['last_active'] }}
                            </td>
                            <td class="py-3 px-3 text-end">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <a href="{{ route('instructor.messages', ['student_id' => $student['id']]) }}"
                                        class="btn btn-sm btn-light border rounded-circle text-primary p-2" title="{{ __('instructor.message_student') }}" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                        <i class="hgi-stroke hgi-comment-01"></i>
                                    </a>
                                    <a href="{{ route('instructor.students.show', $student['id']) }}"
                                        class="btn btn-sm btn-light border rounded-pill px-3 py-1 fw-semibold text-dark" title="{{ __('instructor.view_profile') }}" style="font-size: 12px;">
                                        <i class="hgi-stroke hgi-user me-1"></i> Profile
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-icon-circle mb-3 mx-auto" style="width: 56px; height: 56px; border-radius: 50%; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                    <i class="hgi-stroke hgi-user-multiple"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">{{ __('instructor.no_students_yet') }}</h6>
                                <p class="text-muted small mb-0">{{ __('instructor.no_students_desc') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($pagination) && method_exists($pagination, 'links') && $pagination->hasPages())
            <div class="mt-4 pt-3 border-top">
                {{ $pagination->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
