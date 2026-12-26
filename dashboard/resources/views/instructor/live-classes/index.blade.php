@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Header Area -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h3 class="eduex-greeting-title mb-0" style="font-size: 22px;">Live Classes</h3>
                <span class="badge rounded-pill px-2 py-1 fw-bold" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); font-size: 11px;">
                    {{ $liveClasses->count() }} {{ $liveClasses->count() === 1 ? 'Session' : 'Sessions' }}
                </span>
            </div>
            <p class="text-muted mb-0 small">Schedule, manage, and start live interactive sessions with your enrolled students.</p>
        </div>
        <div>
            <a href="{{ route('instructor.live-classes.create') }}" class="eduex-filter-btn" style="border-radius: 30px;">
                <i class="hgi-stroke hgi-video-01"></i> <span>Schedule Live Class</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4" style="background: #f0fdf4; color: #15803d; border-left: 4px solid #10b981 !important;">
            <i class="hgi-stroke hgi-checkmark-circle-01 me-2"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4" style="background: #fef2f2; color: #b91c1c; border-left: 4px solid #ef4444 !important;">
            <i class="hgi-stroke hgi-alert-circle me-2"></i> {{ session('error') }}
        </div>
    @endif

    <!-- Live Classes List Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4" style="border: 1px solid #eef2f6 !important;">
        @if ($liveClasses->count())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background: #f8fafc; border-bottom: 2px solid #edf2f7;">
                        <tr>
                            <th class="py-3 px-3 text-secondary small fw-bold">Course & Lesson</th>
                            <th class="py-3 px-3 text-secondary small fw-bold">Session Title & Platform</th>
                            <th class="py-3 px-3 text-secondary small fw-bold">Scheduled Time</th>
                            <th class="py-3 px-3 text-secondary small fw-bold">Duration</th>
                            <th class="py-3 px-3 text-secondary small fw-bold">Status</th>
                            <th class="py-3 px-3 text-secondary small fw-bold text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($liveClasses as $liveClass)
                            <tr>
                                <td class="py-3 px-3">
                                    <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $liveClass->course->title }}</div>
                                    <span class="text-muted small" style="font-size: 11px;">
                                        Lesson: {{ $liveClass->lesson ? $liveClass->lesson->title : 'Standalone Session' }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        @if($liveClass->isZoom())
                                            <span class="badge rounded-pill bg-primary-subtle text-primary px-2 py-0 fw-bold" style="font-size: 10px;">
                                                <i class="hgi-stroke hgi-video-01 me-1"></i> Zoom
                                            </span>
                                        @elseif($liveClass->isGoogleMeet())
                                            <span class="badge rounded-pill bg-danger-subtle text-danger px-2 py-0 fw-bold" style="font-size: 10px;">
                                                <i class="hgi-stroke hgi-user-multiple me-1"></i> Google Meet
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary px-2 py-0 fw-bold" style="font-size: 10px;">
                                                <i class="hgi-stroke hgi-link-01 me-1"></i> Custom Link
                                            </span>
                                        @endif
                                    </div>
                                    <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $liveClass->title }}</div>
                                    @if($liveClass->meeting_id)
                                        <div class="text-muted small" style="font-size: 11px;">
                                            ID: <code>{{ $liveClass->meeting_id }}</code>
                                            @if($liveClass->meeting_password)
                                                &bull; Pass: <code>{{ $liveClass->meeting_password }}</code>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-muted small">
                                    <i class="hgi-stroke hgi-calendar-03 me-1 text-primary"></i>
                                    {{ $liveClass->scheduled_at->format('M d, Y @ h:i A') }}
                                </td>
                                <td class="py-3 px-3">
                                    <span class="badge rounded-pill bg-light text-secondary px-2 py-1" style="font-size: 11px;">
                                        <i class="hgi-stroke hgi-clock-01 me-1"></i> {{ $liveClass->duration_minutes }} min
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    @if($liveClass->status === 'scheduled')
                                        <span class="badge rounded-pill bg-info-subtle text-info px-2 py-1 fw-bold" style="font-size: 11px;">Scheduled</span>
                                    @elseif($liveClass->status === 'live')
                                        <span class="badge rounded-pill bg-danger text-white px-2 py-1 fw-bold animate-pulse" style="font-size: 11px;">
                                            <i class="hgi-stroke hgi-video-01 me-1"></i> Live Now
                                        </span>
                                    @elseif($liveClass->status === 'completed')
                                        <span class="badge rounded-pill bg-success-subtle text-success px-2 py-1 fw-bold" style="font-size: 11px;">Completed</span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary px-2 py-1 fw-bold" style="font-size: 11px;">{{ ucfirst($liveClass->status) }}</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        @if($liveClass->status === 'scheduled' || $liveClass->status === 'live')
                                            @if($liveClass->host_url)
                                                <a href="{{ $liveClass->host_url }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-semibold" style="font-size: 11.5px;">
                                                    <i class="hgi-stroke hgi-video-01 me-1"></i> Start
                                                </a>
                                            @endif
                                        @endif

                                        <a href="{{ route('instructor.live-classes.edit', $liveClass->id) }}" class="btn btn-sm btn-light border rounded-pill px-2 py-1 text-primary" title="Edit Session">
                                            <i class="hgi-stroke hgi-pencil-edit-02"></i>
                                        </a>

                                        <form action="{{ route('instructor.live-classes.destroy', $liveClass->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this live class?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border rounded-circle text-danger p-1" style="width: 28px; height: 28px;" title="Delete">
                                                <i class="hgi-stroke hgi-delete-02"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(method_exists($liveClasses, 'links') && $liveClasses->hasPages())
                <div class="mt-4 pt-3 border-top">
                    {{ $liveClasses->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-5">
                <div class="empty-icon-circle mb-3 mx-auto" style="width: 56px; height: 56px; border-radius: 50%; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                    <i class="hgi-stroke hgi-video-01"></i>
                </div>
                <h5 class="fw-bold text-dark">No Live Classes Scheduled</h5>
                <p class="text-muted small mb-3">Host real-time interactive lectures, live Q&As, or workshops for your enrolled students.</p>
                <a href="{{ route('instructor.live-classes.create') }}" class="eduex-filter-btn" style="border-radius: 30px;">
                    <i class="hgi-stroke hgi-plus-sign"></i> <span>Schedule Your First Class</span>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
