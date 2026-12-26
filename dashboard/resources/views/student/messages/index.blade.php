@extends('layouts.student')

@section('content')
<div class="eduex-assignments-container p-0">
    <div class="eduex-messenger-wrapper view-list">
        <!-- Sidebar -->
        <aside class="eduex-messenger-sidebar">
            @include('student.messages.partials.sidebar', ['activeId' => null])
        </aside>

        <!-- Main Content (Desktop Empty Selection Pane) -->
        <main class="eduex-messenger-main">
            <div class="messenger-empty-state">
                <div class="mb-3 d-inline-flex align-items-center justify-content-center" 
                     style="width: 64px; height: 64px; border-radius: 50%; background: var(--eduex-primary-light, #eff6ff); color: var(--eduex-primary, #2563eb);">
                    <i class="hgi-stroke hgi-bubble-chat" style="font-size: 32px;"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2" style="font-size: 17px;">Your Messages</h5>
                <p class="text-muted mb-4 mx-auto" style="max-width: 380px; font-size: 13.5px; line-height: 1.5;">
                    Select a conversation from the list to view chat history, or send a new direct message to your instructor.
                </p>
                <button class="eduex-filter-btn px-4" data-bs-toggle="modal" data-bs-target="#newChatModal" style="height: 40px; border-radius: 12px; font-size: 13px;">
                    <i class="hgi-stroke hgi-comment-add-02"></i>
                    <span>Start New Message</span>
                </button>
            </div>
        </main>
    </div>
</div>

<!-- New Chat Modal -->
<div class="modal fade" id="newChatModal" tabindex="-1" aria-labelledby="newChatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow" style="overflow: hidden;">
            <div class="modal-header px-4 py-3" style="background: #ffffff; border-bottom: 1px solid #f1f5f9;">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: var(--eduex-primary-light, #eff6ff); color: var(--eduex-primary, #2563eb); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                        <i class="hgi-stroke hgi-comment-add-02"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="newChatModalLabel" style="font-size: 16px;">New Message</h5>
                        <span class="text-muted small">Connect directly with an instructor</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Search Instructor</label>
                    <div class="position-relative">
                        <input type="text" id="instructor-search" class="form-control eduex-form-input ps-4 pe-4" 
                               placeholder="Type instructor name..." autocomplete="off">
                    </div>
                    <div id="instructor-results" class="mt-2" style="max-height: 200px; overflow-y: auto;"></div>
                </div>
                <div class="mb-3" id="message-group" style="display: none;">
                    <label class="form-label small fw-bold text-secondary">Initial Message</label>
                    <textarea id="first-message" class="form-control eduex-form-input" rows="3" 
                              placeholder="Write your message or question..." style="height: auto;"></textarea>
                </div>
                <input type="hidden" id="selected-instructor-id" value="">
            </div>
            <div class="modal-footer px-4 py-3" style="border-top: 1px solid #f1f5f9; background: #fafbfc;">
                <button type="button" class="eduex-reset-btn" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="eduex-filter-btn" id="start-chat-btn" disabled>
                    <i class="hgi-stroke hgi-sent"></i>
                    <span>Send Message</span>
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        let searchTimer = null;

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

        // Instructor search for modal
        $('#instructor-search').on('input', function() {
            clearTimeout(searchTimer);
            const q = $(this).val().trim();
            if (q.length < 2) {
                $('#instructor-results').html('');
                return;
            }
            searchTimer = setTimeout(function() {
                $.get("{{ route('student.messages.instructors.search') }}", { q: q }, function(data) {
                    let html = '';
                    data.forEach(function(inst) {
                        const avatar = inst.profile_photo
                            ? `<img src="/storage/${inst.profile_photo}" style="width:34px;height:34px;border-radius:50%;object-fit:cover;">`
                            : `<div style="width:34px;height:34px;border-radius:50%;background:var(--eduex-primary-light, #eff6ff);color:var(--eduex-primary, #2563eb);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;">${inst.name.charAt(0).toUpperCase()}</div>`;
                        html += `<div class="d-flex align-items-center gap-2 p-2 rounded instructor-option mb-1" style="cursor:pointer; background:#f8fafc; border:1px solid #e2e8f0;" data-id="${inst.id}" data-name="${inst.name}">
                            ${avatar}
                            <div>
                                <strong style="font-size:13.5px; color:#1e293b;">${inst.name}</strong><br>
                                <small class="text-muted" style="font-size:11.5px;">${inst.specialization || 'Instructor'}</small>
                            </div>
                        </div>`;
                    });
                    if (!html) html = '<p class="text-muted p-2 small mb-0">No instructors found</p>';
                    $('#instructor-results').html(html);
                });
            }, 300);
        });

        // Select instructor
        $(document).on('click', '.instructor-option', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            $('#selected-instructor-id').val(id);
            $('#instructor-search').val(name);
            $('#instructor-results').html('');
            $('#message-group').slideDown();
            $('#start-chat-btn').prop('disabled', false);
        });

        // Start chat
        $('#start-chat-btn').on('click', function() {
            const btn = $(this);
            btn.prop('disabled', true).html('<i class="hgi-stroke hgi-loading fa-spin"></i> <span>Sending...</span>');

            $.ajax({
                url: "{{ route('student.messages.start') }}",
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    instructor_id: $('#selected-instructor-id').val(),
                    message: $('#first-message').val()
                },
                success: function(res) {
                    window.location.href = res.redirect;
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="hgi-stroke hgi-sent"></i> <span>Send Message</span>');
                    if (typeof ToastMagic !== 'undefined') {
                        ToastMagic.error(xhr.responseJSON?.message || 'Something went wrong');
                    }
                }
            });
        });
    });
</script>
@endpush
@endsection
