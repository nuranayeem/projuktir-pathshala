@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container" style="max-width: 880px; margin: 0 auto;">
    <!-- Back Link -->
    <div class="mb-3">
        <a href="{{ route('instructor.coupons.index') }}" 
           class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold font-inter" 
           style="font-size: 13px; transition: color 0.15s ease;"
           onmouseover="this.style.color='var(--eduex-primary, #635bff)'" 
           onmouseout="this.style.color='#64748b'">
            <i class="hgi-stroke hgi-arrow-left-01" style="font-size: 16px;"></i>
            <span>Back to Coupons</span>
        </a>
    </div>

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('instructor.edit_coupon') }}</h2>
                <span class="badge font-monospace px-2.5 py-1" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); font-size: 12px; font-weight: 700; border-radius: 6px; border: 1px solid var(--eduex-primary-border, #ede9fe);">
                    {{ $coupon->code }}
                </span>
            </div>
            <p class="eduex-greeting-subtitle mb-0">Update coupon code properties, discount amounts, and validity terms.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('instructor.coupons.index') }}" class="eduex-reset-btn" style="border-radius: 30px; height: 38px; font-size: 13px;">
                <i class="hgi-stroke hgi-ticket-02"></i> <span>{{ __('instructor.manage_coupons') }}</span>
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="eduex-modern-table-card p-4 p-md-5 mb-4">
        <div class="d-flex align-items-center gap-2 mb-4 pb-3 border-bottom">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 38px; height: 38px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); font-size: 18px;">
                <i class="hgi-stroke hgi-pencil-edit-02"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0 text-dark" style="font-size: 16.5px;">Edit Coupon Details</h5>
                <p class="text-muted small mb-0">Modify configuration for coupon #{{ $coupon->code }}.</p>
            </div>
        </div>

        <form action="{{ route('instructor.coupons.update', $coupon->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <div class="col-12">
                    <label for="code" class="form-label fw-semibold small text-muted">Coupon Code <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0" style="border-top-left-radius: 12px; border-bottom-left-radius: 12px; border-color: #e2e8f0;">
                            <i class="hgi-stroke hgi-ticket-02"></i>
                        </span>
                        <input type="text" id="code" name="code" class="form-control text-uppercase border-start-0 @error('code') is-invalid @enderror" value="{{ old('code', $coupon->code) }}" placeholder="e.g. SUMMER50" style="border-top-right-radius: 12px; border-bottom-right-radius: 12px; height: 46px; font-family: monospace; font-weight: 700; letter-spacing: 1px; font-size: 14.5px; border-color: #e2e8f0;" required>
                    </div>
                    <div class="form-text text-muted small" style="font-size: 12px;">Unique code that students enter at checkout.</div>
                    @error('code')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="type" class="form-label fw-semibold small text-muted">Discount Type <span class="text-danger">*</span></label>
                    <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" style="border-radius: 12px; height: 46px; font-size: 13.5px; border-color: #e2e8f0;" required>
                        <option value="percentage" {{ old('type', $coupon->type) === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                        <option value="fixed" {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}>Fixed Amount ({{ currency_code() }})</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="value" class="form-label fw-semibold small text-muted">Discount Value <span class="text-danger">*</span></label>
                    <input type="number" id="value" name="value" step="0.01" min="0" class="form-control @error('value') is-invalid @enderror" value="{{ old('value', $coupon->value) }}" placeholder="e.g. 10.00" style="border-radius: 12px; height: 46px; font-size: 13.5px; border-color: #e2e8f0;" required>
                    @error('value')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="course_id" class="form-label fw-semibold small text-muted">Restrict to Course (Optional)</label>
                    <select id="course_id" name="course_id" class="form-select @error('course_id') is-invalid @enderror" style="border-radius: 12px; height: 46px; font-size: 13.5px; border-color: #e2e8f0;">
                        <option value="">All your courses</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ old('course_id', $coupon->course_id) == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                        @endforeach
                    </select>
                    <div class="form-text text-muted small" style="font-size: 12px;">Select a course to restrict this coupon's usage. Leave empty to apply to all of your courses.</div>
                    @error('course_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label fw-semibold small text-muted">Status <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" style="border-radius: 12px; height: 46px; font-size: 13.5px; border-color: #e2e8f0;" required>
                        <option value="active" {{ old('status', $coupon->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $coupon->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="usage_limit" class="form-label fw-semibold small text-muted">Usage Limit (Optional)</label>
                    <input type="number" id="usage_limit" name="usage_limit" min="1" class="form-control @error('usage_limit') is-invalid @enderror" value="{{ old('usage_limit', $coupon->usage_limit) }}" placeholder="Unlimited if left empty" style="border-radius: 12px; height: 46px; font-size: 13.5px; border-color: #e2e8f0;">
                    @error('usage_limit')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="valid_from" class="form-label fw-semibold small text-muted">Valid From (Optional)</label>
                    <input type="datetime-local" id="valid_from" name="valid_from" class="form-control @error('valid_from') is-invalid @enderror" value="{{ old('valid_from', $coupon->valid_from ? $coupon->valid_from->format('Y-m-d\TH:i') : '') }}" style="border-radius: 12px; height: 46px; font-size: 13.5px; border-color: #e2e8f0;">
                    @error('valid_from')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="valid_to" class="form-label fw-semibold small text-muted">Valid To (Optional)</label>
                    <input type="datetime-local" id="valid_to" name="valid_to" class="form-control @error('valid_to') is-invalid @enderror" value="{{ old('valid_to', $coupon->valid_to ? $coupon->valid_to->format('Y-m-d\TH:i') : '') }}" style="border-radius: 12px; height: 46px; font-size: 13.5px; border-color: #e2e8f0;">
                    @error('valid_to')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('instructor.coupons.index') }}" class="eduex-reset-btn" style="border-radius: 30px;">Cancel</a>
                    <button type="submit" class="eduex-filter-btn px-4 py-2" style="border-radius: 30px; font-weight: 600;">
                        <i class="hgi-stroke hgi-pencil-edit-02 me-1"></i> Update Coupon
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
