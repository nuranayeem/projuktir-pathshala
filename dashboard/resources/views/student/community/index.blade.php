@extends('layouts.student')

@section('content')
<div class="eduex-assignments-container">
    <!-- Top Greeting / Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('student.community') }}</h2>
                <span class="eduex-badge-count-pill">{{ $questions->total() }}</span>
            </div>
            <p class="eduex-greeting-subtitle mb-0">{{ __('student.community_desc') }}</p>
        </div>
        <div>
            <button class="eduex-filter-btn px-3" data-bs-toggle="modal" data-bs-target="#askQuestionModal">
                <i class="hgi-stroke hgi-plus-sign"></i>
                <span>{{ __('student.ask_question') }}</span>
            </button>
        </div>
    </div>

    <!-- Filter & Search Card -->
    <div class="eduex-assignment-filter-card mb-4 p-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('student.community.index', ['filter' => 'all']) }}" 
                   class="community-tab-item {{ $filter == 'all' ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-bubble-chat"></i>
                    <span>{{ __('student.all_questions') }}</span>
                </a>
                <a href="{{ route('student.community.index', ['filter' => 'unanswered']) }}" 
                   class="community-tab-item {{ $filter == 'unanswered' ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-help-circle"></i>
                    <span>{{ __('student.unanswered') }}</span>
                </a>
                <a href="{{ route('student.community.index', ['filter' => 'my_questions']) }}" 
                   class="community-tab-item {{ $filter == 'my_questions' ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-user"></i>
                    <span>{{ __('student.my_questions') }}</span>
                </a>
            </div>

            <div style="min-width: 260px;">
                <form action="{{ route('student.community.index') }}" method="GET" class="m-0">
                    <input type="hidden" name="filter" value="{{ $filter }}">
                    <div class="position-relative">
                        <input type="text" 
                               name="search" 
                               class="form-control eduex-form-input ps-4 pe-5" 
                               placeholder="{{ __('student.search_discussions') }}" 
                               value="{{ request('search') }}"
                               style="font-size: 13px; height: 38px;">
                        <i class="hgi-stroke hgi-search-01 position-absolute top-50 end-0 translate-middle-y me-3 text-muted" style="font-size: 15px; pointer-events: none;"></i>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Questions List -->
    <div class="questions-container">
        @forelse($questions as $question)
            @include('student.community.partials.question-card', ['question' => $question])
        @empty
            <div class="text-center py-5 px-4 my-3" style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 16px;">
                <div class="mb-3 d-inline-flex align-items-center justify-content-center" 
                     style="width: 56px; height: 56px; border-radius: 50%; background: var(--eduex-primary-light, #f1f5f9); color: var(--eduex-primary, #635bff);">
                    <i class="hgi-stroke hgi-bubble-chat-question" style="font-size: 28px;"></i>
                </div>
                <h5 style="font-weight: 700; color: #1e293b; font-size: 16px;" class="mb-1">
                    {{ __('student.no_questions_found') }}
                </h5>
                <p class="text-muted mb-3 mx-auto" style="max-width: 380px; font-size: 13.5px; line-height: 1.5;">
                    {{ __('student.no_questions_desc') }}
                </p>
                <button class="eduex-filter-btn px-3 py-2" data-bs-toggle="modal" data-bs-target="#askQuestionModal">
                    <i class="hgi-stroke hgi-plus-sign"></i>
                    <span>{{ __('student.ask_question') }}</span>
                </button>
            </div>
        @endforelse

        @if($questions->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $questions->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

@include('student.community.partials.ask-question-modal')
@endsection