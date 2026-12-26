<div class="lesson-content eduex-lesson-player-wrap">
    <div class="mhq-courses-details-area">
        <div class="mhq-courses-details-wrapper">
            <div class="mhq-left-content">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="assignment-header-badge">
                        <i class="hgi-stroke hgi-play-circle"></i> {{ __('student.lesson') ?? 'Lesson' }}
                    </span>
                    @if ($lesson->is_live)
                        <span class="badge bg-danger rounded-pill px-3 py-1" style="font-size: 11px;">
                            <i class="hgi hgi-stroke hgi-rounded hgi-live-streaming-03 me-1"></i> {{ __('frontend.live') }}
                        </span>
                    @endif
                </div>

                <h3 class="mb-3" style="font-size: 22px; font-weight: 800; color: #1e1b4b;">
                    {{ $lesson->title }}
                </h3>

                {{-- Live Class Banner (when lesson is linked to a live class) --}}
                @if ($videoData && ($videoData['is_live'] ?? false) && $videoData['live_class'])
                    @php $lc = $videoData['live_class']; @endphp

                    @if ($lc['status'] === 'live')
                        {{-- Currently Live --}}
                        <div class="p-4 rounded-4 mb-4 text-white position-relative overflow-hidden"
                            style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); box-shadow: 0 8px 24px rgba(239, 68, 68, 0.25);">
                            <div style="position: absolute; top: -20px; right: -20px; width: 120px; height: 120px; border-radius: 50%; background: rgba(255,255,255,0.1);"></div>
                            <div class="position-relative" style="z-index: 1;">
                                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-danger fw-bold small">
                                        <span style="width: 8px; height: 8px; border-radius: 50%; background: #ef4444; animation: livePulse 1.5s infinite;"></span>
                                        Live Now
                                    </span>
                                    @if (!empty($lc['meeting_provider']))
                                        <span class="px-3 py-1 rounded-pill small fw-bold" style="background: rgba(0,0,0,0.25);">
                                            {{ $lc['meeting_provider'] === 'zoom' ? 'Zoom' : ($lc['meeting_provider'] === 'google_meet' ? 'Google Meet' : 'Live') }}
                                        </span>
                                    @endif
                                </div>
                                <h4 class="fw-bold text-white mb-2" style="font-size: 20px;">{{ $lc['title'] }}</h4>
                                <p class="mb-3 opacity-90 small">
                                    This session is currently live. Click below to join.
                                    @if ($lc['duration_minutes'])
                                        <span class="mx-2">•</span> Duration: {{ $lc['duration_minutes'] }} min
                                    @endif
                                </p>
                                @if (!empty($lc['meeting_id']) || !empty($lc['meeting_password']))
                                    <div class="p-2 px-3 rounded-3 mb-3 d-inline-flex gap-3 small" style="background: rgba(0,0,0,0.2);">
                                        @if (!empty($lc['meeting_id']))
                                            <span><strong>Meeting ID:</strong> {{ $lc['meeting_id'] }}</span>
                                        @endif
                                        @if (!empty($lc['meeting_password']))
                                            <span><strong>Passcode:</strong> {{ $lc['meeting_password'] }}</span>
                                        @endif
                                    </div>
                                    <br>
                                @endif
                                <a href="{{ route('student.live-classes.join', $lc['id']) }}" target="_blank" rel="noopener"
                                   class="btn btn-light rounded-pill px-4 py-2 fw-bold text-danger d-inline-flex align-items-center gap-2"
                                   style="box-shadow: 0 4px 15px rgba(0,0,0,0.15);">
                                    <i class="hgi-stroke hgi-video-01"></i> Join Live Session
                                </a>
                            </div>
                        </div>
                        <style>@keyframes livePulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }</style>

                    @elseif ($lc['status'] === 'scheduled')
                        {{-- Scheduled / Upcoming --}}
                        <div class="p-4 rounded-4 mb-4 text-white position-relative overflow-hidden"
                            style="background: var(--eduex-primary); box-shadow: 0 8px 24px rgba(var(--eduex-primary-rgb), 0.25);">
                            <div style="position: absolute; top: -20px; right: -20px; width: 120px; height: 120px; border-radius: 50%; background: rgba(255,255,255,0.1);"></div>
                            <div class="position-relative" style="z-index: 1;">
                                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                                    <span class="px-3 py-1 rounded-pill small fw-bold" style="background: rgba(255,255,255,0.2);">
                                        <i class="hgi-stroke hgi-time-02 me-1"></i> Scheduled Live Class
                                    </span>
                                    @if (!empty($lc['meeting_provider']))
                                        <span class="px-3 py-1 rounded-pill small fw-bold" style="background: rgba(0,0,0,0.2);">
                                            {{ $lc['meeting_provider'] === 'zoom' ? 'Zoom' : ($lc['meeting_provider'] === 'google_meet' ? 'Google Meet' : 'Live') }}
                                        </span>
                                    @endif
                                </div>
                                <h4 class="fw-bold text-white mb-2" style="font-size: 20px;">{{ $lc['title'] }}</h4>
                                <p class="mb-3 opacity-90 small">
                                    <i class="hgi-stroke hgi-calendar-03 me-1"></i> {{ $lc['scheduled_at_formatted'] }}
                                    @if ($lc['duration_minutes'])
                                        <span class="mx-2">•</span>
                                        <i class="hgi-stroke hgi-time-02 me-1"></i> {{ $lc['duration_minutes'] }} min
                                    @endif
                                </p>
                                @if (!empty($lc['meeting_id']) || !empty($lc['meeting_password']))
                                    <div class="p-2 px-3 rounded-3 mb-3 d-inline-flex gap-3 small" style="background: rgba(255,255,255,0.15);">
                                        @if (!empty($lc['meeting_id']))
                                            <span><strong>Meeting ID:</strong> {{ $lc['meeting_id'] }}</span>
                                        @endif
                                        @if (!empty($lc['meeting_password']))
                                            <span><strong>Passcode:</strong> {{ $lc['meeting_password'] }}</span>
                                        @endif
                                    </div>
                                    <br>
                                @endif
                                <div class="d-flex align-items-center gap-3 flex-wrap">
                                    @if ($lc['minutes_until'] <= 30 && $lc['minutes_until'] > 0)
                                        <a href="{{ route('student.live-classes.join', $lc['id']) }}" target="_blank" rel="noopener"
                                           class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary d-inline-flex align-items-center gap-2">
                                            <i class="hgi-stroke hgi-video-01"></i> Join Early
                                        </a>
                                    @endif
                                    <div class="p-2 px-3 rounded-3 text-center" style="background: rgba(255,255,255,0.15);">
                                        <div class="text-uppercase small opacity-75" style="font-size: 10px; letter-spacing: 0.5px;">Starts in</div>
                                        <div class="fw-bold" style="font-size: 16px;">
                                            @if ($lc['minutes_until'] > 1440)
                                                {{ floor($lc['minutes_until'] / 1440) }}d {{ floor(($lc['minutes_until'] % 1440) / 60) }}h
                                            @elseif ($lc['minutes_until'] > 60)
                                                {{ floor($lc['minutes_until'] / 60) }}h {{ $lc['minutes_until'] % 60 }}m
                                            @elseif ($lc['minutes_until'] > 0)
                                                {{ $lc['minutes_until'] }}m
                                            @else
                                                Starting soon...
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @elseif ($lc['status'] === 'ended')
                        {{-- Ended – show recording if available, otherwise info banner --}}
                        @if ($videoData['url'])
                            <div class="p-3 rounded-3 mb-3 d-flex align-items-center gap-2" style="background: var(--eduex-primary-light); border: 1px solid var(--eduex-primary-border); color: var(--eduex-primary);">
                                <i class="hgi-stroke hgi-video-01"></i>
                                <span class="small"><strong>Live session ended.</strong> Watch the recorded video below.</span>
                            </div>
                        @else
                            <div class="p-4 rounded-4 text-center mb-4 bg-light border">
                                <i class="hgi-stroke hgi-video-off text-muted mb-2" style="font-size: 32px;"></i>
                                <p class="text-muted small mb-0">This live session has ended. No recording is available.</p>
                            </div>
                        @endif

                    @elseif ($lc['status'] === 'cancelled')
                        <div class="p-3 rounded-3 mb-3 d-flex align-items-center gap-2 bg-danger-subtle text-danger border border-danger-subtle">
                            <i class="hgi-stroke hgi-cancel-circle"></i>
                            <span class="small fw-semibold">This live class has been cancelled.</span>
                        </div>
                    @endif

                    {{-- Only render video player if ended + has recording --}}
                    @if ($lc['status'] === 'ended' && $videoData['url'])
                        @if ($videoData['type'] === 'url' && $videoData['is_youtube'])
                            <div id="video-player-container" class="rounded-4 overflow-hidden mb-4 border" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                                <iframe width="100%" height="500" src="{{ $videoData['embed_url'] }}" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen class="video-iframe"></iframe>
                            </div>
                        @elseif($videoData['type'] === 'url' && $videoData['is_vimeo'])
                            <div id="video-player-container" class="rounded-4 overflow-hidden mb-4 border" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                                <iframe src="{{ $videoData['embed_url'] }}" width="100%" height="500" frameborder="0"
                                    allow="autoplay; fullscreen; picture-in-picture" allowfullscreen
                                    class="video-iframe"></iframe>
                            </div>
                        @else
                            <div id="video-player-container" class="rounded-4 overflow-hidden mb-4 border" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                                <video id="lesson-video-player" class="video-js vjs-default-skin" controls preload="auto"
                                    data-setup='{}'>
                                    <source src="{{ $videoData['url'] }}" type="video/mp4">
                                </video>
                            </div>
                        @endif
                    @endif

                @else
                    {{-- Normal (non-live) lesson video --}}
                    @if ($videoData && $videoData['type'] === 'url' && $videoData['url'])
                        @if ($videoData['is_youtube'])
                            <div id="video-player-container" class="rounded-4 overflow-hidden mb-4 border" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                                <iframe width="100%" height="500" src="{{ $videoData['embed_url'] }}" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen class="video-iframe"></iframe>
                            </div>
                        @elseif($videoData['is_vimeo'])
                            <div id="video-player-container" class="rounded-4 overflow-hidden mb-4 border" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                                <iframe src="{{ $videoData['embed_url'] }}" width="100%" height="500" frameborder="0"
                                    allow="autoplay; fullscreen; picture-in-picture" allowfullscreen
                                    class="video-iframe"></iframe>
                            </div>
                        @else
                            <div id="video-player-container" class="rounded-4 overflow-hidden mb-4 border" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                                <video id="lesson-video-player" class="video-js vjs-default-skin" controls preload="auto"
                                    data-setup='{}'>
                                    <source src="{{ $videoData['url'] }}" type="video/mp4">
                                </video>
                            </div>
                        @endif
                    @elseif($videoData && $videoData['type'] === 'upload' && $videoData['url'])
                        <div id="video-player-container" class="rounded-4 overflow-hidden mb-4 border" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                            <video id="lesson-video-player" class="video-js vjs-default-skin" controls preload="auto"
                                data-setup='{}'>
                                <source src="{{ $videoData['url'] }}" type="video/mp4">
                            </video>
                        </div>
                    @endif
                @endif

                @if ($lesson->description)
                    <div class="description-content mt-4 p-4 rounded-4 bg-white border" style="box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
                        <h4 class="mb-3 fw-bold text-dark" style="font-size: 16px;">
                            <i class="hgi-stroke hgi-document-text text-primary me-2"></i>{{ __('student.description') }}
                        </h4>
                        <div class="lesson-description-content text-secondary" style="font-size: 14px; line-height: 1.6;">
                            {!! $lesson->description !!}
                        </div>
                    </div>
                @endif

                <div class="lesson-actions mt-4 d-flex justify-content-end">
                    <button id="mark-complete-btn" class="eduex-filter-btn px-4 py-2" data-lesson-id="{{ $lesson->id }}"
                        data-course-id="{{ $lesson->topic->course_id }}"
                        style="border-radius: 30px;"
                        {{ $progress && $progress->is_completed ? 'disabled style="opacity: 0.7; cursor: not-allowed; border-radius: 30px; background: #059669;"' : '' }}>
                        @if ($progress && $progress->is_completed)
                            <span>{{ __('student.completed_status') }}</span> <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                        @else
                            <span>{{ __('student.mark_as_complete') }}</span> <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                        @endif
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
