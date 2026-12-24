@extends('layouts.student')

@section('content')
<div class="eduex-assignments-container">
    @php
        $confirmedCount = $bookings->filter(fn($b) => in_array($b['status'], ['confirmed', 'booked']))->count();
        $totalSeats = $bookings->sum('seats');
    @endphp

    <!-- Top Greeting / Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('student.my_event_bookings_title') ?? 'Event Bookings' }}</h2>
                <span class="eduex-badge-count-pill">{{ $bookings->total() }}</span>
            </div>
            <p class="eduex-greeting-subtitle mb-0">{{ __('student.event_bookings_subtitle') ?? 'Manage your booked event tickets, schedules, and venue check-in details.' }}</p>
        </div>

        <div>
            <a href="{{ route('events.index') }}" class="eduex-browse-btn">
                <i class="hgi-stroke hgi-calendar-03 me-1"></i> {{ __('student.explore_events_btn') ?? 'Explore Events' }}
            </a>
        </div>
    </div>

    <!-- 3 KPI Stat Cards -->
    <div class="eduex-kpi-row-3 mb-4">
        <!-- Card 1: Total Bookings (Indigo Gradient) -->
        <div class="eduex-kpi-card kpi-card-indigo">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-ticket-02"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">Total Bookings</h6>
                    <span class="eduex-kpi-subtitle">All ticket reservations</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $bookings->total() }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-calendar-03"></i> {{ $bookings->total() }} {{ Str::plural('Event', $bookings->total()) }}
                </div>
            </div>
        </div>

        <!-- Card 2: Confirmed Passes (Mint Gradient) -->
        <div class="eduex-kpi-card kpi-card-mint">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">Confirmed Passes</h6>
                    <span class="eduex-kpi-subtitle">Ready for venue check-in</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $confirmedCount }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-checkmark-circle-02"></i> Verified Tickets
                </div>
            </div>
        </div>

        <!-- Card 3: Total Seats Reserved (Purple Gradient) -->
        <div class="eduex-kpi-card kpi-card-purple">
            <div class="eduex-kpi-top">
                <div class="eduex-kpi-icon-box">
                    <i class="hgi-stroke hgi-user-multiple-02"></i>
                </div>
                <div class="eduex-kpi-title-block">
                    <h6 class="eduex-kpi-title">Reserved Seats</h6>
                    <span class="eduex-kpi-subtitle">Attendee allocations</span>
                </div>
            </div>
            <div class="eduex-kpi-bottom">
                <div class="eduex-kpi-number">{{ $totalSeats }}</div>
                <div class="eduex-kpi-trend trend-positive">
                    <i class="hgi-stroke hgi-user"></i> {{ $totalSeats }} {{ Str::plural('Seat', $totalSeats) }}
                </div>
            </div>
        </div>
    </div>

    <!-- Event Bookings Table Section -->
    <div class="eduex-modern-table-card mb-4">
        @if ($bookings->isEmpty())
            <div class="text-center py-5 px-4">
                <div class="mb-3 d-inline-flex align-items-center justify-content-center" 
                     style="width: 56px; height: 56px; border-radius: 50%; background: var(--eduex-primary-light); color: var(--eduex-primary);">
                    <i class="hgi-stroke hgi-calendar-03" style="font-size: 28px;"></i>
                </div>
                <h5 style="font-weight: 700; color: #1e293b; font-size: 16px;" class="mb-1">
                    {{ __('student.no_events_title') ?? 'No Event Bookings Found' }}
                </h5>
                <p class="text-muted mb-3 mx-auto" style="max-width: 380px; font-size: 13.5px; line-height: 1.5;">
                    {{ __('student.no_events_desc') ?? 'You have not registered for any upcoming events or workshops yet.' }}
                </p>
                <a href="{{ route('events.index') }}" class="eduex-filter-btn px-4 d-inline-flex align-items-center gap-2">
                    <i class="hgi-stroke hgi-calendar-03"></i>
                    <span>{{ __('student.explore_events_btn') ?? 'Explore Events' }}</span>
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="eduex-modern-table align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">
                                {{ __('student.event_column') ?? 'Event' }}
                            </th>
                            <th>
                                {{ __('student.date_column') ?? 'Schedule' }}
                            </th>
                            <th>
                                {{ __('student.seats_column') ?? 'Seats' }}
                            </th>
                            <th>
                                {{ __('student.status_column') ?? 'Status' }}
                            </th>
                            <th>
                                {{ __('student.reference_column') ?? 'Reference' }}
                            </th>
                            <th class="pe-4 text-end">
                                {{ __('student.actions_column') ?? 'Ticket' }}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <!-- Event Title -->
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="eduex-table-icon-badge">
                                            <i class="hgi-stroke hgi-calendar-03"></i>
                                        </div>
                                        <div>
                                            <div class="eduex-table-title mb-0.5">
                                                @if($booking['has_event'] && $booking['event_slug'])
                                                    <a href="{{ route('events.show', $booking['event_slug']) }}" class="text-dark text-decoration-none eduex-link-hover">
                                                        {{ $booking['event_title'] }}
                                                    </a>
                                                @else
                                                    {{ $booking['event_title'] }}
                                                @endif
                                            </div>
                                            <div class="eduex-table-subtitle">
                                                <i class="hgi-stroke hgi-clock-01 me-1"></i> {{ __('student.booked_at_label') ?? 'Booked' }}: {{ $booking['booked_at_formatted'] }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Schedule -->
                                <td>
                                    @if ($booking['has_event'])
                                        <div class="eduex-date-main">{{ $booking['start_date_formatted'] ?? 'TBD' }}</div>
                                        <div class="eduex-date-sub">{{ $booking['start_time_formatted'] ?? 'TBD' }}</div>
                                    @else
                                        <span class="text-muted opacity-40 font-monospace">—</span>
                                    @endif
                                </td>

                                <!-- Seats -->
                                <td>
                                    <span class="d-inline-flex align-items-center gap-1.5 fw-bold text-dark font-inter" style="font-size: 13.5px;">
                                        <i class="hgi-stroke hgi-user-multiple-02 text-muted" style="font-size: 15px;"></i>
                                        <span>{{ $booking['seats'] }}</span>
                                    </span>
                                </td>

                                <!-- Status -->
                                <td>
                                    @if($booking['status'] === 'confirmed' || $booking['status'] === 'booked')
                                        <span class="eduex-status-badge status-completed">
                                            <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                                            <span>{{ $booking['status_label'] }}</span>
                                        </span>
                                    @elseif($booking['status'] === 'cancelled')
                                        <span class="eduex-status-badge status-failed">
                                            <i class="hgi-stroke hgi-cancel-circle"></i>
                                            <span>{{ $booking['status_label'] }}</span>
                                        </span>
                                    @else
                                        <span class="eduex-status-badge status-pending">
                                            <i class="hgi-stroke hgi-time-02"></i>
                                            <span>{{ $booking['status_label'] }}</span>
                                        </span>
                                    @endif
                                </td>

                                <!-- Reference -->
                                <td>
                                    <span class="eduex-txn-pill">
                                        {{ $booking['reference'] }}
                                    </span>
                                </td>

                                <!-- Action -->
                                <td class="pe-4 text-end">
                                    <a href="{{ $booking['ticket_url'] }}" class="eduex-btn-view-ticket" target="_blank">
                                        <i class="hgi-stroke hgi-ticket-02"></i>
                                        <span>{{ __('student.view_ticket_btn') ?? 'View Ticket' }}</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($bookings->hasPages())
                <div class="p-3 border-top d-flex justify-content-center" style="background: #fafbfc;">
                    {{ $bookings->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
