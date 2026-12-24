@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">{{ __('instructor.earnings_transactions') }}</h3>
            <p class="text-muted mb-0 small">{{ __('instructor.earnings_overview') }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('instructor.withdrawals') }}" class="eduex-filter-btn" style="border-radius: 30px;">
                <i class="hgi-stroke hgi-wallet-02"></i> <span>{{ __('instructor.withdraw_funds') }}</span>
            </a>
            <a href="{{ route('instructor.subscription-sales') }}" class="eduex-reset-btn" style="border-radius: 30px;">
                <i class="hgi-stroke hgi-repeat"></i> <span>Subscription Sales</span>
            </a>
        </div>
    </div>

    <!-- Stats KPI Cards -->
    <div class="row g-2 g-md-3 mb-4">
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-mint p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.available_balance') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                        <i class="hgi-stroke hgi-wallet-01"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">{{ currency_format($stats['available_balance']) }}</div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-peach p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.pending_balance') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                        <i class="hgi-stroke hgi-time-02"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">{{ currency_format($stats['pending_balance']) }}</div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-blue p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.earnings_this_month') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                        <i class="hgi-stroke hgi-chart-line-data-01"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">{{ currency_format($stats['this_month']) }}</div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-purple p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.total_earnings_stat') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff);">
                        <i class="hgi-stroke hgi-coins-01"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0">{{ currency_format($stats['total_earnings']) }}</div>
            </div>
        </div>
    </div>

    <!-- Monthly Earnings Chart Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4" style="border: 1px solid #eef2f6 !important;">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
            <div class="d-flex align-items-center gap-2">
                <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(16, 185, 129, 0.1); color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="hgi-stroke hgi-wallet-02"></i>
                </div>
                <h5 class="mb-0 fw-bold text-dark" style="font-size: 16px;">{{ __('instructor.monthly_earnings') }}</h5>
            </div>
            <select class="form-select eduex-form-input w-auto" id="earningsRange" style="border-radius: 10px; font-size: 13px;">
                <option value="last_3_months" {{ $defaultRange === 'last_3_months' ? 'selected' : '' }}>{{ __('instructor.last_3_months') }}</option>
                <option value="last_6_months" {{ $defaultRange === 'last_6_months' ? 'selected' : '' }}>{{ __('instructor.last_6_months') }}</option>
                <option value="last_12_months" {{ $defaultRange === 'last_12_months' ? 'selected' : '' }}>{{ __('instructor.last_12_months') }}</option>
                <option value="last_24_months" {{ $defaultRange === 'last_24_months' ? 'selected' : '' }}>{{ __('instructor.last_24_months') }}</option>
                <option value="this_year" {{ $defaultRange === 'this_year' ? 'selected' : '' }}>{{ __('instructor.this_year') }}</option>
                <option value="last_year" {{ $defaultRange === 'last_year' ? 'selected' : '' }}>{{ __('instructor.last_year') }}</option>
            </select>
        </div>
        <div style="height: 260px; position: relative;">
            <canvas id="earningsChart"></canvas>
        </div>
    </div>

    <!-- Recent Transactions Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4" style="border: 1px solid #eef2f6 !important;">
        <h5 class="fw-bold text-dark mb-3" style="font-size: 16px;">
            <i class="hgi-stroke hgi-invoice-03 text-primary me-2"></i> {{ __('instructor.recent_transactions') }}
        </h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f8fafc; border-bottom: 2px solid #edf2f7;">
                    <tr>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.transaction_id') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.course_title') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.student') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.amount') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.date') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold text-end">{{ __('instructor.status_col') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $transactionsList = $paginatedTransactions ?? $transactions ?? [];
                    @endphp
                    @forelse($transactionsList as $transaction)
                        @php
                            $isObj = is_object($transaction);
                            $txId = $isObj ? ($transaction->id ?? $transaction->transaction_id ?? '') : ($transaction['id'] ?? '');
                            $txType = $isObj ? ($transaction->type ?? 'sale') : ($transaction['type'] ?? 'sale');
                            $txDesc = $isObj ? ($transaction->description ?? ($transaction->enrollment->course->title ?? 'Sale')) : ($transaction['description'] ?? 'Sale');
                            $txSubDesc = !$isObj ? ($transaction['sub_description'] ?? null) : null;
                            $txStudent = $isObj ? ($transaction->user->name ?? $transaction->student ?? '—') : ($transaction['student'] ?? '—');
                            $txAmount = $isObj ? ($transaction->instructor_share ?? $transaction->amount ?? 0) : ($transaction['amount'] ?? 0);
                            $txDate = $isObj ? ($transaction->created_at ?? $transaction->date ?? null) : ($transaction['date'] ?? null);
                            $txStatus = $isObj ? ($transaction->status ?? 'completed') : ($transaction['status'] ?? 'completed');
                            $isWithdrawal = $txType === 'withdrawal' || $txAmount < 0;
                            $statusClass = $txStatus === 'completed' ? 'bg-success-subtle text-success' : ($txStatus === 'pending' ? 'bg-warning-subtle text-warning' : 'bg-secondary-subtle text-secondary');
                        @endphp
                        <tr>
                            <td class="py-3 px-3">
                                <code>#{{ $txId }}</code>
                            </td>
                            <td class="py-3 px-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 32px; height: 32px; border-radius: 8px; background: {{ $isWithdrawal ? 'rgba(239, 68, 68, 0.1)' : 'var(--eduex-primary-light, #f3f0ff)' }}; color: {{ $isWithdrawal ? '#ef4444' : 'var(--eduex-primary, #635bff)' }}; display: flex; align-items: center; justify-content: center; font-size: 15px;">
                                        <i class="hgi-stroke {{ $isWithdrawal ? 'hgi-arrow-up-right-01' : ($txType === 'subscription' ? 'hgi-repeat' : 'hgi-task-01') }}"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark text-truncate" style="max-width: 250px; font-size: 13.5px;">
                                            {{ $txDesc }}
                                        </div>
                                        @if($txSubDesc)
                                            <span class="text-muted small d-block" style="font-size: 11px;">{{ $txSubDesc }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3">
                                <span class="small fw-semibold text-secondary">{{ $txStudent ?: '—' }}</span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="fw-bold {{ $isWithdrawal ? 'text-danger' : 'text-success' }}" style="font-size: 14px;">
                                    {{ $isWithdrawal ? '-' : '+' }}{{ currency_format(abs($txAmount)) }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-muted small">
                                {{ $txDate instanceof \Carbon\Carbon ? $txDate->format('M d, Y') : (\Carbon\Carbon::parse($txDate)->format('M d, Y') ?? '—') }}
                            </td>
                            <td class="py-3 px-3 text-end">
                                <span class="badge rounded-pill {{ $statusClass }} px-2 py-1 fw-bold" style="font-size: 11px;">
                                    {{ ucfirst($txStatus) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-icon-circle mb-3 mx-auto" style="width: 50px; height: 50px; border-radius: 50%; background: #f8fafc; color: #94a3b8; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                                    <i class="hgi-stroke hgi-wallet-01"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">No transactions found</h6>
                                <p class="text-muted small mb-0">Your course sales and commissions will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($paginatedTransactions) && method_exists($paginatedTransactions, 'hasPages') && $paginatedTransactions->hasPages())
            <div class="mt-4 pt-3 border-top">
                {{ $paginatedTransactions->links() }}
            </div>
        @elseif(isset($transactions) && is_object($transactions) && method_exists($transactions, 'hasPages') && $transactions->hasPages())
            <div class="mt-4 pt-3 border-top">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>

@push('scripts')
    <script src="{{ asset('assets/front/js/chart.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chartPrimary = getComputedStyle(document.documentElement).getPropertyValue('--eduex-primary').trim() || '#635bff';
            const primaryRgb = getComputedStyle(document.documentElement).getPropertyValue('--eduex-primary-rgb').trim() || '99, 91, 255';
            const chartSeries = @json($chartSeries ?? []);
            const defaultRange = '{{ $defaultRange ?? "last_12_months" }}';

            const earningsCtx = document.getElementById('earningsChart');
            if (earningsCtx) {
                const ctx = earningsCtx.getContext('2d');
                const gradient = ctx.createLinearGradient(0, 0, 0, 240);
                gradient.addColorStop(0, 'rgba(' + primaryRgb + ', 0.25)');
                gradient.addColorStop(1, 'rgba(' + primaryRgb + ', 0.0)');

                const initialData = chartSeries[defaultRange] || [];
                const labels = initialData.map(item => item.month_label || item.month);
                const data = initialData.map(item => item.earnings);

                let chart = new Chart(earningsCtx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Earnings',
                            data: data,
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
                        plugins: { legend: { display: false } },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: {
                                    callback: function (val) { return '$' + Number(val).toLocaleString(); }
                                }
                            },
                            x: { grid: { display: false } }
                        }
                    }
                });

                const rangeSelect = document.getElementById('earningsRange');
                if (rangeSelect) {
                    rangeSelect.addEventListener('change', function() {
                        const selected = chartSeries[this.value] || [];
                        chart.data.labels = selected.map(item => item.month_label || item.month);
                        chart.data.datasets[0].data = selected.map(item => item.earnings);
                        chart.update();
                    });
                }
            }
        });
    </script>
@endpush
@endsection