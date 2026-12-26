@extends('layouts.student')

@section('content')
<div class="eduex-dashboard-content">
    <!-- Top Greeting Section -->
    <div class="eduex-greeting-header">
        <h2 class="eduex-greeting-title">{{ __('student.welcome_back', ['name' => $firstName]) }}</h2>
        <p class="eduex-greeting-subtitle">{{ __('student.continue_journey') }}</p>
    </div>

    <!-- Subscription Status Banner (From Old Dashboard - Modernized) -->
    @if(isset($activeSubscription) && $activeSubscription)
        <div class="eduex-sub-alert-card mb-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none;">
            <div class="d-flex align-items-center gap-3">
                <div class="sub-alert-icon" style="background: rgba(255,255,255,0.2); color: #ffd700;">
                    <i class="fa-solid fa-crown"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-white">Active Subscription: {{ $activeSubscription->plan?->name }}</h5>
                    <span class="text-white-50 small">
                        @if($activeSubscription->plan?->is_lifetime)
                            Lifetime Unlimited Learning Access Granted
                        @else
                            Expires in {{ $activeSubscription->remaining_days }} days ({{ $activeSubscription->ends_at?->format('M d, Y') }})
                        @endif
                    </span>
                </div>
            </div>
            <a href="{{ route('student.subscription') }}" class="btn btn-light btn-sm fw-bold text-success rounded-pill px-3 py-2">
                <i class="fa-solid fa-gem me-1"></i> Manage Subscription
            </a>
        </div>
    @elseif(isset($latestSubscription) && $latestSubscription && in_array($latestSubscription->status, ['expired', 'cancelled']))
        <div class="eduex-sub-alert-card mb-4" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; border: none;">
            <div class="d-flex align-items-center gap-3">
                <div class="sub-alert-icon" style="background: rgba(255,255,255,0.2); color: #ffffff;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-white">Subscription {{ ucfirst($latestSubscription->status) }}</h5>
                    <span class="text-white-50 small">Your subscription plan "{{ $latestSubscription->plan?->name }}" is {{ $latestSubscription->status }}. Renew to restore access.</span>
                </div>
            </div>
            <a href="{{ route('subscriptions.index') }}" class="btn btn-light btn-sm fw-bold text-warning rounded-pill px-3 py-2">
                <i class="fa-solid fa-arrows-rotate me-1"></i> Renew Subscription
            </a>
        </div>
    @endif

    <!-- 4 Top KPI Stat Cards (Matching Reference Pastel Gradient Style) -->
    <div class="eduex-kpi-row">
        <!-- Card 1: Enrolled Courses (Peach / Amber Gradient) -->
        <div class="eduex-kpi-card kpi-card-peach">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-layers-01"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.enrolled_courses') }}</h6>
                    <span class="eduex-kpi-subtitle">Active learning paths</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $stats['total_enrollments'] }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-arrow-up-01"></i> {{ $stats['active_courses'] }} Active
                </div>
            </div>
        </div>

        <!-- Card 2: Completed Courses (Periwinkle / Indigo Gradient) -->
        <div class="eduex-kpi-card kpi-card-indigo">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-user-group"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.completed') }}</h6>
                    <span class="eduex-kpi-subtitle">Finished courses & tests</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $stats['completed_courses'] }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-arrow-up-01"></i> {{ $stats['completion_rate'] }}% Completed
                </div>
            </div>
        </div>

        <!-- Card 3: Pending Approvals (Vanilla / Yellow Gradient) -->
        <div class="eduex-kpi-card kpi-card-cream">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-note-01"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.pending') }}</h6>
                    <span class="eduex-kpi-subtitle">Awaiting instructor review</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $stats['pending_enrollments'] }}</div>
                @if($stats['pending_enrollments'] > 0)
                    <div class="eduex-kpi-trend trend-amber">
                        <i class="hgi-stroke hgi-time-02"></i> Awaiting review
                    </div>
                @else
                    <div class="eduex-kpi-trend trend-positive">
                        <i class="hgi-stroke hgi-checkmark-circle-02"></i> All Clear
                    </div>
                @endif
            </div>
        </div>

        <!-- Card 4: Total Lessons / Study Time (Lavender / Purple Gradient) -->
        <div class="eduex-kpi-card kpi-card-purple">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-play-circle"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.total_lessons') }}</h6>
                    <span class="eduex-kpi-subtitle">Completed lessons counter</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $stats['completed_lessons'] }} <span class="eduex-kpi-unit">/ {{ $stats['total_lessons'] }}</span></div>
                <div class="eduex-kpi-trend trend-purple">
                    <i class="hgi-stroke hgi-flash"></i> ~{{ $stats['learning_hours'] }}h studied
                </div>
            </div>
        </div>
    </div>

    <!-- Live Class Alert Banner (From Old Dashboard - Modernized) -->
    @if ($upcomingLiveClass)
        <div class="student-live-alert-card mb-4 wow fadeInUp">
            <div class="live-alert-glow"></div>
            <div class="live-alert-content">
                <div class="live-alert-info">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        @if ($upcomingLiveClass->is_currently_live)
                            <span class="live-tag pulse">
                                <span class="live-dot"></span> LIVE NOW
                            </span>
                        @else
                            <span class="live-tag upcoming">
                                <i class="hgi-stroke hgi-time-02 me-1"></i> UPCOMING LIVE CLASS
                            </span>
                        @endif
                        <span class="live-course-name">{{ $upcomingLiveClass->course->title ?? 'Course' }}</span>
                    </div>
                    <h4 class="live-alert-title">{{ $upcomingLiveClass->title }}</h4>
                    <div class="live-alert-meta">
                        <span><i class="hgi-stroke hgi-calendar-03 me-1"></i> {{ $upcomingLiveClass->scheduled_at->format('M d, Y · h:i A') }}</span>
                        @if ($upcomingLiveClass->duration_minutes)
                            <span><i class="hgi-stroke hgi-time-02 me-1"></i> {{ $upcomingLiveClass->duration_minutes }} min</span>
                        @endif
                    </div>
                </div>
                <div class="live-alert-action">
                    @if ($upcomingLiveClass->is_currently_live)
                        <a href="{{ route('student.live-classes.join', $upcomingLiveClass->id) }}" target="_blank" rel="noopener" class="live-join-btn">
                            <i class="hgi-stroke hgi-video-01 me-1"></i> Join Live Room
                        </a>
                    @elseif ($upcomingLiveClass->minutes_until <= 30 && $upcomingLiveClass->minutes_until > 0)
                        <a href="{{ route('student.live-classes.join', $upcomingLiveClass->id) }}" target="_blank" rel="noopener" class="live-join-btn">
                            <i class="hgi-stroke hgi-video-01 me-1"></i> Join Early
                        </a>
                    @else
                        <div class="live-countdown-box">
                            <div class="countdown-label">Starts in</div>
                            <div class="countdown-value">
                                @if ($upcomingLiveClass->minutes_until > 1440)
                                    {{ floor($upcomingLiveClass->minutes_until / 1440) }}d {{ floor(($upcomingLiveClass->minutes_until % 1440) / 60) }}h
                                @elseif ($upcomingLiveClass->minutes_until > 60)
                                    {{ floor($upcomingLiveClass->minutes_until / 60) }}h {{ $upcomingLiveClass->minutes_until % 60 }}m
                                @else
                                    {{ $upcomingLiveClass->minutes_until }}m
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Middle Row: 2 Interactive Charts (Overview & Student Analysis) -->
    <div class="eduex-charts-grid">
        <!-- Card 1: Overview (Assignments & Quiz Overview Stacked Bar Chart) -->
        <div class="eduex-chart-box eduex-overview-chart-box">
            <div class="eduex-chart-topbar-modern">
                <div class="chart-header-title-block">
                    <span class="eduex-chart-overline">Statistics</span>
                    <h4 class="eduex-chart-main-title">Assignments & Quizzes</h4>
                </div>
                <div class="chart-header-right-block">
                    <div class="eduex-chart-legend-row">
                        <span class="chart-legend-item"><span class="chart-dot dot-free"></span> Quizzes Passed</span>
                        <span class="chart-legend-item"><span class="chart-dot dot-basic"></span> Assignments</span>
                        <span class="chart-legend-item"><span class="chart-dot dot-pro"></span> Pending Tasks</span>
                        <span class="chart-legend-item"><span class="chart-dot dot-enterprise"></span> Top Scores</span>
                    </div>
                    <div class="dropdown eduex-chart-filter-wrap">
                        <button class="eduex-chart-filter-btn dropdown-toggle" type="button" id="overviewFilterToggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <span id="overviewFilterLabel">Last 6 months</span>
                            <i class="hgi-stroke hgi-arrow-down-01"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end eduex-filter-dropdown-menu" aria-labelledby="overviewFilterToggle">
                            <li><a class="dropdown-item filter-opt" href="javascript:void(0)" onclick="setOverviewFilter('week', 'This Week', this)">This Week</a></li>
                            <li><a class="dropdown-item filter-opt" href="javascript:void(0)" onclick="setOverviewFilter('30days', 'Last 30 days', this)">Last 30 days</a></li>
                            <li><a class="dropdown-item filter-opt active" href="javascript:void(0)" onclick="setOverviewFilter('6months', 'Last 6 months', this)">Last 6 months</a></li>
                            <li><a class="dropdown-item filter-opt" href="javascript:void(0)" onclick="setOverviewFilter('year', 'This Year', this)">This Year</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="eduex-canvas-container" style="height: 250px;">
                <canvas id="eduexOverviewChart"></canvas>
            </div>
        </div>

        <!-- Card 2: Overall Study Score (Smooth Area Line Chart matching reference) -->
        <div class="eduex-chart-box eduex-study-score-box">
            <div class="eduex-chart-topbar-modern">
                <div class="chart-header-title-block">
                    <span class="eduex-chart-overline">Study Score {{ now()->year }}</span>
                    <div class="study-score-main-value">
                        <span class="study-score-num" id="studyScoreValue">{{ $studyScoreData['score'] }}%</span>
                        <span class="study-score-badge"><i class="hgi-stroke hgi-arrow-up-01"></i> {{ $studyScoreData['trend'] }}</span>
                        <span class="study-score-sub">VS LAST PERIOD</span>
                    </div>
                </div>
                <div class="chart-header-right-block">
                    <div class="chart-segmented-tabs">
                        <button type="button" class="chart-tab-btn" onclick="setStudyScoreTab('daily', this)">Daily</button>
                        <button type="button" class="chart-tab-btn" onclick="setStudyScoreTab('weekly', this)">Weekly</button>
                        <button type="button" class="chart-tab-btn active" onclick="setStudyScoreTab('annually', this)">Annually</button>
                    </div>
                </div>
            </div>
            <div class="eduex-canvas-container" style="height: 250px;">
                <canvas id="eduexStudyScoreChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Bottom Row: My Enrolled Courses & Transactions Section -->
    <div class="eduex-table-card mb-4">
        <div class="eduex-table-topbar">
            <div>
                <h4 class="eduex-table-heading">{{ __('student.my_recent_enrollments') }}</h4>
                <p class="text-muted small mb-0">{{ __('student.enrolled_courses_subtitle') }}</p>
            </div>
            <a href="{{ route('student.my-courses') }}" class="eduex-table-viewall-btn">
                {{ __('student.view_all_courses') }} <i class="hgi-stroke hgi-arrow-right-01"></i>
            </a>
        </div>

        @if($recentEnrollments->isEmpty())
            <div class="p-4 text-center">
                <div class="empty-icon-wrap mb-2" style="width: 50px; height: 50px; background: var(--eduex-primary-light, #ede9fe); color: var(--eduex-primary, #635bff); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="hgi-stroke hgi-book-open-01"></i>
                </div>
                <h6>{{ __('student.no_courses_enrolled') }}</h6>
                <p class="text-muted small mb-3">{{ __('student.no_courses_enrolled_desc') }}</p>
                <a href="{{ route('courses') }}" class="btn btn-sm btn-primary rounded-pill px-3">{{ __('student.browse_courses') }}</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table eduex-datatable align-middle">
                    <thead>
                        <tr>
                            <th>Course Name <i class="hgi-stroke hgi-sorting-01 sort-icon"></i></th>
                            <th>Instructor <i class="hgi-stroke hgi-sorting-01 sort-icon"></i></th>
                            <th>Progress <i class="hgi-stroke hgi-sorting-01 sort-icon"></i></th>
                            <th>Enrolled Date <i class="hgi-stroke hgi-sorting-01 sort-icon"></i></th>
                            <th>Status <i class="hgi-stroke hgi-sorting-01 sort-icon"></i></th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentEnrollments as $enrollment)
                            @php
                                $course = $enrollment->course;
                                if(!$course) continue;
                                $courseImage = course_image($course->featured_image);
                                $instructorName = $course->instructor->name ?? __('student.instructor_label');
                                $isCompleted = $enrollment->status === \App\Models\Enrollment::STATUS_COMPLETED;
                                $progress = $enrollment->progress_percentage ?? 0;
                            @endphp
                            <tr>
                                <td>
                                    <div class="customer-td-cell">
                                        <div class="customer-avatar">
                                            <img src="{{ $courseImage }}" alt="{{ $course->title }}" onerror="this.onerror=null;this.src='{{ default_course_image() }}';">
                                        </div>
                                        <div class="customer-info">
                                            <a href="{{ route('student.courses.access', $course->id) }}" class="customer-name text-decoration-none">
                                                {{ $course->title }}
                                            </a>
                                            <span class="customer-id">{{ $course->category->name ?? ($course->difficulty ?: 'Course') }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="instructor-name">{{ $instructorName }}</span>
                                </td>
                                <td>
                                    <div style="min-width: 120px;">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span class="fw-bold text-primary">{{ $progress }}%</span>
                                            <span class="text-muted">{{ $enrollment->completed_lessons_count ?? 0 }}/{{ $enrollment->lessons_count ?? 0 }} {{ __('student.lessons') }}</span>
                                        </div>
                                        <div class="progress" style="height: 6px; border-radius: 10px; background: #e2e8f0;">
                                            <div class="progress-bar" style="width: {{ $progress }}%; background: var(--eduex-primary, #635bff); border-radius: 10px;"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-muted small">
                                        {{ $enrollment->enrolled_at ? $enrollment->enrolled_at->format('M d, Y') : __('student.recently') }}
                                    </span>
                                </td>
                                <td>
                                    @if($isCompleted)
                                        <span class="eduex-status-pill status-success">Completed</span>
                                    @elseif($enrollment->status === 'approved')
                                        <span class="eduex-status-pill status-success">Enrolled</span>
                                    @else
                                        <span class="eduex-status-pill status-pending">Pending</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="eduex-action-squares">
                                        <a href="{{ route('student.courses.access', $course->id) }}" class="action-sq sq-green" title="Continue Learning">
                                            <i class="hgi-stroke hgi-play"></i>
                                        </a>
                                        @if($isCompleted)
                                            <a href="{{ route('student.certificates') }}" class="action-sq sq-purple" title="Certificate">
                                                <i class="hgi-stroke hgi-award-01"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('courses.show', $course->slug ?? $course->id) }}" class="action-sq sq-purple" title="View Details">
                                            <i class="hgi-stroke hgi-view"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Quick Actions & Announcements Cards (Modernized EduEx Design) -->
    <div class="row g-4">
        <!-- Quick Actions Card -->
        <div class="col-lg-6 col-md-12">
            <div class="eduex-table-card h-100">
                <div class="eduex-table-topbar mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="eduex-table-heading">{{ __('student.quick_actions') }}</h5>
                        <span class="eduex-chart-pill pill-green"><i class="hgi-stroke hgi-flash"></i> Shortcuts</span>
                    </div>
                </div>
                <div class="eduex-quick-action-list">
                    <!-- Browse Courses Action -->
                    <a href="{{ route('courses') }}" class="eduex-qa-card eduex-qa-purple">
                        <div class="eduex-qa-left">
                            <div class="eduex-qa-icon icon-purple-bg">
                                <i class="hgi-stroke hgi-search-01"></i>
                            </div>
                            <div class="eduex-qa-info">
                                <h6>{{ __('student.browse_all_courses') }}</h6>
                                <p>Discover top-rated instructors and certificates</p>
                            </div>
                        </div>
                        <i class="hgi-stroke hgi-arrow-right-01 eduex-qa-arrow"></i>
                    </a>

                    <!-- My Courses Action -->
                    <a href="{{ route('student.my-courses') }}" class="eduex-qa-card eduex-qa-blue">
                        <div class="eduex-qa-left">
                            <div class="eduex-qa-icon icon-blue-bg">
                                <i class="hgi-stroke hgi-book-open-01"></i>
                            </div>
                            <div class="eduex-qa-info">
                                <h6>{{ __('student.my_courses') }}</h6>
                                <p>Pick up where you left off & continue lessons</p>
                            </div>
                        </div>
                        <i class="hgi-stroke hgi-arrow-right-01 eduex-qa-arrow"></i>
                    </a>

                    <!-- AI Assistant Action -->
                    <a href="{{ route('student.ai-chat.index') }}" class="eduex-qa-card eduex-qa-gradient">
                        <div class="eduex-qa-left">
                            <div class="eduex-qa-icon icon-gradient-bg">
                                <i class="hgi-stroke hgi-magic-wand-01"></i>
                            </div>
                            <div class="eduex-qa-info">
                                <h6>Ask AI Study Assistant</h6>
                                <p>Instant explanations, hints & quiz guidance</p>
                            </div>
                        </div>
                        <i class="hgi-stroke hgi-arrow-right-01 eduex-qa-arrow"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Announcements Card -->
        <div class="col-lg-6 col-md-12">
            <div class="eduex-table-card h-100">
                <div class="eduex-table-topbar mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="eduex-table-heading">{{ __('student.announcements') }}</h5>
                        <span class="eduex-chart-pill pill-green"><i class="hgi-stroke hgi-notification-01"></i> Updates</span>
                    </div>
                </div>
                <div class="eduex-announcement-list">
                    <!-- Announcement 1 -->
                    <div class="eduex-announcement-item eduex-ann-welcome">
                        <div class="eduex-ann-icon ann-icon-welcome">
                            <i class="hgi-stroke hgi-mortarboard-01"></i>
                        </div>
                        <div class="eduex-ann-body">
                            <h6>{{ __('student.welcome_announcement', ['platform_name' => site_name() ?: 'EduEx']) }}</h6>
                            <p>{{ __('student.welcome_announcement_text') }}</p>
                            <span class="eduex-ann-tag"><i class="hgi-stroke hgi-calendar-03 me-1"></i> General · Just now</span>
                        </div>
                    </div>

                    <!-- Announcement 2 -->
                    <div class="eduex-announcement-item eduex-ann-highlight">
                        <div class="eduex-ann-icon ann-icon-highlight">
                            <i class="hgi-stroke hgi-award-01"></i>
                        </div>
                        <div class="eduex-ann-body">
                            <h6>{{ __('student.new_courses') }}</h6>
                            <p>{{ __('student.new_courses_text') }}</p>
                            <span class="eduex-ann-tag text-warning"><i class="hgi-stroke hgi-sparkles me-1"></i> Curriculum · Featured</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/front/js/chart.js') }}"></script>
