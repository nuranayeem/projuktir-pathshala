@extends('layouts.instructor')

@push('styles')
<style>
    /* ── Bookings Table & Status Column Styling ── */
    .table-responsive.bookings-table-wrapper {
        overflow-x: auto;
        overflow-y: visible !important;
    }

    .bookings-table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .bookings-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-top: 0;
        border-bottom: 2px solid #e2e8f0;
        padding: 14px 16px;
        white-space: nowrap;
    }

    .bookings-table tbody tr {
        transition: background-color 0.15s ease-in-out;
    }

    .bookings-table tbody tr:hover {
        background-color: #f8fafc !important;
    }

    .bookings-table tbody td {
        padding: 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }

    /* ── Attendee Avatar ── */
    .attendee-avatar {
        width: 38px;
        height: 38px;
        min-width: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
    }

    /* ── Contact Chips ── */
    .contact-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        color: #475569;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
        max-width: 200px;
    }

    .contact-chip:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: #1e293b;
    }

    .contact-chip i {
        font-size: 13px;
    }

    /* ── Seats Badge ── */
    .seats-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 30px;
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
    }

    .seats-pill i {
        font-size: 13px;
        color: #64748b;
    }

    /* ── Status Pill Dropdown (Visible UX) ── */
    .booking-status-box {
        position: relative;
        display: inline-block;
        min-width: 142px;
    }

    .booking-status-box .nice-select {
        height: 34px !important;
        line-height: 32px !important;
        padding-left: 12px !important;
        padding-right: 28px !important;
        border-radius: 30px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        border-width: 1.5px !important;
        display: inline-flex !important;
        align-items: center;
    }

    .booking-status-box .nice-select:after {
        border-bottom-width: 1.5px !important;
        border-right-width: 1.5px !important;
        width: 6px !important;
        height: 6px !important;
        right: 12px !important;
        margin-top: -4px !important;
    }

    .booking-status-box .nice-select .current {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .booking-status-box .nice-select .current::before {
        content: '';
        display: inline-block;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* Status Themes */
    .booking-status-box.status-confirmed .nice-select {
        background: #ecfdf5 !important;
        border-color: #a7f3d0 !important;
        color: #065f46 !important;
    }
    .booking-status-box.status-confirmed .nice-select:after {
        border-color: #059669 !important;
    }
    .booking-status-box.status-confirmed .nice-select .current::before {
        background-color: #10b981;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.25);
    }
    .booking-status-box.status-confirmed .nice-select:hover {
        background: #d1fae5 !important;
        border-color: #6ee7b7 !important;
    }

    .booking-status-box.status-pending .nice-select {
        background: #fffbeb !important;
        border-color: #fde68a !important;
        color: #92400e !important;
    }
    .booking-status-box.status-pending .nice-select:after {
        border-color: #d97706 !important;
    }
    .booking-status-box.status-pending .nice-select .current::before {
        background-color: #f59e0b;
        box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.25);
    }
    .booking-status-box.status-pending .nice-select:hover {
        background: #fef3c7 !important;
        border-color: #fcd34d !important;
    }

    .booking-status-box.status-cancelled .nice-select {
        background: #fef2f2 !important;
        border-color: #fecaca !important;
        color: #991b1b !important;
    }
    .booking-status-box.status-cancelled .nice-select:after {
        border-color: #dc2626 !important;
    }
    .booking-status-box.status-cancelled .nice-select .current::before {
        background-color: #ef4444;
        box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.25);
    }
    .booking-status-box.status-cancelled .nice-select:hover {
        background: #fee2e2 !important;
        border-color: #fca5a5 !important;
    }

    /* Status Dropdown Menu */
    .booking-status-box .nice-select .list {
        border-radius: 14px !important;
        box-shadow: 0 12px 30px -4px rgba(16, 24, 40, 0.15), 0 4px 10px -2px rgba(16, 24, 40, 0.06) !important;
        border: 1px solid #e2e8f0 !important;
        padding: 6px !important;
        min-width: 145px !important;
        z-index: 9999 !important;
    }

    .booking-status-box .nice-select .option {
        position: relative;
        border-radius: 8px !important;
        padding: 8px 12px 8px 28px !important;
        font-size: 12.5px !important;
        font-weight: 500 !important;
        display: flex !important;
        align-items: center;
        min-height: 34px !important;
        line-height: 1.3 !important;
        transition: background 0.15s ease;
    }

    .booking-status-box .nice-select .option::before {
        content: '';
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        width: 7px;
        height: 7px;
        border-radius: 50%;
    }

    .booking-status-box .nice-select .option[data-value="confirmed"]::before {
        background-color: #10b981;
    }

    .booking-status-box .nice-select .option[data-value="pending"]::before {
        background-color: #f59e0b;
    }

    .booking-status-box .nice-select .option[data-value="cancelled"]::before {
        background-color: #ef4444;
    }

    .booking-status-box .nice-select .option:hover,
    .booking-status-box .nice-select .option.focus {
        background: #f8fafc !important;
        color: #0f172a !important;
    }

    .booking-status-box .nice-select .option.selected.focus,
    .booking-status-box .nice-select .option.selected {
        font-weight: 600 !important;
        background: #f1f5f9 !important;
    }

    /* Spinner loader */
    .status-spinner {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        width: 14px;
        height: 14px;
        pointer-events: none;
    }

    /* ── Reference Code Pill ── */
    .ref-code-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 5px 10px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 11.5px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-weight: 600;
        color: #635bff;
        transition: all 0.2s ease;
    }

    .ref-code-btn:hover {
        background: #ede9fe;
        border-color: #c4b5fd;
        color: #4f46e5;
    }

    .ref-code-btn i {
        font-size: 12px;
        color: #94a3b8;
        transition: color 0.2s ease;
    }

    .ref-code-btn:hover i {
        color: #635bff;
    }
