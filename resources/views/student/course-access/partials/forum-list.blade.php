<div class="row">
    <!-- Forum Header -->
    <div class="col-12 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h4 class="mb-0 fw-bold text-dark" style="font-size: 20px;">{{ __('student.course_forum') ?? 'Course Discussion Forum' }}</h4>
                <span class="badge rounded-pill px-2 py-1 fw-bold" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); font-size: 11px;">
                    <i class="hgi-stroke hgi-bubble-chat me-1"></i> Private
                </span>
            </div>
            <p class="text-muted mb-0 small">{{ __('student.forum_subtitle') ?? 'Ask questions, share ideas, and interact with fellow students and your instructor.' }}</p>
        </div>
        <button class="eduex-filter-btn px-4 py-2" type="button" data-bs-toggle="collapse" data-bs-target="#askQuestionForm" aria-expanded="false" aria-controls="askQuestionForm" style="border-radius: 30px; font-size: 13.5px;">
            <i class="hgi-stroke hgi-help-circle"></i> <span>{{ __('student.ask_question') ?? 'Ask a Question' }}</span>
        </button>
    </div>

    <!-- Ask Question Collapse Form -->
    <div class="col-12 collapse" id="askQuestionForm" style="margin-bottom: 25px;">
        <div class="card shadow-sm border-0 rounded-4 p-4" style="background: #ffffff; border: 1px solid #eef2f6 !important; box-shadow: 0 4px 20px rgba(var(--eduex-primary-rgb, 99, 91, 255), 0.05) !important;">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="hgi-stroke hgi-comment-add-01"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-dark" style="font-size: 16px;">{{ __('student.create_new_thread') ?? 'Start a New Discussion' }}</h5>
                    <span class="text-muted small">Your question will be visible to instructors and enrolled peers</span>
                </div>
            </div>
            <form id="new-discussion-form" onsubmit="submitNewDiscussion(event)">
                @csrf
                <div class="mb-3">
                    <label for="thread-title" class="form-label small fw-bold text-secondary">{{ __('student.title') ?? 'Title' }} <span class="text-danger">*</span></label>
                    <input type="text" class="form-control eduex-form-input" id="thread-title" name="title" required placeholder="What is your question or topic about?" style="border-radius: 10px;">
                </div>
                <div class="mb-3">
                    <label for="thread-content" class="form-label small fw-bold text-secondary">{{ __('student.description') ?? 'Content / Details' }} <span class="text-danger">*</span></label>
                    <textarea class="form-control eduex-form-input" id="thread-content" name="content" rows="4" required placeholder="Describe your topic or question in detail. Be as specific as possible." style="height: auto; border-radius: 10px;"></textarea>
                </div>
                
                @if (auth()->user()->isInstructor() || auth()->user()->isAdmin())
                    <div class="mb-3 d-flex gap-4 p-3 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="is_pinned" id="is_pinned" value="1">
                            <label class="form-check-label small fw-semibold text-dark" for="is_pinned">
                                <i class="hgi-stroke hgi-pin text-warning me-1"></i> Pin this thread
                            </label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="is_announcement" id="is_announcement" value="1">
                            <label class="form-check-label small fw-semibold text-dark" for="is_announcement">
                                <i class="hgi-stroke hgi-notification-01 text-primary me-1"></i> Make announcement
                            </label>
                        </div>
                    </div>
                @endif

                <div class="d-flex gap-2">
                    <button type="submit" class="eduex-filter-btn" style="border-radius: 10px;">
                        <i class="hgi-stroke hgi-sent"></i> <span>{{ __('student.post_thread') ?? 'Post Thread' }}</span>
                    </button>
                    <button type="button" class="eduex-reset-btn" data-bs-toggle="collapse" data-bs-target="#askQuestionForm" style="border-radius: 10px;">{{ __('student.cancel') ?? 'Cancel' }}</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Filters & Search Bar -->
    <div class="col-12 mb-4">
        <div class="forum-filter-bar">
            <div class="row align-items-center g-3">
                <!-- Filter Tabs -->
                <div class="col-lg-8 col-md-12 d-flex flex-wrap gap-2">
                    <button type="button" class="forum-pill-btn {{ $filter === 'all' ? 'active' : '' }}" onclick="loadDiscussionsFiltered('all')">
                        <i class="hgi-stroke hgi-bubble-chat"></i> {{ __('student.all_threads') ?? 'All Threads' }}
                    </button>
                    <button type="button" class="forum-pill-btn {{ $filter === 'announcements' ? 'active' : '' }}" onclick="loadDiscussionsFiltered('announcements')">
                        <i class="hgi-stroke hgi-notification-01"></i> {{ __('student.announcements') ?? 'Announcements' }}
                    </button>
                    <button type="button" class="forum-pill-btn {{ $filter === 'pinned' ? 'active' : '' }}" onclick="loadDiscussionsFiltered('pinned')">
                        <i class="hgi-stroke hgi-pin"></i> {{ __('student.pinned') ?? 'Pinned' }}
                    </button>
                    <button type="button" class="forum-pill-btn {{ $filter === 'my_questions' ? 'active' : '' }}" onclick="loadDiscussionsFiltered('my_questions')">
                        <i class="hgi-stroke hgi-user"></i> {{ __('student.my_questions') ?? 'My Questions' }}
                    </button>
                </div>
                <!-- Search Box -->
                <div class="col-lg-4 col-md-12">
                    <form id="forum-search-form" onsubmit="searchForum(event)" class="forum-search-wrap">
                        <input type="text" class="forum-search-input" id="forum-search-input" value="{{ $search }}" placeholder="{{ __('student.search_discussion') ?? 'Search discussions...' }}">
                        <button type="submit" class="forum-search-submit">
                            <i class="hgi-stroke hgi-search-01"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Discussions List -->
    <div class="col-12">
        @if ($discussions->isEmpty())
            <div class="card border-0 shadow-sm text-center py-5 rounded-4 bg-white" style="border: 1px solid #eef2f6 !important;">
                <div class="card-body">
                    <div class="empty-icon-circle mb-3 mx-auto" style="width: 56px; height: 56px; border-radius: 50%; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                        <i class="hgi-stroke hgi-bubble-chat"></i>
                    </div>
                    <h5 class="fw-bold text-dark">No Discussions Found</h5>
                    <p class="text-muted small mb-0">Be the first to start a discussion in this course module!</p>
                </div>
            </div>
        @else
            @foreach ($discussions as $discussion)
                <div class="forum-thread-card {{ $discussion->is_pinned ? 'is-pinned' : '' }} {{ $discussion->is_announcement ? 'is-announcement' : '' }}">
                    <div class="d-flex align-items-start gap-3">
                        <!-- User Avatar -->
                        <img src="{{ $discussion->user->profile_photo ? asset('storage/' . $discussion->user->profile_photo) : asset('assets/front/img/home-1/courses/client-01.png') }}" 
                             alt="{{ $discussion->user->name }}" 
                             class="forum-avatar">
                        
                        <!-- Content Area -->
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <h5 class="forum-thread-title" onclick="showDiscussion({{ $discussion->id }})">
                                    {{ $discussion->title }}
                                </h5>
                                @if ($discussion->is_pinned)
                                    <span class="forum-badge-pinned">
                                        <i class="hgi-stroke hgi-pin"></i> {{ __('student.pinned') ?? 'Pinned' }}
                                    </span>
                                @endif
                                @if ($discussion->is_announcement)
                                    <span class="forum-badge-announcement">
                                        <i class="hgi-stroke hgi-notification-01"></i> {{ __('student.announcement') ?? 'Announcement' }}
                                    </span>
                                @endif
                            </div>
                            
                            <p class="forum-thread-snippet mb-3" onclick="showDiscussion({{ $discussion->id }})" style="cursor: pointer;">
                                {{ Str::limit(strip_tags($discussion->content), 180) }}
                            </p>
                            
                            <div class="forum-meta-wrap">
                                <!-- Meta Information -->
                                <div class="forum-author-info">
                                    <span>By <span class="forum-author-name">{{ $discussion->user->name }}</span></span>
                                    <span>•</span>
                                    <span>{{ $discussion->created_at->diffForHumans() }}</span>
                                </div>
                                
                                <!-- Actions & Counters -->
                                <div class="forum-actions-group">
                                    <button class="forum-btn-like {{ $discussion->is_liked ? 'liked' : '' }}" onclick="toggleLike({{ $discussion->id }}, event)" title="Like this discussion">
                                        <i class="hgi-stroke hgi-thumbs-up"></i> 
                                        <span class="like-count">{{ $discussion->likes_count }}</span>
                                    </button>
                                    
                                    <button class="forum-replies-count-btn" onclick="showDiscussion({{ $discussion->id }})" title="View replies">
                                        <i class="hgi-stroke hgi-bubble-chat"></i> 
                                        <span>{{ $discussion->replies_count }} {{ __('student.replies') ?? 'Replies' }}</span>
                                    </button>

                                    @if ($discussion->user_id === auth()->id() || auth()->user()->isInstructor() || auth()->user()->isAdmin())
                                        <button class="forum-btn-delete" onclick="deleteDiscussion({{ $discussion->id }}, event)" title="Delete discussion">
                                            <i class="hgi-stroke hgi-delete-02"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Pagination Wrapper -->
            <div class="forum-pagination d-flex justify-content-center mt-4">
                {!! $discussions->appends(['search' => $search, 'filter' => $filter])->links('pagination::bootstrap-5') !!}
            </div>
        @endif
    </div>
</div>
