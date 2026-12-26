@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Back Link -->
    <div class="mb-3">
        <a href="{{ route('instructor.assignments.index') }}" 
           class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold font-inter" 
           style="font-size: 13px; transition: color 0.15s ease;">
            <i class="hgi-stroke hgi-arrow-left-01" style="font-size: 16px;"></i>
            <span>{{ __('instructor.back_to_assignments') }}</span>
        </a>
    </div>

    <!-- Overview Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4" style="border: 1px solid #eef2f6 !important;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-3">
            <div>
                <span class="badge rounded-pill bg-light text-secondary mb-1 px-2 py-1" style="font-size: 11px;">
                    <i class="hgi-stroke hgi-book-open-01 me-1"></i> {{ optional($assignment->topic->course)->title ?? __('instructor.unknown_course') }}
                </span>
                <h3 class="fw-bold text-dark mb-1" style="font-size: 20px;">{{ $assignment->title }}</h3>
            </div>
            <div class="d-flex gap-2">
                <span class="badge rounded-pill bg-light text-dark px-3 py-2 fw-semibold" style="font-size: 12px;">
                    Total: {{ $assignment->submissions_count }}
                </span>
                <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-2 fw-semibold" style="font-size: 12px;">
                    Pending: {{ $assignment->pending_submissions_count }}
                </span>
                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2 fw-semibold" style="font-size: 12px;">
                    Graded: {{ $assignment->graded_submissions_count }}
                </span>
            </div>
        </div>

        @if ($assignment->instructions || $assignment->description)
            <div class="p-3 rounded-3 mt-2" style="background: #f8fafc; border: 1px solid #f1f5f9; font-size: 13px; color: #475569;">
                <div class="fw-bold text-dark mb-1">{{ __('instructor.instructions') }}</div>
                <div>{!! $assignment->instructions ?: $assignment->description !!}</div>
            </div>
        @endif
    </div>

    <!-- Filter & Submissions Table Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4" style="border: 1px solid #eef2f6 !important;">
        <!-- Filters Form -->
        <form method="GET" action="{{ route('instructor.assignments.show', $assignment->id) }}" class="row g-3 align-items-end mb-4 pb-3 border-bottom">
            <div class="col-md-5 col-12">
                <label for="status-filter" class="form-label small fw-bold text-secondary mb-1">{{ __('instructor.status_col') }}</label>
                <select id="status-filter" name="status" class="form-select eduex-form-input" style="border-radius: 10px;">
                    <option value="">All Statuses</option>
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" {{ $statusFilter === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-12">
                <label for="search-input" class="form-label small fw-bold text-secondary mb-1">Search Student</label>
                <input type="text" id="search-input" name="search" class="form-control eduex-form-input" value="{{ $searchTerm ?? $searchQuery ?? request('search', '') }}" placeholder="Student name or email..." style="border-radius: 10px;">
            </div>
            <div class="col-md-3 col-12 d-flex gap-2">
                <button type="submit" class="eduex-filter-btn flex-grow-1" style="border-radius: 10px;">
                    <i class="hgi-stroke hgi-filter"></i> <span>Filter</span>
                </button>
                @if ($statusFilter || ($searchTerm ?? $searchQuery ?? request('search')))
                    <a href="{{ route('instructor.assignments.show', $assignment->id) }}" class="eduex-reset-btn" style="border-radius: 10px;">
                        <i class="hgi-stroke hgi-refresh"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Submissions Table -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f8fafc; border-bottom: 2px solid #edf2f7;">
                    <tr>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.student') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.submitted_at') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.status_col') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.grade') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold text-end">{{ __('instructor.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $submission)
                        @php
                            $status = $submission->status;
                            $badgeClass = $status === 'graded' ? 'bg-success-subtle text-success' : ($status === 'pending' ? 'bg-warning-subtle text-warning' : 'bg-info-subtle text-info');
                        @endphp
                        <tr>
                            <td class="py-3 px-3">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $submission->user->profile_photo ? asset('storage/' . $submission->user->profile_photo) : asset('assets/front/img/home-1/courses/client-01.png') }}"
                                         alt="{{ $submission->user->name }}" class="rounded-circle shadow-sm"
                                         style="width: 38px; height: 38px; object-fit: cover;">
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $submission->user->name }}</div>
                                        <span class="text-muted small" style="font-size: 11px;">{{ $submission->user->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3 text-muted small">
                                {{ optional($submission->submitted_at)->format('M d, Y h:i A') ?? '—' }}
                            </td>
                            <td class="py-3 px-3">
                                <span class="badge rounded-pill {{ $badgeClass }} px-2 py-1 fw-bold" style="font-size: 11px;">
                                    {{ $statusOptions[$status] ?? ucfirst($status) }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="fw-bold text-dark" style="font-size: 14px;">
                                    {{ $submission->grade !== null ? $submission->grade . '%' : '—' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-end">
                                <a href="{{ route('instructor.assignments.submissions.show', $submission->id) }}" class="eduex-filter-btn py-1 px-3" style="border-radius: 20px; font-size: 12px;">
                                    <i class="hgi-stroke hgi-pencil-edit-02 me-1"></i> Review & Grade
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="empty-icon-circle mb-3 mx-auto" style="width: 50px; height: 50px; border-radius: 50%; background: #f8fafc; color: #94a3b8; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                                    <i class="hgi-stroke hgi-inbox"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">{{ __('instructor.no_submissions_found') }}</h6>
                                <p class="text-muted small mb-0">{{ __('instructor.no_submissions_desc') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($submissions->hasPages())
            <div class="mt-4 pt-3 border-top">
                {{ $submissions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
