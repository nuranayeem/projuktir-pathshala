@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container" style="max-width: 900px; margin: 0 auto;">
    <!-- Back Link -->
    <div class="mb-3">
        <a href="{{ route('instructor.bundles.index') }}" 
           class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold font-inter" 
           style="font-size: 13px; transition: color 0.15s ease;">
            <i class="hgi-stroke hgi-arrow-left-01" style="font-size: 16px;"></i>
            <span>Back to Bundles</span>
        </a>
    </div>

    <!-- Header -->
    <div class="mb-4">
        <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">Edit Bundle</h3>
        <p class="text-muted mb-0 small">{{ $bundle->title }}</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5" style="border: 1px solid #eef2f6 !important;">
        <form action="{{ route('instructor.bundles.update', $bundle->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-12">
                    <label for="title" class="form-label small fw-bold text-secondary">Bundle Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control eduex-form-input" id="title" name="title" value="{{ old('title', $bundle->title) }}" style="border-radius: 10px;" required>
                </div>
                
                <div class="col-12">
                    <label for="description" class="form-label small fw-bold text-secondary">Description <span class="text-danger">*</span></label>
                    <textarea class="form-control eduex-form-input" id="description" name="description" rows="5" style="height: auto; border-radius: 12px;" required>{{ old('description', $bundle->description) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label for="price" class="form-label small fw-bold text-secondary">Bundle Price ({{ currency_symbol() }}) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control eduex-form-input" id="price" name="price" value="{{ old('price', $bundle->price) }}" style="border-radius: 10px;" required>
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label small fw-bold text-secondary">Status <span class="text-danger">*</span></label>
                    <select class="form-select eduex-form-input" id="status" name="status" style="border-radius: 10px;" required>
                        <option value="active" {{ $bundle->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $bundle->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-12">
                    <label for="courses" class="form-label small fw-bold text-secondary">Select Courses to Include (Minimum 2) <span class="text-danger">*</span></label>
                    @php
                        $selectedCourses = $bundle->courses->pluck('id')->toArray();
                    @endphp
                    <select class="form-select eduex-form-input" id="courses" name="courses[]" multiple style="min-height: 140px; border-radius: 10px;" required>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ in_array($course->id, $selectedCourses) ? 'selected' : '' }}>
                                {{ $course->title }} ({{ currency_format($course->price) }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block mt-1">Hold <kbd>Ctrl</kbd> or <kbd>Cmd</kbd> to select multiple courses.</small>
                </div>

                <div class="col-12">
                    <label for="featured_image" class="form-label small fw-bold text-secondary">Cover Image / Thumbnail</label>
                    @if($bundle->featured_image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $bundle->featured_image) }}" alt="Preview" class="rounded-3 shadow-sm" style="width: 120px; height: 75px; object-fit: cover;">
                        </div>
                    @endif
                    <input type="file" class="form-control eduex-form-input" id="featured_image" name="featured_image" accept="image/*" style="border-radius: 10px;">
                    <small class="text-muted d-block mt-1">Recommended size: <strong>1280 × 720 px</strong> (16:9 ratio, max 5MB).</small>
                </div>

                <div class="col-12 d-flex gap-3 pt-3 border-top">
                    <button type="submit" class="eduex-filter-btn flex-grow-1" style="border-radius: 10px; padding: 12px 24px;">
                        <i class="hgi-stroke hgi-tick-02"></i> <span>Save Changes</span>
                    </button>
                    <a href="{{ route('instructor.bundles.index') }}" class="eduex-reset-btn" style="border-radius: 10px; padding: 12px 20px;">
                        Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
