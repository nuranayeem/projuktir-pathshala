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
        <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">Edit Live Class</h3>
        <p class="text-muted mb-0 small">{{ $liveClass->title }}</p>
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

    <!-- Form Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5" style="border: 1px solid #eef2f6 !important;">
        <form action="{{ route('instructor.live-classes.update', $liveClass->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <!-- Course Select -->
                <div class="col-md-6">
                    <label for="course_id" class="form-label small fw-bold text-secondary">Select Course <span class="text-danger">*</span></label>
                    <select id="course_id" name="course_id" class="form-select eduex-form-input @error('course_id') is-invalid @enderror" style="border-radius: 10px;" required>
                        <option value="">-- Choose Course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ old('course_id', $liveClass->course_id) == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Lesson Select -->
                <div class="col-md-6">
                    <label for="lesson_id" class="form-label small fw-bold text-secondary">Link to Live Lesson (Optional)</label>
                    <select id="lesson_id" name="lesson_id" class="form-select eduex-form-input @error('lesson_id') is-invalid @enderror" style="border-radius: 10px;">
                        <option value="">-- Choose Live Lesson (or leave unlinked) --</option>
                        @foreach($lessons as $lesson)
                            <option value="{{ $lesson->id }}" {{ old('lesson_id', $liveClass->lesson_id) == $lesson->id ? 'selected' : '' }}>{{ $lesson->title }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Title -->
                <div class="col-12">
                    <label for="title" class="form-label small fw-bold text-secondary">Live Class Title <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" class="form-control eduex-form-input @error('title') is-invalid @enderror" value="{{ old('title', $liveClass->title) }}" style="border-radius: 10px;" required>
                </div>

                <!-- Description -->
                <div class="col-12">
                    <label for="description" class="form-label small fw-bold text-secondary">Agenda / Description (Optional)</label>
                    <textarea id="description" name="description" rows="3" class="form-control eduex-form-input @error('description') is-invalid @enderror" style="height: auto; border-radius: 12px;">{{ old('description', $liveClass->description) }}</textarea>
                </div>

                <!-- Status -->
                <div class="col-md-6">
                    <label for="status" class="form-label small fw-bold text-secondary">Session Status <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="form-select eduex-form-input" style="border-radius: 10px;" required>
                        <option value="scheduled" {{ old('status', $liveClass->status) === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="live" {{ old('status', $liveClass->status) === 'live' ? 'selected' : '' }}>Live Now</option>
                        <option value="completed" {{ old('status', $liveClass->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('status', $liveClass->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="duration_minutes" class="form-label small fw-bold text-secondary">Duration (Minutes) <span class="text-danger">*</span></label>
                    <input type="number" id="duration_minutes" name="duration_minutes" min="1" max="1440" class="form-control eduex-form-input @error('duration_minutes') is-invalid @enderror" value="{{ old('duration_minutes', $liveClass->duration_minutes) }}" style="border-radius: 10px;" required>
                </div>

                <!-- Scheduled Time -->
                <div class="col-12">
                    <label for="scheduled_at" class="form-label small fw-bold text-secondary">Scheduled Date & Time <span class="text-danger">*</span></label>
                    <input type="datetime-local" id="scheduled_at" name="scheduled_at" class="form-control eduex-form-input @error('scheduled_at') is-invalid @enderror" value="{{ old('scheduled_at', $liveClass->scheduled_at ? $liveClass->scheduled_at->format('Y-m-d\TH:i') : '') }}" style="border-radius: 10px;" required>
                </div>

                <!-- Join URL -->
                <div class="col-12">
                    <label for="join_url" class="form-label small fw-bold text-secondary">Meeting Join URL <span class="text-danger">*</span></label>
                    <input type="url" id="join_url" name="join_url" class="form-control eduex-form-input @error('join_url') is-invalid @enderror" value="{{ old('join_url', $liveClass->join_url) }}" style="border-radius: 10px;" required>
                </div>

                <div class="col-12 d-flex gap-3 pt-3 border-top">
                    <button type="submit" class="eduex-filter-btn flex-grow-1" style="border-radius: 10px; padding: 12px 24px;">
                        <i class="hgi-stroke hgi-tick-02"></i> <span>Update Live Class</span>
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
});
</script>
@endsection
