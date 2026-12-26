@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container" style="max-width: 900px; margin: 0 auto;">
    <!-- Back Link -->
    <div class="mb-3">
        <a href="{{ route('instructor.live-classes.index') }}" 
           class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold font-inter" 
           style="font-size: 13px; transition: color 0.15s ease;">
            <i class="hgi-stroke hgi-arrow-left-01" style="font-size: 16px;"></i>
            <span>Back to Live Classes</span>
        </a>
    </div>

    <!-- Header -->
    <div class="mb-4">
        <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">Schedule Live Class</h3>
        <p class="text-muted mb-0 small">Set up a real-time meeting session for your course students.</p>
    </div>

    <!-- Alerts -->
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4" style="background: #fef2f2; color: #b91c1c; border-left: 4px solid #ef4444 !important;">
            <i class="hgi-stroke hgi-alert-circle me-2"></i> {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4" style="background: #f0fdf4; color: #15803d; border-left: 4px solid #10b981 !important;">
            <i class="hgi-stroke hgi-checkmark-circle-01 me-2"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4" style="background: #fef2f2; color: #b91c1c;">
            <strong><i class="hgi-stroke hgi-alert-circle me-2"></i> Please fix the following errors:</strong>
            <ul class="mb-0 mt-2 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5" style="border: 1px solid #eef2f6 !important;">
        <form action="{{ route('instructor.live-classes.store') }}" method="POST">
            @csrf
            <div class="row g-4">
                <!-- Course Select -->
                <div class="col-md-6">
                    <label for="course_id" class="form-label small fw-bold text-secondary">Select Course <span class="text-danger">*</span></label>
                    <select id="course_id" name="course_id" class="form-select eduex-form-input @error('course_id') is-invalid @enderror" style="border-radius: 10px;" required>
                        <option value="">-- Choose Course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Lesson Select -->
                <div class="col-md-6">
                    <label for="lesson_id" class="form-label small fw-bold text-secondary">Link to Live Lesson (Optional)</label>
                    <select id="lesson_id" name="lesson_id" class="form-select eduex-form-input @error('lesson_id') is-invalid @enderror" style="border-radius: 10px;">
                        <option value="">-- Choose Live Lesson (or leave unlinked) --</option>
                    </select>
                </div>

                <!-- Title -->
                <div class="col-12">
                    <label for="title" class="form-label small fw-bold text-secondary">Live Class Title <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" class="form-control eduex-form-input @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="e.g. Weekly Q&A & Project Discussion" style="border-radius: 10px;" required>
                </div>

                <!-- Description -->
                <div class="col-12">
                    <label for="description" class="form-label small fw-bold text-secondary">Agenda / Description (Optional)</label>
                    <textarea id="description" name="description" rows="3" class="form-control eduex-form-input @error('description') is-invalid @enderror" placeholder="Outline the topics and goals of this live session..." style="height: auto; border-radius: 12px;">{{ old('description') }}</textarea>
                </div>

                <!-- Meeting Provider Selection -->
                <div class="col-12">
                    <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <label class="form-label small fw-bold text-dark d-block mb-3">
                            <i class="hgi-stroke hgi-video-01 me-1 text-primary"></i> Meeting Engine / Platform <span class="text-danger">*</span>
                        </label>
                        <div class="d-flex flex-wrap gap-3">
                            @if(isset($allowedProviders['zoom']))
                                <label class="d-flex align-items-center gap-2 p-2 px-3 rounded-3 bg-white border cursor-pointer" id="label_provider_zoom">
                                    <input type="radio" name="meeting_provider" value="zoom" {{ old('meeting_provider', $defaultProvider) === 'zoom' ? 'checked' : '' }} onchange="onProviderChange('zoom')">
                                    <span class="text-primary fw-bold small"><i class="hgi-stroke hgi-video-01 me-1"></i> Zoom (Automatic)</span>
                                </label>
                            @endif

                            @if(isset($allowedProviders['google_meet']))
                                <label class="d-flex align-items-center gap-2 p-2 px-3 rounded-3 bg-white border cursor-pointer" id="label_provider_google_meet">
                                    <input type="radio" name="meeting_provider" value="google_meet" {{ old('meeting_provider', $defaultProvider) === 'google_meet' ? 'checked' : '' }} onchange="onProviderChange('google_meet')">
                                    <span class="text-danger fw-bold small"><i class="hgi-stroke hgi-user-multiple me-1"></i> Google Meet (Automatic)</span>
                                </label>
                            @endif

                            @if(isset($allowedProviders['custom']))
                                <label class="d-flex align-items-center gap-2 p-2 px-3 rounded-3 bg-white border cursor-pointer" id="label_provider_custom">
                                    <input type="radio" name="meeting_provider" value="custom" {{ old('meeting_provider', $defaultProvider) === 'custom' ? 'checked' : '' }} onchange="onProviderChange('custom')">
                                    <span class="text-secondary fw-bold small"><i class="hgi-stroke hgi-link-01 me-1"></i> Custom Link (Manual)</span>
                                </label>
                            @endif
                        </div>

                        <div id="autoProviderNotice" class="alert alert-info border-0 mt-3 mb-0 py-2 px-3 rounded-3 small" style="background: #eff6ff; color: #1e40af; border-left: 4px solid #3b82f6 !important; display: none;">
                            <i class="hgi-stroke hgi-sparkles me-1"></i> <strong>Automatic Generation Active:</strong> Meeting link, host credentials, and passcodes will be created automatically upon saving.
                        </div>
                    </div>
                </div>

                <!-- Custom Join URL -->
                <div class="col-12" id="joinUrlContainer">
                    <label for="join_url" class="form-label small fw-bold text-secondary">Meeting URL <span class="text-danger">*</span></label>
                    <input type="url" id="join_url" name="join_url" class="form-control eduex-form-input @error('join_url') is-invalid @enderror" value="{{ old('join_url') }}" placeholder="https://zoom.us/j/... or https://meet.google.com/..." style="border-radius: 10px;">
                </div>

                <!-- Scheduled Time & Duration -->
                <div class="col-md-6">
                    <label for="scheduled_at" class="form-label small fw-bold text-secondary">Scheduled Date & Time <span class="text-danger">*</span></label>
                    <input type="datetime-local" id="scheduled_at" name="scheduled_at" class="form-control eduex-form-input @error('scheduled_at') is-invalid @enderror" value="{{ old('scheduled_at') }}" style="border-radius: 10px;" required>
                </div>

                <div class="col-md-6">
                    <label for="duration_minutes" class="form-label small fw-bold text-secondary">Duration (Minutes) <span class="text-danger">*</span></label>
                    <input type="number" id="duration_minutes" name="duration_minutes" min="1" max="1440" class="form-control eduex-form-input @error('duration_minutes') is-invalid @enderror" value="{{ old('duration_minutes', 60) }}" style="border-radius: 10px;" required>
                </div>

                <div class="col-12 d-flex gap-3 pt-3 border-top">
                    <button type="submit" class="eduex-filter-btn flex-grow-1" style="border-radius: 10px; padding: 12px 24px;">
                        <i class="hgi-stroke hgi-video-01"></i> <span>Schedule Live Class</span>
                    </button>
                    <a href="{{ route('instructor.live-classes.index') }}" class="eduex-reset-btn" style="border-radius: 10px; padding: 12px 20px;">
                        Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const courseSelect = document.getElementById('course_id');
    const lessonSelect = document.getElementById('lesson_id');

    function loadLessons(courseId, selectedLessonId = null) {
        if (!courseId) {
            lessonSelect.innerHTML = '<option value="">-- Choose Live Lesson (or leave unlinked) --</option>';
            return;
        }

        lessonSelect.innerHTML = '<option value="">Loading lessons...</option>';

        fetch(`/instructor/live-classes/lessons?course_id=${courseId}`)
            .then(res => res.json())
            .then(data => {
                let html = '<option value="">-- Choose Live Lesson (or leave unlinked) --</option>';
                if (data.lessons && data.lessons.length > 0) {
                    data.lessons.forEach(lesson => {
                        const selected = (selectedLessonId && selectedLessonId == lesson.id) ? 'selected' : '';
                        html += `<option value="${lesson.id}" ${selected}>${lesson.title}</option>`;
                    });
                } else {
                    html = '<option value="">No Live Lessons found in curriculum</option>';
                }
                lessonSelect.innerHTML = html;
            })
            .catch(err => {
                console.error('Error fetching lessons:', err);
                lessonSelect.innerHTML = '<option value="">Error loading lessons</option>';
            });
    }

    courseSelect.addEventListener('change', function() {
        loadLessons(this.value);
    });

    if (courseSelect.value) {
        loadLessons(courseSelect.value, "{{ old('lesson_id') }}");
    }

    const currentProvider = document.querySelector('input[name="meeting_provider"]:checked')?.value || '{{ $defaultProvider }}';
    onProviderChange(currentProvider);
});

function onProviderChange(provider) {
    const joinUrlContainer = document.getElementById('joinUrlContainer');
    const joinUrlInput = document.getElementById('join_url');
    const autoNotice = document.getElementById('autoProviderNotice');

    ['zoom', 'google_meet', 'custom'].forEach(p => {
        const lbl = document.getElementById(`label_provider_${p}`);
        if (lbl) {
            lbl.style.borderColor = (p === provider) ? 'var(--eduex-primary, #635bff)' : '#e2e8f0';
        }
    });

    if (provider === 'zoom' || provider === 'google_meet') {
        joinUrlContainer.style.display = 'none';
        joinUrlInput.removeAttribute('required');
        autoNotice.style.display = 'block';
    } else {
        joinUrlContainer.style.display = 'block';
        joinUrlInput.setAttribute('required', 'required');
        autoNotice.style.display = 'none';
    }
}
</script>
@endsection
