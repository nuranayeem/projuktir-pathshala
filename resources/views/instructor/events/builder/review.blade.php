@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <a href="{{ route('instructor.events.speakers.edit', $event) }}" class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold small mb-2">
                <i class="hgi-stroke hgi-arrow-left-01"></i> Previous Step
            </a>
            <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">Review &amp; Publish</h3>
            <p class="text-muted mb-0 small">Double-check all event parameters before launching and making it visible to students.</p>
        </div>
        @if ($event->slug)
            <div class="d-flex gap-2">
                <a href="{{ route('events.show', $event->slug) }}" target="_blank" class="eduex-reset-btn" style="border-radius: 30px; text-decoration: none;">
                    <i class="hgi-stroke hgi-eye"></i> <span>Live Preview</span>
                </a>
            </div>
        @endif
    </div>

    <!-- Steps Wizard Navigation -->
    @include('instructor.events.builder.partials.steps', ['steps' => $steps])

    <div class="row g-4">
        <!-- Main Event Summary (Left 8 Cols) -->
        <div class="col-lg-8">
            <!-- Event Overview Card -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4" style="border: 1px solid #eef2f6 !important;">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <h5 class="fw-bold text-dark mb-0" style="font-size: 16px;">
                        <i class="hgi-stroke hgi-information-circle text-primary me-1"></i> Event Overview
                    </h5>
                    <a href="{{ route('instructor.events.basic.edit', $event) }}" class="text-muted small fw-semibold text-decoration-none">
                        <i class="hgi-stroke hgi-pencil-edit-02 me-1"></i> Edit
                    </a>
                </div>
                <h3 class="fw-bold text-dark mb-2" style="font-size: 19px;">{{ $event->title }}</h3>
                @if ($event->summary)
                    <p class="text-muted small mb-3" style="line-height: 1.6; font-size: 13.5px;">{{ $event->summary }}</p>
                @endif
                @if ($event->description)
                    <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9; font-size: 13px; line-height: 1.6; color: #475569;">
                        {!! nl2br(e($event->description)) !!}
                    </div>
                @endif
            </div>

            <!-- Schedule & Location Card -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4" style="border: 1px solid #eef2f6 !important;">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <h5 class="fw-bold text-dark mb-0" style="font-size: 16px;">
                        <i class="hgi-stroke hgi-calendar-03 text-primary me-1"></i> Schedule &amp; Venue
                    </h5>
                    <a href="{{ route('instructor.events.schedule.edit', $event) }}" class="text-muted small fw-semibold text-decoration-none">
                        <i class="hgi-stroke hgi-pencil-edit-02 me-1"></i> Edit
                    </a>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                            <span class="text-muted small d-block mb-1">Dates</span>
                            <div class="fw-bold text-dark" style="font-size: 13.5px;">
                                <i class="hgi-stroke hgi-calendar-02 text-primary me-1"></i>
                                {{ optional($event->start_date)->format('M d, Y') ?? 'TBD' }}
                                @if ($event->end_date && !$event->end_date->isSameDay($event->start_date))
                                    – {{ $event->end_date->format('M d, Y') }}
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                            <span class="text-muted small d-block mb-1">Time</span>
                            <div class="fw-bold text-dark" style="font-size: 13.5px;">
                                <i class="hgi-stroke hgi-time-02 text-primary me-1"></i>
                                {{ $event->start_time ?? 'TBD' }}
                                @if ($event->end_time)
                                    – {{ $event->end_time }}
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                            <span class="text-muted small d-block mb-1">Venue</span>
                            <div class="fw-bold text-dark" style="font-size: 13.5px;">
                                <i class="hgi-stroke hgi-location-01 text-primary me-1"></i>
                                {{ $event->location ?? 'Online / TBD' }}
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                            <span class="text-muted small d-block mb-1">Ticket Price & Capacity</span>
                            <div class="fw-bold text-success" style="font-size: 13.5px;">
                                {{ ($event->price ?? 0) > 0 ? currency_format($event->price ?? 0) : 'Free' }}
                                <span class="text-muted fw-normal small">({{ $event->total_seats ? $event->total_seats . ' seats' : 'Unlimited' }})</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Highlights Card -->
            @if ($event->highlights->isNotEmpty())
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4" style="border: 1px solid #eef2f6 !important;">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <h5 class="fw-bold text-dark mb-0" style="font-size: 16px;">
                            <i class="hgi-stroke hgi-star text-primary me-1"></i> Highlights ({{ $event->highlights->count() }})
                        </h5>
                        <a href="{{ route('instructor.events.highlights.edit', $event) }}" class="text-muted small fw-semibold text-decoration-none">
                            <i class="hgi-stroke hgi-pencil-edit-02 me-1"></i> Edit
                        </a>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        @foreach ($event->highlights as $highlight)
                            <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 13.5px;">{{ $highlight->title }}</h6>
                                @if($highlight->description)
                                    <p class="text-muted small mb-0" style="line-height: 1.5;">{{ $highlight->description }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Speakers Card -->
            @if ($event->speakers->isNotEmpty())
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4" style="border: 1px solid #eef2f6 !important;">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <h5 class="fw-bold text-dark mb-0" style="font-size: 16px;">
                            <i class="hgi-stroke hgi-user-multiple text-primary me-1"></i> Featured Speakers ({{ $event->speakers->count() }})
                        </h5>
                        <a href="{{ route('instructor.events.speakers.edit', $event) }}" class="text-muted small fw-semibold text-decoration-none">
                            <i class="hgi-stroke hgi-pencil-edit-02 me-1"></i> Edit
                        </a>
                    </div>
                    <div class="row g-3">
                        @foreach ($event->speakers as $speaker)
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 h-100 d-flex gap-3" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                                    <div class="flex-shrink-0" style="width: 44px; height: 44px; border-radius: 50%; overflow: hidden; background: #e2e8f0; display: flex; align-items: center; justify-content: center;">
                                        @if($speaker->image_path)
                                            <img src="{{ asset('storage/' . $speaker->image_path) }}" alt="{{ $speaker->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <i class="hgi-stroke hgi-user text-muted" style="font-size: 20px;"></i>
                                        @endif
                                    </div>
                                    <div class="overflow-hidden">
                                        <h6 class="fw-bold text-dark mb-0 text-truncate" style="font-size: 13.5px;">{{ $speaker->name }}</h6>
                                        <span class="text-muted small d-block mb-1 text-truncate" style="font-size: 11.5px;">{{ $speaker->title ?: 'Speaker' }}</span>
                                        @if($speaker->bio)
                                            <p class="text-muted small mb-0" style="font-size: 11.5px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                                {{ $speaker->bio }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar / Publishing Control (Right 4 Cols) -->
        <div class="col-lg-4">
            <!-- Thumbnail Card -->
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4" style="border: 1px solid #eef2f6 !important;">
                @if ($event->featured_image)
                    <img src="{{ asset('storage/' . $event->featured_image) }}" alt="{{ $event->title }}" style="width: 100%; height: 180px; object-fit: cover;">
                @else
                    <div style="height: 140px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                        <i class="hgi-stroke hgi-image-01" style="font-size: 36px;"></i>
                    </div>
                @endif
            </div>

            <!-- Publish Settings Card -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4" style="border: 1px solid #eef2f6 !important;">
                <h5 class="fw-bold text-dark mb-2" style="font-size: 16px;">
                    <i class="hgi-stroke hgi-rocket text-primary me-1"></i> Publish Status
                </h5>
                <p class="text-muted small mb-4" style="font-size: 12.5px;">
                    Set your event status. Published events appear immediately in student event discovery.
                </p>

                <form action="{{ route('instructor.events.review.publish', $event) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="d-flex flex-column gap-2 mb-4">
                        <label class="d-flex align-items-center gap-3 p-3 rounded-3 border cursor-pointer {{ !$event->is_published ? 'bg-warning-subtle border-warning' : 'bg-white' }}">
                            <input class="form-check-input mt-0" type="radio" name="is_published" id="statusDraft" value="0" @checked(!$event->is_published)>
                            <div>
                                <span class="fw-bold d-block text-dark" style="font-size: 13.5px;">Draft</span>
                                <span class="text-muted small" style="font-size: 11px;">Hidden from public directory</span>
                            </div>
                        </label>

                        <label class="d-flex align-items-center gap-3 p-3 rounded-3 border cursor-pointer {{ $event->is_published ? 'bg-success-subtle border-success' : 'bg-white' }}">
                            <input class="form-check-input mt-0" type="radio" name="is_published" id="statusPublished" value="1" @checked($event->is_published)>
                            <div>
                                <span class="fw-bold d-block text-dark" style="font-size: 13.5px;">Published (Live)</span>
                                <span class="text-muted small" style="font-size: 11px;">Visible and open for bookings</span>
                            </div>
                        </label>
                    </div>

                    @error('is_published')
                        <div class="text-danger small mb-3">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="eduex-filter-btn w-100 py-2" style="border-radius: 10px;">
                        <i class="hgi-stroke hgi-sent me-1"></i> {{ $event->is_published ? 'Update Status' : 'Publish Event Now' }}
                    </button>
                </form>
            </div>

            <!-- Hosts Card -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4" style="border: 1px solid #eef2f6 !important;">
                <h5 class="fw-bold text-dark mb-3" style="font-size: 16px;">
                    <i class="hgi-stroke hgi-user-multiple text-primary me-1"></i> Instructors & Hosts
                </h5>
                <div class="d-flex flex-column gap-2">
                    @foreach ($event->instructors as $instructor)
                        <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width: 30px; height: 30px; border-radius: 50%; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 11px;">
                                    {{ strtoupper(substr($instructor->name, 0, 1)) }}
                                </div>
                                <span class="text-dark fw-semibold small">{{ $instructor->name }}</span>
                            </div>
                            @if ($instructor->id === auth()->id())
                                <span class="badge rounded-pill bg-light text-secondary border px-2 py-1" style="font-size: 10.5px;">You</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
