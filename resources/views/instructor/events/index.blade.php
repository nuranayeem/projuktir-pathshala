@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">{{ __('instructor.your_events') }}</h3>
            <p class="text-muted mb-0 small">{{ __('instructor.events_subtitle') }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('instructor.events.create') }}" class="eduex-filter-btn" style="border-radius: 30px; text-decoration: none;">
                <i class="hgi-stroke hgi-plus-sign"></i> <span>{{ __('instructor.create_event') }}</span>
            </a>
        </div>
    </div>

    <!-- Events Grid -->
    <div class="row g-4">
        @forelse($events as $event)
            <div class="col-xl-6 col-12">
                <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden h-100 d-flex flex-column" style="border: 1px solid #eef2f6 !important; transition: transform 0.2s ease, box-shadow 0.2s ease;">
                    <!-- Event Image & Badges -->
                    <div class="position-relative" style="height: 180px; background: #0f172a; overflow: hidden;">
                        <img src="{{ $event['image_url'] }}" alt="{{ $event['title'] }}" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.9;">
                        
                        <div class="position-absolute top-0 start-0 p-3">
                            <span class="badge rounded-pill bg-dark bg-opacity-75 text-white px-3 py-1 fw-semibold backdrop-blur" style="font-size: 11px;">
                                <i class="hgi-stroke hgi-calendar-03 me-1"></i> {{ $event['start_date_badge'] }}
                            </span>
                        </div>

                        <div class="position-absolute top-0 end-0 p-3">
                            <span class="badge rounded-pill {{ $event['status_badge'] === 'Published' ? 'bg-success text-white' : 'bg-warning text-dark' }} px-3 py-1 fw-bold" style="font-size: 11px;">
                                {{ $event['status_badge'] }}
                            </span>
                        </div>
                    </div>

                    <!-- Event Body -->
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center gap-3 text-muted small mb-2" style="font-size: 12px;">
                            <span><i class="hgi-stroke hgi-time-02 text-primary me-1"></i> {{ $event['start_time_label'] }}</span>
                            <span>•</span>
                            <span><i class="hgi-stroke hgi-user-multiple text-primary me-1"></i> {{ __('instructor.seats') }}: <strong>{{ $event['seats_label'] }}</strong></span>
                        </div>

                        <h4 class="fw-bold text-dark mb-2" style="font-size: 16px; line-height: 1.4;">
                            <a href="{{ route('events.show', $event['slug']) }}" target="_blank" class="text-dark text-decoration-none hover-primary">
                                {{ $event['title'] }}
                            </a>
                        </h4>

                        @if(!empty($event['summary']))
                            <p class="text-muted small mb-3 flex-grow-1" style="line-height: 1.5; font-size: 13px;">
                                {{ $event['summary'] }}
                            </p>
                        @endif

                        <!-- Booking Status Chips -->
                        <div class="p-2 px-3 rounded-3 mb-4" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                            <div class="row text-center g-2">
                                <div class="col-3 border-end">
                                    <span class="text-muted d-block" style="font-size: 10.5px;">{{ __('instructor.total') }}</span>
                                    <span class="fw-bold text-dark" style="font-size: 13px;">{{ $event['bookings_total'] }}</span>
                                </div>
                                <div class="col-3 border-end">
                                    <span class="text-muted d-block" style="font-size: 10.5px;">{{ __('instructor.confirmed') }}</span>
                                    <span class="fw-bold text-success" style="font-size: 13px;">{{ $event['bookings_confirmed'] }}</span>
                                </div>
                                <div class="col-3 border-end">
                                    <span class="text-muted d-block" style="font-size: 10.5px;">{{ __('instructor.remaining') }}</span>
                                    <span class="fw-bold text-primary" style="font-size: 13px;">{{ $event['remaining_label'] }}</span>
                                </div>
                                <div class="col-3">
                                    <span class="text-muted d-block" style="font-size: 10.5px;">Status</span>
                                    <span class="fw-bold {{ $event['status_chip_class'] }}" style="font-size: 13px;">{{ $event['status_chip_label'] }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Actions -->
                        <div class="d-flex gap-2 pt-2 border-top mt-auto">
                            <a href="{{ $event['builder_url'] }}" class="eduex-filter-btn flex-grow-1 text-center py-2 text-decoration-none" style="border-radius: 10px; font-size: 13px;">
                                <i class="hgi-stroke hgi-pencil-edit-02 me-1"></i> {{ __('instructor.builder') }}
                            </a>
                            <a href="{{ $event['bookings_url'] }}" class="eduex-reset-btn flex-grow-1 text-center py-2 text-decoration-none" style="border-radius: 10px; font-size: 13px;">
                                <i class="hgi-stroke hgi-user-multiple me-1"></i> {{ __('instructor.bookings') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-5 text-center" style="border: 1px solid #eef2f6 !important;">
                    <div class="empty-icon-circle mb-3 mx-auto" style="width: 60px; height: 60px; border-radius: 50%; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 26px;">
                        <i class="hgi-stroke hgi-calendar-03"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">{{ __('instructor.no_events_yet') }}</h5>
                    <p class="text-muted small mb-4" style="max-width: 400px; margin: 0 auto;">{{ __('instructor.create_first_event_desc') }}</p>
                    <div>
                        <a href="{{ route('instructor.events.create') }}" class="eduex-filter-btn px-4 py-2" style="border-radius: 30px; text-decoration: none;">
                            <i class="hgi-stroke hgi-plus-sign me-1"></i> {{ __('instructor.create_event') }}
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if($events->hasPages())
        <div class="mt-4 pt-3 border-top">
            {{ $events->links() }}
        </div>
    @endif
</div>
@endsection
