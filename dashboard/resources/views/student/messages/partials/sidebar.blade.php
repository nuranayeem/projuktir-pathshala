<div class="eduex-messenger-sidebar-header">
    <div class="messenger-promo-card">
        <div class="d-flex align-items-center gap-2">
            <div style="width: 34px; height: 34px; border-radius: 10px; background: #ffffff; color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(0,0,0,0.06); flex-shrink: 0;">
                <i class="hgi-stroke hgi-bubble-chat" style="font-size: 18px;"></i>
            </div>
            <div>
                <h6 class="mb-0 fw-bold text-dark" style="font-size: 13.5px;">Platform Community</h6>
                <small class="text-muted" style="font-size: 11px;">Direct instructor consultations</small>
            </div>
        </div>
        <button class="btn btn-sm btn-primary p-0 d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#newChatModal" style="width: 30px; height: 30px; border-radius: 8px; background: var(--eduex-primary, #635bff); border: none;" title="New Message">
            <i class="hgi-stroke hgi-plus-sign" style="font-size: 16px;"></i>
        </button>
    </div>

    <!-- Search Input -->
    <div class="messenger-search-wrap">
        <i class="hgi-stroke hgi-search-01"></i>
        <input type="text" id="messenger-filter-input" class="messenger-search-input" placeholder="Search conversations...">
    </div>

    <!-- Filter Tabs -->
    <div class="messenger-tabs-wrap">
        <a href="{{ route('student.messages.index') }}" class="messenger-tab-link {{ ($tab ?? 'inbox') === 'inbox' ? 'active' : '' }}">
            <i class="hgi-stroke hgi-inbox" style="font-size: 13px;"></i>
            <span>Inbox</span>
        </a>
        <a href="{{ route('student.messages.requests') }}" class="messenger-tab-link {{ ($tab ?? '') === 'requests' ? 'active' : '' }}">
            <i class="hgi-stroke hgi-sent" style="font-size: 13px;"></i>
            <span>Sent Requests</span>
        </a>
    </div>
</div>

<div class="eduex-messenger-list" id="messenger-list">
    @forelse($conversations as $conv)
        @php
            $isActive = isset($activeId) && (int)$activeId === (int)$conv->id;
        @endphp
        <a href="{{ route('student.messages.show', $conv->id) }}" 
           class="messenger-item-card {{ $isActive ? 'active' : '' }}" 
           data-name="{{ strtolower($conv->instructor->name) }}"
           data-id="{{ $conv->id }}">
            <div class="messenger-avatar-wrap">
                <div class="messenger-avatar-img">
                    @if($conv->instructor->profile_photo)
                        <img src="{{ asset('storage/' . $conv->instructor->profile_photo) }}" alt="{{ $conv->instructor->name }}">
                    @else
                        {{ strtoupper(substr($conv->instructor->name, 0, 1)) }}
                    @endif
                </div>
                <span class="messenger-status-dot"></span>
            </div>
            <div class="messenger-info">
                <div class="messenger-info-top">
                    <h6 class="messenger-contact-name">{{ $conv->instructor->name }}</h6>
                    <span class="messenger-time">
                        {{ $conv->last_message_at ? $conv->last_message_at->diffForHumans(null, true, true) : $conv->created_at->diffForHumans(null, true, true) }}
                    </span>
                </div>
                <div class="d-flex align-items-center justify-content-between gap-1">
                    <p class="messenger-preview">
                        @if($conv->latestMessage)
                            @if($conv->latestMessage->sender_id === $user->id)
                                <span class="fw-semibold">You: </span>
                            @endif
                            {{ Str::limit($conv->latestMessage->body ?? '📎 Attachment', 36) }}
                        @elseif(!$conv->is_accepted)
                            <span class="text-warning"><i class="hgi-stroke hgi-time-02"></i> Pending request</span>
                        @else
                            <span class="text-muted">No messages yet</span>
                        @endif
                    </p>
                    @if(isset($conv->unread_count) && $conv->unread_count > 0)
                        <span class="messenger-unread-dot"></span>
                    @endif
                </div>
            </div>
        </a>
    @empty
        <div class="text-center py-5 px-3">
            <div class="mb-2 d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 50%; background: #f1f5f9; color: #94a3b8;">
                <i class="hgi-stroke hgi-bubble-chat" style="font-size: 22px;"></i>
            </div>
            <h6 class="fw-bold text-dark mb-1" style="font-size: 13.5px;">No conversations</h6>
            <p class="text-muted small mb-3" style="font-size: 12px;">Start a message with your instructor</p>
            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newChatModal" style="border-radius: 8px; font-size: 12px; padding: 5px 12px;">
                <i class="hgi-stroke hgi-plus-sign me-1"></i> New Message
            </button>
        </div>
    @endforelse
</div>
