@extends('layouts.instructor')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center p-4" style="background: #f8fafc;">
    <div class="eduex-card p-4 p-md-5 text-center shadow-sm" style="max-width: 600px; width: 100%; border-radius: 20px;">
        <div class="mb-4">
            @if ($rejection_reason != null)
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 80px; height: 80px; background: rgba(239, 68, 68, 0.12); color: #ef4444; font-size: 36px;">
                    <i class="hgi-stroke hgi-cancel-circle"></i>
                </div>
            @else
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 80px; height: 80px; background: var(--eduex-primary-light, #eff6ff); color: var(--eduex-primary, #2563eb); font-size: 36px;">
                    <i class="hgi-stroke hgi-hourglass-02"></i>
                </div>
            @endif
        </div>

        <h3 class="fw-bold text-dark mb-2">
            @if ($rejection_reason != null)
                {{ __('instructor.application_rejected') }}
            @else
                {{ __('instructor.application_under_review') }}
            @endif
        </h3>

        <h6 class="text-muted fw-semibold mb-3">{{ __('instructor.thank_you_interest') }}</h6>

        @if ($rejection_reason != null)
            <p class="text-secondary small mb-3">{{ __('instructor.rejected_desc') }}</p>
            <div class="p-3 rounded-3 bg-danger-subtle text-danger border border-danger-subtle small fw-medium mb-4">
                <strong>Reason:</strong> {{ $rejection_reason }}
            </div>
        @else
            <p class="text-secondary small mb-3">{{ __('instructor.received_desc') }}</p>
            @if($approval_reason)
                <div class="p-3 rounded-3 bg-success-subtle text-success border border-success-subtle small fw-medium mb-4">
                    {{ $approval_reason }}
                </div>
            @endif
        @endif

        <div class="d-flex justify-content-center gap-2">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-secondary px-4 py-2" style="border-radius: 30px; font-weight: 600;">
                    <i class="hgi-stroke hgi-logout-01 me-1"></i> {{ __('instructor.logout') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
