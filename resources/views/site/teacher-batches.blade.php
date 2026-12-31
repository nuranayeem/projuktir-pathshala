{{-- The batches of the own courses and their students: app/Site/BatchController.php. It looks like "Students" --}}
@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <div class="mb-4">
        <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">Batches</h3>
        <p class="text-muted mb-0 small">The batches of your courses and their students.</p>
    </div>

    @if ($batches->isNotEmpty())
        <div class="row g-3 mb-4">
            @foreach ($batches as $one)
                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('instructor.batches', $batch?->id === $one->id ? [] : ['batch' => $one->id]) }}"
                        class="card border-0 shadow-sm rounded-4 bg-white p-3 h-100 text-decoration-none"
                        @if ($batch?->id === $one->id) aria-current="true" style="outline: 2px solid var(--eduex-primary, #635bff);" @endif>
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <strong class="text-dark">{{ $one->name }}</strong>
                            <span class="badge rounded-pill bg-light text-secondary border">{{ App\Site\Batch::STATES[$one->state()][1] }}</span>
                        </div>
                        <span class="text-dark small">{{ $one->course->title }}</span>
                        <span class="text-muted small">{{ App\Site\Batch::MODES[$one->mode][1] }}{{ $one->starts_on ? ' · '.$one->starts_on->format('j M Y') : '' }}{{ $one->ends_on ? ' – '.$one->ends_on->format('j M Y') : '' }}</span>
                        <span class="text-muted small">{{ $one->time()['en'] ?? '' }}</span>
                        <span class="text-muted small">{{ $one->taken }}{{ $one->seats ? ' of '.$one->seats : '' }} {{ Str::plural('student', $one->seats ?? $one->taken) }}</span>
                    </a>
                </div>
            @endforeach
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
        <form method="GET" action="{{ route('instructor.batches') }}" class="d-flex gap-2 mb-3">
            @if ($batch)
                <input type="hidden" name="batch" value="{{ $batch->id }}">
            @endif
            <input type="search" name="search" value="{{ $search }}" class="form-control eduex-form-input" style="max-width: 340px; border-radius: 10px;"
                placeholder="Roll, name, batch or course" aria-label="Search students">
            <button type="submit" class="eduex-filter-btn" style="border-radius: 10px;">Search</button>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f8fafc;">
                    <tr>
                        @foreach (['Roll', 'Student', 'Course', 'Batch'] as $name)
                            <th class="py-3 px-3 text-secondary small fw-bold">{{ $name }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td class="py-3 px-3 fw-bold text-dark text-nowrap">{{ $student->roll ?? '–' }}</td>
                            <td class="py-3 px-3"><a href="{{ route('instructor.students.show', $student->user_id) }}">{{ $student->name }}</a></td>
                            <td class="py-3 px-3">{{ $student->course }}</td>
                            <td class="py-3 px-3 text-nowrap">{{ $student->batch ?? '–' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-5">No students here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($students->hasPages())
            <nav class="d-flex justify-content-between mt-3" aria-label="Pages">
                <a href="{{ $students->previousPageUrl() }}" @class(['btn btn-light border', 'invisible' => $students->onFirstPage()])>Previous</a>
                <span class="text-muted small align-self-center">{{ $students->currentPage() }} / {{ $students->lastPage() }}</span>
                <a href="{{ $students->nextPageUrl() }}" @class(['btn btn-light border', 'invisible' => ! $students->hasMorePages()])>Next</a>
            </nav>
        @endif
    </div>
</div>
@endsection
