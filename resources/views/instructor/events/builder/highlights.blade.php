@extends('layouts.instructor')

@section('content')
@php
    $highlights = collect(
        old(
            'highlights',
            $event->highlights
                ->map(
                    fn($highlight) => [
                        'title' => $highlight->title,
                        'description' => $highlight->description,
                    ],
                )
                ->toArray(),
        ),
    )
        ->map(
            fn($highlight) => [
                'title' => $highlight['title'] ?? '',
                'description' => $highlight['description'] ?? '',
            ],
        )
        ->values()
        ->toArray();

    while (count($highlights) < 3) {
        $highlights[] = ['title' => '', 'description' => ''];
    }
@endphp

<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <a href="{{ route('instructor.events.schedule.edit', $event) }}" class="d-inline-flex align-items-center gap-1 text-decoration-none text-muted fw-semibold small mb-2">
                <i class="hgi-stroke hgi-arrow-left-01"></i> Previous Step
            </a>
            <h3 class="eduex-greeting-title mb-1" style="font-size: 22px;">Event Highlights</h3>
            <p class="text-muted mb-0 small">Spotlight the most compelling features, perks, or key takeaways for attendees.</p>
        </div>
    </div>

    <!-- Steps Wizard Navigation -->
    @include('instructor.events.builder.partials.steps', ['steps' => $steps])

    <!-- Form Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5" style="border: 1px solid #eef2f6 !important;">
        <form action="{{ route('instructor.events.highlights.update', $event) }}" method="POST">
            @csrf
            @method('PUT')

            @error('highlights')
                <div class="alert alert-danger rounded-3 mb-4">{{ $message }}</div>
            @enderror

            <div class="row g-4" id="highlights-list">
                @foreach ($highlights as $index => $highlight)
                    <div class="col-12 highlight-card">
                        <div class="card border-0 rounded-4 p-4" style="background: #f8fafc; border: 1px solid #e2e8f0 !important;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 28px; height: 28px; border-radius: 8px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700;">
                                        {{ $index + 1 }}
                                    </div>
                                    <h5 class="fw-bold text-dark mb-0" style="font-size: 15px;">
                                        <span class="highlight-number">Highlight {{ $index + 1 }}</span>
                                    </h5>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge rounded-pill bg-white text-muted border px-2 py-1" style="font-size: 11px;">Optional</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-highlight-btn rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                        <i class="hgi-stroke hgi-delete-02"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary mb-1">Highlight Title</label>
                                <input type="text" class="form-control eduex-form-input bg-white" style="border-radius: 10px;"
                                    name="highlights[{{ $index }}][title]"
                                    value="{{ $highlight['title'] }}" placeholder="e.g. Hands-on coding sessions with live feedback"
                                    data-field="title">
                            </div>

                            <div>
                                <label class="form-label small fw-bold text-secondary mb-1">Description</label>
                                <textarea class="form-control eduex-form-input bg-white" style="border-radius: 10px;"
                                    name="highlights[{{ $index }}][description]" rows="3"
                                    placeholder="Explain why this highlight is valuable for attendees." data-field="description">{{ $highlight['description'] }}</textarea>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @error('highlights.*.description')
                <div class="text-danger small mt-2">{{ $message }}</div>
            @enderror

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-3 border-top mt-4">
                <div class="d-flex gap-2">
                    <a href="{{ route('instructor.events.schedule.edit', $event) }}" class="eduex-reset-btn" style="border-radius: 10px; text-decoration: none;">
                        <i class="hgi-stroke hgi-arrow-left-01 me-1"></i> Back
                    </a>
                    <button type="button" class="eduex-reset-btn" id="add-highlight-btn" style="border-radius: 10px;">
                        <i class="hgi-stroke hgi-plus-sign me-1"></i> Add Another Highlight
                    </button>
                </div>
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
        const highlightsList = document.getElementById('highlights-list');
        const addButton = document.getElementById('add-highlight-btn');

        if (!highlightsList || !addButton) return;

        const createHighlightCard = (index) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'col-12 highlight-card';

            wrapper.innerHTML = `
                <div class="card border-0 rounded-4 p-4" style="background: #f8fafc; border: 1px solid #e2e8f0 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 28px; height: 28px; border-radius: 8px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700;">
                                ${index + 1}
                            </div>
                            <h5 class="fw-bold text-dark mb-0" style="font-size: 15px;">
                                <span class="highlight-number">Highlight ${index + 1}</span>
                            </h5>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge rounded-pill bg-white text-muted border px-2 py-1" style="font-size: 11px;">Optional</span>
                            <button type="button" class="btn btn-sm btn-outline-danger remove-highlight-btn rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                <i class="hgi-stroke hgi-delete-02"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary mb-1">Highlight Title</label>
                        <input type="text" class="form-control eduex-form-input bg-white" style="border-radius: 10px;" name="highlights[${index}][title]" data-field="title" placeholder="e.g. Hands-on coding sessions with live feedback">
                    </div>
                    <div>
                        <label class="form-label small fw-bold text-secondary mb-1">Description</label>
                        <textarea class="form-control eduex-form-input bg-white" style="border-radius: 10px;" name="highlights[${index}][description]" data-field="description" rows="3" placeholder="Explain why this highlight is valuable for attendees."></textarea>
                    </div>
                </div>
            `;
            return wrapper;
        };

        const reindexHighlights = () => {
            const cards = highlightsList.querySelectorAll('.highlight-card');
            cards.forEach((card, index) => {
                const number = card.querySelector('.highlight-number');
                if (number) number.textContent = `Highlight ${index + 1}`;

                card.querySelectorAll('[data-field]').forEach((field) => {
                    const attribute = field.getAttribute('data-field');
                    field.setAttribute('name', `highlights[${index}][${attribute}]`);
                });

                const removeBtn = card.querySelector('.remove-highlight-btn');
                if (removeBtn) {
                    removeBtn.classList.toggle('d-none', cards.length === 1);
                }
            });
        };

        addButton.addEventListener('click', function(event) {
            event.preventDefault();
            const newIndex = highlightsList.querySelectorAll('.highlight-card').length;
            const newCard = createHighlightCard(newIndex);
            highlightsList.appendChild(newCard);
            reindexHighlights();

            const firstInput = newCard.querySelector('input');
            if (firstInput) firstInput.focus();
        });

        highlightsList.addEventListener('click', function(event) {
            const removeButton = event.target.closest('.remove-highlight-btn');
            if (!removeButton) return;

            event.preventDefault();
            const card = removeButton.closest('.highlight-card');
            if (card) {
                card.remove();
                reindexHighlights();
            }
        });

        reindexHighlights();
    });
</script>
@endpush
@endsection
