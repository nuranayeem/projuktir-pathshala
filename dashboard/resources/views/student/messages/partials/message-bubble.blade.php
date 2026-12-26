<div class="chat-message-item {{ $isMe ? 'user-message-item' : 'other-message-item' }}" data-message-id="{{ $msg->id }}">
    @if(!$isMe)
        <div class="chat-avatar-box" style="width: 28px; height: 28px; font-size: 11px; margin-top: 2px;">
            @if($msg->sender && $msg->sender->profile_photo)
                <img src="{{ asset('storage/' . $msg->sender->profile_photo) }}" alt="{{ $msg->sender->name }}">
            @else
                {{ strtoupper(substr($msg->sender->name ?? 'I', 0, 1)) }}
            @endif
        </div>
    @endif

    <div class="chat-message-content">
        <div class="{{ $isMe ? 'user-bubble' : 'ai-bubble' }}">
            @if($msg->body)
                <div>{!! nl2br(e($msg->body)) !!}</div>
            @endif

            @if($msg->attachments && $msg->attachments->count())
                <div class="d-flex flex-column gap-1 {{ $msg->body ? 'mt-2' : '' }}">
                    @foreach($msg->attachments as $att)
                        @if($att->is_image)
                            <img src="{{ $att->url }}" class="chat-attachment-img" onclick="window.open(this.src)" alt="{{ $att->file_name }}">
                        @else
                            <a href="{{ $att->url }}" target="_blank" class="chat-attachment-pill">
                                <i class="hgi-stroke hgi-file-02" style="font-size: 14px;"></i>
                                <span class="text-truncate" style="max-width: 180px;">{{ $att->file_name }}</span>
                                <small style="opacity: 0.8;">({{ $att->formatted_size }})</small>
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
        <div class="message-time-text">
            {{ $msg->created_at->format('M d, H:i') }}
        </div>
    </div>
</div>
