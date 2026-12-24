@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Back Link -->
    <div class="mb-3">
        <a href="{{ route('instructor.assignments.show', $assignment->id) }}" 
           class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold font-inter" 
           style="font-size: 13px; transition: color 0.15s ease;">
            <i class="hgi-stroke hgi-arrow-left-01" style="font-size: 16px;"></i>
            <span>Back to {{ $assignment->title }}</span>
        </a>
    </div>

    <!-- Student & Submission Overview Header -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4" style="border: 1px solid #eef2f6 !important;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ $submission->user->profile_photo ? asset('storage/' . $submission->user->profile_photo) : asset('assets/front/img/home-1/courses/client-01.png') }}"
                     alt="{{ $submission->user->name }}" class="rounded-circle shadow-sm"
                     style="width: 50px; height: 50px; object-fit: cover;">
                <div>
                    <h4 class="fw-bold text-dark mb-1" style="font-size: 17px;">{{ $submission->user->name }}</h4>
                    <span class="text-muted small">{{ $submission->user->email }}</span>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="badge rounded-pill bg-light text-secondary px-3 py-2" style="font-size: 12px;">
                    <i class="hgi-stroke hgi-clock-01 me-1"></i> {{ optional($submission->submitted_at)->format('M d, Y h:i A') ?? '—' }}
                </span>
                @php
                    $status = $submission->status;
                    $badgeClass = $status === 'graded' ? 'bg-success-subtle text-success' : ($status === 'pending' ? 'bg-warning-subtle text-warning' : 'bg-info-subtle text-info');
                @endphp
                <span class="badge rounded-pill {{ $badgeClass }} px-3 py-2 fw-bold" style="font-size: 12px;">
                    {{ $statusOptions[$status] ?? ucfirst($status) }}
                </span>
                @if($submission->grade !== null)
                    <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2 fw-bold" style="font-size: 12px;">
                        Grade: {{ $submission->grade }}%
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Content & Grading Form Grid -->
    <div class="row g-4">
        <!-- Student Response & Files (Left 7 cols) -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4" style="border: 1px solid #eef2f6 !important;">
                <h5 class="fw-bold text-dark mb-3" style="font-size: 16px;">
                    <i class="hgi-stroke hgi-file-edit text-primary me-1"></i> Written Response
                </h5>
                @if ($submission->submission_text)
                    <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9; font-size: 13.5px; line-height: 1.6; color: #334155; white-space: pre-wrap;">
                        {!! nl2br(e($submission->submission_text)) !!}
                    </div>
                @else
                    <div class="p-3 rounded-3 text-muted small" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                        No written text was provided for this submission.
                    </div>
                @endif
            </div>

            <!-- Uploaded Files -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4" style="border: 1px solid #eef2f6 !important;">
                <h5 class="fw-bold text-dark mb-3" style="font-size: 16px;">
                    <i class="hgi-stroke hgi-attachment text-primary me-1"></i> Uploaded Files ({{ $submission->files->count() }})
                </h5>
                @if ($submission->files->isNotEmpty())
                    <div class="d-flex flex-column gap-2">
                        @foreach ($submission->files as $file)
                            <div class="d-flex align-items-center justify-content-between p-3 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                                <div class="d-flex align-items-center gap-2 overflow-hidden">
                                    <div style="width: 34px; height: 34px; border-radius: 8px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                        <i class="hgi-stroke hgi-file-02"></i>
                                    </div>
                                    <div class="overflow-hidden">
                                        <a href="{{ $file->file_url }}" target="_blank" rel="noopener" class="fw-bold text-dark text-truncate d-block text-decoration-none" style="font-size: 13px;">
                                            {{ $file->original_filename }}
                                        </a>
                                        <span class="text-muted small" style="font-size: 11px;">
                                            {{ strtoupper(pathinfo($file->original_filename, PATHINFO_EXTENSION)) ?: 'FILE' }} • {{ number_format(($file->file_size ?? 0) / 1024, 1) }} KB
                                        </span>
                                    </div>
                                </div>
                                <a href="{{ $file->file_url }}" target="_blank" rel="noopener" download class="btn btn-sm btn-light border rounded-pill px-3 py-1 fw-semibold text-primary" style="font-size: 12px;">
                                    <i class="hgi-stroke hgi-download-02 me-1"></i> Download
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted small mb-0">No files were uploaded with this submission.</p>
                @endif
            </div>
        </div>

        <!-- Grading & Feedback Form (Right 5 cols) -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4" style="border: 1px solid #eef2f6 !important;">
                <h5 class="fw-bold text-dark mb-3" style="font-size: 16px;">
                    <i class="hgi-stroke hgi-checkmark-badge-01 text-success me-1"></i> Grade & Feedback
                </h5>
                <form action="{{ route('instructor.assignments.submissions.update', $submission->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="status" class="form-label small fw-bold text-secondary">Review Status <span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-select eduex-form-input" style="border-radius: 10px;" required>
                            @foreach ($statusOptions as $value => $label)
                                <option value="{{ $value }}" {{ old('status', $submission->status) === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="grade" class="form-label small fw-bold text-secondary">Score Grade (0 - 100%)</label>
                        <input type="number" step="0.1" min="0" max="100" id="grade" name="grade" 
                               class="form-control eduex-form-input" 
                               value="{{ old('grade', $submission->grade) }}" 
                               placeholder="e.g. 85" style="border-radius: 10px;">
                    </div>

                    <div class="mb-4">
                        <label for="feedback" class="form-label small fw-bold text-secondary">Instructor Feedback</label>
                        <textarea id="feedback" name="feedback" rows="5" class="form-control eduex-form-input" 
                                  placeholder="Write personalized feedback, recommendations, or grading notes for the student..." 
                                  style="height: auto; border-radius: 12px;">{{ old('feedback', $submission->feedback) }}</textarea>
                    </div>

                    <button type="submit" class="eduex-filter-btn w-100 py-3" style="border-radius: 10px;">
                        <i class="hgi-stroke hgi-tick-02"></i> <span>Save Grade & Feedback</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
