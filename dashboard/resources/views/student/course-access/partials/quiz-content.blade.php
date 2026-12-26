<div class="quiz-content eduex-quiz-player-wrap">
    <div class="mhq-courses-details-area">
        <div class="mhq-courses-details-wrapper">
            <div class="mhq-left-content">
                <!-- Quiz Header Section -->
                <div class="quiz-header-section mb-4 p-4 rounded-4" style="background: linear-gradient(135deg, #f8faff 0%, var(--eduex-primary-light, #f3f0ff) 100%); border: 1px solid var(--eduex-primary-border, #ede9fe);">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="assignment-header-badge">
                            <i class="hgi-stroke hgi-help-circle"></i> {{ __('student.quiz_label') ?? 'Quiz' }}
                        </span>
                    </div>
                    <h2 class="quiz-header-title mb-2" style="font-size: 22px; font-weight: 800; color: #1e1b4b;">{{ $quiz->title }}</h2>
                    @if ($quiz->description)
                        <p class="quiz-header-description mb-0 text-muted" style="font-size: 13.5px; line-height: 1.6;">{!! strip_tags($quiz->description) !!}</p>
                    @endif
                </div>

                <!-- Quiz Info Cards -->
                <div class="quiz-info-cards mb-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="eduex-kpi-card kpi-card-mint p-3 rounded-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="eduex-kpi-icon-box" style="width: 40px; height: 40px; font-size: 18px;">
                                        <i class="hgi-stroke hgi-award-01"></i>
                                    </div>
                                    <div>
                                        <div class="small text-muted fw-semibold">{{ __('student.passing_score') }}</div>
                                        <div class="fw-bold" style="font-size: 18px; color: #059669;">{{ $quiz->passing_score }}%</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if ($quiz->time_limit)
                            <div class="col-md-4">
                                <div class="eduex-kpi-card kpi-card-vanilla p-3 rounded-4 timer-card">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="eduex-kpi-icon-box" style="width: 40px; height: 40px; font-size: 18px;">
                                            <i class="hgi-stroke hgi-time-02"></i>
                                        </div>
                                        <div>
                                            <div class="small text-muted fw-semibold">{{ __('student.time_limit') }}</div>
                                            <div class="fw-bold text-dark" style="font-size: 18px;">
                                                {{ str_pad($quiz->time_limit, 2, '0', STR_PAD_LEFT) }}:00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="col-md-4">
                            <div class="eduex-kpi-card kpi-card-indigo p-3 rounded-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="eduex-kpi-icon-box" style="width: 40px; height: 40px; font-size: 18px;">
                                        <i class="hgi-stroke hgi-help-circle"></i>
                                    </div>
                                    <div>
                                        <div class="small text-muted fw-semibold">{{ __('student.total_questions') }}</div>
                                        <div class="fw-bold" style="font-size: 18px; color: var(--eduex-primary);">{{ $quiz->questions->count() }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Previous Attempt Alert -->
                @if ($previousAttempt)
                    <div class="previous-attempt-alert mb-4 p-3 rounded-4 bg-white border d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3" style="box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width: 40px; height: 40px; border-radius: 10px; background: var(--eduex-primary-light); color: var(--eduex-primary); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                                <i class="hgi-stroke hgi-time-04"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">{{ __('student.previous_attempt') }}</h6>
                                <span class="small text-muted">{{ __('student.score_label') }}: <strong class="text-dark">{{ $previousAttempt->score }}%</strong></span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            @if ($previousAttempt->passed)
                                <span class="badge bg-success rounded-pill px-3 py-1">
                                    <i class="hgi-stroke hgi-checkmark-circle-02 me-1"></i>{{ __('student.passed') }}
                                </span>
                            @else
                                <span class="badge bg-danger rounded-pill px-3 py-1">
                                    <i class="hgi-stroke hgi-cancel-circle me-1"></i>{{ __('student.failed') }}
                                </span>
                            @endif
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 view-results-btn" data-attempt-id="{{ $previousAttempt->id }}">
                                {{ __('student.view_results') }}
                            </button>
                        </div>
                    </div>
                @endif

                <!-- Quiz Form -->
                <form id="quiz-form" data-quiz-id="{{ $quiz->id }}" data-course-id="{{ $quiz->topic->course_id }}">
                    <input type="hidden" name="time_taken" id="time-taken" value="0">

                    <!-- Questions -->
                    <div class="questions-container">
                        @foreach ($quiz->questions as $index => $question)
                            <div class="question-card mb-4 p-4 rounded-4 bg-white border" style="box-shadow: 0 2px 10px rgba(0,0,0,0.02); position: relative;">
                                <!-- Question Number Badge -->
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="badge rounded-pill px-3 py-1 fw-bold" style="background: var(--eduex-primary-light); color: var(--eduex-primary); font-size: 12px;">
                                        Question {{ $index + 1 }}
                                    </span>
                                    @if ($question->type === 'true-false')
                                        <span class="badge rounded-pill px-3 py-1" style="background: #f1f5f9; color: #64748b; font-size: 11px;">
                                            {{ __('student.true_false_question') }}
                                        </span>
                                    @else
                                        <span class="badge rounded-pill px-3 py-1" style="background: #f1f5f9; color: #64748b; font-size: 11px;">
                                            {{ __('student.multiple_choice') }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Question Header -->
                                <div class="question-header mb-3">
                                    <h4 class="question-title" style="font-size: 16px; font-weight: 700; color: #1e1b4b; line-height: 1.5;">
                                        {{ $question->question }}
                                    </h4>
                                </div>

                                <!-- Options -->
                                <div class="options-container d-flex flex-column gap-2">
                                    @foreach ($question->options as $optionIndex => $option)
                                        <div class="quiz-option-item">
                                            <input type="radio" name="answers[{{ $question->id }}][selected_answer]"
                                                value="{{ $optionIndex }}"
                                                id="question-{{ $question->id }}-option-{{ $optionIndex }}"
                                                class="quiz-radio-input">
                                            <label for="question-{{ $question->id }}-option-{{ $optionIndex }}"
                                                class="quiz-option-label">
                                                <span class="quiz-option-radio">
                                                    <span class="quiz-option-radio-dot"></span>
                                                </span>
                                                <span class="quiz-option-text">{{ $option }}</span>
                                                <span class="quiz-option-check">
                                                    <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                                                </span>
                                            </label>
                                            <input type="hidden" name="answers[{{ $question->id }}][question_id]"
                                                value="{{ $question->id }}">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Submit Button -->
                    <div class="quiz-submit-section mt-4 pt-2 d-flex flex-column align-items-center">
                        <button type="submit" class="eduex-filter-btn px-4 py-2" style="font-size: 14px; border-radius: 30px;">
                            <i class="hgi-stroke hgi-sent"></i> <span>{{ __('student.submit_quiz') }}</span>
                        </button>
                        <p class="quiz-submit-info text-muted small mt-2 mb-0">
                            <i class="hgi-stroke hgi-information-circle me-1"></i>{{ __('student.review_before_submit') }}
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if ($quiz->time_limit)
        <!-- Floating Timer -->
        <div id="quiz-timer" class="floating-quiz-timer" data-time-limit="{{ $quiz->time_limit }}"
            style="position: fixed; bottom: 85px; right: 28px; background: #1e1b4b; color: #fff; padding: 10px 18px; border-radius: 30px; box-shadow: 0 6px 20px rgba(0,0,0,0.18); z-index: 99; display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 14px;">
            <i class="hgi-stroke hgi-time-02 text-warning"></i>
            <span class="floating-timer-text">{{ str_pad($quiz->time_limit, 2, '0', STR_PAD_LEFT) }}:00</span>
        </div>
    @endif
</div>
