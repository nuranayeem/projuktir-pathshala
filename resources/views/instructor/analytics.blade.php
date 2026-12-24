@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">{{ __('instructor.performance_dashboard') }}</h3>
            <p class="text-muted mb-0 small">{{ __('instructor.analytics_subtitle') }}</p>
        </div>
    </div>

    <!-- Overview Stats KPI Grid -->
    <div class="row g-2 g-md-3 mb-4">
        <!-- Total Revenue -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-mint p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.total_revenue') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                        <i class="hgi-stroke hgi-wallet-02"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1">{{ currency_format($analytics['overview']['total_revenue']) }}</div>
                @if (!is_null($analytics['overview']['revenue_change_pct']))
                    @php $revPositive = $analytics['overview']['revenue_change_pct'] >= 0; @endphp
                    <div class="small fw-semibold {{ $revPositive ? 'text-success' : 'text-danger' }}">
                        <i class="hgi-stroke {{ $revPositive ? 'hgi-arrow-up-right-01' : 'hgi-arrow-down-right-01' }} me-1"></i>
                        {{ $revPositive ? '+' : '' }}{{ $analytics['overview']['revenue_change_pct'] }}% {{ __('instructor.vs_last_month') }}
                    </div>
                @else
                    <div class="text-muted small">{{ __('instructor.no_prior_month_data') }}</div>
                @endif
            </div>
        </div>

        <!-- Total Students -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-purple p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.total_students') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff);">
                        <i class="hgi-stroke hgi-user-multiple"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1">{{ number_format($analytics['overview']['total_students']) }}</div>
                <div class="small fw-semibold {{ ($analytics['overview']['students_change_pct'] ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                    <i class="hgi-stroke hgi-arrow-up-right-01 me-1"></i> +{{ number_format($analytics['overview']['new_students_this_month']) }} {{ __('instructor.this_month') }}
                </div>
            </div>
        </div>

        <!-- Total Enrollments -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-blue p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.total_enrollments') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                        <i class="hgi-stroke hgi-book-open-01"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1">{{ number_format($analytics['overview']['total_enrollments']) }}</div>
                <div class="text-success small fw-semibold">
                    <i class="hgi-stroke hgi-arrow-up-right-01 me-1"></i> +{{ number_format($analytics['overview']['monthly_enrollments']) }} {{ __('instructor.this_month') }}
                </div>
            </div>
        </div>

        <!-- Average Rating -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-peach p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.average_rating') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                        <i class="hgi-stroke hgi-star"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1">{{ number_format($analytics['overview']['average_rating'], 1) }} ★</div>
                <div class="text-muted small">
                    From {{ number_format($analytics['overview']['total_reviews']) }} {{ __('instructor.reviews') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <!-- Revenue Chart (Left 6 cols) -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 h-100" style="border: 1px solid #eef2f6 !important;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(16, 185, 129, 0.1); color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                            <i class="hgi-stroke hgi-wallet-02"></i>
                        </div>
                        <h5 class="mb-0 fw-bold text-dark" style="font-size: 16px;">{{ __('instructor.revenue_overview') }}</h5>
                    </div>
                    <span class="badge rounded-pill bg-light text-secondary px-2 py-1" style="font-size: 11px;">
                        {{ __('instructor.last_12_months') }}
                    </span>
                </div>
                <div style="height: 240px; position: relative;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Enrollments Chart (Right 6 cols) -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 h-100" style="border: 1px solid #eef2f6 !important;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 16px;">
                            <i class="hgi-stroke hgi-chart-line-data-01"></i>
                        </div>
                        <h5 class="mb-0 fw-bold text-dark" style="font-size: 16px;">{{ __('instructor.enrollments_trend') }}</h5>
                    </div>
                    <span class="badge rounded-pill bg-light text-secondary px-2 py-1" style="font-size: 11px;">
                        {{ __('instructor.last_12_months') }}
                    </span>
                </div>
                <div style="height: 240px; position: relative;">
                    <canvas id="enrollmentsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3" style="border: 1px solid #eef2f6 !important;">
                <span class="text-secondary small fw-semibold">{{ __('instructor.completion_rate') }}</span>
                <div class="fw-bold text-dark fs-5 mt-1">{{ $analytics['overview']['completion_rate'] }}%</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3" style="border: 1px solid #eef2f6 !important;">
                <span class="text-secondary small fw-semibold">{{ __('instructor.active_courses') }}</span>
                <div class="fw-bold text-dark fs-5 mt-1">{{ $analytics['overview']['active_courses'] }} / {{ $analytics['overview']['total_courses'] }}</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3" style="border: 1px solid #eef2f6 !important;">
                <span class="text-secondary small fw-semibold">{{ __('instructor.refund_rate') }}</span>
                <div class="fw-bold text-dark fs-5 mt-1">{{ $analytics['overview']['refund_rate'] }}%</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3" style="border: 1px solid #eef2f6 !important;">
                <span class="text-secondary small fw-semibold">{{ __('instructor.monthly_revenue') }}</span>
                <div class="fw-bold text-dark fs-5 mt-1">{{ currency_format($analytics['overview']['monthly_revenue']) }}</div>
            </div>
        </div>
    </div>

    <!-- Top Performing Courses & Student Engagement Row -->
    <div class="row g-4">
        <!-- Top Courses (Left 8 cols) -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 h-100" style="border: 1px solid #eef2f6 !important;">
                <h4 class="fw-bold text-dark mb-3" style="font-size: 16px;">
                    <i class="hgi-stroke hgi-award-01 text-warning me-2"></i> {{ __('instructor.top_performing_courses') }}
                </h4>

                <div class="d-flex flex-column gap-3">
                    @forelse($analytics['top_courses'] as $index => $course)
                        <div class="p-3 rounded-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background: #fafbfc; border: 1px solid #edf2f7;">
                            <div class="d-flex align-items-center gap-3">
                                <span class="badge rounded-circle bg-white text-dark shadow-sm d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 13px;">
                                    #{{ $index + 1 }}
                                </span>
                                <div>
                                    <h6 class="fw-bold text-dark mb-1 text-truncate" style="max-width: 320px; font-size: 14px;">{{ $course['title'] }}</h6>
                                    <div class="d-flex flex-wrap gap-2 small text-muted" style="font-size: 11.5px;">
                                        <span><i class="hgi-stroke hgi-user-multiple me-1 text-info"></i> {{ number_format($course['enrollments']) }} Students</span>
                                        <span><i class="hgi-stroke hgi-star me-1 text-warning"></i> {{ number_format($course['rating'], 1) }}</span>
                                        <span><i class="hgi-stroke hgi-checkmark-circle-01 me-1 text-success"></i> {{ $course['completion_rate'] }}% Completed</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold text-dark d-block" style="font-size: 15px;">{{ currency_format($course['revenue']) }}</span>
                                <span class="text-muted small" style="font-size: 11px;">Gross Revenue</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">
                            No course performance metrics recorded yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Student Engagement (Right 4 cols) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 h-100" style="border: 1px solid #eef2f6 !important;">
                <h4 class="fw-bold text-dark mb-3" style="font-size: 16px;">
                    <i class="hgi-stroke hgi-user-multiple text-primary me-2"></i> {{ __('instructor.student_engagement') }}
                </h4>

                <div class="d-flex flex-column gap-3">
                    <div class="p-3 rounded-3" style="background: #f0fdf4; border: 1px solid #dcfce7;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-bold text-success">{{ __('instructor.active_students_label') }}</span>
                            <span class="badge rounded-pill bg-success text-white" style="font-size: 11px;">{{ $analytics['student_engagement']['active_percentage'] }}%</span>
                        </div>
                        <div class="fw-bold text-dark fs-5">{{ number_format($analytics['student_engagement']['active_students']) }}</div>
                    </div>

                    <div class="p-3 rounded-3" style="background: #eff6ff; border: 1px solid #dbeafe;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-bold text-primary">{{ __('instructor.completing_courses') }}</span>
                            <span class="badge rounded-pill bg-primary text-white" style="font-size: 11px;">{{ $analytics['student_engagement']['completing_percentage'] }}%</span>
                        </div>
                        <div class="fw-bold text-dark fs-5">{{ number_format($analytics['student_engagement']['completing_students']) }}</div>
                    </div>

                    <div class="p-3 rounded-3" style="background: #fffbeb; border: 1px solid #fef3c7;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-bold text-warning">{{ __('instructor.at_risk_students') }}</span>
                            <span class="badge rounded-pill bg-warning text-dark" style="font-size: 11px;">{{ $analytics['student_engagement']['at_risk_percentage'] }}%</span>
                        </div>
                        <div class="fw-bold text-dark fs-5">{{ number_format($analytics['student_engagement']['at_risk_students']) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('assets/front/js/chart.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chartPrimary = getComputedStyle(document.documentElement).getPropertyValue('--eduex-primary').trim() || '#635bff';
            const primaryRgb = getComputedStyle(document.documentElement).getPropertyValue('--eduex-primary-rgb').trim() || '99, 91, 255';

            // Revenue Line Chart
            const revenueCtx = document.getElementById('revenueChart');
            if (revenueCtx) {
                const ctx = revenueCtx.getContext('2d');
                const gradient = ctx.createLinearGradient(0, 0, 0, 200);
                gradient.addColorStop(0, 'rgba(' + primaryRgb + ', 0.25)');
                gradient.addColorStop(1, 'rgba(' + primaryRgb + ', 0.0)');

                new Chart(revenueCtx, {
                    type: 'line',
                    data: {
                        labels: @json($analytics['revenue']['labels']),
                        datasets: [{
                            label: 'Revenue ({{ $analytics['revenue']['currency'] }})',
                            data: @json($analytics['revenue']['data']),
                            borderColor: chartPrimary,
                            backgroundColor: gradient,
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointBackgroundColor: chartPrimary,
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: {
                                    callback: function (value) {
                                        return '{{ $analytics['revenue']['currency'] }} ' + Number(value).toLocaleString();
                                    }
                                }
                            },
                            x: {
                                grid: { display: false }
                            }
                        }
                    }
                });
            }

            // Enrollments Bar Chart
            const enrollmentsCtx = document.getElementById('enrollmentsChart');
            if (enrollmentsCtx) {
                new Chart(enrollmentsCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($analytics['enrollments']['labels']),
                        datasets: [{
                            label: 'Enrollments',
                            data: @json($analytics['enrollments']['data']),
                            backgroundColor: 'rgba(' + primaryRgb + ', 0.85)',
                            borderColor: chartPrimary,
                            borderWidth: 1,
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: { stepSize: 50 }
                            },
                            x: {
                                grid: { display: false }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush
@endsection