@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Back Link -->
    <div class="mb-3">
        <a href="{{ route('instructor.quizzes.index') }}" 
           class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold font-inter" 
           style="font-size: 13px; transition: color 0.15s ease;">
            <i class="hgi-stroke hgi-arrow-left-01" style="font-size: 16px;"></i>
            <span>{{ __('instructor.back_to_quizzes') }}</span>
        </a>
    </div>

    <!-- Overview Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4" style="border: 1px solid #eef2f6 !important;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-3">
            <div>
                <span class="badge rounded-pill bg-light text-secondary mb-1 px-2 py-1" style="font-size: 11px;">
                    <i class="hgi-stroke hgi-book-open-01 me-1"></i> {{ optional($quiz->topic->course)->title ?? __('instructor.unknown_course') }}
                </span>
                <h3 class="fw-bold text-dark mb-1" style="font-size: 20px;">{{ $quiz->title }}</h3>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <span class="badge rounded-pill bg-light text-dark px-3 py-2 fw-semibold" style="font-size: 12px;">
                    Passing: {{ $quiz->passing_score }}%
                </span>
                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2 fw-semibold" style="font-size: 12px;">
                    Attempts: {{ $stats['total_attempts'] }}
                </span>
                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2 fw-semibold" style="font-size: 12px;">
                    Passed: {{ $stats['passed_attempts'] }}
                </span>
                <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 fw-semibold" style="font-size: 12px;">
                    Failed: {{ $stats['failed_attempts'] }}
                </span>
                <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-2 fw-semibold" style="font-size: 12px;">
                    Avg Score: {{ $stats['average_score'] !== null ? $stats['average_score'] . '%' : '—' }}
                </span>
            </div>
        </div>

        @if($stats['average_time'] ?? false)
            <div class="p-2 px-3 rounded-3 mt-1 d-inline-flex align-items-center gap-2" style="background: #f8fafc; border: 1px solid #f1f5f9; font-size: 12.5px; color: #475569;">
                <i class="hgi-stroke hgi-time-02 text-primary"></i>
                <span><strong>Avg Completion Time:</strong> {{ $stats['average_time'] }}</span>
            </div>
        @endif
    </div>

    <!-- Filter & Attempts Table Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4" style="border: 1px solid #eef2f6 !important;">
        <!-- Filters Form -->
        <form method="GET" action="{{ route('instructor.quizzes.show', $quiz) }}" class="row g-3 align-items-end mb-4 pb-3 border-bottom">
            <div class="col-md-5 col-12">
                <label for="attempt-status-filter" class="form-label small fw-bold text-secondary mb-1">{{ __('instructor.result') }}</label>
                <select id="attempt-status-filter" name="status" class="form-select eduex-form-input" style="border-radius: 10px;">
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" {{ $statusFilter === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-12">
                <label for="attempt-search" class="form-label small fw-bold text-secondary mb-1">{{ __('instructor.search') }}</label>
                <input type="search" id="attempt-search" name="search" class="form-control eduex-form-input"
                    value="{{ $searchTerm ?? request('search', '') }}" placeholder="{{ __('instructor.search_student_placeholder') }}" style="border-radius: 10px;">
            </div>
            <div class="col-md-3 col-12 d-flex gap-2">
                <button type="submit" class="eduex-filter-btn flex-grow-1" style="border-radius: 10px;">
                    <i class="hgi-stroke hgi-filter"></i> <span>Filter</span>
                </button>
                @if (($statusFilter ?? 'all') !== 'all' || ($searchTerm ?? request('search')))
                    <a href="{{ route('instructor.quizzes.show', $quiz) }}" class="eduex-reset-btn" style="border-radius: 10px;">
                        <i class="hgi-stroke hgi-refresh"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Attempts Table -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f8fafc; border-bottom: 2px solid #edf2f7;">
                    <tr>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.student') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.score') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.result') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">{{ __('instructor.time_spent') }}</th>
                        <th class="py-3 px-3 text-secondary small fw-bold text-end">{{ __('instructor.completed_at') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attempts as $attempt)
                        @php
                            $isPassed = $attempt->is_passed;
                            $badgeClass = $isPassed ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger';
                        @endphp
                        <tr>
                            <td class="py-3 px-3">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $attempt->user->profile_photo ? asset('storage/' . $attempt->user->profile_photo) : asset('assets/front/img/home-1/courses/client-01.png') }}"
                                         alt="{{ $attempt->user->name }}" class="rounded-circle shadow-sm"
                                         style="width: 38px; height: 38px; object-fit: cover;">
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $attempt->user->name }}</div>
                                        <span class="text-muted small" style="font-size: 11px;">{{ $attempt->user->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3">
                                <span class="fw-bold text-dark" style="font-size: 14px;">
                                    {{ $attempt->score }}%
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="badge rounded-pill {{ $badgeClass }} px-2 py-1 fw-bold" style="font-size: 11px;">
                                    {{ $isPassed ? __('instructor.passed') : __('instructor.failed') }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-muted small">
                                {{ $attempt->time_spent ?? '—' }}
                            </td>
                            <td class="py-3 px-3 text-muted small text-end">
                                {{ optional($attempt->completed_at)->format('M d, Y h:i A') ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="empty-icon-circle mb-3 mx-auto" style="width: 50px; height: 50px; border-radius: 50%; background: #f8fafc; color: #94a3b8; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                                    <i class="hgi-stroke hgi-help-circle"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">{{ __('instructor.no_attempts_found') }}</h6>
                                <p class="text-muted small mb-0">{{ __('instructor.no_attempts_desc') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($attempts->hasPages())
            <div class="mt-4 pt-3 border-top">
                {{ $attempts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
