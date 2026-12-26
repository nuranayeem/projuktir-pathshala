<!-- Back Button -->
<div class="mb-4">
    <button class="forum-pill-btn" onclick="loadDiscussions()">
        <i class="hgi-stroke hgi-arrow-left-01"></i> <span>{{ __('student.back_to_forum') ?? 'Back to Forum' }}</span>
    </button>
</div>

<!-- Main Thread Card -->
<div class="forum-thread-detail-card">
    <!-- Author Info Header -->
    <div class="d-flex align-items-center gap-3 mb-3">
        <img src="{{ $discussion->user->profile_photo ? asset('storage/' . $discussion->user->profile_photo) : asset('assets/front/img/home-1/courses/client-01.png') }}" 
             alt="{{ $discussion->user->name }}" 
             class="forum-avatar" 
             style="width: 48px; height: 48px;">
        <div>
            <h6 class="mb-0 fw-bold text-dark" style="font-size: 15px;">{{ $discussion->user->name }}</h6>
            <span class="text-muted small" style="font-size: 11.5px;">{{ $discussion->created_at->format('M d, Y \a\t h:i A') }}</span>
        </div>
        
        <div class="ms-auto d-flex gap-2">
            @if ($discussion->is_pinned)
                <span class="forum-badge-pinned">
                    <i class="hgi-stroke hgi-pin"></i> Pinned
                </span>
            @endif
            @if ($discussion->is_announcement)
                <span class="forum-badge-announcement">
                    <i class="hgi-stroke hgi-notification-01"></i> Announcement
                </span>
            @endif
        </div>
    </div>
    
    <!-- Thread Title & Content -->
    <h3 class="fw-bold mb-3" style="font-size: 20px; color: #1e1b4b; line-height: 1.4;">{{ $discussion->title }}</h3>
    <div class="forum-thread-body">
        {!! $discussion->content !!}
    </div>

    <!-- Thread Footer Actions -->
    <div class="forum-meta-wrap">
        <div class="d-flex align-items-center gap-3">
            <button class="forum-btn-like {{ $discussion->is_liked ? 'liked' : '' }}" onclick="toggleLike({{ $discussion->id }}, event)" title="Like this discussion">
                <i class="hgi-stroke hgi-thumbs-up"></i> 
                <span class="like-count">{{ $discussion->likes_count }}</span>
            </button>
            <span class="forum-replies-count-btn" style="cursor: default;">
                <i class="hgi-stroke hgi-bubble-chat"></i> {{ count($discussion->replies) }} {{ __('student.replies') ?? 'Replies' }}
            </span>
        </div>

        @if ($discussion->user_id === auth()->id() || auth()->user()->isInstructor() || auth()->user()->isAdmin())
            <button class="forum-btn-delete" onclick="deleteDiscussion({{ $discussion->id }}, event)" title="Delete discussion">
                <i class="hgi-stroke hgi-delete-02"></i>
            </button>
        @endif
    </div>
</div>

<!-- Replies Section Header -->
<div class="d-flex align-items-center gap-2 mb-3">
    <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 16px;">
        <i class="hgi-stroke hgi-bubble-chat"></i>
    </div>
    <h5 class="mb-0 fw-bold text-dark" style="font-size: 16px;">
        {{ __('student.replies') ?? 'Replies' }} <span class="badge rounded-pill px-2 py-1 ms-1" style="background: #f1f5f9; color: #64748b; font-size: 12px;">{{ count($discussion->replies) }}</span>
    </h5>
</div>

<!-- List of Replies -->
<div class="replies-wrapper mb-4">
    @if ($discussion->replies->isEmpty())
        <div class="card border-0 shadow-sm text-center py-5 rounded-4 bg-white" style="border: 1px solid #eef2f6 !important;">
            <div class="card-body">
                <p class="text-muted mb-0 small">No replies yet. Be the first to reply to this discussion!</p>
            </div>
        </div>
    @else
        @foreach ($discussion->replies as $reply)
            @php 
                $isModeratorReply = $reply->user->isInstructor() || $reply->user->isAdmin();
            @endphp
            <div class="forum-reply-item {{ $isModeratorReply ? 'moderator-reply' : '' }}">
                <div class="d-flex align-items-start gap-3">
                    <img src="{{ $reply->user->profile_photo ? asset('storage/' . $reply->user->profile_photo) : asset('assets/front/img/home-1/courses/client-01.png') }}" 
                         alt="{{ $reply->user->name }}" 
                         class="forum-avatar" 
                         style="width: 38px; height: 38px;">
                    
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="fw-bold text-dark" style="font-size: 13.5px;">{{ $reply->user->name }}</span>
                            @if ($isModeratorReply)
                                <span class="forum-role-badge">{{ $reply->user->isInstructor() ? 'Instructor' : 'Staff' }}</span>
                            @endif
                            <span class="text-muted ms-auto small" style="font-size: 11px;">{{ $reply->created_at->diffForHumans() }}</span>
                        </div>
                        
                        <div class="text-secondary mb-3" style="font-size: 13px; line-height: 1.55; white-space: pre-line;">
                            {!! $reply->content !!}
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <button class="forum-btn-like {{ $reply->is_liked ? 'liked' : '' }}" onclick="toggleReplyLike({{ $reply->id }}, event)" title="Like this reply">
                                <i class="hgi-stroke hgi-thumbs-up"></i>
                                <span class="like-count">{{ $reply->likes_count }}</span>
                            </button>

                            @if ($reply->user_id === auth()->id() || auth()->user()->isInstructor() || auth()->user()->isAdmin())
                                <button class="forum-btn-delete" onclick="deleteReply({{ $discussion->id }}, {{ $reply->id }}, event)" title="Delete reply">
                                    <i class="hgi-stroke hgi-delete-02"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

<!-- Post a Reply Form -->
<div class="forum-reply-composer">
    <div class="d-flex align-items-center gap-2 mb-3">
        <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 16px;">
            <i class="hgi-stroke hgi-sent"></i>
        </div>
        <h6 class="mb-0 fw-bold text-dark" style="font-size: 15px;">{{ __('student.write_reply') ?? 'Post a Reply' }}</h6>
    </div>
    <form id="new-reply-form" onsubmit="submitReply(event, {{ $discussion->id }})">
        @csrf
        <div class="mb-3">
            <textarea class="form-control eduex-form-input" id="reply-content" name="content" rows="4" required placeholder="Type your reply here..." style="height: auto; border-radius: 12px;"></textarea>
        </div>
        <button type="submit" class="eduex-filter-btn" style="border-radius: 30px;">
            <i class="hgi-stroke hgi-sent"></i> <span>{{ __('student.submit_reply') ?? 'Post Reply' }}</span>
        </button>
    </form>
</div>

