@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Back Link -->
    <div class="mb-3">
        <a href="{{ route('instructor.discussions.index') }}" 
           class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold font-inter" 
           style="font-size: 13px; transition: color 0.15s ease;"
           onmouseover="this.style.color='var(--eduex-primary, #635bff)'" 
           onmouseout="this.style.color='#64748b'">
            <i class="hgi-stroke hgi-arrow-left-01" style="font-size: 16px;"></i>
            <span>Back to Discussions</span>
        </a>
    </div>

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="eduex-greeting-title mb-1" style="font-size: 22px;">{{ Str::limit($discussion->title, 60) }}</h2>
            <div class="d-flex align-items-center gap-2 text-muted small flex-wrap">
                <span>Course:</span>
                <span class="badge bg-light text-secondary border font-inter px-2 py-1" style="font-size: 12px; border-radius: 8px;">
                    <i class="hgi-stroke hgi-book-open-01 text-primary me-1"></i> {{ $discussion->course->title }}
                </span>
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('instructor.discussions.index') }}" class="eduex-reset-btn" style="border-radius: 30px; height: 38px; font-size: 13px;">
                <i class="hgi hgi-stroke hgi-rounded hgi-conversation"></i> <span>All Discussions</span>
            </a>
        </div>
    </div>

    <!-- Discussion Thread Detail Card -->
    <div class="eduex-modern-table-card mb-4 p-4">
        <!-- Author Info & Badges -->
        <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom flex-wrap">
            <div class="flex-shrink-0">
                @if($discussion->user->profile_photo)
                    <img src="{{ asset('storage/' . $discussion->user->profile_photo) }}" alt="{{ $discussion->user->name }}" class="rounded-circle" style="width: 46px; height: 46px; object-fit: cover; border: 2px solid #e2e8f0;">
                @else
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold" style="width: 46px; height: 46px; background: linear-gradient(135deg, #635bff 0%, #818cf8 100%); font-size: 16px;">
                        {{ strtoupper(substr($discussion->user->name ?? 'U', 0, 1)) }}
                    </div>
                @endif
            </div>
            <div class="min-w-0">
                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                    <h6 class="mb-0 fw-bold text-dark" style="font-size: 15px;">{{ $discussion->user->name }}</h6>
                    @if ($discussion->user->isInstructor())
                        <span class="badge bg-primary text-white rounded-pill font-inter" style="font-size: 10px; padding: 2px 8px;">Instructor</span>
                    @elseif ($discussion->user->isAdmin())
                        <span class="badge bg-dark text-white rounded-pill font-inter" style="font-size: 10px; padding: 2px 8px;">Staff</span>
                    @else
                        <span class="badge bg-light text-secondary rounded-pill font-inter" style="font-size: 10.5px; padding: 2px 8px; border: 1px solid #e2e8f0;">Student</span>
                    @endif
                </div>
                <div class="text-muted small" style="font-size: 12px;">
                    <i class="hgi-stroke hgi-time-02 me-1"></i> {{ $discussion->created_at->format('M d, Y \a\t h:i A') }} ({{ $discussion->created_at->diffForHumans() }})
                </div>
            </div>

            <div class="ms-auto d-flex gap-2 align-items-center flex-wrap">
                @if ($discussion->is_pinned)
                    <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-3 py-1 font-semibold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;">
                        <i class="hgi-stroke hgi-pin"></i> Pinned
                    </span>
                @endif
                @if ($discussion->is_announcement)
                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 font-semibold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;">
                        <i class="hgi-stroke hgi-megaphone-01"></i> Announcement
                    </span>
                @endif
            </div>
        </div>

        <!-- Content -->
        <h4 class="fw-bold text-dark mb-3" style="font-size: 18px;">{{ $discussion->title }}</h4>
        <div class="thread-body-text mb-4 text-secondary p-3 rounded-4" style="background: #fafbfc; border: 1px solid #f1f5f9; font-size: 14.5px; line-height: 1.7; white-space: pre-line;">
            {!! $discussion->content !!}
        </div>

        <!-- Moderator Controls Toolbar -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-3 border-top">
            <div class="d-flex gap-2 flex-wrap">
                <!-- Toggle Pin Form -->
                <form method="POST" action="{{ route('instructor.discussions.pin', $discussion->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $discussion->is_pinned ? 'btn-warning text-dark' : 'btn-outline-warning' }} d-flex align-items-center gap-2 px-3 py-2" style="border-radius: 8px; font-weight: 600; font-size: 12.5px;">
                        <i class="hgi-stroke hgi-pin"></i> <span>{{ $discussion->is_pinned ? 'Unpin Thread' : 'Pin Thread' }}</span>
                    </button>
                </form>

                <!-- Toggle Announcement Form -->
                <form method="POST" action="{{ route('instructor.discussions.announcement', $discussion->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $discussion->is_announcement ? 'btn-primary text-white' : 'btn-outline-primary' }} d-flex align-items-center gap-2 px-3 py-2" style="border-radius: 8px; font-weight: 600; font-size: 12.5px;">
                        <i class="hgi-stroke hgi-megaphone-01"></i> <span>{{ $discussion->is_announcement ? 'Remove Announcement' : 'Set as Announcement' }}</span>
                    </button>
                </form>
            </div>

            <div class="d-flex align-items-center gap-3 flex-wrap">
                <span class="badge bg-light text-secondary border px-3 py-2 font-inter d-inline-flex align-items-center gap-2" style="font-size: 12px; border-radius: 8px;">
                    <i class="hgi-stroke hgi-thumbs-up text-primary"></i> <strong>{{ $discussion->likes_count }}</strong> Likes
                </span>
                <span class="badge bg-light text-secondary border px-3 py-2 font-inter d-inline-flex align-items-center gap-2" style="font-size: 12px; border-radius: 8px;">
                    <i class="hgi-stroke hgi-bubble-chat text-primary"></i> <strong>{{ count($discussion->replies) }}</strong> Replies
                </span>
                
                <form method="POST" action="{{ route('instructor.discussions.destroy', $discussion->id) }}" onsubmit="return confirm('Delete this entire thread permanently?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-2 px-3 py-2" style="border-radius: 8px; font-weight: 600; font-size: 12.5px;">
                        <i class="hgi-stroke hgi-delete-02"></i> <span>Delete Thread</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Replies Header -->
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-2">
            <h5 class="fw-bold text-dark mb-0" style="font-size: 17px;">Replies</h5>
            <span class="eduex-badge-count-pill">{{ count($discussion->replies) }}</span>
        </div>
    </div>

    <!-- Replies List -->
    <div class="replies-list mb-4">
        @forelse ($discussion->replies as $reply)
            @php 
                $isModeratorReply = $reply->user->isInstructor() || $reply->user->isAdmin();
            @endphp
            <div class="eduex-modern-table-card mb-3 p-3 p-md-4" style="{{ $isModeratorReply ? 'background: #fbfaff; border: 1px solid #ede9fe; border-left: 4px solid var(--eduex-primary) !important;' : '' }}">
                <div class="d-flex align-items-start gap-3">
                    <div class="flex-shrink-0">
                        @if($reply->user->profile_photo)
                            <img src="{{ asset('storage/' . $reply->user->profile_photo) }}" alt="{{ $reply->user->name }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover; border: 1.5px solid #e2e8f0;">
                        @else
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold" style="width: 40px; height: 40px; background: linear-gradient(135deg, #635bff 0%, #818cf8 100%); font-size: 14px;">
                                {{ strtoupper(substr($reply->user->name ?? 'U', 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 14.5px;">{{ $reply->user->name }}</h6>
                            @if ($reply->user->isInstructor())
                                <span class="badge rounded-pill bg-primary text-white" style="font-size: 10px; padding: 2px 8px;">Instructor</span>
                            @elseif ($reply->user->isAdmin())
                                <span class="badge rounded-pill bg-dark text-white" style="font-size: 10px; padding: 2px 8px;">Staff</span>
                            @else
                                <span class="badge bg-light text-secondary rounded-pill font-inter" style="font-size: 10.5px; padding: 2px 8px; border: 1px solid #e2e8f0;">Student</span>
                            @endif
                            <small class="text-muted ms-auto" style="font-size: 11.5px;">
                                <i class="hgi-stroke hgi-time-02 me-1"></i> {{ $reply->created_at->diffForHumans() }}
                            </small>
                        </div>
                        
                        <div class="reply-text text-secondary mb-3" style="font-size: 14px; line-height: 1.65; white-space: pre-line;">
                            {!! $reply->content !!}
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-2.5 border-top">
                            <span class="d-inline-flex align-items-center gap-1 text-muted small fw-semibold" style="font-size: 12px;">
                                <i class="hgi-stroke hgi-thumbs-up text-secondary"></i> {{ $reply->likes_count }} {{ $reply->likes_count == 1 ? 'like' : 'likes' }}
                            </span>
                            
                            <form method="POST" action="{{ route('instructor.discussions.replies.destroy', [$discussion->id, $reply->id]) }}" onsubmit="return confirm('Delete this reply?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link text-danger p-0 text-decoration-none small fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 12px;">
                                    <i class="hgi-stroke hgi-delete-02"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="eduex-modern-table-card text-center py-5 mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 52px; height: 52px; background: rgba(var(--eduex-primary-rgb, 99, 91, 255), 0.08); color: var(--eduex-primary, #635bff); font-size: 22px;">
                    <i class="hgi-stroke hgi-bubble-chat"></i>
                </div>
                <h6 class="fw-bold text-dark mb-1">No Replies Yet</h6>
                <p class="text-muted mb-0 small">Type a response below to start the conversation with your student.</p>
            </div>
        @endforelse
    </div>

    <!-- Post Reply Form Card -->
    <div class="eduex-modern-table-card p-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 32px; height: 32px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); font-size: 16px;">
                <i class="hgi-stroke hgi-sent"></i>
            </div>
            <h5 class="fw-bold text-dark mb-0" style="font-size: 16px;">Post a Reply</h5>
        </div>
        <form method="POST" action="{{ route('instructor.discussions.replies.store', $discussion->id) }}">
            @csrf
            <div class="mb-3">
                <textarea class="form-control" name="content" rows="4" required placeholder="Type your reply here..." style="border-radius: 12px; font-size: 13.5px; border-color: #e2e8f0;"></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="eduex-filter-btn px-4 py-2" style="border-radius: 30px; font-weight: 600;">
                    <i class="hgi-stroke hgi-sent me-1"></i> Submit Reply
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
