@extends('layouts.student')

@section('content')
<div class="eduex-assignments-container">
    <!-- Back Link -->
    <div class="mb-3">
        <a href="{{ route('student.community.index') }}" 
           class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold font-inter" 
           style="font-size: 13px; transition: color 0.15s ease;"
           onmouseover="this.style.color='var(--eduex-primary, #635bff)'" 
           onmouseout="this.style.color='#64748b'">
            <i class="hgi-stroke hgi-arrow-left-01" style="font-size: 16px;"></i>
            <span>{{ __('student.back_to_discussions') }}</span>
        </a>
    </div>

    <!-- Question Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h2 class="eduex-greeting-title mb-2" style="font-size: 20px; line-height: 1.4;">
                {{ $question->title }}
            </h2>
            <div class="d-flex align-items-center gap-3 flex-wrap text-muted" style="font-size: 12.5px; font-weight: 500;">
                <span class="d-inline-flex align-items-center gap-1">
                    <i class="hgi-stroke hgi-clock-01" style="font-size: 14px;"></i>
                    {{ __('student.asked') }} <strong class="text-dark">{{ $question->created_at->diffForHumans() }}</strong>
                </span>
                <span class="d-inline-flex align-items-center gap-1">
                    <i class="hgi-stroke hgi-view" style="font-size: 14px;"></i>
                    {{ __('student.viewed') }} <strong class="text-dark">{{ $question->views }} {{ __('student.times') }}</strong>
                </span>
                <span class="d-inline-flex align-items-center gap-1">
                    <i class="hgi-stroke hgi-bubble-chat" style="font-size: 14px;"></i>
                    {{ __('student.answers') }} <strong class="text-dark">{{ $question->answers_count }}</strong>
                </span>
            </div>
        </div>
        <div>
            <button class="eduex-filter-btn px-3" data-bs-toggle="modal" data-bs-target="#askQuestionModal">
                <i class="hgi-stroke hgi-plus-sign"></i>
                <span>{{ __('student.ask_question') }}</span>
            </button>
        </div>
    </div>

    <!-- Question Main Body -->
    <div class="row g-3 mb-4">
        <!-- Vote Box Left -->
        <div class="col-auto">
            <div class="community-vote-box">
                <button class="community-vote-btn vote-up {{ ($question->votes->where('user_id', Auth::id())->first()?->vote == 1) ? 'active' : '' }}" 
                        onclick="handleVote('question', {{ $question->id }}, 1, this)" 
                        title="Upvote">
                    <i class="hgi-stroke hgi-arrow-up-01"></i>
                </button>
                <span class="community-vote-count">{{ $question->votes_sum_vote ?? 0 }}</span>
                <button class="community-vote-btn vote-down {{ ($question->votes->where('user_id', Auth::id())->first()?->vote == -1) ? 'active' : '' }}" 
                        onclick="handleVote('question', {{ $question->id }}, -1, this)" 
                        title="Downvote">
                    <i class="hgi-stroke hgi-arrow-down-01"></i>
                </button>
            </div>
        </div>

        <!-- Question Content Right -->
        <div class="col">
            <div class="community-card-main">
                <div class="question-body mb-3" style="font-size: 14px; line-height: 1.7; color: #334155;">
                    {!! nl2br(e($question->description)) !!}
                </div>

                @if(!empty($question->tags))
                    <div class="d-flex flex-wrap gap-1 mb-3">
                        @foreach($question->tags as $tag)
                            <span class="community-tag-chip">#{{ $tag }}</span>
                        @endforeach
                    </div>
                @endif

                <div class="d-flex justify-content-end pt-2" style="border-top: 1px solid #f1f5f9;">
                    <div class="community-author-pill">
                        <div class="author-avatar">
                            @if($question->user->profile_photo)
                                <img src="{{ asset('storage/' . $question->user->profile_photo) }}" alt="{{ $question->user->name }}">
                            @else
                                {{ strtoupper(substr($question->user->name, 0, 1)) }}
                            @endif
                        </div>
                        <div>
                            <div class="text-muted" style="font-size: 11px; font-weight: 500;">{{ __('student.asked') }} {{ $question->created_at->format('M d, Y') }}</div>
                            <div style="font-weight: 700; color: #1e293b; font-size: 12.5px;">{{ $question->user->name }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Answers Section -->
    <div class="answers-area mb-4">
        <h4 class="fw-bold mb-3 d-flex align-items-center gap-2" style="font-size: 16px; color: #1e293b;">
            <i class="hgi-stroke hgi-bubble-chat text-primary"></i>
            <span>{{ $question->answers_count }} {{ __('student.answers') }}</span>
        </h4>
        
        @forelse($question->answers as $answer)
            <div class="row g-3 mb-3">
                <!-- Answer Vote Left -->
                <div class="col-auto">
                    <div class="community-vote-box">
                        <button class="community-vote-btn vote-up {{ ($answer->votes->where('user_id', Auth::id())->first()?->vote == 1) ? 'active' : '' }}" 
                                onclick="handleVote('answer', {{ $answer->id }}, 1, this)" 
                                title="Upvote">
                            <i class="hgi-stroke hgi-arrow-up-01"></i>
                        </button>
                        <span class="community-vote-count">{{ $answer->votes_sum_vote ?? 0 }}</span>
                        <button class="community-vote-btn vote-down {{ ($answer->votes->where('user_id', Auth::id())->first()?->vote == -1) ? 'active' : '' }}" 
                                onclick="handleVote('answer', {{ $answer->id }}, -1, this)" 
                                title="Downvote">
                            <i class="hgi-stroke hgi-arrow-down-01"></i>
                        </button>

                        @if($answer->is_accepted)
                            <div class="mt-2 text-success" title="Accepted Answer">
                                <i class="hgi-stroke hgi-checkmark-circle-02" style="font-size: 22px; color: #059669;"></i>
                            </div>
                        @elseif($question->user_id == Auth::id())
                            <form action="{{ route('student.community.answers.accept', $answer->id) }}" method="POST" class="mt-2">
                                @csrf
                                <button type="submit" class="community-accept-btn" title="Accept this answer">
                                    <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- Answer Content Right -->
                <div class="col">
                    <div class="community-card-main {{ $answer->is_accepted ? 'community-accepted-card' : '' }}" style="position: relative;">
                        @if($answer->is_accepted)
                            <div class="mb-2">
                                <span class="community-accepted-badge">
                                    <i class="hgi-stroke hgi-checkmark-circle-02"></i> {{ __('student.accepted_answer') }}
                                </span>
                            </div>
                        @endif

                        <div class="answer-body mb-3" style="font-size: 14px; line-height: 1.7; color: #334155;">
                            {!! nl2br(e($answer->content)) !!}
                        </div>

                        <div class="d-flex justify-content-end pt-2" style="border-top: 1px solid {{ $answer->is_accepted ? '#dcfce7' : '#f1f5f9' }};">
                            <div class="community-author-pill" style="{{ $answer->is_accepted ? 'background: #ffffff; border-color: #bbf7d0;' : '' }}">
                                <div class="author-avatar">
                                    @if($answer->user->profile_photo)
                                        <img src="{{ asset('storage/' . $answer->user->profile_photo) }}" alt="{{ $answer->user->name }}">
                                    @else
                                        {{ strtoupper(substr($answer->user->name, 0, 1)) }}
                                    @endif
                                </div>
                                <div>
                                    <div class="text-muted" style="font-size: 11px; font-weight: 500;">Answered {{ $answer->created_at->diffForHumans() }}</div>
                                    <div style="font-weight: 700; color: #1e293b; font-size: 12.5px;">{{ $answer->user->name }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-4 mb-3 text-center" style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 14px;">
                <p class="text-muted mb-0 font-inter" style="font-size: 13.5px;">
                    No answers yet. Be the first to share your answer!
                </p>
            </div>
        @endforelse
    </div>

    <!-- Post Answer Composer -->
    <div class="post-answer-area mb-4">
        <div class="community-card-main">
            <h5 style="font-weight: 700; color: #1e293b; font-size: 15px;" class="mb-3 d-flex align-items-center gap-2">
                <i class="hgi-stroke hgi-edit-02 text-primary"></i>
                {{ __('student.your_answer') }}
            </h5>
            <form action="{{ route('student.community.answers.store', $question->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <textarea class="form-control eduex-form-input" 
                              name="content" 
                              rows="5" 
                              placeholder="{{ __('student.answer_placeholder') }}" 
                              required 
                              style="height: auto; font-size: 13.5px; line-height: 1.6;"></textarea>
                </div>
                <button type="submit" class="eduex-filter-btn px-3">
                    <i class="hgi-stroke hgi-sent"></i>
                    <span>{{ __('student.post_answer') }}</span>
                </button>
            </form>
        </div>
    </div>
</div>

@include('student.community.partials.ask-question-modal')

@push('scripts')
<script>
    function handleVote(type, id, voteValue, btnElement) {
        const container = btnElement.closest('.community-vote-box');
        const countSpan = container.querySelector('.community-vote-count');
        const allBtn = container.querySelectorAll('.community-vote-btn');
        
        let finalVote = voteValue;
        if (btnElement.classList.contains('active')) {
            finalVote = 0;
        }

        allBtn.forEach(btn => btn.style.pointerEvents = 'none');

        $.ajax({
            url: `{{ url('student/community/vote') }}/${type}/${id}`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                vote: finalVote
            },
            success: function(response) {
                if (response.success) {
                    let currentCount = parseInt(countSpan.textContent) || 0;
                    
                    allBtn.forEach(btn => {
                        if (btn.classList.contains('active')) {
                            const prevVote = btn.classList.contains('vote-up') ? 1 : -1;
                            currentCount -= prevVote;
                            btn.classList.remove('active');
                        }
                    });

                    if (finalVote !== 0) {
                        btnElement.classList.add('active');
                        currentCount += finalVote;
                    }

                    countSpan.textContent = currentCount;
                    if (typeof ToastMagic !== 'undefined') {
                        ToastMagic.success(response.message);
                    }
                }
            },
            error: function(xhr) {
                if (typeof ToastMagic !== 'undefined') {
                    ToastMagic.error('Something went wrong. Please try again.');
                }
            },
            complete: function() {
                allBtn.forEach(btn => btn.style.pointerEvents = 'auto');
            }
        });
    }
</script>
@endpush
@endsection
