@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <a href="{{ route('instructor.events.basic.edit', $event) }}" class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold small mb-2">
                <i class="hgi-stroke hgi-arrow-left-01"></i> Previous Step
            </a>
            <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">Schedule &amp; Pricing</h3>
            <p class="text-muted mb-0 small">Set when the event happens, duration, available seats, and ticket pricing.</p>
        </div>
    </div>

    <!-- Steps Wizard Navigation -->
    @include('instructor.events.builder.partials.steps', ['steps' => $steps])

    <!-- Form Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5" style="border: 1px solid #eef2f6 !important;">
        <form action="{{ route('instructor.events.schedule.update', $event) }}" method="POST" class="row g-4">
            @csrf
            @method('PUT')

            <div class="col-md-6">
                <label class="form-label small fw-bold text-secondary mb-1">Start Date <span class="text-danger">*</span></label>
                <input type="date" name="start_date" class="form-control eduex-form-input" style="border-radius: 10px;"
                    value="{{ old('start_date', optional($event->start_date)->toDateString()) }}" required>
                @error('start_date')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-secondary mb-1">End Date</label>
                <input type="date" name="end_date" class="form-control eduex-form-input" style="border-radius: 10px;"
                    value="{{ old('end_date', optional($event->end_date)->toDateString()) }}">
                @error('end_date')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-secondary mb-1">Start Time</label>
                <input type="time" name="start_time" class="form-control eduex-form-input" style="border-radius: 10px;"
                    value="{{ old('start_time', optional($event->start_time)->format('H:i')) }}">
                @error('start_time')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-secondary mb-1">End Time</label>
                <input type="time" name="end_time" class="form-control eduex-form-input" style="border-radius: 10px;"
                    value="{{ old('end_time', optional($event->end_time)->format('H:i')) }}">
                @error('end_time')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-secondary mb-1">Total Seats (Capacity)</label>
                <input type="number" name="total_seats" class="form-control eduex-form-input" style="border-radius: 10px;" min="1"
                    value="{{ old('total_seats', $event->total_seats) }}" placeholder="e.g. 50 (leave empty for unlimited)">
                @error('total_seats')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-secondary mb-1">Ticket Price ({{ currency_code() }})</label>
                <input type="number" step="0.01" min="0" name="price" class="form-control eduex-form-input" style="border-radius: 10px;"
                    value="{{ old('price', $event->price ?? 0) }}" placeholder="0.00 (enter 0 for Free)">
                @error('price')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-secondary mb-1">Contact Phone</label>
                <input type="text" name="contact_phone" class="form-control eduex-form-input" style="border-radius: 10px;"
                    value="{{ old('contact_phone', $event->contact_phone) }}" placeholder="+1 (555) 000-0000">
                @error('contact_phone')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-secondary mb-1">Contact Email</label>
                <input type="email" name="contact_email" class="form-control eduex-form-input" style="border-radius: 10px;"
                    value="{{ old('contact_email', $event->contact_email) }}" placeholder="event-support@domain.com">
                @error('contact_email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 d-flex justify-content-between align-items-center pt-3 border-top mt-4">
                <a href="{{ route('instructor.events.basic.edit', $event) }}" class="eduex-reset-btn" style="border-radius: 10px; text-decoration: none;">
                    <i class="hgi-stroke hgi-arrow-left-01 me-1"></i> Back
                </a>
                <button type="submit" class="eduex-filter-btn" style="border-radius: 10px;">
                    <span>Save &amp; Continue</span> <i class="hgi-stroke hgi-arrow-right-01 ms-1"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
