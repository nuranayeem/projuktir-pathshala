<div class="community-question-card">
    <!-- Header: User & Status Badge -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-2">
        <div class="d-flex align-items-center gap-2">
            <div class="community-user-avatar">
                @if($question->user->profile_photo)
                    <img src="{{ asset('storage/' . $question->user->profile_photo) }}" alt="{{ $question->user->name }}">
                @else
                    {{ strtoupper(substr($question->user->name, 0, 1)) }}
                @endif
            </div>
            <div class="d-flex align-items-center flex-wrap gap-1">
                <span class="community-author-name">{{ $question->user->name }}</span>
                <span class="text-muted" style="font-size: 11px;">•</span>
                <span class="community-post-time">{{ $question->created_at->diffForHumans() }}</span>
            </div>
        </div>

        <div>
            @if($question->answers_count > 0)
                <span class="community-status-badge badge-answered">
                    <i class="hgi-stroke hgi-checkmark-circle-02"></i> {{ $question->answers_count }} {{ Str::plural('Answer', $question->answers_count) }}
                </span>
            @else
                <span class="community-status-badge badge-unanswered">
                    <i class="hgi-stroke hgi-help-circle"></i> {{ __('student.unanswered') }}
                </span>
            @endif
        </div>
    </div>

    <!-- Question Title -->
    <h4 class="community-card-title mb-2">
        <a href="{{ route('student.community.show', $question->id) }}">
            {{ $question->title }}
        </a>
    </h4>

    <!-- Snippet -->
    @if(!empty(trim($question->description)))
        <p class="community-card-desc mb-3">
            {{ strip_tags($question->description) }}
        </p>
    @endif

    <!-- Footer: Tags & Metrics -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 pt-2">
        <div class="d-flex flex-wrap align-items-center gap-1">
            @if($question->tags && count($question->tags) > 0)
                @foreach($question->tags as $tag)
                    <span class="community-tag-chip">#{{ $tag }}</span>
                @endforeach
            @endif
        </div>

        <div class="d-flex align-items-center gap-3 ms-auto ms-sm-0">
            <div class="community-meta-stats">
                <span>
                    <i class="hgi-stroke hgi-view"></i> {{ $question->views }} {{ __('student.views') }}
                </span>
                <span>
                    <i class="hgi-stroke hgi-thumbs-up"></i> {{ $question->votes_sum_vote ?? 0 }} {{ __('student.votes') }}
                </span>
            </div>
            <a href="{{ route('student.community.show', $question->id) }}" class="community-join-btn">
                <span>Join Discussion</span>
                <i class="hgi-stroke hgi-arrow-right-01"></i>
            </a>
        </div>
    </div>
</div>