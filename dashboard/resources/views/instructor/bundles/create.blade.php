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
        <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">Create Course Bundle</h3>
        <p class="text-muted mb-0 small">Offer a curated bundle package of multiple courses at a bundled price.</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5" style="border: 1px solid #eef2f6 !important;">
        <form action="{{ route('instructor.bundles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
                <div class="col-12">
                    <label for="title" class="form-label small fw-bold text-secondary">Bundle Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control eduex-form-input" id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Complete Full-Stack Web Developer Bundle" style="border-radius: 10px;" required>
                </div>
                
                <div class="col-12">
                    <label for="description" class="form-label small fw-bold text-secondary">Description <span class="text-danger">*</span></label>
                    <textarea class="form-control eduex-form-input" id="description" name="description" rows="5" placeholder="Describe the value of this bundle package..." style="height: auto; border-radius: 12px;" required>{{ old('description') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label for="price" class="form-label small fw-bold text-secondary">Bundle Price ({{ currency_symbol() }}) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control eduex-form-input" id="price" name="price" value="{{ old('price', 0) }}" style="border-radius: 10px;" required>
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label small fw-bold text-secondary">Status <span class="text-danger">*</span></label>
                    <select class="form-select eduex-form-input" id="status" name="status" style="border-radius: 10px;" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="col-12">
                    <label for="courses" class="form-label small fw-bold text-secondary">Select Courses to Include (Minimum 2) <span class="text-danger">*</span></label>
                    <select class="form-select eduex-form-input" id="courses" name="courses[]" multiple style="min-height: 140px; border-radius: 10px;" required>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }} ({{ currency_format($course->price) }})</option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block mt-1">Hold <kbd>Ctrl</kbd> or <kbd>Cmd</kbd> to select multiple courses. Note: Creating a bundle requires admin approval.</small>
                </div>

                <div class="col-12">
                    <label for="featured_image" class="form-label small fw-bold text-secondary">Cover Image / Thumbnail</label>
                    <input type="file" class="form-control eduex-form-input" id="featured_image" name="featured_image" accept="image/*" style="border-radius: 10px;">
                    <small class="text-muted d-block mt-1">Recommended size: <strong>1280 × 720 px</strong> (16:9 ratio, max 5MB).</small>
                </div>

                <div class="col-12 d-flex gap-3 pt-3 border-top">
                    <button type="submit" class="eduex-filter-btn flex-grow-1" style="border-radius: 10px; padding: 12px 24px;">
                        <i class="hgi-stroke hgi-plus-sign"></i> <span>Create Bundle Package</span>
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
