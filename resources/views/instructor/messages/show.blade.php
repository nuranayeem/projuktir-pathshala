@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container p-0">
    <div class="eduex-messenger-wrapper view-chat">
        <!-- Left Sidebar (Conversations List) -->
        <aside class="eduex-messenger-sidebar">
            @include('instructor.messages.partials.sidebar', ['activeId' => $conversation->id])
        </aside>

        <!-- Right Main Chat Pane -->
        <main class="eduex-messenger-main">
            <!-- Chat Header -->
            <div class="eduex-messenger-header">
                <div class="d-flex align-items-center gap-3">
                    <!-- Mobile Back Link -->
                    <a href="{{ route('instructor.messages.index') }}" class="eduex-reset-btn py-1 px-2 messenger-back-btn" style="border-radius: 8px;" title="Back to conversations">
                        <i class="hgi-stroke hgi-arrow-left-02"></i>
                    </a>

                    <div class="messenger-avatar-wrap" style="width: 38px; height: 38px;">
                        <div class="messenger-avatar-img">
                            @if($conversation->student->profile_photo)
                                <img src="{{ asset('storage/' . $conversation->student->profile_photo) }}" alt="{{ $conversation->student->name }}">
                            @else
                                {{ strtoupper(substr($conversation->student->name, 0, 1)) }}
                            @endif
                        </div>
                        <span class="messenger-status-dot"></span>
                    </div>

                    <div>
                        <h5 class="fw-bold text-dark mb-0" style="font-size: 14.5px;">{{ $conversation->student->name }}</h5>
                        @if(!$conversation->is_accepted)
                            <div class="d-inline-flex align-items-center gap-1 text-warning" style="font-size: 11.5px; font-weight: 600;">
                                <i class="hgi-stroke hgi-time-02"></i>
                                <span>Message request</span>
                            </div>
                        @else
                            <div class="text-muted" style="font-size: 11.5px; font-weight: 500;">Enrolled Student</div>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <!-- Enrolled Courses Button -->
                    <div class="position-relative">
                        <button class="eduex-reset-btn px-3 d-inline-flex align-items-center gap-1" type="button" id="enrolled-courses-btn" style="height: 36px; font-size: 12px; border-radius: 10px; font-weight: 600;">
                            <i class="hgi-stroke hgi-book-open-01 text-primary"></i>
                            <span class="d-none d-sm-inline">Courses</span>
                            <span class="badge rounded-pill ms-1 {{ $enrolledCourses->count() > 0 ? 'bg-success' : 'bg-secondary' }}" style="font-size: 10.5px;">{{ $enrolledCourses->count() }}</span>
                            <i class="hgi-stroke hgi-arrow-down-01 ms-1" style="font-size: 11px;"></i>
                        </button>

                        <!-- Enrolled Courses Panel -->
                        <div id="enrolled-courses-panel" style="display:none; position:fixed; z-index:9999; background:white; min-width:280px; max-width:320px; border-radius:14px; padding:12px; box-shadow:0 12px 36px rgba(0,0,0,0.12); border:1px solid #e2e8f0;">
                            <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom">
                                <strong class="text-secondary small">Enrolled Courses</strong>
                                <span class="badge bg-light text-dark">{{ $enrolledCourses->count() }}</span>
                            </div>
                            @forelse($enrolledCourses as $course)
                                <div class="d-flex align-items-center gap-2 py-2 px-2 rounded-3" style="transition: background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                                    <div style="width: 34px; height: 34px; border-radius: 8px; overflow: hidden; flex-shrink: 0; background: #f1f5f9;">
                                        @if ($course->featured_image)
                                            <img src="{{ asset('storage/' . $course->featured_image) }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                                        @else
                                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                                                <i class="hgi-stroke hgi-book-02 text-muted" style="font-size: 15px;"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <span class="text-truncate small fw-semibold text-dark">{{ $course->title }}</span>
                                </div>
                            @empty
                                <div class="text-center py-3 text-muted small">
                                    <i class="hgi-stroke hgi-information-circle d-block mb-1" style="font-size: 20px;"></i>
                                    Not enrolled in any of your courses
                                </div>
                            @endforelse
                        </div>
                    </div>

                    @if (!$conversation->is_accepted)
                        <button class="btn btn-sm btn-success d-inline-flex align-items-center gap-1" id="accept-request-btn" style="border-radius: 10px; font-size: 12px; font-weight: 600; height: 36px; padding: 0 12px;">
                            <i class="hgi-stroke hgi-checkmark-circle-02"></i> Accept
                        </button>
                        <button class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1" id="decline-request-btn" style="border-radius: 10px; font-size: 12px; font-weight: 600; height: 36px; padding: 0 12px;">
                            <i class="hgi-stroke hgi-cancel-01"></i> Decline
                        </button>
                    @endif
                </div>
            </div>

            @if (!$conversation->is_accepted)
                <div class="alert alert-warning m-3 mb-0 rounded-3 d-flex align-items-center gap-2 small" style="border-radius: 12px;">
                    <i class="hgi-stroke hgi-information-circle" style="font-size: 18px;"></i>
                    <span>This is a <strong>message request</strong> from a student not enrolled in any of your courses. Accept to continue or decline to remove.</span>
                </div>
            @endif

            <!-- Chat Messages Body -->
            <div class="eduex-messenger-body" id="chat-container">
                <div class="chat-date-divider">
                    <span>Messages</span>
                </div>

                <div class="ai-chat-messages" id="chat-messages">
                    @forelse($messages as $message)
                        @include('student.messages.partials.message-bubble', [
                            'msg' => $message,
                            'isMe' => $message->sender_id === $user->id,
                        ])
                    @empty
                        <div class="text-center py-5 my-auto" id="empty-state">
                            <div class="mb-3 d-inline-flex align-items-center justify-content-center" 
                                 style="width: 52px; height: 52px; border-radius: 50%; background: var(--eduex-primary-light, #eff6ff); color: var(--eduex-primary, #2563eb);">
                                <i class="hgi hgi-stroke hgi-rounded hgi-conversation" style="font-size: 24px;"></i>
                            </div>
                            <h6 style="font-weight: 700; color: #1e293b; font-size: 15px;" class="mb-1">
                                Start the conversation
                            </h6>
                            <p class="text-muted mb-0 mx-auto" style="max-width: 340px; font-size: 13px; line-height: 1.5;">
                                Send a message to begin chatting with {{ $conversation->student->name }}.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Chat Input Footer -->
            <div class="eduex-messenger-footer">
                <form id="chat-form" enctype="multipart/form-data" class="m-0">
                    @csrf
                    <!-- File Preview Box -->
                    <div id="file-preview" class="mb-2 d-flex flex-wrap gap-2" style="display: none !important;"></div>

                    <div class="messenger-input-container">
                        <label for="file-input" class="messenger-attach-btn m-0" title="Attach files">
                            <i class="hgi-stroke hgi-attachment-01"></i>
                        </label>
                        <input type="file" id="file-input" name="files[]" multiple style="display: none;" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.zip">

                        <input type="text" 
                               id="message-input" 
                               class="messenger-text-input" 
                               placeholder="Send a message..." 
                               autocomplete="off">

                        <button type="submit" class="messenger-send-btn" id="send-btn">
                            <i class="hgi-stroke hgi-sent" style="font-size: 15px;"></i>
                            <span class="d-none d-sm-inline">Send</span>
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>

