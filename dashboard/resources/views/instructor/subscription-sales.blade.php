@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">Subscription Sales</h3>
            <p class="text-muted mb-0 small">Revenue breakdown from platform subscriptions</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('instructor.earnings') }}" class="eduex-reset-btn" style="border-radius: 30px;">
                <i class="hgi-stroke hgi-arrow-left-02"></i> <span>{{ __('instructor.back_to_earnings') }}</span>
            </a>
        </div>
    </div>

    <!-- Stats KPI Cards -->
    <div class="row g-2 g-md-3 mb-4">
        <div class="col-6 col-md-6 col-xl-4">
            <div class="eduex-kpi-card kpi-card-purple p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">Total Subscription Earnings</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(139, 92, 246, 0.12); color: #8b5cf6;">
                        <i class="hgi-stroke hgi-repeat"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">{{ currency_format($totalSubscriptionEarnings) }}</div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl-4">
            <div class="eduex-kpi-card kpi-card-mint p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">Total Subscription Sales</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                        <i class="hgi-stroke hgi-user-multiple"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">{{ $subscriptionPayments->total() }}</div>
            </div>
        </div>

        <div class="col-12 col-md-12 col-xl-4">
            <div class="eduex-kpi-card kpi-card-blue p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">Avg Per Sale</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                        <i class="hgi-stroke hgi-analytics-01"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">
                    {{ ($subscriptionPayments->total() > 0) ? currency_format($totalSubscriptionEarnings / $subscriptionPayments->total()) : currency_format(0) }}
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="eduex-card p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1" style="font-size: 17px;">Subscription Revenue Breakdown</h5>
                <p class="text-muted small mb-0">Detailed list of student subscriptions featuring your courses/bundles</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle eduex-modern-table mb-0">
                <thead>
                    <tr>
                        <th class="border-0">Date</th>
                        <th class="border-0">Plan</th>
                        <th class="border-0">Billing</th>
                        <th class="border-0">Student</th>
                        <th class="border-0">Gross Sale</th>
                        <th class="border-0">My Share</th>
                        <th class="border-0">My Courses/Bundles</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptionPayments as $row)
                        <tr>
                            <td class="text-muted small">
                                <i class="hgi-stroke hgi-calendar-03 me-1"></i>
                                {{ \Illuminate\Support\Carbon::parse($row['date'])->format('M d, Y') }}
                            </td>
                            <td>
                                <span class="badge rounded-pill" style="background: rgba(99, 102, 241, 0.12); color: #6366f1; font-weight: 600; padding: 6px 12px;">
                                    <i class="hgi-stroke hgi-repeat me-1"></i> {{ $row['plan_name'] }}
                                </span>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-light text-secondary border px-3 py-1 fw-medium" style="text-transform: capitalize;">
                                    {{ $row['plan_period'] }}
                                </span>
                            </td>
                            <td class="fw-semibold text-dark">
                                {{ $row['student_name'] }}
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">
                                    {{ currency_format($row['gross_amount']) }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold text-success">
                                    +{{ currency_format($row['my_share']) }}
                                </span>
                            </td>
                            <td>
                                @foreach($row['sources'] as $src)
                                    <div class="d-flex align-items-center gap-1 small text-secondary mb-1">
                                        <i class="hgi-stroke hgi-layers-01 text-primary" style="font-size: 13px;"></i>
                                        <span>{{ $src }}</span>
                                    </div>
                                @endforeach
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="py-4">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 64px; height: 64px; background: rgba(0,0,0,0.04); color: #94a3b8; font-size: 28px;">
                                        <i class="hgi-stroke hgi-repeat"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">No Subscription Sales Yet</h6>
                                    <p class="text-muted small mb-0">When students purchase subscriptions that include your courses or bundles, your earnings will appear here.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($subscriptionPayments->lastPage() > 1)
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 pt-4 border-top mt-4">
                <div class="text-muted small">
                    Showing {{ $subscriptionPayments->firstItem() }} to {{ $subscriptionPayments->lastItem() }} of {{ $subscriptionPayments->total() }} results
                </div>
                <div class="d-flex align-items-center gap-1">
                    @if($subscriptionPayments->currentPage() > 1)
                        <a href="{{ $subscriptionPayments->previousPageUrl() }}" class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 8px;">
                            <i class="hgi-stroke hgi-arrow-left-01 me-1"></i> Prev
                        </a>
                    @else
                        <button class="btn btn-sm btn-outline-secondary px-3 disabled" style="border-radius: 8px;" disabled>
                            <i class="hgi-stroke hgi-arrow-left-01 me-1"></i> Prev
                        </button>
                    @endif

                    @for($i = max(1, $subscriptionPayments->currentPage() - 2); $i <= min($subscriptionPayments->lastPage(), $subscriptionPayments->currentPage() + 2); $i++)
                        @if($i === $subscriptionPayments->currentPage())
                            <span class="btn btn-sm btn-primary px-3 fw-bold" style="border-radius: 8px; background: var(--eduex-primary); border-color: var(--eduex-primary);">{{ $i }}</span>
                        @else
                            <a href="{{ $subscriptionPayments->url($i) }}" class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 8px;">{{ $i }}</a>
                        @endif
                    @endfor

                    @if($subscriptionPayments->currentPage() < $subscriptionPayments->lastPage())
                        <a href="{{ $subscriptionPayments->nextPageUrl() }}" class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 8px;">
                            Next <i class="hgi-stroke hgi-arrow-right-01 ms-1"></i>
                        </a>
                    @else
                        <button class="btn btn-sm btn-outline-secondary px-3 disabled" style="border-radius: 8px;" disabled>
                            Next <i class="hgi-stroke hgi-arrow-right-01 ms-1"></i>
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- How it works info card -->
    <div class="eduex-card p-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 32px; height: 32px; background: var(--eduex-primary-light); color: var(--eduex-primary); font-size: 16px;">
                <i class="hgi-stroke hgi-information-circle"></i>
            </div>
            <h6 class="fw-bold mb-0" style="font-size: 16px;">How Subscription Revenue Works</h6>
        </div>
        <div class="text-secondary small" style="line-height: 1.8;">
            <ul class="mb-0 ps-3">
                <li class="mb-1">When a student purchases a subscription plan, the platform splits the net revenue equally across all courses and bundles included in that plan.</li>
                <li class="mb-1">Your share is calculated based on how many of your courses or bundles appear in the subscribed plan.</li>
                <li class="mb-1">Bundle revenue is further split proportionally across the bundle's courses.</li>
                <li class="mb-1">Your share is automatically credited to your available balance when the payment is processed.</li>
                <li>All individual payouts are tracked per subscription sale for full transparency.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