<script>
let overviewChartInstance = null;
let studyScoreChartInstance = null;

const overviewFilterData = @json($overviewFilterData);
const studyScoreData = @json($studyScoreData);

function setOverviewFilter(timeframe, label, element) {
    const labelEl = document.getElementById('overviewFilterLabel');
    if (labelEl) labelEl.textContent = label;

    document.querySelectorAll('.eduex-filter-dropdown-menu .filter-opt').forEach(el => el.classList.remove('active'));
    if (element) element.classList.add('active');

    // Close dropdown menu
    document.querySelectorAll('.eduex-filter-dropdown-menu').forEach(m => m.classList.remove('show'));

    const data = overviewFilterData[timeframe] || overviewFilterData['6months'];
    if (overviewChartInstance) {
        overviewChartInstance.data.labels = data.labels;
        overviewChartInstance.data.datasets[0].data = data.quizzes;
        overviewChartInstance.data.datasets[1].data = data.assignments;
        overviewChartInstance.data.datasets[2].data = data.pending;
        overviewChartInstance.data.datasets[3].data = data.top_scores;
        overviewChartInstance.update();
    }
}

$(document).on('click', '#overviewFilterToggle', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $(this).next('.eduex-filter-dropdown-menu').toggleClass('show');
});

$(document).on('click', function(e) {
    if (!$(e.target).closest('.eduex-chart-filter-wrap').length) {
        $('.eduex-filter-dropdown-menu').removeClass('show');
    }
});

