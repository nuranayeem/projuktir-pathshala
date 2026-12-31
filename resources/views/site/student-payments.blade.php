@extends('layouts.student')

@section('content')
{{-- "Transaction" of the student: app/Site/StudentPaymentController.php. The page of EduEx with a tidier table, and receipts --}}
<style>
    .site-payments thead th, .site-payments tbody td { padding: 14px 12px; }
    .site-payments th:first-child, .site-payments td:first-child { padding-left: 20px; min-width: 210px; }
    .site-payments th:last-child, .site-payments td:last-child { padding-right: 20px; }
    .site-payments tbody td { border-bottom: 1px solid #f1f5f9; }
    .site-payments tbody tr:last-child td { border-bottom: 0; }
    .site-payments td:not(:first-child) { white-space: nowrap; }
    .site-payments .eduex-table-subtitle { margin-top: 3px; }
    @media (max-width: 1399px) { .site-payments .eduex-table-icon-badge { display: none; } }
</style>
<div class="eduex-assignments-container">
    <!-- Top Greeting / Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('student.payment_history_title') }}</h2>
                <span class="eduex-badge-count-pill">{{ $payments->total() }}</span>
            </div>
            <p class="eduex-greeting-subtitle mb-0">{{ __('student.payments_subtitle') }}</p>
        </div>

        <div>
            <a href="{{ route('courses') }}" class="eduex-browse-btn">
                <i class="hgi-stroke hgi-search-01 me-1"></i> Browse Courses
            </a>
        </div>
    </div>

    <!-- 4 Modern KPI Stat Cards -->
    <div class="eduex-kpi-row mb-4">
        <!-- Card 1: Total Payments (Indigo Gradient) -->
        <div class="eduex-kpi-card kpi-card-indigo">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-invoice-01"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.total_payments') }}</h6>
                    <span class="eduex-kpi-subtitle">All transactions</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $summary['total_payments'] }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-invoice-01"></i> {{ $summary['total_payments'] }} {{ Str::plural('Transaction', $summary['total_payments']) }}
                </div>
            </div>
        </div>

        <!-- Card 2: Completed Payments (Mint Gradient) -->
        <div class="eduex-kpi-card kpi-card-mint">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.completed_status') }}</h6>
                    <span class="eduex-kpi-subtitle">Successful payments</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $summary['completed_payments'] }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-checkmark-circle-02"></i> {{ $summary['total_payments'] > 0 ? round(($summary['completed_payments'] / $summary['total_payments']) * 100) : 0 }}% Success Rate
                </div>
            </div>
        </div>

        <!-- Card 3: Pending Payments (Peach Gradient) -->
        <div class="eduex-kpi-card kpi-card-peach">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-time-02"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.pending_status') }}</h6>
                    <span class="eduex-kpi-subtitle">Awaiting settlement</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $summary['pending_payments'] }}</div>
                <div class="eduex-kpi-trend trend-neutral">
                    <i class="hgi-stroke hgi-time-02"></i> In Processing
                </div>
            </div>
        </div>

        <!-- Card 4: Total Paid / Amount (Purple Gradient) -->
        <div class="eduex-kpi-card kpi-card-purple">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-coins-01"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">{{ __('student.total_paid') }}</h6>
                    <span class="eduex-kpi-subtitle">Lifetime investments</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $money($summary['total_amount']) }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-chart-bar-line"></i> Total Settled
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="eduex-assignment-filter-card mb-4">
        <form method="GET" action="{{ route('student.payments') }}" class="eduex-filter-grid">
            <div class="filter-field-item">
                <label class="filter-field-label">
                    <i class="hgi-stroke hgi-credit-card"></i> {{ __('student.method_label') }}
                </label>
                <select id="student-payment-method" name="method" class="eduex-form-select">
                    @foreach ($methodOptions as $value => $label)
                        <option value="{{ $value }}" {{ ($methodFilter ?? '') === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field-item">
                <label class="filter-field-label">
                    <i class="hgi-stroke hgi-filter"></i> {{ __('student.status_label') }}
                </label>
                <select id="student-payment-status" name="status" class="eduex-form-select">
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" {{ ($statusFilter ?? '') === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field-item search-field">
                <label class="filter-field-label">
                    <i class="hgi-stroke hgi-search-01"></i> {{ __('student.search_label') }}
                </label>
                <div class="position-relative">
                    <input type="search" 
                           id="student-payment-search" 
                           name="search" 
                           class="eduex-form-input ps-4 pe-4" 
                           value="{{ $searchTerm }}" 
                           placeholder="{{ __('student.search_payments_placeholder') }}">
                </div>
            </div>

            <div class="filter-actions-group">
                <button type="submit" class="eduex-filter-btn">
                    <i class="hgi-stroke hgi-search-01"></i>
                    <span>{{ __('student.apply_filters') }}</span>
                </button>
                @if ($methodFilter || $statusFilter || $searchTerm)
                    <a href="{{ route('student.payments') }}" class="eduex-reset-btn" title="Reset Filters">
                        <i class="hgi-stroke hgi-reload"></i>
                        <span>{{ __('student.reset_filters') }}</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Payments Table Section -->
    <div class="eduex-modern-table-card mb-4">
        @if ($payments->isEmpty())
            <div class="text-center py-5 px-4">
                <div class="mb-3 d-inline-flex align-items-center justify-content-center" 
                     style="width: 56px; height: 56px; border-radius: 50%; background: var(--eduex-primary-light); color: var(--eduex-primary);">
                    <i class="hgi-stroke hgi-invoice-01" style="font-size: 28px;"></i>
                </div>
                <h5 style="font-weight: 700; color: #1e293b; font-size: 16px;" class="mb-1">
                    {{ __('student.no_payments_title') }}
                </h5>
                <p class="text-muted mb-3 mx-auto" style="max-width: 380px; font-size: 13.5px; line-height: 1.5;">
                    {{ __('student.no_payments_desc') }}
                </p>
                <a href="{{ route('courses') }}" class="eduex-filter-btn px-4 d-inline-flex align-items-center gap-2">
                    <i class="hgi-stroke hgi-book-02"></i>
                    <span>Browse Courses</span>
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="eduex-modern-table site-payments align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('student.course_column') }}</th>
                            <th>{{ __('student.method_column') }}</th>
                            <th>{{ __('student.status_column') }}</th>
                            <th>{{ __('student.amount_column') }}</th>
                            <th>{{ __('student.transaction_column') }}</th>
                            <th>{{ __('student.date_column') }}</th>
                            <th class="text-end">{{ __('student.receipt_column') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="eduex-table-icon-badge"><i class="hgi-stroke hgi-book-02"></i></div>
                                        <div>
                                            <div class="eduex-table-title">{{ $payment->course_title }}</div>
                                            @if ($payment->order_number)
                                                <div class="eduex-table-subtitle">Order {{ $payment->order_number }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td><span class="eduex-gateway-pill">{{ $payment->method_label }}</span></td>
                                <td>
                                    @php([$look, $icon] = match ($payment->status) {
                                        'completed' => ['completed', 'checkmark-circle-02'],
                                        'pending' => ['pending', 'time-02'],
                                        default => ['failed', 'cancel-circle'],
                                    })
                                    <span class="eduex-status-badge status-{{ $look }}">
                                        <i class="hgi-stroke hgi-{{ $icon }}"></i>
                                        <span>{{ $payment->status_label }}</span>
                                    </span>
                                </td>
                                <td>
                                    <span class="eduex-amount-main">{{ $money($payment->amount) }}</span>
                                    @if ($payment->discount_amount > 0)
                                        <div class="eduex-amount-discount">
                                            <i class="hgi-stroke hgi-tag-01"></i> -{{ $money($payment->discount_amount) }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if ($payment->transaction_id)
                                        <span class="eduex-txn-pill">{{ $payment->transaction_id }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="eduex-date-main">{{ $payment->created_at?->format('M d, Y') ?? '—' }}</div>
                                    <div class="eduex-date-sub">{{ $payment->created_at?->format('h:i A') }}</div>
                                </td>
                                <td class="text-end">
                                    @if ($payment->receipt_link)
                                        <a href="{{ $payment->receipt_link }}" @if ($payment->receipt_url) target="_blank" rel="noopener" @endif class="eduex-btn-view-ticket" title="Open the receipt" aria-label="Receipt of {{ $payment->course_title }}">
                                            <i class="hgi-stroke hgi-invoice-01"></i>
                                            <span>View</span>
                                        </a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($payments->hasPages())
                <div class="p-3 border-top d-flex justify-content-center" style="background: #fafbfc;">
                    {{ $payments->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
