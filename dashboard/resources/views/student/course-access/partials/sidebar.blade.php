<!-- Search Bar -->
<div class="sidebar-search">
    <div class="search-input-wrapper">
        <input type="text" id="search-input" class="search-input" placeholder="{{ __('student.search_course_content') }}">
        <button type="button" class="search-icon-btn" aria-label="Search">
            <i class="hgi-stroke hgi-search-01"></i>
        </button>
    </div>
    <div id="search-results" class="search-results" style="display: none;"></div>
</div>

<!-- Course Curriculum -->
<div class="course-curriculum">
    @foreach ($topicsData as $topicData)
        <div class="chapter-section">
            <div class="chapter-header" data-chapter="{{ $topicData['index'] + 1 }}">
                <div class="chapter-header-left">
                    <i class="fas fa-chevron-down chapter-toggle-icon"></i>
                    <span class="chapter-number">{{ __('student.topic') }} {{ $topicData['index'] + 1 }}</span>
                    <span class="chapter-title">{{ $topicData['topic']->title }}</span>
                </div>
                <span class="chapter-progress">{{ $topicData['progress']['completed_items'] }}/{{ $topicData['progress']['total_items'] }}</span>
            </div>
            <div class="chapter-content">
                @foreach ($topicData['items'] as $item)
                    <div class="curriculum-item {{ $item['type'] }}-item {{ $item['is_active'] ? 'active' : '' }} {{ !$item['is_accessible'] ? 'locked' : '' }}"
                        data-item-id="{{ $item['id'] }}" data-item-type="{{ $item['type'] }}"
                        data-course-id="{{ $course->id }}"
                        data-accessible="{{ $item['is_accessible'] ? '1' : '0' }}">
                        <div class="curriculum-item-icon">
                            @if (!$item['is_accessible'])
                                <i class="hgi-stroke hgi-lock"></i>
                            @elseif($item['type'] === 'lesson' && ($item['is_live'] ?? false) && ($item['live_status'] ?? null) === 'live')
                                <span style="display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px;">
                                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #ef4444; animation: liveDot 1.5s infinite;"></span>
                                </span>
                            @elseif($item['type'] === 'lesson' && ($item['is_live'] ?? false))
                                <i class="hgi-stroke hgi-rounded hgi-live-streaming-03"></i>
                            @elseif($item['type'] === 'lesson')
                                <i class="hgi-stroke hgi-play"></i>
                            @elseif($item['type'] === 'quiz')
                                <i class="hgi-stroke hgi-help-circle"></i>
                            @else
                                <i class="hgi-stroke hgi-clipboard-check"></i>
                            @endif
                        </div>
                        <div class="curriculum-item-content">
                            <span class="curriculum-item-title">{{ $item['title'] }}</span>
                            @if ($item['duration_formatted'])
                                <span class="curriculum-item-duration">{{ $item['duration_formatted'] }}</span>
                            @endif
                        </div>
                        <div class="curriculum-item-status">
                            @if ($item['is_completed'])
                                <i class="hgi-stroke hgi-checkmark-circle-02 status-completed" style="font-size: 18px; color: #059669;"></i>
                            @elseif(!$item['is_accessible'])
                                <i class="hgi-stroke hgi-lock status-locked" style="font-size: 14px;"></i>
                            @else
                                <div class="status-circle"></div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
<style>
    @keyframes liveDot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.4; transform: scale(0.8); }
    }
</style>
