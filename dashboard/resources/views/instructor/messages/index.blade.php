@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container p-0">
    <div class="eduex-messenger-wrapper view-list">
        <!-- Sidebar -->
        <aside class="eduex-messenger-sidebar">
            @include('instructor.messages.partials.sidebar', ['activeId' => null])
        </aside>

        <!-- Main Content (Desktop Empty Selection Pane) -->
        <main class="eduex-messenger-main">
            <div class="messenger-empty-state">
                <div class="mb-3 d-inline-flex align-items-center justify-content-center" 
                     style="width: 64px; height: 64px; border-radius: 50%; background: var(--eduex-primary-light, #eff6ff); color: var(--eduex-primary, #2563eb);">
                    <i class="hgi hgi-stroke hgi-rounded hgi-conversation" style="font-size: 32px;"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2" style="font-size: 17px;">Student Messages</h5>
                <p class="text-muted mb-0 mx-auto" style="max-width: 380px; font-size: 13.5px; line-height: 1.5;">
                    Select a conversation from the list to answer course questions, manage requests, and chat directly with your students.
                </p>
            </div>
        </main>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Instant sidebar list filter
        $('#messenger-filter-input').on('input', function() {
            const query = $(this).val().toLowerCase().trim();
            $('.messenger-item-card').each(function() {
                const name = $(this).data('name') || '';
                if (name.indexOf(query) !== -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
    });
</script>
@endpush
@endsection
