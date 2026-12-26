<div class="eduex-messenger-sidebar-header">
    <div class="messenger-promo-card">
        <div class="d-flex align-items-center gap-2">
            <div style="width: 34px; height: 34px; border-radius: 10px; background: #ffffff; color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(0,0,0,0.06); flex-shrink: 0;">
                <i class="hgi hgi-stroke hgi-rounded hgi-conversation" style="font-size: 18px;"></i>
            </div>
            <div>
                <h6 class="mb-0 fw-bold text-dark" style="font-size: 13.5px;">Student Messages</h6>
                <small class="text-muted" style="font-size: 11px;">Direct student consultations</small>
            </div>
        </div>
    </div>

    <!-- Search Input -->
    <div class="messenger-search-wrap">
        <i class="hgi-stroke hgi-search-01"></i>
        <input type="text" id="messenger-filter-input" class="messenger-search-input" placeholder="Search conversations...">
    </div>

    <!-- Filter Tabs -->
    <div class="messenger-tabs-wrap">
        <a href="{{ route('instructor.messages.index') }}" class="messenger-tab-link {{ ($tab ?? 'inbox') === 'inbox' ? 'active' : '' }}">
            <i class="hgi-stroke hgi-inbox" style="font-size: 13px;"></i>
            <span>Inbox</span>
        </a>
        <a href="{{ route('instructor.messages.requests') }}" class="messenger-tab-link {{ ($tab ?? '') === 'requests' ? 'active' : '' }}">
            <i class="hgi-stroke hgi-mail-receive-01" style="font-size: 13px;"></i>
            <span>Requests</span>
            @if(isset($requestCount) && $requestCount > 0)
                <span class="badge bg-danger rounded-pill ms-1" style="font-size: 10px; padding: 2px 6px;">{{ $requestCount }}</span>
            @endif
        </a>
    </div>
</div>

<div class="eduex-messenger-list" id="messenger-list">
    @forelse($conversations as $conv)
        @php
            $isActive = isset($activeId) && (int)$activeId === (int)$conv->id;
        @endphp
        <a href="{{ route('instructor.messages.show', $conv->id) }}" 
           class="messenger-item-card {{ $isActive ? 'active' : '' }}" 
           data-name="{{ strtolower($conv->student->name) }}"
           data-id="{{ $conv->id }}">
            <div class="messenger-avatar-wrap">
                <div class="messenger-avatar-img">
                    @if($conv->student->profile_photo)
                        <img src="{{ asset('storage/' . $conv->student->profile_photo) }}" alt="{{ $conv->student->name }}">
                    @else
                        {{ strtoupper(substr($conv->student->name, 0, 1)) }}
                    @endif
                </div>
                <span class="messenger-status-dot"></span>
            </div>
            <div class="messenger-info">
                <div class="messenger-info-top">
                    <h6 class="messenger-contact-name">{{ $conv->student->name }}</h6>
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
                            <span class="text-warning"><i class="hgi-stroke hgi-time-02"></i> Message request</span>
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
                <i class="hgi hgi-stroke hgi-rounded hgi-conversation" style="font-size: 22px;"></i>
            </div>
            <h6 class="fw-bold text-dark mb-1" style="font-size: 13.5px;">{{ ($tab ?? 'inbox') === 'inbox' ? 'No conversations yet' : 'No pending requests' }}</h6>
            <p class="text-muted small mb-0" style="font-size: 12px;">{{ ($tab ?? 'inbox') === 'inbox' ? 'Incoming student messages will appear here' : 'Message requests from non-enrolled students will appear here' }}</p>
        </div>
    @endforelse
</div>
