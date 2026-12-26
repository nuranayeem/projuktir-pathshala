@extends('layouts.instructor')

@section('content')
@php
    $speakers = old(
        'speakers',
        $event->speakers
            ->map(
                fn($speaker) => [
                    'name' => $speaker->name,
                    'title' => $speaker->title,
                    'bio' => $speaker->bio,
                    'email' => $speaker->email,
                    'phone' => $speaker->phone,
                    'existing_image' => $speaker->image_path,
                ],
            )
            ->toArray(),
    );
    $rows = max(count($speakers), 3);
@endphp

<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <a href="{{ route('instructor.events.highlights.edit', $event) }}" class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold small mb-2">
                <i class="hgi-stroke hgi-arrow-left-01"></i> Previous Step
            </a>
            <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">Event Speakers</h3>
            <p class="text-muted mb-0 small">Introduce the industry experts, presenters, or guest hosts for this event.</p>
        </div>
    </div>

    <!-- Steps Wizard Navigation -->
    @include('instructor.events.builder.partials.steps', ['steps' => $steps])

    <!-- Form Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5" style="border: 1px solid #eef2f6 !important;">
        <form action="{{ route('instructor.events.speakers.update', $event) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @error('speakers')
                <div class="alert alert-danger rounded-3 mb-4">{{ $message }}</div>
            @enderror

            <div class="row g-4">
                @for ($i = 0; $i < $rows; $i++)
                    @php
                        $currentImage = $speakers[$i]['existing_image'] ?? null;
                    @endphp
                    <div class="col-12">
                        <div class="card border-0 rounded-4 p-4" style="background: #f8fafc; border: 1px solid #e2e8f0 !important;">
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 28px; height: 28px; border-radius: 8px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700;">
                                        {{ $i + 1 }}
                                    </div>
                                    <h5 class="fw-bold text-dark mb-0" style="font-size: 15px;">Speaker {{ $i + 1 }}</h5>
                                </div>
                                <span class="badge rounded-pill bg-white text-muted border px-2 py-1" style="font-size: 11px;">Optional</span>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary mb-1">Speaker Name</label>
                                    <input type="text" class="form-control eduex-form-input bg-white" style="border-radius: 10px;"
                                        name="speakers[{{ $i }}][name]"
                                        value="{{ $speakers[$i]['name'] ?? '' }}"
                                        placeholder="e.g. Dr. Alex Johnson">
                                    @error("speakers.$i.name")
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary mb-1">Role / Job Title</label>
                                    <input type="text" class="form-control eduex-form-input bg-white" style="border-radius: 10px;"
                                        name="speakers[{{ $i }}][title]"
                                        value="{{ $speakers[$i]['title'] ?? '' }}"
                                        placeholder="e.g. Principal AI Research Lead">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary mb-1">Email Address</label>
                                    <input type="email" class="form-control eduex-form-input bg-white" style="border-radius: 10px;"
                                        name="speakers[{{ $i }}][email]"
                                        value="{{ $speakers[$i]['email'] ?? '' }}"
                                        placeholder="speaker@domain.com">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary mb-1">Phone Number</label>
                                    <input type="text" class="form-control eduex-form-input bg-white" style="border-radius: 10px;"
                                        name="speakers[{{ $i }}][phone]"
                                        value="{{ $speakers[$i]['phone'] ?? '' }}"
                                        placeholder="+1 (555) 000-0000">
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-bold text-secondary mb-1">Speaker Photo</label>
                                    <input type="hidden" name="speakers[{{ $i }}][existing_image]" value="{{ $currentImage }}">
                                    <div class="d-flex flex-wrap align-items-center gap-3 p-3 rounded-3 bg-white border">
                                        <div class="thumbnail-preview flex-shrink-0"
                                            style="width: 70px; height: 70px; border-radius: 50%; overflow: hidden; border: 1px solid #e2e8f0; background: #f1f5f9; display: flex; align-items: center; justify-content: center;">
                                            @if ($currentImage)
                                                <img src="{{ asset('storage/' . $currentImage) }}" id="speaker-preview-{{ $i }}"
                                                    alt="Speaker photo" style="width: 100%; height: 100%; object-fit: cover;">
                                            @else
                                                <img src="" id="speaker-preview-{{ $i }}" alt="Preview" class="d-none" style="width: 100%; height: 100%; object-fit: cover;">
                                                <i class="hgi-stroke hgi-user text-muted" id="speaker-placeholder-{{ $i }}" style="font-size: 24px;"></i>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1" style="min-width: 200px;">
                                            <input type="file" name="speakers[{{ $i }}][image]"
                                                class="form-control eduex-form-input speaker-file-input"
                                                data-index="{{ $i }}"
                                                style="border-radius: 10px;" accept="image/*">
                                            <small class="text-muted d-block mt-1">Recommended: Square portrait photo (JPEG/PNG/WebP, max 2MB).</small>
                                        </div>
                                    </div>
                                    @error("speakers.$i.image")
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-bold text-secondary mb-1">Short Biography</label>
                                    <textarea name="speakers[{{ $i }}][bio]" rows="3" class="form-control eduex-form-input bg-white"
                                        style="border-radius: 10px;" placeholder="Brief overview of experience, achievements, and topics they will cover.">{{ $speakers[$i]['bio'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>

            <div class="col-12 d-flex justify-content-between align-items-center pt-3 border-top mt-4">
                <a href="{{ route('instructor.events.highlights.edit', $event) }}" class="eduex-reset-btn" style="border-radius: 10px; text-decoration: none;">
                    <i class="hgi-stroke hgi-arrow-left-01 me-1"></i> Back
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
        document.querySelectorAll('.speaker-file-input').forEach(input => {
            input.addEventListener('change', function(e) {
                const idx = this.getAttribute('data-index');
                const file = e.target.files[0];
                const preview = document.getElementById('speaker-preview-' + idx);
                const placeholder = document.getElementById('speaker-placeholder-' + idx);

                if (file && preview) {
                    const reader = new FileReader();
                    reader.onload = function(evt) {
                        preview.src = evt.target.result;
                        preview.classList.remove('d-none');
                        if (placeholder) placeholder.classList.add('d-none');
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
    });
</script>
@endpush
@endsection
