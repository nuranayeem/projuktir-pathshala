@extends('layouts.student')

@push('styles')
    <link href="{{ asset('assets/front/css/video-js.css') }}" rel="stylesheet" />
    <style>
        .course-header-center {
            display: flex;
            justify-content: center;
        }
        .course-header-tabs {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 4px;
            background: #f1f5f9;
            border-radius: 30px;
            gap: 4px;
        }
        .course-header-tabs li {
            margin: 0;
        }
        .course-header-tabs a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 18px;
            color: #64748b;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            border-radius: 25px;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .course-header-tabs a:hover {
            color: #1e1b4b;
        }
        .course-header-tabs li.active a {
            background: var(--eduex-primary);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(var(--eduex-primary-rgb), 0.25);
        }
        
        /* Premium Forum UI Styles */
        .forum-card {
            border: 1px solid rgba(226, 232, 240, 0.85);
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
            margin-bottom: 16px;
            background: #fff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .forum-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(var(--eduex-primary-rgb), 0.08);
        }
        .forum-badge-pinned {
            background: #fffbeb;
            color: #b45309;
            font-size: 11px;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 700;
        }
        .forum-badge-announcement {
            background: var(--eduex-primary-light);
            color: var(--eduex-primary);
            font-size: 11px;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 700;
        }
        .forum-btn-like {
            color: #64748b;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 20px;
            padding: 5px 16px;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .forum-btn-like:hover {
            background: #f1f5f9;
        }
        .forum-btn-like.liked {
            background: var(--eduex-primary-light);
            color: var(--eduex-primary);
            border-color: var(--eduex-primary-border);
        }
        .forum-post-meta {
            font-size: 12px;
            color: #94a3b8;
        }
        .reply-card {
            border-left: 3px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
        }
        .reply-card.moderator-reply {
            border-left: 3px solid var(--eduex-primary);
            background: var(--eduex-primary-light);
        }
    </style>
@endpush

@section('content')
    <!-- Course Access Full Screen -->
    <div class="course-access-fullscreen">
        <!-- Course Header Bar -->
        <div class="course-header-bar">
            <div class="course-header-left">
                <button class="sidebar-toggle-btn" id="sidebar-toggle" title="{{ __('student.curriculum') ?? 'Menu' }}" aria-label="Toggle menu">
                    <i class="hgi-stroke hgi-menu-01"></i>
                </button>
                <div class="course-header-item-info">
                    @if ($currentItemType === 'lesson')
                        <i class="hgi-stroke hgi-play-circle course-header-play-icon" title="{{ __('student.lesson') ?? 'Lesson' }}"></i>
                    @elseif($currentItemType === 'quiz')
                        <i class="hgi-stroke hgi-help-circle course-header-play-icon" title="{{ __('student.quiz') ?? 'Quiz' }}"></i>
                    @else
                        <i class="hgi-stroke hgi-clipboard-check course-header-play-icon" title="{{ __('student.assignment') ?? 'Assignment' }}"></i>
                    @endif
                    <span id="current-item-title"
                        class="course-header-title">{{ $currentItem->title ?? __('student.loading') }}</span>
                    @if ($currentItemDurationFormatted)
                        <span class="course-header-duration">
                            <i class="hgi-stroke hgi-time-02 me-1"></i>{{ $currentItemDurationFormatted }} min
                        </span>
                    @endif
                </div>
            </div>
            
            <div class="course-header-center">
                <ul class="course-header-tabs">
                    <li class="active" id="tab-learning">
                        <a href="javascript:void(0)" onclick="switchTab('learning')" title="{{ __('student.curriculum') ?? 'Curriculum' }}">
                            <i class="hgi-stroke hgi-book-open-01"></i> 
                            <span class="tab-label">{{ __('student.curriculum') ?? 'Curriculum' }}</span>
                        </a>
                    </li>
                    <li id="tab-forum">
                        <a href="javascript:void(0)" onclick="switchTab('forum')" title="{{ __('student.discussion_forum') ?? 'Forum' }}">
                            <i class="hgi-stroke hgi-bubble-chat"></i> 
                            <span class="tab-label">{{ __('student.discussion_forum') ?? 'Forum' }}</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="course-header-right">
                <a href="{{ route('student.my-courses') }}" class="course-header-link" title="{{ __('student.go_to_course_home') }}">
                    <i class="hgi-stroke hgi-arrow-left-01"></i> 
                    <span class="back-link-label">{{ __('student.go_to_course_home') }}</span>
                </a>
            </div>
        </div>

        <!-- Main Container -->
        <div class="course-access-main-container">
            <!-- Sidebar Overlay Backdrop for Mobile/Tablet -->
            <div class="course-sidebar-backdrop" id="course-sidebar-backdrop"></div>

            <!-- Learning View (Sidebar + Main Content) -->
            <div class="learning-view-wrapper" id="learning-view-wrapper" style="display: flex; width: 100%; height: 100%;">
                <!-- Sidebar -->
                <div class="course-sidebar-wrapper" id="course-sidebar-wrapper">
                    <div class="course-sidebar-mobile-header">
                        <span class="sidebar-mobile-title">{{ __('student.curriculum') ?? 'Curriculum' }}</span>
                        <button type="button" class="sidebar-close-btn" id="sidebar-close-btn" aria-label="Close menu">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="course-sidebar" id="course-sidebar">
                        @include('student.course-access.partials.sidebar')
                    </div>
                </div>

                <!-- Main Content -->
                <div class="course-main-content-wrapper" id="main-content-wrapper">
                    <div class="course-main-content" id="main-content">
                        @if (isset($isCompleted) && $isCompleted)
                            <div style="margin-bottom: 24px;">
                                @include('student.course-access.partials.completion-notice', [
                                    'course' => $course,
                                ])
                            </div>
                        @endif

                        @if ($currentItemType === 'lesson')
                            @include('student.course-access.partials.lesson-content', [
                                'lesson' => $currentItem,
                                'progress' => $userProgress[$currentItem->id] ?? null,
                                'videoData' => $initialLessonVideoData ?? null,
                            ])
                        @elseif($currentItemType === 'quiz')
                            @if ($initialQuizPassed ?? false)
                                @include(
                                    'student.course-access.partials.quiz-results',
                                    $initialQuizResultsData ?? []
                                )
                            @else
                                @include('student.course-access.partials.quiz-content', [
                                    'quiz' => $currentItem,
                                    'previousAttempt' => $userQuizAttempts[$currentItem->id] ?? null,
                                ])
                            @endif
                        @else
                            @include('student.course-access.partials.assignment-content', [
                                'assignment' => $currentItem,
                                'submission' => $userAssignmentSubmissions[$currentItem->id] ?? null,
                            ])
                        @endif
                    </div>
                </div>
            </div>

            <!-- Forum View Wrapper -->
            <div class="forum-view-wrapper" id="forum-view-wrapper" style="display: none; width: 100%; height: 100%; overflow-y: auto; background: #f6f8fd;">
                <div class="container-fluid py-4 px-md-5" style="max-width: 1100px;">
                    <div id="forum-container">
                        <div class="text-center py-5">
                            <div class="eduex-smooth-spinner mb-3"></div>
                            <p class="mt-2 text-muted small fw-medium">{{ __('student.loading_discussions') ?? 'Loading discussions...' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Floating Navigation Buttons -->
        <div class="floating-navigation-buttons">
            <button id="prev-btn" class="floating-nav-btn" title="{{ __('student.previous') }}">
                <i class="hgi-stroke hgi-arrow-left-01"></i>
            </button>
            <button id="next-btn" class="floating-nav-btn" title="{{ __('student.next') }}">
                <i class="hgi-stroke hgi-arrow-right-01"></i>
            </button>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('assets/front/js/video.min.js') }}"></script>
        <script src="{{ asset('assets/front/js/videojs-http-streaming.min.js') }}"></script>
        <script>
            const courseId = {{ $course->id }};
            let currentItemId = {{ $currentItem->id ?? 0 }};
            let currentItemType = '{{ $currentItemType }}';
            let videoPlayer = null;
            
            function switchTab(tab) {
                if (tab === 'learning') {
                    $('#forum-view-wrapper').hide();
                    $('#learning-view-wrapper').css('display', 'flex');
                    $('#tab-forum').removeClass('active');
                    $('#tab-learning').addClass('active');
                } else if (tab === 'forum') {
                    $('#learning-view-wrapper').hide();
                    $('#forum-view-wrapper').show();
                    $('#tab-learning').removeClass('active');
                    $('#tab-forum').addClass('active');
                    // Trigger discussions loading
                    loadDiscussions();
                }
            }
        </script>
        <script src="{{ asset('assets/front/js/student/course-access.js') }}"></script>
    @endpush
@endsection