@push('scripts')
<script>
    const studentAvatarUrl = "{{ $conversation->student->profile_photo ? asset('storage/' . $conversation->student->profile_photo) : '' }}";
    const studentInitial = "{{ strtoupper(substr($conversation->student->name, 0, 1)) }}";

    $(document).ready(function() {
        const chatContainer = document.getElementById('chat-container');
        const chatMessages = document.getElementById('chat-messages');
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');
        let selectedFiles = [];
        let lastMessageId = {{ $messages->last()?->id ?? 0 }};
        let pollXhr = null;
        let isPolling = false;
        const renderedIds = new Set();

        function scrollToBottom() {
            if (chatContainer) {
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }
        }
        scrollToBottom();

        // Instant sidebar filter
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

        // Enrolled courses panel toggle
        $('#enrolled-courses-btn').on('click', function(e) {
            e.stopPropagation();
            const panel = $('#enrolled-courses-panel');
            if (panel.is(':visible')) {
                panel.hide();
                return;
            }
            const btnRect = this.getBoundingClientRect();
            panel.css({
                top: (btnRect.bottom + 6) + 'px',
                right: (window.innerWidth - btnRect.right) + 'px',
                left: 'auto'
            }).show();
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('#enrolled-courses-panel, #enrolled-courses-btn').length) {
                $('#enrolled-courses-panel').hide();
            }
        });

        // File selection
        $('#file-input').on('change', function() {
            const files = Array.from(this.files);
            selectedFiles = files;
            const preview = $('#file-preview');
            preview.empty();
            if (files.length > 0) {
                preview.css('display', 'flex !important').show();
                files.forEach(function(file, i) {
                    preview.append(`<div class="file-preview-chip">
                        <i class="hgi-stroke hgi-file-02"></i> <span>${escapeHtml(file.name)}</span>
                        <button type="button" class="btn-close btn-close-sm ms-1" data-index="${i}" style="font-size: 9px;"></button>
                    </div>`);
                });
            } else {
                preview.hide();
            }
        });

        $(document).on('click', '.file-preview-chip .btn-close', function() {
            const idx = $(this).data('index');
            selectedFiles.splice(idx, 1);
            $(this).parent().remove();
            if (selectedFiles.length === 0) $('#file-preview').hide();
        });

        // Send message
        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (!message && selectedFiles.length === 0) return;

            messageInput.disabled = true;
            document.getElementById('send-btn').disabled = true;

            const emptyState = document.getElementById('empty-state');
            if (emptyState) emptyState.remove();

            // Optimistic message
            if (message) {
                appendLocalMessage(message, true);
            }
            messageInput.value = '';

            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            if (message) formData.append('message', message);
            selectedFiles.forEach(f => formData.append('files[]', f));

            $.ajax({
                url: "{{ route('instructor.messages.send', $conversation->id) }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.message) {
                        renderedIds.add(res.message.id);
                        lastMessageId = res.message.id;
                        if (res.message.attachments && res.message.attachments.length > 0) {
                            renderServerMessage(res.message, true);
                        }
                    }
                    messageInput.disabled = false;
                    document.getElementById('send-btn').disabled = false;
                    messageInput.focus();
                    selectedFiles = [];
                    $('#file-preview').empty().hide();
                    $('#file-input').val('');
                },
                error: function(xhr) {
                    messageInput.disabled = false;
                    document.getElementById('send-btn').disabled = false;
                    messageInput.focus();
                    if (typeof ToastMagic !== 'undefined') {
                        ToastMagic.error(xhr.responseJSON?.message || 'Failed to send message');
                    }
                }
            });
        });

        // Polling for incoming messages
        function startPolling() {
            if (isPolling) return;
            isPolling = true;

            pollXhr = $.ajax({
                url: "{{ route('instructor.messages.poll', $conversation->id) }}?last_id=" + lastMessageId,
                method: 'GET',
                timeout: 30000,
                success: function(res) {
                    isPolling = false;
                    if (res.messages && res.messages.length > 0) {
                        res.messages.forEach(function(msg) {
                            if (!renderedIds.has(msg.id)) {
                                renderServerMessage(msg, msg.sender_id === {{ $user->id }});
                                renderedIds.add(msg.id);
                            }
                            lastMessageId = msg.id;
                        });
                    }
                    startPolling();
                },
                error: function(xhr, status) {
                    isPolling = false;
                    if (status !== 'abort') {
                        setTimeout(startPolling, 3000);
                    }
                }
            });
        }
        startPolling();

        // Accept / Decline handlers
        $('#accept-request-btn').on('click', function() {
            const btn = $(this);
            btn.prop('disabled', true);
            $.post("{{ route('instructor.messages.accept', $conversation->id) }}", {
                _token: '{{ csrf_token() }}'
            }, function() {
                location.reload();
            });
        });

        $('#decline-request-btn').on('click', function() {
            if (!confirm('Decline this request?')) return;
            $.post("{{ route('instructor.messages.decline', $conversation->id) }}", {
                _token: '{{ csrf_token() }}'
            }, function() {
                window.location.href = "{{ route('instructor.messages.requests') }}";
            });
        });

        function appendLocalMessage(text, isMe) {
            const html = `
                <div class="chat-message-item user-message-item">
                    <div class="chat-message-content">
                        <div class="user-bubble">
                            ${escapeHtml(text).replace(/\n/g, '<br>')}
                        </div>
                        <div class="message-time-text">Just now</div>
                    </div>
                </div>
            `;
            chatMessages.insertAdjacentHTML('beforeend', html);
            scrollToBottom();
        }

        function renderServerMessage(msg, isMe) {
            const cls = isMe ? 'user-message-item' : 'other-message-item';
            let bodyHtml = msg.body ? escapeHtml(msg.body).replace(/\n/g, '<br>') : '';
            let attachHtml = '';
            if (msg.attachments && msg.attachments.length > 0) {
                attachHtml += '<div class="d-flex flex-column gap-1 ' + (msg.body ? 'mt-2' : '') + '">';
                msg.attachments.forEach(function(att) {
                    if (att.file_type && att.file_type.startsWith('image/')) {
                        attachHtml += `<img src="/storage/${att.file_path}" class="chat-attachment-img" onclick="window.open(this.src)" alt="${escapeHtml(att.file_name)}">`;
                    } else {
                        attachHtml += `<a href="/storage/${att.file_path}" target="_blank" class="chat-attachment-pill">
                            <i class="hgi-stroke hgi-file-02" style="font-size: 14px;"></i>
                            <span class="text-truncate" style="max-width: 180px;">${escapeHtml(att.file_name)}</span>
                        </a>`;
                    }
                });
                attachHtml += '</div>';
            }

            const avatarHtml = !isMe ? `
                <div class="chat-avatar-box" style="width: 28px; height: 28px; font-size: 11px; margin-top: 2px;">
                    ${studentAvatarUrl ? `<img src="${studentAvatarUrl}" alt="Student">` : studentInitial}
                </div>
            ` : '';

            const time = msg.created_at ? new Date(msg.created_at).toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'}) : 'Just now';
            const html = `
                <div class="chat-message-item ${cls}">
                    ${avatarHtml}
                    <div class="chat-message-content">
                        <div class="${isMe ? 'user-bubble' : 'ai-bubble'}">
                            ${bodyHtml}${attachHtml}
                        </div>
                        <div class="message-time-text">${time}</div>
                    </div>
                </div>
            `;
            chatMessages.insertAdjacentHTML('beforeend', html);
            scrollToBottom();
        }

        function escapeHtml(text) {
            return text.replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;").replace(/'/g,"&#039;");
        }
    });
</script>
@endpush
@endsection
