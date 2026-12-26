@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('instructor.withdrawals_title') }}</h2>
                <span class="eduex-badge-count-pill">{{ $withdrawals->total() }}</span>
            </div>
            <p class="eduex-greeting-subtitle mb-0">Track your payout balances, request withdrawals, and review payout history.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('instructor.earnings') }}" class="eduex-reset-btn" style="border-radius: 30px; height: 38px; font-size: 13px;">
                <i class="hgi-stroke hgi-arrow-left-01"></i> <span>{{ __('instructor.back_to_earnings') }}</span>
            </a>
        </div>
    </div>

    <!-- Balance KPI Cards -->
    <div class="row g-2 g-md-3 mb-4">
        <!-- Available for Withdrawal -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-mint p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.available_for_withdraw') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                        <i class="hgi-stroke hgi-wallet-01"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1">{{ currency_format($availableBalance) }}</div>
                <div class="text-muted small" style="font-size: 11.5px;">
                    Min: {{ currency_format($minimumWithdrawal) }}
                </div>
            </div>
        </div>

        <!-- Pending Withdrawals -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-peach p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.pending_withdrawals') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                        <i class="hgi-stroke hgi-time-02"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1">{{ currency_format($pendingBalance) }}</div>
                <div class="text-muted small" style="font-size: 11.5px;">
                    In review & processing
                </div>
            </div>
        </div>

        <!-- Completed Payouts -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-blue p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.completed') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                        <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1">{{ $completedCount }}</div>
                <div class="text-muted small" style="font-size: 11.5px;">
                    Successful payouts
                </div>
            </div>
        </div>

        <!-- Pending Requests -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-purple p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.pending_requests') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(139, 92, 246, 0.12); color: #8b5cf6;">
                        <i class="hgi-stroke hgi-clock-01"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1">{{ $pendingCount }}</div>
                <div class="text-muted small" style="font-size: 11.5px;">
                    Awaiting admin approval
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawal Request Form Card -->
    @if ($availableBalance >= $minimumWithdrawal)
        <div class="eduex-modern-table-card mb-4 p-4">
            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 38px; height: 38px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); font-size: 18px;">
                        <i class="hgi-stroke hgi-wallet-01"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark" style="font-size: 16.5px;">{{ __('instructor.withdraw_funds') }}</h5>
                        <p class="text-muted small mb-0">
                            {{ __('instructor.min_withdraw_amount', ['amount' => currency_format($minimumWithdrawal)]) }}
                        </p>
                    </div>
                </div>
                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle font-inter px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5" style="font-size: 12px;">
                    <i class="hgi-stroke hgi-checkmark-circle-02"></i> Ready for Payout
                </span>
            </div>
            
            <form action="{{ route('instructor.withdrawals.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">{{ __('instructor.withdraw_method') }} <span class="text-danger">*</span></label>
                        <select name="method" class="form-select @error('method') is-invalid @enderror" style="border-radius: 12px; height: 46px; font-size: 13.5px; border-color: #e2e8f0;" required>
                            <option value="">{{ __('instructor.select_method') }}</option>
                            <option value="bank_transfer" {{ old('method') === 'bank_transfer' ? 'selected' : '' }}>
                                {{ __('instructor.bank_transfer') }}
                            </option>
                            <option value="paypal" {{ old('method') === 'paypal' ? 'selected' : '' }}>
                                {{ __('instructor.paypal') }}
                            </option>
                            <option value="stripe" {{ old('method') === 'stripe' ? 'selected' : '' }}>
                                {{ __('instructor.stripe') }}
                            </option>
                        </select>
                        @error('method')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">{{ __('instructor.amount_to_withdraw') }} <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0 fw-semibold" style="border-top-left-radius: 12px; border-bottom-left-radius: 12px; font-size: 13px; border-color: #e2e8f0;">{{ currency_code() }}</span>
                            <input type="number" name="amount"
                                class="form-control border-start-0 @error('amount') is-invalid @enderror"
                                style="border-top-right-radius: 12px; border-bottom-right-radius: 12px; height: 46px; font-size: 13.5px; border-color: #e2e8f0;"
                                step="0.01" min="{{ $minimumWithdrawal }}"
                                max="{{ $availableBalance }}" placeholder="0.00"
                                value="{{ old('amount') }}" required>
                        </div>
                        @error('amount')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold small text-muted">{{ __('instructor.payout_details') }} <span class="text-danger">*</span></label>
                        <textarea name="method_details"
                            class="form-control @error('method_details') is-invalid @enderror"
                            rows="3"
                            style="border-radius: 12px; font-size: 13.5px; border-color: #e2e8f0;"
                            placeholder="{{ __('instructor.payout_details_placeholder') }} (e.g. Bank Account Number, Bank Name, Routing/IBAN, Beneficiary Name, or PayPal Email)..."
                            required>{{ old('method_details') }}</textarea>
                        <div class="form-text small text-muted" style="font-size: 12px;">
                            <i class="hgi-stroke hgi-information-circle me-1"></i> Provide accurate account credentials for your selected payout gateway to prevent delays.
                        </div>
                        @error('method_details')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 d-flex justify-content-end pt-2 border-top">
                        <button type="submit" class="eduex-filter-btn px-4 py-2" style="border-radius: 30px; font-weight: 600;">
                            <i class="hgi-stroke hgi-sent me-1"></i> {{ __('instructor.withdraw_btn') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @else
        <div class="eduex-modern-table-card mb-4 p-4">
            <div class="d-flex align-items-center gap-3">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 44px; height: 44px; background: rgba(245, 158, 11, 0.12); color: #f59e0b; font-size: 22px;">
                    <i class="hgi-stroke hgi-information-circle"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-dark mb-1">Minimum Payout Balance Not Met</h6>
                    <p class="text-muted small mb-0">
                        You need at least <strong>{{ currency_format($minimumWithdrawal) }}</strong> to request a payout. Your current available balance is <strong>{{ currency_format($availableBalance) }}</strong>.
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- Withdrawals History Table Card -->
    <div class="eduex-modern-table-card mb-4 p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1 text-dark" style="font-size: 17px;">{{ __('instructor.withdrawal_history') }}</h5>
                <p class="text-muted small mb-0">Track your past withdrawal requests and payout statuses</p>
            </div>
            <div class="d-flex align-items-center gap-1 p-1 bg-light rounded-3 reviews-filters" style="border: 1px solid #f1f5f9;">
                <button type="button" class="community-tab-item active filter-btn" data-filter="all">
                    <span>{{ __('instructor.all') }}</span>
                    <span class="badge bg-white text-dark rounded-pill ms-1 border" style="font-size: 11px;">{{ $withdrawals->total() }}</span>
                </button>
                <button type="button" class="community-tab-item filter-btn" data-filter="completed">
                    <span>{{ __('instructor.completed') }}</span>
                    <span class="badge bg-white text-dark rounded-pill ms-1 border" style="font-size: 11px;">{{ $completedCount }}</span>
                </button>
                <button type="button" class="community-tab-item filter-btn" data-filter="pending">
                    <span>{{ __('instructor.pending') }}</span>
                    <span class="badge bg-white text-dark rounded-pill ms-1 border" style="font-size: 11px;">{{ $pendingCount }}</span>
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle eduex-modern-table mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">{{ __('instructor.date_col') }}</th>
                        <th>{{ __('instructor.type_col') }}</th>
                        <th>Reference</th>
                        <th>{{ __('instructor.amount_col') }}</th>
                        <th>{{ __('instructor.status_col') }}</th>
                        <th class="text-end pe-3">{{ __('instructor.completed_date_col') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($withdrawals as $withdrawal)
                        <tr class="withdrawal-row" data-status="{{ $withdrawal->status }}">
                            <td class="ps-3 text-muted small" style="font-size: 12.5px;">
                                <div class="d-flex align-items-center gap-1.5">
                                    <i class="hgi-stroke hgi-calendar-03 text-secondary"></i>
                                    <span>{{ optional($withdrawal->requested_at)->format('M d, Y') ?? $withdrawal->created_at->format('M d, Y') }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 34px; height: 34px; background: rgba(var(--eduex-primary-rgb, 99, 91, 255), 0.08); color: var(--eduex-primary, #635bff); font-size: 15px;">
                                        @if ($withdrawal->method === 'bank_transfer')
                                            <i class="hgi-stroke hgi-bank"></i>
                                        @elseif($withdrawal->method === 'paypal')
                                            <i class="hgi-stroke hgi-wallet-02"></i>
                                        @else
                                            <i class="hgi-stroke hgi-credit-card"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark" style="font-size: 13.5px;">{{ ucfirst(str_replace('_', ' ', $withdrawal->method)) }}</div>
                                        @if($withdrawal->method_details)
                                            <small class="text-muted text-truncate d-inline-block" style="max-width: 220px; font-size: 11.5px;" title="{{ $withdrawal->method_details }}">
                                                {{ $withdrawal->method_details }}
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace px-2 py-1" style="font-size: 11px;">
                                    {{ $withdrawal->reference ?? '—' }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold text-danger" style="font-size: 14px;">
                                    -{{ currency_format($withdrawal->amount) }}
                                </span>
                            </td>
                            <td>
                                @if($withdrawal->status === 'completed' || $withdrawal->status === 'approved')
                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1 font-semibold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;">
                                        <i class="hgi-stroke hgi-checkmark-circle-02"></i> {{ __('instructor.status_' . $withdrawal->status) }}
                                    </span>
                                @elseif($withdrawal->status === 'pending' || $withdrawal->status === 'processing')
                                    <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-2.5 py-1 font-semibold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;">
                                        <i class="hgi-stroke hgi-time-02"></i> {{ __('instructor.status_' . $withdrawal->status) }}
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 font-semibold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;">
                                        <i class="hgi-stroke hgi-cancel-circle"></i> {{ __('instructor.status_' . $withdrawal->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-3 text-muted small" style="font-size: 12.5px;">
                                {{ optional($withdrawal->processed_at)->format('M d, Y') ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 64px; height: 64px; background: rgba(var(--eduex-primary-rgb, 99, 91, 255), 0.08); color: var(--eduex-primary, #635bff); font-size: 28px;">
                                        <i class="hgi-stroke hgi-wallet-01"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">{{ __('instructor.no_withdrawals') }}</h6>
                                    <p class="text-muted small mb-0">{{ __('instructor.no_withdrawals_desc') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($withdrawals->hasPages())
            <div class="d-flex justify-content-center pt-4 border-top mt-3">
                {!! $withdrawals->links('pagination::bootstrap-4') !!}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterBtns = document.querySelectorAll('.reviews-filters .filter-btn');
        const rows = document.querySelectorAll('.withdrawal-row');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const filter = this.getAttribute('data-filter');
                rows.forEach(row => {
                    const rowStatus = row.getAttribute('data-status');
                    if (filter === 'all') {
                        row.style.display = '';
                    } else if (filter === 'completed' && (rowStatus === 'completed' || rowStatus === 'approved')) {
                        row.style.display = '';
                    } else if (filter === 'pending' && (rowStatus === 'pending' || rowStatus === 'processing')) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endpush
