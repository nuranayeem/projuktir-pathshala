@extends('layouts.student')

@section('content')
<div class="eduex-assignments-container">
    @php
        $liveNow = $liveClasses->filter(fn($lc) => $lc->status === 'live');
        $upcoming = $liveClasses->filter(fn($lc) => $lc->status === 'scheduled');
        $past = $liveClasses->filter(fn($lc) => in_array($lc->status, ['ended', 'cancelled']));
    @endphp

    <!-- Top Greeting / Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">Live Classes</h2>
                <span class="eduex-badge-count-pill">{{ $liveClasses->total() }}</span>
                @if($liveNow->isNotEmpty())
                    <span class="live-badge-live">
                        <span class="live-dot-pulse"></span> {{ $liveNow->count() }} Live Now
                    </span>
                @endif
            </div>
            <p class="eduex-greeting-subtitle mb-0">Join interactive live webinars, workshops, and coaching sessions from your enrolled courses.</p>
        </div>

        <div>
            <a href="{{ route('courses') }}" class="eduex-browse-btn">
                <i class="hgi-stroke hgi-search-01 me-1"></i> Browse Courses
            </a>
        </div>
    </div>

    <!-- 4 Modern KPI Stat Cards -->
    <div class="eduex-kpi-row">
        <!-- Card 1: Live Now (Rose Gradient) -->
        <div class="eduex-kpi-card kpi-card-rose">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <span class="live-dot-pulse" style="width: 14px; height: 14px;"></span>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">Live Now</h6>
                    <span class="eduex-kpi-subtitle">Active broadcast streams</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $liveNow->count() }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-video-replay"></i> {{ $liveNow->count() > 0 ? 'Broadcasting Now' : 'No active stream' }}
                </div>
            </div>
        </div>

        <!-- Card 2: Upcoming Sessions (Indigo Gradient) -->
        <div class="eduex-kpi-card kpi-card-indigo">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-calendar-03"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">Upcoming</h6>
                    <span class="eduex-kpi-subtitle">Scheduled ahead</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $upcoming->count() }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-time-02"></i> {{ $upcoming->count() }} Scheduled
                </div>
            </div>
        </div>

        <!-- Card 3: Past / Recordings (Mint Gradient) -->
        <div class="eduex-kpi-card kpi-card-mint">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-play-circle"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">Past Sessions</h6>
                    <span class="eduex-kpi-subtitle">Archived replays</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $past->count() }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-video-01"></i> {{ $past->count() }} Completed
                </div>
            </div>
        </div>

        <!-- Card 4: Total Enrolled Classes (Purple Gradient) -->
        <div class="eduex-kpi-card kpi-card-purple">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-book-02"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">All Classes</h6>
                    <span class="eduex-kpi-subtitle">Enrolled courses</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $liveClasses->total() }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-layers-01"></i> Total Sessions
                </div>
            </div>
        </div>
    </div>

    <!-- Live Now Featured Broadcast Hero (If Any) -->
    @if ($liveNow->isNotEmpty())
        <div class="mb-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="live-dot-pulse"></span>
                <h5 class="mb-0 fw-bold text-dark" style="font-size: 16px;">Happening Right Now</h5>
            </div>
            @foreach ($liveNow as $liveClass)
                <div class="live-broadcast-card">
                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge rounded-pill px-3 py-1 fw-bold" style="background: rgba(239, 68, 68, 0.2); color: #fca5a5; font-size: 11.5px; border: 1px solid rgba(239, 68, 68, 0.3);">
                                    <span class="live-dot-pulse me-1"></span> LIVE BROADCAST
                                </span>
                                <span class="badge rounded-pill px-3 py-1" style="background: rgba(255, 255, 255, 0.15); color: #fff; font-size: 11px;">
                                    <i class="hgi-stroke hgi-video-01 me-1"></i> {{ $liveClass->provider_label }}
                                </span>
                            </div>
                            <h3 class="fw-bold mb-2 text-white" style="font-size: 20px;">{{ $liveClass->title }}</h3>
                            <p class="text-white-50 mb-0 small" style="font-size: 13px;">
                                <i class="hgi-stroke hgi-book-02 me-1"></i> {{ $liveClass->course->title ?? 'Course' }}
                                <span class="mx-2">•</span>
                                <i class="hgi-stroke hgi-user me-1"></i> {{ $liveClass->instructor->name ?? 'Instructor' }}
                                <span class="mx-2">•</span>
                                <i class="hgi-stroke hgi-time-02 me-1"></i> Started at {{ $liveClass->scheduled_at->format('h:i A') }}
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('student.live-classes.join', $liveClass->id) }}" target="_blank" rel="noopener" class="live-join-btn px-4 py-2" style="font-size: 14px; border-radius: 30px;">
                                <i class="hgi-stroke hgi-video-01"></i> <span>Join Live Class Now</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- All Sessions List / Grid -->
    <div class="d-flex align-items-center gap-2 mb-3">
        <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 16px;">
            <i class="hgi-stroke hgi-calendar-03"></i>
        </div>
        <h5 class="mb-0 fw-bold text-dark" style="font-size: 16px;">Course Sessions Schedule</h5>
    </div>

    @if ($liveClasses->isEmpty())
        <div class="eduex-empty-card text-center">
            <div class="empty-icon-circle mb-3">
                <i class="hgi-stroke hgi-video-replay"></i>
            </div>
            <h4 class="empty-title mb-2">No Live Classes Scheduled</h4>
            <p class="empty-desc mb-4">Live webinar sessions and interactive classes from your enrolled courses will appear here automatically.</p>
            <div class="d-flex justify-content-center">
                <a href="{{ route('courses') }}" class="eduex-primary-pill-btn">
                    <i class="hgi-stroke hgi-search-01 me-1"></i> Browse Courses
                </a>
            </div>
        </div>
    @else
        <div class="row g-4 mb-4">
            @foreach ($liveClasses as $liveClass)
                @php
                    $isStartingSoon = $liveClass->status === 'scheduled' && $liveClass->minutes_until <= 30 && $liveClass->minutes_until > 0;
                    $courseTitle = $liveClass->course->title ?? 'Course';
                    $accessUrl = $liveClass->course_id ? route('student.courses.access', $liveClass->course_id) : '#';
                @endphp
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="eduex-assignment-card">
                        <div>
                            <!-- Card Top Bar: Course Badge + Status Pill -->
                            <div class="assignment-card-top">
                                <span class="assignment-course-pill" title="{{ $courseTitle }}">
                                    <i class="hgi-stroke hgi-book-02"></i>
                                    {{ Str::limit($courseTitle, 20) }}
                                </span>

                                @if ($liveClass->status === 'live')
                                    <span class="live-badge-live">
                                        <span class="live-dot-pulse"></span> Live
                                    </span>
                                @elseif ($isStartingSoon)
                                    <span class="live-badge-soon">
                                        <i class="hgi-stroke hgi-time-02"></i> Soon
                                    </span>
                                @elseif ($liveClass->status === 'scheduled')
                                    <span class="live-badge-upcoming">
                                        <i class="hgi-stroke hgi-calendar-03"></i> Scheduled
                                    </span>
                                @elseif ($liveClass->status === 'ended')
                                    <span class="status-pill-graded">
                                        <i class="hgi-stroke hgi-checkmark-circle-02"></i> Completed
                                    </span>
                                @else
                                    <span class="status-pill-returned">
                                        <i class="hgi-stroke hgi-cancel-circle"></i> Cancelled
                                    </span>
                                @endif
                            </div>

                            <!-- Session Title -->
                            <h3 class="assignment-title">
                                @if($liveClass->status === 'live' || $isStartingSoon)
                                    <a href="{{ route('student.live-classes.join', $liveClass->id) }}" target="_blank" rel="noopener">{{ $liveClass->title }}</a>
                                @else
                                    <a href="{{ $accessUrl }}">{{ $liveClass->title }}</a>
                                @endif
                            </h3>

                            <!-- Instructor Info -->
                            @if ($liveClass->instructor)
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <img src="{{ $liveClass->instructor->profile_photo ? asset('storage/' . $liveClass->instructor->profile_photo) : asset('assets/front/img/home-1/courses/client-01.png') }}"
                                         alt="{{ $liveClass->instructor->name }}"
                                         class="rounded-circle"
                                         style="width: 26px; height: 26px; object-fit: cover; border: 1px solid var(--eduex-primary-border, #ede9fe);">
                                    <span class="text-muted small" style="font-size: 12px;">Host: <strong class="text-dark">{{ $liveClass->instructor->name }}</strong></span>
                                </div>
                            @endif
                        </div>

                        <div>
                            <!-- Meta Details Box -->
                            <div class="assignment-meta-box">
                                <div class="meta-item">
                                    <span class="meta-item-label">Date & Time</span>
                                    <span class="meta-item-value" style="font-size: 11.5px;">
                                        <i class="hgi-stroke hgi-calendar-03"></i> {{ $liveClass->scheduled_at->format('M d, h:i A') }}
                                    </span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-item-label">Platform</span>
                                    <span class="meta-item-value" style="font-size: 11.5px;">
                                        <i class="hgi-stroke hgi-video-01"></i> {{ $liveClass->provider_label }}
                                    </span>
                                </div>
                                <div class="meta-item" style="grid-column: span 2;">
                                    <span class="meta-item-label">Duration</span>
                                    <span class="meta-item-value text-muted" style="font-size: 11.5px; font-weight: 500;">
                                        <i class="hgi-stroke hgi-time-02"></i> {{ $liveClass->duration_minutes ? $liveClass->duration_minutes . ' Minutes' : 'Standard Session' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Actions -->
                            @if ($liveClass->status === 'live')
                                <a href="{{ route('student.live-classes.join', $liveClass->id) }}" target="_blank" rel="noopener" class="live-join-btn w-100 justify-content-center py-2">
                                    <i class="hgi-stroke hgi-video-01"></i> <span>Join Live Stream</span>
                                </a>
                            @elseif ($isStartingSoon)
                                <a href="{{ route('student.live-classes.join', $liveClass->id) }}" target="_blank" rel="noopener" class="live-join-btn w-100 justify-content-center py-2" style="background: #ea580c;">
                                    <i class="hgi-stroke hgi-video-01"></i> <span>Join Early Session</span>
                                </a>
                            @elseif ($liveClass->status === 'scheduled')
                                <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                                    <span class="text-muted small" style="font-size: 11.5px;">Starts in</span>
                                    <span class="fw-bold text-dark" style="font-size: 12px;">
                                        @if ($liveClass->minutes_until > 1440)
                                            {{ floor($liveClass->minutes_until / 1440) }}d {{ floor(($liveClass->minutes_until % 1440) / 60) }}h
                                        @elseif ($liveClass->minutes_until > 60)
                                            {{ floor($liveClass->minutes_until / 60) }}h {{ $liveClass->minutes_until % 60 }}m
                                        @else
                                            {{ $liveClass->minutes_until }}m
                                        @endif
                                    </span>
                                </div>
                            @elseif ($liveClass->status === 'ended' && ($liveClass->recording_url || $liveClass->recording_video_path))
                                <a href="{{ $liveClass->recording_url ?? $liveClass->recording_video_url }}" target="_blank" rel="noopener" class="live-watch-btn w-100 justify-content-center py-2">
                                    <i class="hgi-stroke hgi-play-circle"></i> <span>Watch Recording</span>
                                </a>
                            @else
                                <a href="{{ $accessUrl }}" class="eduex-assignment-submit-btn">
                                    <span>Course Module</span>
                                    <i class="hgi-stroke hgi-arrow-right-01"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Modern Pagination -->
        @if ($liveClasses->hasPages())
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 pt-3">
                <div class="text-muted small">
                    Showing {{ $liveClasses->firstItem() }} to {{ $liveClasses->lastItem() }} of {{ $liveClasses->total() }} live classes
                </div>
                <div class="eduex-pagination-wrap">
                    {{ $liveClasses->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    @endif
</div>
@endsection

