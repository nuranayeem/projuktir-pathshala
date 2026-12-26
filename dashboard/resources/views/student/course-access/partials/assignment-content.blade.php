<div class="assignment-content eduex-assignment-player-wrap">
    <div class="mhq-courses-details-area">
        <div class="mhq-courses-details-wrapper">
            <div class="mhq-left-content">
                <!-- Header Badge & Title -->
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="assignment-header-badge">
                        <i class="hgi-stroke hgi-clipboard-check"></i> {{ __('student.assignment') ?? 'Assignment' }}
                    </span>
                </div>
                <h3 class="assignment-player-title mb-3" style="font-size: 22px; font-weight: 800; color: #1e1b4b;">{{ $assignment->title }}</h3>

                @if ($assignment->description)
                    <div class="assignment-description-box mb-4" style="color: #475569; font-size: 14px; line-height: 1.6;">
                        {!! $assignment->description !!}
                    </div>
                @endif

                @if ($assignment->instructions)
                    <div class="assignment-detail-card mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px;">
                        <h5 class="assignment-instructions-title d-flex align-items-center gap-2 mb-2" style="font-size: 15px; font-weight: 700; color: #1e1b4b;">
                            <i class="hgi-stroke hgi-document-text text-primary"></i> {{ __('student.instructions') }}
                        </h5>
                        <div class="assignment-instructions-text" style="color: #475569; font-size: 13.5px; line-height: 1.6;">
                            {!! $assignment->instructions !!}
                        </div>
                    </div>
                @endif

                @if ($assignment->files->count() > 0)
                    <div class="assignment-attachments-wrap mb-4">
                        <h5 class="assignment-files-title d-flex align-items-center gap-2 mb-2" style="font-size: 15px; font-weight: 700; color: #1e1b4b;">
                            <i class="hgi-stroke hgi-attachment text-primary"></i> {{ __('student.attachments') }}
                        </h5>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($assignment->files as $file)
                                <a href="{{ asset('storage/' . $file->file_path) }}"
                                    download="{{ $file->original_filename }}"
                                    class="assignment-file-chip">
                                    <i class="hgi-stroke hgi-download-02"></i>
                                    <span>{{ $file->original_filename }}</span>
                                    <small class="text-muted">({{ $file->file_size ?? __('student.unknown_size') }})</small>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($submission)
                    <div class="submission-status-wrapper mb-4">
                        <div class="submission-status-box submission-status-{{ $submissionData['status_class'] ?? 'pending' }}" style="border-radius: 14px; padding: 18px;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h5 class="submission-status-title mb-0" style="font-size: 15px; font-weight: 700;">
                                    {{ __('student.submission_status') }}: 
                                    <span class="submission-status-text badge {{ ($submissionData['status_class'] ?? '') === 'graded' ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill px-3 py-1">
                                        {{ $submissionData['status_label'] ?? __('student.pending') }}
                                    </span>
                                </h5>
                            </div>
                            
                            @if (!empty($submissionData['is_graded']))
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <strong style="font-size: 13px;">{{ __('student.grade_label') }}:</strong>
                                    <span class="submission-grade-value fw-bold text-success" style="font-size: 16px;">{{ $submission->grade ?? 'N/A' }}%</span>
                                </div>
                            @endif

                            @if ($submission->instructor_notes)
                                <div class="mb-2 p-3 bg-white rounded-3 border" style="font-size: 13px;">
                                    <strong class="d-block text-dark mb-1">{{ __('student.instructor_notes') }}:</strong>
                                    <span style="color: #475569;">{{ $submission->instructor_notes }}</span>
                                </div>
                            @endif

                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <i class="hgi-stroke hgi-calendar-03"></i>
                                <span><strong>{{ __('student.submitted_label') }}:</strong> {{ $submissionData['submitted_at'] ?? '—' }}</span>
                            </div>
                        </div>

                        @if ($submission->submission_text)
                            <div class="submission-text-box mt-3 p-3 bg-white border rounded-3">
                                <h6 class="fw-bold mb-2 text-dark">{{ __('student.your_submission') }}</h6>
                                <div class="submission-text-content small text-secondary">
                                    {!! $submission->submission_text !!}
                                </div>
                            </div>
                        @endif

                        @if ($submission->files->count() > 0)
                            <div class="submission-files-box mt-3">
                                <h6 class="fw-bold mb-2 text-dark">{{ __('student.submitted_files') }}</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($submission->files as $file)
                                        <a href="{{ $file->file_url }}" download="{{ $file->original_filename }}"
                                            class="assignment-file-chip">
                                            <i class="hgi-stroke hgi-file-02"></i>
                                            <span>{{ $file->original_filename }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    @if (!empty($submissionData['can_resubmit']))
                        <div class="assignment-form-resubmit mb-4">
                            <div class="assignment-form-header mb-3 p-3 rounded-3"
                                style="background: rgba(var(--eduex-primary-rgb, 99, 91, 255), 0.06); border: 1px dashed rgba(var(--eduex-primary-rgb, 99, 91, 255), 0.3);">
                                <h6 class="fw-bold text-primary mb-1">{{ __('student.ready_to_try_again') }}</h6>
                                <p class="small text-muted mb-0">{{ __('student.resubmit_desc') }}</p>
                            </div>

                            <form id="assignment-form" enctype="multipart/form-data"
                                data-assignment-id="{{ $assignment->id }}"
                                data-course-id="{{ $assignment->topic->course_id }}" class="assignment-form">
                                <div class="mb-3">
                                    <label for="submission_text" class="form-label fw-semibold small text-secondary">{{ __('student.submission_text_optional') }}</label>
                                    <textarea class="form-control eduex-form-input" id="submission_text" name="submission_text" rows="6" style="height: auto; border-radius: 12px;"></textarea>
                                </div>

                                <div class="mb-4">
                                    <label for="files" class="form-label fw-semibold small text-secondary">{{ __('student.upload_files_optional') }}</label>
                                    <input type="file" class="form-control eduex-form-input" id="files"
                                        name="files[]" multiple
                                        accept=".pdf,.doc,.docx,.ppt,.pptx,.zip,.txt,.jpg,.jpeg,.png,.gif" style="border-radius: 12px;">
                                    <small class="text-muted">{{ __('student.upload_help') }}</small>
                                    <div id="file-preview" class="mt-2"></div>
                                </div>

                                <button type="submit" class="eduex-filter-btn">
                                    <i class="hgi-stroke hgi-reload"></i> <span>{{ __('student.resubmit_assignment') }}</span>
                                </button>
                            </form>
                        </div>
                    @endif
                @else
                    <form id="assignment-form" enctype="multipart/form-data" data-assignment-id="{{ $assignment->id }}"
                        data-course-id="{{ $assignment->topic->course_id }}" class="assignment-form">
                        <div class="mb-3">
                            <label for="submission_text" class="form-label fw-semibold small text-secondary">{{ __('student.submission_text_optional') }}</label>
                            <textarea class="form-control eduex-form-input" id="submission_text" name="submission_text" rows="6" style="height: auto; border-radius: 12px;"></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="files" class="form-label fw-semibold small text-secondary">{{ __('student.upload_files_optional') }}</label>
                            <input type="file" class="form-control eduex-form-input" id="files"
                                name="files[]" multiple
                                accept=".pdf,.doc,.docx,.ppt,.pptx,.zip,.txt,.jpg,.jpeg,.png,.gif" style="border-radius: 12px;">
                            <small class="text-muted">{{ __('student.upload_help') }}</small>
                            <div id="file-preview" class="mt-2"></div>
                        </div>

                        <button type="submit" class="eduex-filter-btn">
                            <i class="hgi-stroke hgi-sent"></i> <span>{{ __('student.submit_assignment') }}</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
