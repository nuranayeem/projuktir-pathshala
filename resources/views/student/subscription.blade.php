@extends('layouts.student')

@section('content')
<div class="eduex-assignments-container">
    <!-- Top Greeting / Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('frontend.my_subscription') }}</h2>
                @if($activeSubscription && $activeSubscription->isActive())
                    <span class="eduex-status-badge status-completed">
                        <i class="hgi-stroke hgi-checkmark-circle-02"></i> Active
                    </span>
                @else
                    <span class="eduex-status-badge status-pending">
                        <i class="hgi-stroke hgi-alert-circle"></i> Inactive
                    </span>
                @endif
            </div>
            <p class="eduex-greeting-subtitle mb-0">Manage your subscription plan, perks, active course access, and renewal history.</p>
        </div>

        <div>
            <a href="{{ route('subscriptions.index') }}" class="eduex-browse-btn">
                <i class="hgi-stroke hgi-layers-01 me-1"></i> {{ __('frontend.browse_all_plans') }}
            </a>
        </div>
    </div>

    @if($activeSubscription && $activeSubscription->isActive())
        <!-- Active Subscription Hero Card -->
        <div class="eduex-active-plan-card mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4 position-relative" style="z-index: 1;">
                <div>
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark fw-bold mb-3" style="font-size: 11px; letter-spacing: 0.5px;">
                        <i class="hgi-stroke hgi-crown text-warning" style="font-size: 14px;"></i>
                        <span>{{ __('frontend.current_active_plan') }}</span>
                    </div>
                    <h2 class="fw-bolder mb-2 text-white" style="font-size: 26px; letter-spacing: -0.3px;">
                        {{ $activeSubscription->plan->name }}
                    </h2>
                    <p class="mb-0 text-white-50" style="font-size: 14px; max-width: 520px; line-height: 1.5;">
                        {{ $activeSubscription->plan->description ?? __('frontend.unlock_access_desc') }}
                    </p>
                </div>

                <div class="text-start text-md-end">
                    @if($activeSubscription->ends_at)
                        <div class="d-flex flex-column align-items-start align-items-md-end">
                            <span class="fw-bolder text-white" style="font-size: 32px; line-height: 1;">{{ $activeSubscription->remaining_days }}</span>
                            <span class="text-white-50" style="font-size: 13px; font-weight: 500;">{{ __('frontend.days') }} {{ __('frontend.remaining') }}</span>
                        </div>
                    @else
                        <div class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold" style="font-size: 13px;">
                            <i class="hgi-stroke hgi-infinity me-1"></i> {{ __('frontend.lifetime_plan') }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Stats Grid within Hero Card -->
            <div class="row g-3 position-relative" style="z-index: 1;">
                <div class="col-sm-4">
                    <div class="eduex-plan-stat-item">
                        <div class="text-white-50 small mb-1 d-flex align-items-center gap-2" style="font-size: 11.5px;">
                            <i class="hgi-stroke hgi-calendar-03"></i>
                            <span>{{ __('frontend.started_date') }}</span>
                        </div>
                        <div class="fw-bold text-white" style="font-size: 14px;">
                            {{ $activeSubscription->starts_at ? $activeSubscription->starts_at->format('M d, Y') : 'N/A' }}
                        </div>
                    </div>
                </div>

                <div class="col-sm-4">
                    <div class="eduex-plan-stat-item">
                        <div class="text-white-50 small mb-1 d-flex align-items-center gap-2" style="font-size: 11.5px;">
                            <i class="hgi-stroke hgi-time-02"></i>
                            <span>{{ __('frontend.expiration_date') }}</span>
                        </div>
                        <div class="fw-bold text-white" style="font-size: 14px;">
                            {{ $activeSubscription->ends_at ? $activeSubscription->ends_at->format('M d, Y') : __('frontend.lifetime_plan') }}
                        </div>
                    </div>
                </div>

                <div class="col-sm-4">
                    <div class="eduex-plan-stat-item">
                        <div class="text-white-50 small mb-1 d-flex align-items-center gap-2" style="font-size: 11.5px;">
                            <i class="hgi-stroke hgi-repeat"></i>
                            <span>{{ __('frontend.billing_period') }}</span>
                        </div>
                        <div class="fw-bold text-white text-capitalize" style="font-size: 14px;">
                            {{ str_replace('_', ' ', $activeSubscription->plan->billing_period) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Accessible Courses via Plan Card -->
        <div class="dashboard-content-section mb-4" style="background: #ffffff; border: 1px solid rgba(226, 232, 240, 0.85); border-radius: 16px; padding: 24px;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="eduex-table-icon-badge">
                        <i class="hgi-stroke hgi-book-02"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark" style="font-size: 16px;">{{ __('frontend.included_courses_in_plan') }}</h5>
                        <p class="text-muted small mb-0">{{ __('frontend.courses_and_live_classes') }} included in your subscription</p>
                    </div>
                </div>
                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill font-inter fw-bold" style="font-size: 12px;">
                    {{ $activeSubscription->plan->courses->count() }} Available
                </span>
            </div>

            <div class="row g-3 mt-1">
                @forelse($activeSubscription->plan->courses as $course)
                    <div class="col-md-6">
                        <div class="eduex-plan-course-card">
                            <div class="d-flex align-items-center gap-3 overflow-hidden">
                                <div class="eduex-table-icon-badge" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;">
                                    <i class="hgi-stroke hgi-graduation-scroll"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <h6 class="fw-bold mb-1 text-dark text-truncate" style="font-size: 13.5px;" title="{{ $course->title }}">
                                        {{ $course->title }}
                                    </h6>
                                    @if($course->liveClasses()->exists())
                                        <span class="badge bg-danger-subtle text-danger fw-bold rounded-pill font-inter" style="font-size: 10.5px; padding: 2px 8px;">Live Course</span>
                                    @else
                                        <span class="badge bg-primary-subtle text-primary fw-bold rounded-pill font-inter" style="font-size: 10.5px; padding: 2px 8px;">Self-Paced</span>
                                    @endif
                                </div>
                            </div>

                            <form action="{{ route('subscriptions.enroll', $course->id) }}" method="POST" class="flex-shrink-0">
                                @csrf
                                <button type="submit" class="eduex-btn-view-ticket">
                                    <span>{{ __('frontend.start_course') }}</span>
                                    <i class="hgi-stroke hgi-arrow-right-01"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4 text-muted">
                        No specific courses assigned to this plan yet.
                    </div>
                @endforelse
            </div>
        </div>
    @else
        <!-- No Active Subscription Hero Card -->
        <div class="text-center py-5 px-4 mb-4" style="background: #ffffff; border: 1px solid rgba(226, 232, 240, 0.85); border-radius: 16px;">
            <div class="mb-3 d-inline-flex align-items-center justify-content-center" 
                 style="width: 64px; height: 64px; border-radius: 50%; background: var(--eduex-primary-light); color: var(--eduex-primary);">
                <i class="hgi-stroke hgi-crown" style="font-size: 32px;"></i>
            </div>
            <h4 class="fw-bold mb-1 text-dark" style="font-size: 18px;">{{ __('frontend.no_active_subscription') }}</h4>
            <p class="text-muted mb-4 mx-auto" style="max-width: 440px; font-size: 13.5px; line-height: 1.5;">
                {{ __('frontend.no_active_subscription_desc') }}
            </p>
            <div>
                <a href="{{ route('subscriptions.index') }}" class="eduex-filter-btn px-4 d-inline-flex align-items-center gap-2">
                    <i class="hgi-stroke hgi-plus-circle"></i>
                    <span>{{ __('frontend.choose_subscription_plan') }}</span>
                </a>
            </div>
        </div>
    @endif

    <!-- Subscription History Section -->
    <div class="eduex-modern-table-card mb-4">
        <div class="p-3 px-4 border-bottom d-flex align-items-center justify-content-between" style="background: #ffffff;">
            <div class="d-flex align-items-center gap-2">
                <i class="hgi-stroke hgi-invoice-01 text-muted" style="font-size: 18px;"></i>
                <h6 class="fw-bold mb-0 text-dark" style="font-size: 14.5px;">{{ __('frontend.subscription_history') }}</h6>
            </div>
        </div>

        <div class="table-responsive">
            <table class="eduex-modern-table align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Plan Name</th>
                        <th>Period</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th class="pe-4 text-end">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptionHistory as $sub)
                        <tr>
                            <td class="ps-4">
                                <span class="text-muted fw-semibold" style="font-size: 12px;">{{ $loop->iteration }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="eduex-table-icon-badge" style="width: 34px; height: 34px; font-size: 15px;">
                                        <i class="hgi-stroke hgi-crown"></i>
                                    </div>
                                    <strong class="text-dark" style="font-size: 13.5px;">{{ $sub->plan->name ?? 'N/A' }}</strong>
                                </div>
                            </td>
                            <td class="text-capitalize text-muted" style="font-size: 12.5px;">
                                {{ str_replace('_', ' ', $sub->plan->billing_period ?? '') }}
                            </td>
                            <td>
                                <span class="eduex-date-main">{{ $sub->starts_at ? $sub->starts_at->format('M d, Y') : 'N/A' }}</span>
                            </td>
                            <td>
                                <span class="eduex-amount-main">{{ currency_symbol() }}{{ number_format($sub->payment->amount ?? $sub->plan->effective_price ?? 0, 2) }}</span>
                            </td>
                            <td class="pe-4 text-end">
                                @if($sub->status === 'active' && $sub->isActive())
                                    <span class="eduex-status-badge status-completed">
                                        <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                                        <span>Active</span>
                                    </span>
                                @elseif($sub->status === 'pending_approval')
                                    <span class="eduex-status-badge status-pending">
                                        <i class="hgi-stroke hgi-time-02"></i>
                                        <span>Pending Approval</span>
                                    </span>
                                @elseif($sub->status === 'cancelled')
                                    <span class="eduex-status-badge status-failed">
                                        <i class="hgi-stroke hgi-cancel-circle"></i>
                                        <span>Cancelled</span>
                                    </span>
                                @else
                                    <span class="eduex-status-badge status-failed">
                                        <i class="hgi-stroke hgi-cancel-circle"></i>
                                        <span>Expired</span>
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No subscription history found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