</style>
@endpush

@section('content')
<div class="eduex-assignments-container">
    <!-- Header with Back & Actions -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <a href="{{ route('instructor.events.index') }}" class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold small mb-2">
                <i class="hgi-stroke hgi-arrow-left-01"></i> {{ __('instructor.back_to_events') }}
            </a>
            <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">{{ $event->title }}</h3>
            <p class="text-muted mb-0 small">{{ __('instructor.events_bookings_subtitle') }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ $exportUrl }}" class="eduex-reset-btn" style="border-radius: 30px; text-decoration: none;">
                <i class="hgi-stroke hgi-download-02"></i> <span>{{ __('instructor.export_csv') }}</span>
            </a>
            @if (($emailRecipientCounts['all'] ?? 0) > 0)
                <button type="button" class="eduex-filter-btn" data-bs-toggle="modal" data-bs-target="#eventMailModal" style="border-radius: 30px;">
                    <i class="hgi-stroke hgi-mail-01"></i> <span>{{ __('instructor.send_email') }}</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Booking KPI Cards -->
    <div class="row g-2 g-md-3 mb-4">
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-blue p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.all_attendees') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                        <i class="hgi-stroke hgi-user-multiple"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0" id="kpi-total-count">{{ $emailRecipientCounts['all'] ?? 0 }}</div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-mint p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.status_approved') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                        <i class="hgi-stroke hgi-checkmark-circle-01"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0" id="kpi-confirmed-count">{{ $emailRecipientCounts[\App\Models\EventBooking::STATUS_CONFIRMED] ?? 0 }}</div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-peach p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.status_pending') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                        <i class="hgi-stroke hgi-time-02"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0" id="kpi-pending-count">{{ $emailRecipientCounts[\App\Models\EventBooking::STATUS_PENDING] ?? 0 }}</div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-purple p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.status_rejected') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(239, 68, 68, 0.12); color: #ef4444;">
                        <i class="hgi-stroke hgi-cancel-circle"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-0" id="kpi-cancelled-count">{{ $emailRecipientCounts[\App\Models\EventBooking::STATUS_CANCELLED] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-3 p-md-4 mb-4" style="border: 1px solid #eef2f6 !important;">
        <form method="GET" action="{{ route('instructor.events.bookings', $event) }}" class="row g-3 align-items-end">
            <div class="col-md-5 col-12">
                <label for="event-booking-status" class="form-label small fw-bold text-secondary mb-1">{{ __('instructor.status_col') }}</label>
                <select id="event-booking-status" name="status" class="form-select eduex-form-input" style="border-radius: 10px;">
                    @foreach ($filterStatusOptions as $value => $label)
                        <option value="{{ $value }}" {{ $statusFilter === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-12">
                <label for="event-booking-search" class="form-label small fw-bold text-secondary mb-1">{{ __('instructor.search') }}</label>
                <input type="search" id="event-booking-search" name="search" class="form-control eduex-form-input"
                    value="{{ $searchTerm }}" placeholder="{{ __('instructor.search_bookings_placeholder') }}" style="border-radius: 10px;">
            </div>
            <div class="col-md-3 col-12 d-flex gap-2">
                <button type="submit" class="eduex-filter-btn flex-grow-1" style="border-radius: 10px;">
                    <i class="hgi-stroke hgi-filter"></i> <span>{{ __('instructor.apply') }}</span>
                </button>
                @if ($statusFilter || $searchTerm)
                    <a href="{{ route('instructor.events.bookings', $event) }}" class="eduex-reset-btn" style="border-radius: 10px;">
                        <i class="hgi-stroke hgi-refresh"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Attendees Table Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-0 mb-4" style="border: 1px solid #eef2f6 !important; overflow: visible;">
        <div class="table-responsive bookings-table-wrapper">
            <table class="table bookings-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>{{ __('instructor.attendee') }}</th>
                        <th>{{ __('instructor.contact') }}</th>
                        <th>{{ __('instructor.seats') }}</th>
                        <th>{{ __('instructor.change_status') }}</th>
                        <th>{{ __('instructor.booked_at') }}</th>
                        <th class="text-end">{{ __('instructor.reference') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $avatarBgs = [
                            ['bg' => '#ede9fe', 'color' => '#635bff'],
                            ['bg' => '#e0f2fe', 'color' => '#0284c7'],
                            ['bg' => '#ecfdf5', 'color' => '#059669'],
                            ['bg' => '#fef3c7', 'color' => '#d97706'],
                            ['bg' => '#fce7f3', 'color' => '#db2777'],
                        ];
                    @endphp
                    @forelse ($bookings as $index => $booking)
                        @php
                            $avatarTheme = $avatarBgs[$index % count($avatarBgs)];
                            $initials = strtoupper(substr($booking['full_name'] ?? 'U', 0, 1));
                        @endphp
                        <tr id="booking-row-{{ $booking['id'] }}">
                            <td>
                                <div class="d-flex align-items-center gap-2.5">
                                    <div class="attendee-avatar" style="background: {{ $avatarTheme['bg'] }}; color: {{ $avatarTheme['color'] }};">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 13.5px; line-height: 1.2;">{{ $booking['full_name'] }}</div>
                                        <span class="text-muted" style="font-size: 11.5px;">{{ $booking['email'] ?? __('instructor.guest') }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    @if (!empty($booking['email']))
                                        <a href="mailto:{{ $booking['email'] }}" class="contact-chip" title="{{ $booking['email'] }}">
                                            <i class="hgi-stroke hgi-mail-01 text-primary"></i>
                                            <span class="text-truncate">{{ $booking['email'] }}</span>
                                        </a>
                                    @endif
                                    @if (!empty($booking['phone']))
                                        <a href="tel:{{ $booking['phone'] }}" class="contact-chip" title="{{ $booking['phone'] }}">
                                            <i class="hgi-stroke hgi-call text-success"></i>
                                            <span class="text-truncate">{{ $booking['phone'] }}</span>
                                        </a>
                                    @endif
                                    @if (empty($booking['email']) && empty($booking['phone']))
                                        <span class="text-muted small">—</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="seats-pill">
                                    <i class="hgi-stroke hgi-user-multiple"></i>
                                    <span>{{ $booking['seats'] }} {{ $booking['seats'] > 1 ? __('instructor.seats') : 'Seat' }}</span>
                                </span>
                            </td>
                            <td>
                                <div class="booking-status-box status-{{ $booking['status'] }}" id="status-box-{{ $booking['id'] }}">
                                    <select class="booking-status-select" data-booking-id="{{ $booking['id'] }}" data-url="{{ $booking['update_url'] }}">
                                        @foreach ($statusOptions as $value => $label)
                                            <option value="{{ $value }}" @selected($booking['status'] === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="status-spinner spinner-border text-secondary d-none" role="status"></div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1.5 text-muted small">
                                    <i class="hgi-stroke hgi-calendar-03" style="font-size: 14px;"></i>
                                    <span>{{ $booking['booked_at'] }}</span>
                                </div>
                            </td>
                            <td class="text-end">
                                <button type="button" class="ref-code-btn" onclick="copyBookingRef('{{ $booking['reference'] }}', this)" title="Click to copy ticket reference">
                                    <span>{{ $booking['reference'] }}</span>
                                    <i class="hgi-stroke hgi-copy-01"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-icon-circle mb-3 mx-auto" style="width: 56px; height: 56px; border-radius: 50%; background: #f8fafc; color: #94a3b8; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                    <i class="hgi-stroke hgi-user-multiple"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">{{ __('instructor.no_bookings_yet') }}</h6>
                                <p class="text-muted small mb-0">{{ __('instructor.no_bookings_desc') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($bookings->hasPages())
            <div class="p-3 border-top">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Email Modal -->
@if (($emailRecipientCounts['all'] ?? 0) > 0)
    <div class="modal fade" id="eventMailModal" tabindex="-1" aria-labelledby="eventMailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom p-4">
                    <div>
                        <h5 class="modal-title fw-bold mb-1" id="eventMailModalLabel">{{ __('instructor.message_attendees') }}</h5>
                        <p class="mb-0 text-muted small">{{ __('instructor.message_attendees_desc') }}</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('instructor.events.bookings.email', $event) }}" id="booking-email-form">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-4 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">{{ __('instructor.audience') }}</label>
                                <select name="status" class="form-select eduex-form-input" style="border-radius: 10px;" required>
                                    @foreach ($emailStatusOptions as $value => $label)
                                        <option value="{{ $value }}" {{ old('status', 'all') === $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">{{ __('instructor.recipient_totals') }}</label>
                                <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9; font-size: 12.5px;">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">{{ __('instructor.all_attendees') }}:</span>
                                        <strong>{{ $emailRecipientCounts['all'] ?? 0 }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-success">{{ __('instructor.status_approved') }}:</span>
                                        <strong>{{ $emailRecipientCounts[\App\Models\EventBooking::STATUS_CONFIRMED] ?? 0 }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-warning">{{ __('instructor.status_pending') }}:</span>
                                        <strong>{{ $emailRecipientCounts[\App\Models\EventBooking::STATUS_PENDING] ?? 0 }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-danger">{{ __('instructor.status_rejected') }}:</span>
                                        <strong>{{ $emailRecipientCounts[\App\Models\EventBooking::STATUS_CANCELLED] ?? 0 }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">{{ __('instructor.email_subject') }}</label>
                            <input type="text" name="subject" class="form-control eduex-form-input" style="border-radius: 10px;" value="{{ old('subject', $defaultEmailSubject) }}" required>
                            @error('subject')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">{{ __('instructor.email_body') }}</label>
                            <textarea name="body" rows="6" class="form-control eduex-form-input" style="border-radius: 10px;" required>{{ old('body', $defaultEmailBody) }}</textarea>
                            @error('body')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer border-top p-4">
                        <button type="button" class="eduex-reset-btn" data-bs-dismiss="modal" style="border-radius: 10px;">{{ __('instructor.cancel') }}</button>
                        <button type="submit" class="eduex-filter-btn" style="border-radius: 10px;">
                            <i class="hgi-stroke hgi-sent me-1"></i> {{ __('instructor.send_email_button') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    // Copy reference function with micro-interaction
    function copyBookingRef(ref, btn) {
        if (!navigator.clipboard) {
            const tempInput = document.createElement('input');
            tempInput.value = ref;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);
            showCopiedFeedback(btn);
            return;
        }

        navigator.clipboard.writeText(ref).then(function() {
            showCopiedFeedback(btn);
        });
    }

    function showCopiedFeedback(btn) {
        const $btn = $(btn);
        const originalIcon = $btn.find('i').attr('class');
        $btn.find('i').attr('class', 'hgi-stroke hgi-checkmark-circle-01 text-success');
        $btn.addClass('border-success bg-white');

        setTimeout(function() {
            $btn.find('i').attr('class', originalIcon);
            $btn.removeClass('border-success bg-white');
        }, 1500);
    }

    $(document).ready(function() {
        // Handle Status Change via AJAX
        $(document).on('change', 'select.booking-status-select', function() {
            const $select = $(this);
            const bookingId = $select.data('booking-id');
            const updateUrl = $select.data('url');
            const newStatus = $select.val();
            const $box = $(`#status-box-${bookingId}`);
            const $spinner = $box.find('.status-spinner');
            const csrfToken = $('meta[name="csrf-token"]').attr('content');

            // Optimistic theme update
            $box.removeClass('status-confirmed status-pending status-cancelled').addClass(`status-${newStatus}`);
            $spinner.removeClass('d-none');
            $box.find('.nice-select').css('opacity', '0.6');

            $.ajax({
                url: updateUrl,
                type: 'POST',
                data: {
                    _method: 'PATCH',
                    _token: csrfToken,
                    status: newStatus
                },
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(res) {
                    $spinner.addClass('d-none');
                    $box.find('.nice-select').css('opacity', '1');

                    // If SweetAlert2 toast is available, show a lightweight toast
                    if (typeof Swal !== 'undefined') {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2500,
                            timerProgressBar: true
                        });
                        Toast.fire({
                            icon: 'success',
                            title: res.message || 'Status updated successfully'
                        });
                    }
                },
                error: function(xhr) {
                    $spinner.addClass('d-none');
                    $box.find('.nice-select').css('opacity', '1');
                    
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Update failed',
                            text: xhr.responseJSON?.message || 'Failed to update booking status. Please try again.'
                        });
                    } else {
                        alert('Failed to update status.');
                    }
                }
            });
        });
    });
</script>
@endpush
