{{-- The roll number and the batches, on the first page and "My Courses" of the student: app/Site/AddBatches.php --}}
<div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4" data-student-batches>
    <div class="d-flex flex-wrap align-items-center gap-2 {{ $batches->isNotEmpty() ? 'mb-3 pb-3 border-bottom' : '' }}">
        <span class="text-muted small">Roll number</span>
        @if ($roll)
            <strong class="text-dark" style="font-size: 17px;">{{ $roll }}</strong>
        @else
            <span class="text-dark small">You get it when your first paid course is confirmed</span>
        @endif
    </div>
    @foreach ($batches as $batch)
        @php($state = $batch->state())
        <div class="d-flex flex-column flex-md-row justify-content-between gap-1 gap-md-4 {{ $loop->last ? '' : 'mb-3' }}">
            <div>
                <strong class="text-dark">{{ $batch->name }}</strong>
                <span class="badge rounded-pill bg-light text-secondary border ms-1">{{ App\Site\Batch::MODES[$batch->mode][1] }}</span>
                <div class="text-muted small">{{ $batch->course->title }}</div>
            </div>
            <div class="text-md-end small text-muted">
                @if ($batch->starts_on)
                    <div>{{ ['running' => 'Started', 'finished' => 'Finished'][$state] ?? 'Starts' }}: {{ ($state === 'finished' ? $batch->ends_on : $batch->starts_on)->format('j F Y') }}</div>
                @endif
                <div>{{ $batch->time()['en'] ?? '' }}</div>
            </div>
        </div>
    @endforeach
</div>
