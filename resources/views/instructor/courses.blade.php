@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Header Area -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h3 class="eduex-greeting-title mb-0" style="font-size: 22px;">{{ __('instructor.my_courses') }}</h3>
                <span class="badge rounded-pill px-2 py-1 fw-bold" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); font-size: 11px;">
                    {{ count($courses) }} {{ count($courses) === 1 ? 'Course' : 'Courses' }}
                </span>
            </div>
            <p class="text-muted mb-0 small">{{ __('instructor.manage_courses_subtitle') }}</p>
        </div>
        <div>
            <a href="{{ route('instructor.courses.create') }}" class="eduex-filter-btn" style="border-radius: 30px;">
                <i class="hgi-stroke hgi-plus-sign"></i> <span>{{ __('instructor.create_new_course') }}</span>
            </a>
        </div>
    </div>

    <!-- Course Grid -->
    <div class="row g-4">
        @forelse($courses as $course)
            @php
                $status = $course['status'] ?? 'published';
                $badgeBg = $status === 'published' ? 'bg-success-subtle text-success' : ($status === 'pending' ? 'bg-warning-subtle text-warning' : 'bg-secondary-subtle text-secondary');
            @endphp
            <div class="col-xl-4 col-md-6">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white transition-all" style="border: 1px solid #eef2f6 !important;">
                    <!-- Thumbnail Container -->
                    <div class="position-relative">
                        <img src="{{ $course['image_url'] }}" alt="{{ $course['title'] }}" 
                             style="width: 100%; height: 165px; object-fit: cover;"
                             onerror="this.onerror=null;this.src='{{ default_course_image() }}';">
                        
                        <span class="badge rounded-pill bg-white text-dark shadow-sm position-absolute top-0 start-0 m-3 px-2 py-1" style="font-size: 11px; font-weight: 700;">
                            {{ $course['category'] ?? 'Course' }}
                        </span>

                        <div class="position-absolute top-0 end-0 m-3 d-flex flex-column gap-1 align-items-end">
                            <span class="badge rounded-pill {{ $badgeBg }} shadow-sm px-2 py-1" style="font-size: 10.5px; font-weight: 700;">
                                {{ ucfirst($status) }}
                            </span>
                            @if ($course['is_live_course'])
                                <span class="badge rounded-pill bg-danger text-white shadow-sm px-2 py-1" style="font-size: 10px; font-weight: 700;">
                                    <i class="hgi-stroke hgi-video-01 me-1"></i> Live
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge rounded-pill bg-warning-subtle text-warning px-2 py-1" style="font-size: 11px; font-weight: 700;">
                                ★ {{ $course['rating'] !== null ? number_format($course['rating'], 1) : 'New' }}
                            </span>
                            <span class="fw-bold text-dark" style="font-size: 16px;">
                                {{ $course['pricing_model'] === 'free' ? __('instructor.free') : $course['price'] }}
                            </span>
                        </div>

                        <h4 class="fw-bold text-dark mb-2" style="font-size: 15px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 42px;">
                            {{ $course['title'] }}
                        </h4>

                        <div class="d-flex align-items-center gap-3 text-muted small my-3 pt-2 border-top" style="font-size: 12px;">
                            <span><i class="hgi-stroke hgi-play-circle me-1 text-primary"></i> {{ $course['lessons'] }} {{ __('instructor.lessons_count_postfix') }}</span>
                            <span><i class="hgi-stroke hgi-user-multiple me-1 text-info"></i> {{ number_format($course['students']) }} {{ __('instructor.students') }}</span>
                        </div>

                        <!-- Actions Button Group -->
                        <div class="d-flex gap-2 mt-auto pt-2">
                            <a href="{{ route('instructor.courses.edit', $course['id']) }}" class="eduex-filter-btn flex-grow-1 text-center py-2" style="border-radius: 10px; font-size: 12.5px;">
                                <i class="hgi-stroke hgi-pencil-edit-02"></i> <span>{{ __('instructor.edit_course') }}</span>
                            </a>
                            <a href="{{ route('courses.show', $course['id']) }}" target="_blank" class="eduex-reset-btn py-2 px-3" style="border-radius: 10px; font-size: 12.5px;" title="{{ __('instructor.view_course') }}">
                                <i class="hgi-stroke hgi-link-square-01"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm text-center py-5 rounded-4 bg-white" style="border: 1px solid #eef2f6 !important;">
                    <div class="card-body">
                        <div class="empty-icon-circle mb-3 mx-auto" style="width: 56px; height: 56px; border-radius: 50%; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                            <i class="hgi-stroke hgi-book-02"></i>
                        </div>
                        <h5 class="fw-bold text-dark">{{ __('instructor.no_courses_title') }}</h5>
                        <p class="text-muted small mb-3">{{ __('instructor.no_courses_desc') }}</p>
                        <a href="{{ route('instructor.courses.create') }}" class="eduex-filter-btn" style="border-radius: 30px;">
                            <i class="hgi-stroke hgi-plus-sign"></i> <span>{{ __('instructor.create_new_course') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
