@extends('layouts.student')

@section('content')
<div class="eduex-assignments-container">
    <!-- Top Greeting / Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('student.ai_assistant') }}</h2>
                <span class="badge rounded-pill text-white font-inter" style="font-size: 11px; background: var(--eduex-primary); padding: 4px 10px; font-weight: 700;">
                    <i class="hgi-stroke hgi-sparkles me-1"></i> AI Powered
                </span>
            </div>
            <p class="eduex-greeting-subtitle mb-0">
                {{ __('student.ai_assistant_subtitle') ?? 'Get instant guidance on coursework, explain complex concepts, and boost your study productivity.' }}
            </p>
        </div>
    </div>

    <!-- AI Chat Card -->
    <div class="eduex-ai-chat-card">
        <!-- Chat Header -->
        <div class="eduex-ai-chat-header">
            <div class="d-flex align-items-center gap-3">
                <div class="eduex-ai-avatar">
                    <i class="hgi-stroke hgi-bot"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-0" style="font-size: 14.5px;">{{ site_name() }} AI Assistant</h5>
                    <div class="d-inline-flex align-items-center gap-1 text-success" style="font-size: 11.5px; font-weight: 600;">
                        <span class="live-dot-pulse" style="width: 7px; height: 7px; background: #10b981;"></span>
                        <span>Online & Ready</span>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge" style="background: #f8fafc; border: 1px solid #e2e8f0; color: #64748b; font-weight: 600; font-size: 11.5px; padding: 6px 12px; border-radius: 8px;">
                    <i class="hgi-stroke hgi-sparkles text-primary me-1"></i> Smart Tutor
                </span>
            </div>
        </div>

        <!-- Chat Body -->
        <div class="eduex-ai-chat-body" id="chat-container">
            <div class="ai-chat-messages" id="chat-messages">
                @forelse($messages as $message)
                    <div class="chat-message-item {{ $message->is_ai ? 'ai-message-item' : 'user-message-item' }}">
                        @if($message->is_ai)
                            <div class="ai-avatar-sm" title="AI Assistant">
                                <i class="hgi-stroke hgi-bot"></i>
                            </div>
                        @else
                            <div class="user-avatar-sm" title="{{ Auth::user()->name }}">
                                @if(Auth::user()->profile_photo)
                                    <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="{{ Auth::user()->name }}">
                                @else
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                @endif
                            </div>
                        @endif

                        <div class="chat-message-content">
                            @if($message->is_ai)
                                <div class="ai-bubble ai-markdown-content" data-raw-content="{{ base64_encode($message->message) }}">
                                    {!! nl2br(e($message->message)) !!}
                                </div>
                            @else
                                <div class="user-bubble">
                                    {!! nl2br(e($message->message)) !!}
                                </div>
                            @endif
                            <div class="message-time-text">
                                {{ $message->created_at->format('M d, H:i') }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 my-auto" id="empty-state">
                        <div class="mb-3 d-inline-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px; border-radius: 50%; background: var(--eduex-primary-light); color: var(--eduex-primary);">
                            <i class="hgi-stroke hgi-bot" style="font-size: 30px;"></i>
                        </div>
                        <h5 style="font-weight: 700; color: #1e293b; font-size: 17px;" class="mb-1">
                            How can I help your learning today?
                        </h5>
                        <p class="text-muted mb-4 mx-auto" style="max-width: 420px; font-size: 13.5px; line-height: 1.5;">
                            Ask me to explain lessons, solve doubts, summarize concepts, or draft study schedules.
                        </p>

                        <!-- Prompt Suggestions -->
                        <div class="d-flex flex-wrap justify-content-center gap-2 mx-auto" style="max-width: 640px;">
                            <button type="button" class="ai-prompt-suggestion-chip" onclick="applySuggestion('Explain a difficult topic from my courses in simple words')">
                                <i class="hgi-stroke hgi-idea-01 text-warning"></i>
                                <span>Explain a difficult topic simply</span>
                            </button>
                            <button type="button" class="ai-prompt-suggestion-chip" onclick="applySuggestion('Summarize key study tips for preparing for exams')">
                                <i class="hgi-stroke hgi-note-01 text-primary"></i>
                                <span>Exam preparation tips</span>
                            </button>
                            <button type="button" class="ai-prompt-suggestion-chip" onclick="applySuggestion('Give me 3 practice questions to test my knowledge')">
                                <i class="hgi-stroke hgi-help-circle text-success"></i>
                                <span>Practice questions</span>
                            </button>
                            <button type="button" class="ai-prompt-suggestion-chip" onclick="applySuggestion('How can I create an effective daily study plan?')">
                                <i class="hgi-stroke hgi-calendar-03 text-info"></i>
                                <span>Daily study plan</span>
                            </button>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Chat Composer Footer -->
        <div class="eduex-ai-chat-footer">
            <form id="chat-form" class="m-0">
                @csrf
                <div class="d-flex align-items-center gap-2">
                    <input type="text" 
                           id="message-input" 
                           class="form-control eduex-form-input" 
                           placeholder="{{ __('student.type_message_placeholder') ?? 'Ask anything about your courses...' }}" 
                           autocomplete="off"
                           style="height: 44px; font-size: 13.5px; border-radius: 12px;">
                    <button type="submit" class="eduex-filter-btn px-4" id="send-btn" style="height: 44px; border-radius: 12px;">
                        <i class="hgi-stroke hgi-sent" style="font-size: 16px;"></i>
                        <span>Send</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<script>
    const userAvatarUrl = "{{ Auth::user()->profile_photo ? asset('storage/' . Auth::user()->profile_photo) : '' }}";
    const userInitial = "{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}";

    function renderMarkdown(text) {
        if (!text) return '';
        if (typeof marked !== 'undefined' && typeof marked.parse === 'function') {
            try {
                marked.setOptions({
                    gfm: true,
                    breaks: true
                });
                return marked.parse(text);
            } catch (e) {
                console.warn('Markdown parse error, falling back:', e);
            }
        }
        
        // Simple fallback
        let html = escapeHtml(text);
        html = html.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        html = html.replace(/\*(.*?)\*/g, '<em>$1</em>');
        html = html.replace(/`(.*?)`/g, '<code>$1</code>');
        html = html.replace(/\n/g, '<br>');
        return html;
    }

    function scrollToBottom() {
        const chatContainer = document.getElementById('chat-container');
        if (chatContainer) {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }
    }

    function applySuggestion(text) {
        const input = document.getElementById('message-input');
        if (input) {
            input.value = text;
            $('#chat-form').submit();
        }
    }

    function decodeBase64Utf8(str) {
        try {
            return decodeURIComponent(escape(atob(str)));
        } catch (e) {
            try {
                return atob(str);
            } catch (err) {
                return str;
            }
        }
    }

    function parseExistingAiMessages() {
        document.querySelectorAll('.ai-markdown-content').forEach(el => {
            const rawB64 = el.getAttribute('data-raw-content');
            if (rawB64) {
                const rawText = decodeBase64Utf8(rawB64);
                el.innerHTML = renderMarkdown(rawText);
            }
        });
    }

    $(document).ready(function() {
        const chatContainer = document.getElementById('chat-container');
        const chatMessages = document.getElementById('chat-messages');
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');
        const sendBtn = document.getElementById('send-btn');
        
        parseExistingAiMessages();
        scrollToBottom();

        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const message = messageInput.value.trim();
            if (!message) return;
            
            messageInput.disabled = true;
            sendBtn.disabled = true;
            
            const emptyState = document.getElementById('empty-state');
            if (emptyState) emptyState.remove();

            // Render User Avatar HTML
            const userAvatarHtml = userAvatarUrl 
                ? `<div class="user-avatar-sm"><img src="${userAvatarUrl}" alt="You"></div>`
                : `<div class="user-avatar-sm">${userInitial}</div>`;
            
            // Append User Message
            const userHtml = `
                <div class="chat-message-item user-message-item">
                    ${userAvatarHtml}
                    <div class="chat-message-content">
                        <div class="user-bubble">
                            ${escapeHtml(message).replace(/\n/g, '<br>')}
                        </div>
                        <div class="message-time-text">Just now</div>
                    </div>
                </div>
            `;
            chatMessages.insertAdjacentHTML('beforeend', userHtml);
            scrollToBottom();
            messageInput.value = '';
            
            // Typing Indicator
            const typingHtml = `
                <div class="chat-message-item ai-message-item" id="typing-indicator">
                    <div class="ai-avatar-sm">
                        <i class="hgi-stroke hgi-bot"></i>
                    </div>
                    <div class="chat-message-content">
                        <div class="ai-bubble">
                            <div class="ai-typing-indicator">
                                <span></span><span></span><span></span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            chatMessages.insertAdjacentHTML('beforeend', typingHtml);
            scrollToBottom();
            
            $.ajax({
                url: "{{ route('student.ai-chat.send') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    message: message
                },
                success: function(response) {
                    const typingElem = document.getElementById('typing-indicator');
                    if (typingElem) typingElem.remove();
                    
                    const aiText = response.ai_message && response.ai_message.message 
                        ? response.ai_message.message 
                        : "I'm here to help!";

                    const formattedAiHtml = renderMarkdown(aiText);

                    const aiHtml = `
                        <div class="chat-message-item ai-message-item">
                            <div class="ai-avatar-sm">
                                <i class="hgi-stroke hgi-bot"></i>
                            </div>
                            <div class="chat-message-content">
                                <div class="ai-bubble">
                                    ${formattedAiHtml}
                                </div>
                                <div class="message-time-text">Just now</div>
                            </div>
                        </div>
                    `;
                    chatMessages.insertAdjacentHTML('beforeend', aiHtml);
                    scrollToBottom();
                },
                error: function(xhr) {
                    const typingElem = document.getElementById('typing-indicator');
                    if (typingElem) typingElem.remove();
                    
                    const errorHtml = `
                        <div class="chat-message-item ai-message-item">
                            <div class="ai-avatar-sm">
                                <i class="hgi-stroke hgi-bot"></i>
                            </div>
                            <div class="chat-message-content">
                                <div class="ai-bubble text-danger">
                                    Sorry, something went wrong. Please try again.
                                </div>
                                <div class="message-time-text">Just now</div>
                            </div>
                        </div>
                    `;
                    chatMessages.insertAdjacentHTML('beforeend', errorHtml);
                    scrollToBottom();
                },
                complete: function() {
                    messageInput.disabled = false;
                    sendBtn.disabled = false;
                    messageInput.focus();
                }
            });
        });
        
        function escapeHtml(text) {
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }
    });
</script>
@endpush
@endsection