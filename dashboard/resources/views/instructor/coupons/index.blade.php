@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('instructor.manage_coupons') }}</h2>
                <span class="eduex-badge-count-pill">{{ $coupons->total() }}</span>
            </div>
            <p class="eduex-greeting-subtitle mb-0">Create promotional coupons to offer discounts on your courses and boost student enrollments.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('instructor.coupons.create') }}" class="eduex-filter-btn d-flex align-items-center gap-2 px-3 py-2" style="border-radius: 30px; font-weight: 600;">
                <i class="hgi-stroke hgi-plus-sign"></i> <span>New Coupon</span>
            </a>
        </div>
    </div>

    <!-- Coupons Table Card -->
    <div class="eduex-modern-table-card mb-4">
        @if ($coupons->count())
            <div class="table-responsive">
                <table class="table align-middle eduex-modern-table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Code</th>
                            <th>Discount</th>
                            <th>Course Restriction</th>
                            <th>Usage</th>
                            <th>Validity</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($coupons as $coupon)
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 32px; height: 32px; background: rgba(var(--eduex-primary-rgb, 99, 91, 255), 0.08); color: var(--eduex-primary, #635bff); font-size: 14px;">
                                            <i class="hgi-stroke hgi-ticket-02"></i>
                                        </div>
                                        <span class="badge font-monospace px-2.5 py-1.5" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid var(--eduex-primary-border, #ede9fe); letter-spacing: 0.5px;">
                                            {{ $coupon->code }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-bold text-dark" style="font-size: 14px;">
                                            @if($coupon->type === 'percentage')
                                                {{ (float)$coupon->value }}% OFF
                                            @else
                                                {{ currency_format((float)$coupon->value) }} OFF
                                            @endif
                                        </span>
                                        <span class="badge rounded-pill bg-light text-secondary border font-inter" style="font-size: 10.5px; padding: 2px 7px;">
                                            {{ ucfirst($coupon->type) }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    @if($coupon->course)
                                        <div class="d-flex align-items-center gap-1.5 text-secondary" style="font-size: 13px; font-weight: 500;">
                                            <i class="hgi-stroke hgi-book-open-01 text-primary" style="font-size: 14px;"></i>
                                            <span class="text-truncate" style="max-width: 220px;" title="{{ $coupon->course->title }}">{{ $coupon->course->title }}</span>
                                        </div>
                                    @else
                                        <span class="badge bg-light text-secondary border font-inter px-2.5 py-1" style="font-size: 11px; border-radius: 6px;">
                                            All Own Courses
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace px-2.5 py-1" style="font-size: 12px;">
                                        {{ $coupon->used_count }} / {{ $coupon->usage_limit ?? '∞' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column text-muted small" style="font-size: 11.5px; gap: 2px;">
                                        <span class="d-flex align-items-center gap-1">
                                            <i class="hgi-stroke hgi-calendar-03 text-secondary" style="font-size: 12px;"></i>
                                            <span>From: {{ $coupon->valid_from ? $coupon->valid_from->format('M d, Y') : 'Always' }}</span>
                                        </span>
                                        <span class="d-flex align-items-center gap-1">
                                            <i class="hgi-stroke hgi-time-02 text-secondary" style="font-size: 12px;"></i>
                                            <span>To: {{ $coupon->valid_to ? $coupon->valid_to->format('M d, Y') : 'Never' }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    @if($coupon->isValidNow())
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1 font-semibold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;">
                                            <i class="hgi-stroke hgi-checkmark-circle-02"></i> Valid
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 font-semibold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;">
                                            <i class="hgi-stroke hgi-cancel-circle"></i> Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end align-items-center gap-2">
                                        <a href="{{ route('instructor.coupons.edit', $coupon->id) }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center justify-content-center" style="border-radius: 8px; width: 32px; height: 32px; padding: 0;" title="Edit Coupon">
                                            <i class="hgi-stroke hgi-pencil-edit-02" style="font-size: 14px;"></i>
                                        </a>
                                        <form action="{{ route('instructor.coupons.destroy', $coupon->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this coupon?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center justify-content-center" style="border-radius: 8px; width: 32px; height: 32px; padding: 0;" title="Delete Coupon">
                                                <i class="hgi-stroke hgi-delete-02" style="font-size: 14px;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($coupons->hasPages())
                <div class="d-flex justify-content-center py-3 border-top">
                    {{ $coupons->links('pagination::bootstrap-4') }}
                </div>
            @endif
        @else
            <div class="text-center py-5">
                <div class="py-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 64px; height: 64px; background: rgba(var(--eduex-primary-rgb, 99, 91, 255), 0.08); color: var(--eduex-primary, #635bff); font-size: 28px;">
                        <i class="hgi-stroke hgi-ticket-02"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">No Coupons Yet</h6>
                    <p class="text-muted small mb-3">Create promotional coupons to offer discounts on your courses and boost enrollments.</p>
                    <a href="{{ route('instructor.coupons.create') }}" class="eduex-filter-btn d-inline-flex align-items-center gap-1 px-4 py-2" style="border-radius: 30px; font-weight: 600;">
                        <i class="hgi-stroke hgi-plus-sign"></i> <span>Create First Coupon</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
