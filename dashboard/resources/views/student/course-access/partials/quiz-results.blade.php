<div class="quiz-results eduex-quiz-results-wrap">
    <div class="mhq-courses-details-area">
        <div class="mhq-courses-details-wrapper">
            <div class="mhq-left-content">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="assignment-header-badge">
                        <i class="hgi-stroke hgi-award-01"></i> {{ __('student.quiz_results') }}
                    </span>
                </div>
                <h3 class="mb-4" style="font-size: 22px; font-weight: 800; color: #1e1b4b;">{{ $quiz->title }}</h3>

                <div class="results-summary mb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="eduex-kpi-card {{ $attempt->passed ? 'kpi-card-mint' : 'kpi-card-rose' }} p-4 rounded-4 text-center">
                                <h2 class="fw-bold mb-1" style="font-size: 32px; color: {{ $attempt->passed ? '#059669' : '#e11d48' }};">
                                    {{ $attempt->score }}%
                                </h2>
                                <div class="mb-2">
                                    @if ($attempt->passed)
                                        <span class="badge bg-success rounded-pill px-3 py-1">
                                            <i class="hgi-stroke hgi-checkmark-circle-02 me-1"></i>{{ __('student.passed') }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger rounded-pill px-3 py-1">
                                            <i class="hgi-stroke hgi-cancel-circle me-1"></i>{{ __('student.failed') }}
                                        </span>
                                    @endif
                                </div>
                                <small class="text-muted fw-semibold">{{ __('student.passing_score') }}: {{ $quiz->passing_score }}%</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="eduex-kpi-card kpi-card-indigo p-4 rounded-4 text-center">
                                <h2 class="fw-bold mb-1" style="font-size: 32px; color: var(--eduex-primary);">
                                    {{ $correctAnswersCount ?? $attempt->answers->where('is_correct', true)->count() }}/{{ $quiz->questions->count() }}
                                </h2>
                                <p class="text-muted fw-semibold mb-0" style="font-size: 13.5px;">{{ __('student.correct_answers') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="results-actions mt-4 d-flex justify-content-center">
                        <button type="button" class="eduex-filter-btn retake-quiz-btn px-4 py-2" data-quiz-id="{{ $quiz->id }}"
                            data-course-id="{{ $quiz->topic->course_id }}" style="border-radius: 30px;">
                            <i class="hgi-stroke hgi-reload"></i> <span>{{ __('student.retake_quiz') }}</span>
                        </button>
                    </div>
                </div>

                <div class="questions-review mt-5">
                    <h4 class="mb-4 fw-bold text-dark" style="font-size: 18px;">
                        <i class="hgi-stroke hgi-document-text text-primary me-2"></i>{{ __('student.question_review') }}
                    </h4>
                    @foreach ($questionsData ?? [] as $questionData)
                        <div class="question-review-item mb-4 p-4 rounded-4 bg-white border"
                            style="border-left: 4px solid {{ $questionData['is_correct'] ? '#10b981' : '#f43f5e' }} !important; box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <h6 class="mb-0 fw-bold text-dark">{{ __('student.question') }} {{ $questionData['index'] + 1 }}</h6>
                                @if ($questionData['is_correct'])
                                    <span class="badge bg-success rounded-pill px-3 py-1">
                                        <i class="hgi-stroke hgi-checkmark-circle-02 me-1"></i>{{ __('student.correct') }}
                                    </span>
                                @else
                                    <span class="badge bg-danger rounded-pill px-3 py-1">
                                        <i class="hgi-stroke hgi-cancel-circle me-1"></i>{{ __('student.incorrect') }}
                                    </span>
                                @endif
                            </div>
                            <p class="mb-3 text-secondary" style="font-size: 14px; font-weight: 500;">{{ $questionData['question']->question }}</p>

                            <div class="options d-flex flex-column gap-2">
                                @foreach ($questionData['options'] as $option)
                                    <div class="p-3 rounded-3 border d-flex align-items-center justify-content-between gap-2"
                                        style="background: {{ $option['is_correct'] ? '#ecfdf5' : ($option['is_wrong'] ? '#fff1f2' : '#f8fafc') }}; border-color: {{ $option['is_correct'] ? '#a7f3d0' : ($option['is_wrong'] ? '#fecdd3' : '#e2e8f0') }} !important;">
                                        <div class="d-flex align-items-center gap-2">
                                            @if ($option['is_selected'])
                                                <i class="hgi-stroke {{ $questionData['is_correct'] ? 'hgi-checkmark-circle-02 text-success' : 'hgi-cancel-circle text-danger' }}"></i>
                                            @endif
                                            @if ($option['is_correct'])
                                                <i class="hgi-stroke hgi-star text-warning"></i>
                                            @endif
                                            <span style="font-size: 13.5px; font-weight: 500; color: #1e293b;">
                                                {{ $option['text'] }}
                                            </span>
                                        </div>
                                        <div>
                                            @if ($option['is_correct'])
                                                <span class="badge bg-success rounded-pill">{{ __('student.correct_answer_label') }}</span>
                                            @endif
                                            @if ($option['is_wrong'])
                                                <span class="badge bg-danger rounded-pill">{{ __('student.your_answer_label') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
