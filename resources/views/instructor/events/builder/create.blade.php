@extends('layouts.instructor')

@section('content')
@php
    $isEditing = isset($event);
    $action = $isEditing ? route('instructor.events.basic.update', $event) : route('instructor.events.store');
    $method = $isEditing ? 'PUT' : 'POST';
    $selectedInstructors = collect(
        old('instructors', $isEditing ? $event->instructors->pluck('id')->toArray() : []),
    )
        ->push($user->id)
        ->unique();
    $currentThumbnail = $isEditing ? $event->featured_image : null;
@endphp

<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <a href="{{ route('instructor.events.index') }}" class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold small mb-2">
                <i class="hgi-stroke hgi-arrow-left-01"></i> {{ __('instructor.back_to_events') }}
            </a>
            <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">{{ $isEditing ? 'Edit Event Details' : 'Create New Event' }}</h3>
            <p class="text-muted mb-0 small">Start by sharing the essentials—event name, summary, and who is hosting.</p>
        </div>
    </div>

    <!-- Steps Wizard Navigation -->
    @include('instructor.events.builder.partials.steps', ['steps' => $steps])

    <!-- Form Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5" style="border: 1px solid #eef2f6 !important;">
        <form action="{{ $action }}" method="POST" class="row g-4" enctype="multipart/form-data" id="event-basic-form">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="col-12">
                <label class="form-label small fw-bold text-secondary mb-1">Event Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control eduex-form-input" style="border-radius: 10px;"
                    value="{{ old('title', $isEditing ? $event->title : '') }}"
                    placeholder="e.g. Masterclass: Advanced Full-Stack Architecture" required>
                @error('title')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label small fw-bold text-secondary mb-0">Short Summary</label>
                    <span class="text-muted small" style="font-size: 11px;"><span id="event-summary-count">0</span>/255 characters</span>
                </div>
                <input type="text" name="summary" id="event-summary" class="form-control eduex-form-input" style="border-radius: 10px;"
                    value="{{ old('summary', $isEditing ? $event->summary : '') }}" maxlength="255"
                    placeholder="A concise description summarizing the primary outcomes and audience.">
                @error('summary')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label small fw-bold text-secondary mb-1">Detailed Description</label>
                <textarea name="description" rows="5" class="form-control eduex-form-input" style="border-radius: 10px;"
                    placeholder="Provide detailed information about the agenda, prerequisites, and key learnings.">{{ old('description', $isEditing ? $event->description : '') }}</textarea>
                @error('description')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label small fw-bold text-secondary mb-1">Event Thumbnail <span class="text-danger">*</span></label>
                <div class="d-flex gap-3 align-items-center flex-wrap p-3 rounded-4" style="background: #f8fafc; border: 1.5px dashed #cbd5e1;">
                    <div class="thumbnail-preview flex-shrink-0"
                        style="width: 140px; height: 95px; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; background: #ffffff; display: flex; align-items: center; justify-content: center;">
                        @if ($currentThumbnail)
                            <img src="{{ asset('storage/' . $currentThumbnail) }}" id="preview-event-thumb" alt="Current thumbnail"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <img src="" id="preview-event-thumb" alt="Preview" class="d-none" style="width: 100%; height: 100%; object-fit: cover;">
                            <i class="hgi-stroke hgi-image-01 text-muted" id="placeholder-event-thumb" style="font-size: 32px;"></i>
                        @endif
                    </div>
                    <div class="flex-grow-1" style="min-width: 220px;">
                        <input type="file" name="featured_image" id="event_featured_image" class="form-control eduex-form-input mb-1" style="border-radius: 10px;" accept="image/*" {{ $isEditing ? '' : 'required' }}>
                        <small class="text-muted d-block">Recommended: <strong>1280 × 720 px</strong> (16:9 ratio, JPEG/PNG/WebP, max 5MB).</small>
                        @error('featured_image')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-secondary mb-1">Venue / Physical Location</label>
                <input type="text" name="location" class="form-control eduex-form-input" style="border-radius: 10px;"
                    value="{{ old('location', $isEditing ? $event->location : '') }}" placeholder="e.g. Grand Plaza Convention Hall or Online (Zoom)">
                @error('location')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-secondary mb-1">Venue Notes / Instructions</label>
                <input type="text" name="location_description" class="form-control eduex-form-input" style="border-radius: 10px;"
                    value="{{ old('location_description', $isEditing ? $event->location_description : '') }}"
                    placeholder="e.g. Room 4B, 2nd Floor, Free parking available on West Wing">
                @error('location_description')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Host / Instructors Selection -->
            <div class="col-12">
                <label class="form-label small fw-bold text-secondary mb-2">Host & Co-Instructors</label>
                <div class="row g-2 p-3 rounded-4" style="background: #f8fafc; border: 1px solid #f1f5f9; max-height: 200px; overflow-y: auto;">
                    @foreach ($instructors as $instructor)
                        @php
                            $isChecked = $selectedInstructors->contains($instructor->id);
                            $isSelf = $instructor->id === $user->id;
                        @endphp
                        <div class="col-md-6">
                            <label class="d-flex align-items-center gap-2 p-2 rounded-3 bg-white border cursor-pointer mb-0">
                                <input type="checkbox" name="instructors[]" value="{{ $instructor->id }}"
                                    class="form-check-input mt-0"
                                    {{ $isChecked ? 'checked' : '' }}
                                    {{ $isSelf ? 'checked disabled' : '' }}>
                                <div class="d-flex align-items-center gap-2 overflow-hidden">
                                    <div style="width: 28px; height: 28px; border-radius: 50%; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 11px;">
                                        {{ strtoupper(substr($instructor->name, 0, 1)) }}
                                    </div>
                                    <span class="text-dark small fw-semibold text-truncate">{{ $instructor->name }} {{ $isSelf ? '(You)' : '' }}</span>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-12 d-flex justify-content-between align-items-center pt-3 border-top mt-4">
                <a href="{{ route('instructor.events.index') }}" class="eduex-reset-btn" style="border-radius: 10px; text-decoration: none;">
                    <i class="hgi-stroke hgi-arrow-left-01 me-1"></i> Cancel
                </a>
                <button type="submit" class="eduex-filter-btn" style="border-radius: 10px;">
                    <span>Save &amp; Continue</span> <i class="hgi-stroke hgi-arrow-right-01 ms-1"></i>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Thumbnail live preview
        const fileInput = document.getElementById('event_featured_image');
        const previewImg = document.getElementById('preview-event-thumb');
        const placeholder = document.getElementById('placeholder-event-thumb');

        if (fileInput && previewImg) {
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(evt) {
                        previewImg.src = evt.target.result;
                        previewImg.classList.remove('d-none');
                        if (placeholder) placeholder.classList.add('d-none');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Summary char count
        const summaryInput = document.getElementById('event-summary');
        const summaryCount = document.getElementById('event-summary-count');
        if (summaryInput && summaryCount) {
            const updateCount = () => summaryCount.textContent = summaryInput.value.length;
            summaryInput.addEventListener('input', updateCount);
            updateCount();
        }
    });
</script>
@endpush
@endsection
