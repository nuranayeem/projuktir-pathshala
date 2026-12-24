<div class="assignment-submission eduex-assignment-player-wrap">
    <div class="mhq-courses-details-area">
        <div class="mhq-courses-details-wrapper">
            <div class="mhq-left-content">
                <!-- Submission Success Banner -->
                <div class="assignment-detail-card mb-4" style="background: #ecfdf5; border: 1px solid #d1fae5; border-radius: 16px; padding: 20px;">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width: 44px; height: 44px; border-radius: 12px; background: #dcfce7; color: #15803d; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                            <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1" style="color: #166534; font-size: 16px;">{{ __('student.assignment_submitted_success') }}</h5>
                            <p class="mb-0 small" style="color: #15803d;">{{ __('student.assignment_pending_review') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Submission Details Card -->
                <div class="eduex-card p-4 rounded-4 bg-white border" style="box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
                    <h5 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2" style="font-size: 16px;">
                        <i class="hgi-stroke hgi-document-text text-primary"></i> {{ __('student.submission_details') }}
                    </h5>
                    
                    <div class="assignment-meta-box mb-4">
                        <div class="meta-item">
                            <span class="meta-item-label">{{ __('student.submitted_label') }}</span>
                            <span class="meta-item-value">
                                <i class="hgi-stroke hgi-calendar-03"></i> {{ $submission->submitted_at?->format('M d, Y H:i') ?? '—' }}
                            </span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-item-label">{{ __('student.status_label') }}</span>
                            <span class="meta-item-value">
                                <span class="badge {{ $submission->status === 'graded' ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill px-3 py-1 text-capitalize">
                                    {{ $submission->status }}
                                </span>
                            </span>
                        </div>
                    </div>

                    @if ($submission->submission_text)
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2 text-dark">{{ __('student.your_submission') }}</h6>
                            <div class="p-3 bg-light rounded-3 text-secondary small" style="border: 1px solid #e2e8f0; line-height: 1.6;">
                                {!! $submission->submission_text !!}
                            </div>
                        </div>
                    @endif

                    @if ($submission->files->count() > 0)
                        <div>
                            <h6 class="fw-bold mb-2 text-dark">{{ __('student.submitted_files') }}</h6>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($submission->files as $file)
                                    <a href="{{ $file->file_url }}" download="{{ $file->original_filename }}"
                                        class="assignment-file-chip">
                                        <i class="hgi-stroke hgi-download-02"></i>
                                        <span>{{ $file->original_filename }}</span>
                                        <small class="text-muted">({{ $file->file_size ?? __('student.unknown_size') }})</small>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