function setStudyScoreTab(tab, element) {
    document.querySelectorAll('.chart-segmented-tabs .chart-tab-btn').forEach(btn => btn.classList.remove('active'));
    if (element) element.classList.add('active');

    const tabData = studyScoreData[tab] || studyScoreData['annually'];
    if (studyScoreChartInstance) {
        studyScoreChartInstance.data.labels = tabData.labels;
        studyScoreChartInstance.data.datasets[0].data = tabData.data;
        studyScoreChartInstance.update();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // 1. Overview Stacked Vertical Bar Chart (Assignments & Quizzes Overview)
    const overviewCtx = document.getElementById('eduexOverviewChart');
    if (overviewCtx) {
        const initialData = overviewFilterData['6months'] || overviewFilterData['week'];
        overviewChartInstance = new Chart(overviewCtx, {
            type: 'bar',
            data: {
                labels: initialData.labels,
                datasets: [
                    {
                        label: 'Quizzes Passed',
                        data: initialData.quizzes,
                        backgroundColor: '#8222fa',
                        stack: 'stack1',
                        barPercentage: 0.52,
                        categoryPercentage: 0.65
                    },
                    {
                        label: 'Assignments',
                        data: initialData.assignments,
                        backgroundColor: '#b37afc',
                        stack: 'stack1',
                        barPercentage: 0.52,
                        categoryPercentage: 0.65
                    },
                    {
                        label: 'Pending Tasks',
                        data: initialData.pending,
                        backgroundColor: '#d8b4fe',
                        stack: 'stack1',
                        barPercentage: 0.52,
                        categoryPercentage: 0.65
                    },
                    {
                        label: 'Top Scores (≥80%)',
                        data: initialData.top_scores,
                        backgroundColor: '#f3e8ff',
                        borderRadius: { topLeft: 8, topRight: 8, bottomLeft: 0, bottomRight: 0 },
                        borderSkipped: false,
                        stack: 'stack1',
                        barPercentage: 0.52,
                        categoryPercentage: 0.65
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e1b4b',
                        titleFont: { family: 'Inter', size: 13, weight: '700' },
                        bodyFont: { family: 'Inter', size: 12, weight: '500' },
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: function(context) {
                                let val = context.parsed.y || 0;
                                return ' ' + context.dataset.label + ': ' + val;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        grid: { display: false },
                        border: { display: true, color: '#e2e8f0' },
                        ticks: {
                            color: '#94a3b8',
                            font: { family: 'Inter', size: 11, weight: '700' },
                            padding: 8
                        }
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        border: { display: false },
                        grid: {
                            color: 'rgba(241, 245, 249, 0.9)',
                            borderDash: [5, 5],
                            drawBorder: false
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: { family: 'Inter', size: 11, weight: '600' },
                            padding: 8,
                            callback: function(value) {
                                if (value === 0) return '0';
                                return value;
                            }
                        }
                    }
                }
            }
        });
    }

    // 2. Overall Study Score Smooth Area Line Chart (Matching Reference Exact Layout)
    const scoreCtx = document.getElementById('eduexStudyScoreChart');
    if (scoreCtx) {
        const annualData = studyScoreData['annually'];
        const chartPrimary = getComputedStyle(document.documentElement).getPropertyValue('--eduex-primary').trim() || '#635bff';
        const chartRgb = getComputedStyle(document.documentElement).getPropertyValue('--eduex-primary-rgb').trim() || '99, 91, 255';

        studyScoreChartInstance = new Chart(scoreCtx, {
            type: 'line',
            data: {
                labels: annualData.labels,
                datasets: [
                    {
                        label: 'Study Score',
                        data: annualData.data,
                        borderColor: chartPrimary,
                        backgroundColor: function(context) {
                            const chart = context.chart;
                            const { ctx, chartArea } = chart;
                            if (!chartArea) return `rgba(${chartRgb}, 0.15)`;
                            const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                            gradient.addColorStop(0, `rgba(${chartRgb}, 0.32)`);
                            gradient.addColorStop(0.65, `rgba(${chartRgb}, 0.08)`);
                            gradient.addColorStop(1, `rgba(${chartRgb}, 0.00)`);
                            return gradient;
                        },
                        borderWidth: 2.75,
                        fill: true,
                        tension: 0.45,
                        pointRadius: 0,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: chartPrimary,
                        pointHoverBorderColor: '#ffffff',
                        pointHoverBorderWidth: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e1b4b',
                        titleFont: { family: 'Inter', size: 12, weight: '600' },
                        bodyFont: { family: 'Inter', size: 13, weight: '700' },
                        padding: 12,
                        cornerRadius: 10,
                        displayColors: false,
                        callbacks: {
                            title: function(items) {
                                return items[0].label + ' · Study Score';
                            },
                            label: function(context) {
                                return context.parsed.y + '% Mastery Score';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: {
                            color: '#94a3b8',
                            font: { family: 'Inter', size: 11, weight: '700' },
                            padding: 8
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: {
                            color: 'rgba(241, 245, 249, 0.9)',
                            borderDash: [5, 5],
                            drawBorder: false
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: { family: 'Inter', size: 11, weight: '600' },
                            padding: 8,
                            callback: function(value) {
                                if (value === 0) return '0';
                                if (value >= 1000) return (value / 1000) + 'k';
                                return value;
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush