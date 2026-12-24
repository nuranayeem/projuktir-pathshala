@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Welcome Greeting Bar -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0" style="font-size: 22px;">
                    Welcome back, {{ explode(' ', $user->name)[0] }}! 👋
                </h2>
                <span class="badge rounded-pill bg-success-subtle text-success px-2 py-1 fw-bold" style="font-size: 11px;">
                    <i class="hgi-stroke hgi-checkmark-circle-01 me-1"></i> Verified
                </span>
            </div>
            <p class="text-muted mb-0 small">Here's how your courses, students, and earnings are performing.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('instructor.courses.create') }}" class="eduex-filter-btn" style="border-radius: 30px; padding: 9px 20px; text-decoration: none;">
                <i class="hgi-stroke hgi-plus-sign"></i> <span>Create New Course</span>
            </a>
            <a href="{{ route('instructor.live-classes.create') }}" class="eduex-reset-btn" style="border-radius: 30px; padding: 9px 18px; text-decoration: none;">
                <i class="hgi-stroke hgi-video-01"></i> <span>Schedule Class</span>
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards Grid (2 columns on mobile, 4 columns on desktop) -->
    <div class="row g-2 g-md-3 mb-4">
        <!-- Total Courses -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-blue p-3 p-md-4 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-md-3">
                    <span class="eduex-kpi-label mb-0 text-truncate" style="font-size: 12px;">Total Courses</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(37, 99, 235, 0.12); color: #2563eb; width: 34px; height: 34px; font-size: 16px;">
                        <i class="hgi-stroke hgi-book-open-01"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1" style="font-size: 20px;">{{ number_format($stats['courses']) }}</div>
                <div class="text-muted small d-flex align-items-center gap-1" style="font-size: 11px;">
                    <span class="text-success fw-semibold"><i class="hgi-stroke hgi-arrow-up-right-01"></i> Active</span>
                    <span class="d-none d-sm-inline">in catalog</span>
                </div>
            </div>
        </div>

        <!-- Unique Students -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-purple p-3 p-md-4 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-md-3">
                    <span class="eduex-kpi-label mb-0 text-truncate" style="font-size: 12px;">Students</span>
                    <div class="eduex-kpi-icon-box" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); width: 34px; height: 34px; font-size: 16px;">
                        <i class="hgi-stroke hgi-user-multiple"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1" style="font-size: 20px;">{{ number_format($stats['students']) }}</div>
                <div class="text-muted small d-flex align-items-center gap-1" style="font-size: 11px;">
                    <span class="text-primary fw-semibold">Global</span>
                    <span class="d-none d-sm-inline">learners joined</span>
                </div>
            </div>
        </div>

        <!-- Average Rating -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-peach p-3 p-md-4 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-md-3">
                    <span class="eduex-kpi-label mb-0 text-truncate" style="font-size: 12px;">Avg Rating</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b; width: 34px; height: 34px; font-size: 16px;">
                        <i class="hgi-stroke hgi-star"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1" style="font-size: 20px;">
                    {{ $stats['average_rating'] > 0 ? number_format($stats['average_rating'], 1) : '—' }}
                    @if($stats['average_rating'] > 0)
                        <span style="font-size: 15px; color: #f59e0b; font-weight: normal;">★</span>
                    @endif
                </div>
                <div class="text-muted small d-flex align-items-center gap-1" style="font-size: 11px;">
                    <span class="text-warning fw-semibold">Feedback</span>
                    <span class="d-none d-sm-inline">from reviews</span>
                </div>
            </div>
        </div>

        <!-- Total Earnings -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-mint p-3 p-md-4 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-md-3">
                    <span class="eduex-kpi-label mb-0 text-truncate" style="font-size: 12px;">Earnings</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(16, 185, 129, 0.12); color: #10b981; width: 34px; height: 34px; font-size: 16px;">
                        <i class="hgi-stroke hgi-wallet-02"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1" style="font-size: 20px;">{{ $stats['earnings'] > 0 ? currency_format($stats['earnings']) : currency_format(0) }}</div>
                <div class="text-muted small d-flex align-items-center gap-1" style="font-size: 11px;">
                    <span class="text-success fw-semibold"><i class="hgi-stroke hgi-wallet-01"></i> Revenue</span>
                    <span class="d-none d-sm-inline">net total</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Middle Row: 2 Interactive Charts (Overview Stacked Bar & Revenue Line Chart matching Student Dashboard style) -->
    <div class="eduex-charts-grid mb-4">
        <!-- Card 1: Overview (Enrollments & Sales Stacked / Multi-bar Chart with Dropdown Filter) -->
        <div class="eduex-chart-box eduex-overview-chart-box">
            <div class="eduex-chart-topbar-modern">
                <div class="chart-header-title-block">
                    <span class="eduex-chart-overline">Performance Overview</span>
                    <h4 class="eduex-chart-main-title">Enrollments &amp; Sales</h4>
                </div>
                <div class="chart-header-right-block">
                    <div class="eduex-chart-legend-row">
                        <span class="chart-legend-item"><span class="chart-dot dot-free"></span> Enrollments</span>
                        <span class="chart-legend-item"><span class="chart-dot dot-basic"></span> Sales</span>
                        <span class="chart-legend-item"><span class="chart-dot dot-pro"></span> Completions</span>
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
            <div class="eduex-canvas-container" style="height: 250px; position: relative;">
                <canvas id="eduexOverviewChart"></canvas>
            </div>
        </div>

        <!-- Card 2: Overall Revenue & Earnings Analysis (Smooth Gradient Area Line Chart with Segmented Tabs) -->
        <div class="eduex-chart-box eduex-study-score-box">
            <div class="eduex-chart-topbar-modern">
                <div class="chart-header-title-block">
                    <span class="eduex-chart-overline">Total Revenue {{ now()->year }}</span>
                    <div class="study-score-main-value">
                        <span class="study-score-num" id="revenueScoreValue">{{ $revenueAnalysisData['total'] }}</span>
                        <span class="study-score-badge"><i class="hgi-stroke hgi-arrow-up-01"></i> {{ $revenueAnalysisData['trend'] }}</span>
                        <span class="study-score-sub">VS LAST PERIOD</span>
                    </div>
                </div>
                <div class="chart-header-right-block">
                    <div class="chart-segmented-tabs">
                        <button type="button" class="chart-tab-btn" onclick="setRevenueTab('daily', this)">Daily</button>
                        <button type="button" class="chart-tab-btn" onclick="setRevenueTab('weekly', this)">Weekly</button>
                        <button type="button" class="chart-tab-btn active" onclick="setRevenueTab('annually', this)">Annually</button>
                    </div>
                </div>
            </div>
            <div class="eduex-canvas-container" style="height: 250px; position: relative;">
                <canvas id="eduexRevenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Main Grid: Popular Courses & Activity Stream -->
    <div class="row g-4 mb-4">
        <!-- Popular Courses (Left 8 cols) -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4" style="border: 1px solid #eef2f6 !important;">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 16px;">
                            <i class="hgi-stroke hgi-book-open-01"></i>
                        </div>
                        <h4 class="mb-0 fw-bold text-dark" style="font-size: 16px;">My Popular Courses</h4>
                    </div>
                    <a href="{{ route('instructor.courses') }}" class="text-decoration-none small fw-bold" style="color: var(--eduex-primary, #635bff);">
                        View All <i class="hgi-stroke hgi-arrow-right-01"></i>
                    </a>
                </div>

                <div class="row g-3">
                    @forelse($recentCourses as $course)
                        @php
                            $courseImage = course_image($course->featured_image);
                            $lessonsCount = $course->topics->sum(fn($topic) => $topic->lessons->count());
                            $price = $course->sale_price ?? ($course->regular_price ?? 0);
                            $difficulty = $course->difficulty ?: 'General';
                        @endphp
                        <div class="col-md-6">
                            <div class="card border-0 rounded-4 overflow-hidden h-100 shadow-sm transition-all" style="background: #fafbfc; border: 1px solid #edf2f7 !important;">
                                <div class="position-relative">
                                    <img src="{{ $courseImage }}" alt="{{ $course->title }}" style="width: 100%; height: 140px; object-fit: cover;" onerror="this.onerror=null;this.src='{{ default_course_image() }}';">
                                    <span class="badge rounded-pill bg-white text-dark shadow-sm position-absolute top-0 start-0 m-2 px-2 py-1" style="font-size: 10px; font-weight: 700;">
                                        {{ ucfirst($difficulty) }}
                                    </span>
                                    @if ($course->is_live_course)
                                        <span class="badge rounded-pill bg-danger text-white shadow-sm position-absolute top-0 end-0 m-2 px-2 py-1" style="font-size: 10px; font-weight: 700;">
                                            <i class="hgi-stroke hgi-video-01 me-1"></i> Live
                                        </span>
                                    @endif
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge rounded-pill bg-warning-subtle text-warning px-2 py-1" style="font-size: 10.5px; font-weight: 700;">
                                            ★ {{ $course->average_rating ? number_format($course->average_rating, 1) : 'New' }}
                                        </span>
                                        <span class="fw-bold text-dark" style="font-size: 14px;">
                                            {{ $course->pricing_model === 'free' ? 'Free' : currency_format($price) }}
                                        </span>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-2 text-truncate" style="font-size: 14px;" title="{{ $course->title }}">
                                        {{ $course->title }}
                                    </h5>
                                    <div class="d-flex align-items-center gap-3 text-muted small mt-auto pt-2 border-top" style="font-size: 11.5px;">
                                        <span><i class="hgi-stroke hgi-play-circle me-1"></i> {{ $lessonsCount }} Lessons</span>
                                        <span><i class="hgi-stroke hgi-user-multiple me-1"></i> {{ $course->students_count }} Students</span>
                                    </div>
                                    <div class="mt-3">
                                        <a href="{{ route('instructor.courses.edit', $course->id) }}" class="btn btn-sm w-100 rounded-pill fw-semibold" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); font-size: 12px; border: 1px solid var(--eduex-primary-border, #ede9fe);">
                                            <i class="hgi-stroke hgi-settings-01 me-1"></i> Manage Course
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <div class="empty-icon-circle mb-3 mx-auto" style="width: 56px; height: 56px; border-radius: 50%; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                <i class="hgi-stroke hgi-book-02"></i>
                            </div>
                            <h5 class="fw-bold text-dark">No Courses Yet</h5>
                            <p class="text-muted small mb-3">Start creating your first course to begin teaching and earning.</p>
                            <a href="{{ route('instructor.courses.create') }}" class="eduex-filter-btn" style="border-radius: 30px; text-decoration: none;">
                                <i class="hgi-stroke hgi-plus-sign"></i> <span>Create New Course</span>
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Quick Create & Resource Hub Section -->
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100" style="border: 1px solid #eef2f6 !important;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(37, 99, 235, 0.1); color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                <i class="hgi-stroke hgi-add-circle"></i>
                            </div>
                            <h5 class="mb-0 fw-bold text-dark" style="font-size: 15px;">Quick Actions</h5>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ route('instructor.courses.create') }}" class="d-flex align-items-center justify-content-between p-3 rounded-3 text-decoration-none transition-all" style="background: #f8fafc; border: 1px solid #f1f5f9; color: #1e293b;">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="hgi-stroke hgi-book-open-01 text-primary" style="font-size: 18px;"></i>
                                    <span class="fw-semibold" style="font-size: 13px;">Create New Course</span>
                                </div>
                                <i class="hgi-stroke hgi-arrow-right-01 text-muted" style="font-size: 14px;"></i>
                            </a>
                            <a href="{{ route('instructor.bundles.create') }}" class="d-flex align-items-center justify-content-between p-3 rounded-3 text-decoration-none transition-all" style="background: #f8fafc; border: 1px solid #f1f5f9; color: #1e293b;">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="hgi-stroke hgi-folder-02 text-info" style="font-size: 18px;"></i>
                                    <span class="fw-semibold" style="font-size: 13px;">Create Bundle Package</span>
                                </div>
                                <i class="hgi-stroke hgi-arrow-right-01 text-muted" style="font-size: 14px;"></i>
                            </a>
                            <a href="{{ route('instructor.live-classes.create') }}" class="d-flex align-items-center justify-content-between p-3 rounded-3 text-decoration-none transition-all" style="background: #f8fafc; border: 1px solid #f1f5f9; color: #1e293b;">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="hgi-stroke hgi-video-01 text-danger" style="font-size: 18px;"></i>
                                    <span class="fw-semibold" style="font-size: 13px;">Schedule Live Class</span>
                                </div>
                                <i class="hgi-stroke hgi-arrow-right-01 text-muted" style="font-size: 14px;"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100" style="border: 1px solid #eef2f6 !important;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(245, 158, 11, 0.1); color: #f59e0b; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                <i class="hgi-stroke hgi-information-circle"></i>
                            </div>
                            <h5 class="mb-0 fw-bold text-dark" style="font-size: 15px;">Instructor Growth Tips</h5>
                        </div>
                        <div class="p-3 rounded-3 mb-2" style="background: #fffbeb; border: 1px solid #fef3c7;">
                            <div class="fw-bold text-dark mb-1" style="font-size: 13px;">Engagement Boost</div>
                            <p class="text-secondary mb-0" style="font-size: 12px; line-height: 1.5;">Answer course forum questions quickly to keep student satisfaction ratings high.</p>
                        </div>
                        <div class="p-3 rounded-3" style="background: #f0fdf4; border: 1px solid #dcfce7;">
                            <div class="fw-bold text-dark mb-1" style="font-size: 13px;">Live Sessions</div>
                            <p class="text-secondary mb-0" style="font-size: 12px; line-height: 1.5;">Schedule periodic live classes to interact directly with your enrolled learners.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Feed (Right 4 cols) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100" style="border: 1px solid #eef2f6 !important;">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(16, 185, 129, 0.1); color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                            <i class="hgi-stroke hgi-activity-01"></i>
                        </div>
                        <h4 class="mb-0 fw-bold text-dark" style="font-size: 16px;">Recent Activity</h4>
                    </div>
                </div>

                @if($activities->isEmpty())
                    <div class="text-center py-5">
                        <div class="empty-icon-circle mb-3 mx-auto" style="width: 48px; height: 48px; border-radius: 50%; background: #f8fafc; color: #94a3b8; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                            <i class="hgi-stroke hgi-notification-01"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">No Activity Yet</h6>
                        <p class="text-muted small mb-0">Enrollments and student reviews will appear here in real-time.</p>
                    </div>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach($activities as $activity)
                            <div class="d-flex align-items-start gap-3 p-2 rounded-3 hover-bg-light transition-all">
                                <div class="flex-shrink-0" style="width: 36px; height: 36px; border-radius: 10px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                    <i class="{{ $activity['icon'] }}"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <h6 class="fw-bold text-dark mb-1 text-truncate" style="font-size: 13px;">{{ $activity['title'] }}</h6>
                                    <p class="text-muted mb-1 small text-truncate-2" style="font-size: 11.5px; line-height: 1.4;">{{ $activity['description'] }}</p>
                                    <span class="text-muted" style="font-size: 10.5px;">{{ $activity['relative_time'] ?? 'Just now' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('assets/front/js/chart.js') }}"></script>
<script>
let overviewChartInstance = null;
let revenueChartInstance = null;

const overviewFilterData = @json($overviewFilterData ?? []);
const revenueAnalysisData = @json($revenueAnalysisData ?? []);

function setOverviewFilter(timeframe, label, element) {
    const labelEl = document.getElementById('overviewFilterLabel');
    if (labelEl) labelEl.textContent = label;

    document.querySelectorAll('.eduex-filter-dropdown-menu .filter-opt').forEach(el => el.classList.remove('active'));
    if (element) element.classList.add('active');

    document.querySelectorAll('.eduex-filter-dropdown-menu').forEach(m => m.classList.remove('show'));

    const data = overviewFilterData[timeframe] || overviewFilterData['6months'];
    if (overviewChartInstance && data) {
        overviewChartInstance.data.labels = data.labels;
        overviewChartInstance.data.datasets[0].data = data.enrollments;
        overviewChartInstance.data.datasets[1].data = data.sales;
        overviewChartInstance.data.datasets[2].data = data.completions;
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

function setRevenueTab(tab, element) {
    document.querySelectorAll('.chart-segmented-tabs .chart-tab-btn').forEach(btn => btn.classList.remove('active'));
    if (element) element.classList.add('active');

    const tabData = revenueAnalysisData[tab] || revenueAnalysisData['annually'];
    if (revenueChartInstance && tabData) {
        revenueChartInstance.data.labels = tabData.labels;
        revenueChartInstance.data.datasets[0].data = tabData.data;
        revenueChartInstance.update();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--eduex-primary').trim() || '#635bff';
    const primaryRgb = getComputedStyle(document.documentElement).getPropertyValue('--eduex-primary-rgb').trim() || '99, 91, 255';

    // 1. Overview Stacked/Grouped Bar Chart (Enrollments & Sales)
    const overviewCtx = document.getElementById('eduexOverviewChart');
    if (overviewCtx) {
        const initialData = overviewFilterData['6months'] || overviewFilterData['year'] || { labels: [], enrollments: [], sales: [], completions: [] };
        overviewChartInstance = new Chart(overviewCtx, {
            type: 'bar',
            data: {
                labels: initialData.labels,
                datasets: [
                    {
                        label: 'Enrollments',
                        data: initialData.enrollments,
                        backgroundColor: '#8222fa',
                        stack: 'stack1',
                        barPercentage: 0.52,
                        categoryPercentage: 0.65
                    },
                    {
                        label: 'Course Sales',
                        data: initialData.sales,
                        backgroundColor: '#b37afc',
                        stack: 'stack1',
                        barPercentage: 0.52,
                        categoryPercentage: 0.65
                    },
                    {
                        label: 'Completions',
                        data: initialData.completions,
                        backgroundColor: '#d8b4fe',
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
                            precision: 0
                        }
                    }
                }
            }
        });
    }

    // 2. Revenue Analysis Area Line Chart
    const revCtx = document.getElementById('eduexRevenueChart');
    if (revCtx) {
        const initialRev = revenueAnalysisData['annually'] || { labels: [], data: [] };
        const ctx2d = revCtx.getContext('2d');
        const gradient = ctx2d.createLinearGradient(0, 0, 0, 230);
        gradient.addColorStop(0, 'rgba(' + primaryRgb + ', 0.32)');
        gradient.addColorStop(1, 'rgba(' + primaryRgb + ', 0.0)');

        revenueChartInstance = new Chart(revCtx, {
            type: 'line',
            data: {
                labels: initialRev.labels,
                datasets: [{
                    label: 'Revenue',
                    data: initialRev.data,
                    borderColor: primaryColor,
                    backgroundColor: gradient,
                    borderWidth: 2.8,
                    fill: true,
                    tension: 0.42,
                    pointRadius: 4,
                    pointBackgroundColor: primaryColor,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 6
                }]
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
                                return ' Earnings: ' + Number(context.raw).toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: true, color: '#e2e8f0' },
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
                            callback: function(val) {
                                return Number(val).toLocaleString();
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
@endsection
