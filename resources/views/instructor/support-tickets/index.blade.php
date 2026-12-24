@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container p-0">
    <div class="eduex-messenger-wrapper {{ $activeTicket ? 'view-chat' : 'view-list' }}">
        
        <!-- Sidebar: Tickets List -->
        <aside class="eduex-messenger-sidebar">
            <div class="eduex-messenger-sidebar-header">
                <div class="messenger-promo-card">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 34px; height: 34px; border-radius: 10px; background: #ffffff; color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(0,0,0,0.06); flex-shrink: 0;">
                            <i class="hgi-stroke hgi-headset" style="font-size: 18px;"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 13.5px;">Instructor Support</h6>
                            <small class="text-muted" style="font-size: 11px;">Dedicated partner helpdesk</small>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-primary p-0 d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#newTicketModal" style="width: 30px; height: 30px; border-radius: 8px; background: var(--eduex-primary, #635bff); border: none;" title="New Support Ticket">
                        <i class="hgi-stroke hgi-plus-sign" style="font-size: 16px;"></i>
                    </button>
                </div>

                <!-- Search Input -->
                <div class="messenger-search-wrap">
                    <i class="hgi-stroke hgi-search-01"></i>
                    <input type="text" id="ticket-filter-input" class="messenger-search-input" placeholder="Search tickets by # or subject...">
                </div>

                <!-- Filter Tabs -->
                <div class="messenger-tabs-wrap">
                    <a href="{{ route('instructor.support-tickets.index') }}" class="messenger-tab-link {{ ($filters['status'] ?? 'all') === 'all' ? 'active' : '' }}">
                        <i class="hgi-stroke hgi-inbox" style="font-size: 13px;"></i>
                        <span>All ({{ $metrics['total'] }})</span>
                    </a>
                    <a href="{{ route('instructor.support-tickets.index', ['status' => 'open']) }}" class="messenger-tab-link {{ ($filters['status'] ?? '') === 'open' ? 'active' : '' }}">
                        <i class="hgi-stroke hgi-time-02" style="font-size: 13px;"></i>
                        <span>Open ({{ $metrics['open'] + $metrics['in_progress'] }})</span>
                    </a>
                    <a href="{{ route('instructor.support-tickets.index', ['status' => 'resolved']) }}" class="messenger-tab-link {{ ($filters['status'] ?? '') === 'resolved' ? 'active' : '' }}">
                        <i class="hgi-stroke hgi-checkmark-circle-01" style="font-size: 13px;"></i>
                        <span>Resolved ({{ $metrics['resolved'] }})</span>
                    </a>
                </div>
            </div>

            <!-- Ticket Items List -->
            <div class="eduex-messenger-list" id="ticket-list">
                @forelse($tickets as $ticket)
                    @php
                        $isActive = $activeTicket && (int)$activeTicket->id === (int)$ticket->id;
                    @endphp
                    <a href="{{ route('instructor.support-tickets.show', $ticket->id) }}" 
                       class="messenger-item-card {{ $isActive ? 'active' : '' }}" 
                       data-subject="{{ strtolower($ticket->subject) }}"
                       data-number="{{ strtolower($ticket->ticket_number) }}">
                        <div class="messenger-avatar-wrap">
                            <div class="messenger-avatar-img" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); font-weight: 700; font-size: 13px;">
                                <i class="hgi-stroke hgi-headset"></i>
                            </div>
                            @if(in_array($ticket->status, ['open', 'in_progress']))
                                <span class="messenger-status-dot" style="background: #10b981;"></span>
                            @endif
                        </div>
                        <div class="messenger-info">
                            <div class="messenger-info-top">
                                <h6 class="messenger-contact-name text-truncate" style="max-width: 140px;">
                                    <span class="text-primary font-monospace small me-1">#{{ $ticket->ticket_number }}</span>
                                </h6>
                                <span class="messenger-time">
                                    {{ $ticket->last_reply_at ? $ticket->last_reply_at->diffForHumans(null, true, true) : $ticket->created_at->diffForHumans(null, true, true) }}
                                </span>
                            </div>
                            <div class="text-dark fw-semibold text-truncate mb-1" style="font-size: 13px;">
                                {{ $ticket->subject }}
                            </div>
                            <div class="d-flex align-items-center justify-content-between gap-1 mt-1">
                                <div class="d-flex align-items-center gap-1">
                                    <span class="badge rounded-pill {{ $ticket->getStatusBadgeClass() }}" style="font-size: 10.5px; padding: 3px 8px;">
                                        {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                    </span>
                                    <span class="badge rounded-pill {{ $ticket->getPriorityBadgeClass() }}" style="font-size: 10.5px; padding: 3px 8px;">
                                        {{ ucfirst($ticket->priority) }}
                                    </span>
                                </div>
                                <span class="text-muted small text-capitalize" style="font-size: 11px;">
                                    {{ $ticket->category }}
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-5 px-3">
                        <div class="mb-2 d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 50%; background: #f1f5f9; color: #94a3b8;">
                            <i class="hgi-stroke hgi-headset" style="font-size: 22px;"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1" style="font-size: 13.5px;">No support tickets</h6>
                        <p class="text-muted small mb-3" style="font-size: 12px;">Have questions regarding payouts, course reviews, or platform features?</p>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newTicketModal" style="border-radius: 8px; font-size: 12px; padding: 5px 12px;">
                            <i class="hgi-stroke hgi-plus-sign me-1"></i> Create Ticket
                        </button>
                    </div>
                @endforelse
            </div>
        </aside>

        <!-- Main Content: Ticket Thread & Actions -->
        <main class="eduex-messenger-main">
            @if($activeTicket)
                <!-- Ticket Chat Header -->
                <div class="eduex-messenger-header">
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('instructor.support-tickets.index', ['view_list_only' => 1]) }}" class="eduex-reset-btn py-1 px-2 messenger-back-btn" style="border-radius: 8px;" title="Back to tickets list">
                            <i class="hgi-stroke hgi-arrow-left-02"></i>
                        </a>

                        <div class="messenger-avatar-wrap" style="width: 38px; height: 38px;">
                            <div class="messenger-avatar-img" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); font-weight: 700;">
                                <i class="hgi-stroke hgi-headset" style="font-size: 18px;"></i>
                            </div>
                        </div>

                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h5 class="fw-bold text-dark mb-0" style="font-size: 15px;">{{ $activeTicket->subject }}</h5>
                                <span class="badge bg-light text-primary font-monospace" style="font-size: 11px;">#{{ $activeTicket->ticket_number }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="badge rounded-pill {{ $activeTicket->getStatusBadgeClass() }}" style="font-size: 11px; padding: 2px 8px;">
                                    {{ ucfirst(str_replace('_', ' ', $activeTicket->status)) }}
                                </span>
                                <span class="badge rounded-pill {{ $activeTicket->getPriorityBadgeClass() }}" style="font-size: 11px; padding: 2px 8px;">
                                    Priority: {{ ucfirst($activeTicket->priority) }}
                                </span>
                                <span class="text-muted small">• Category: <strong class="text-dark text-capitalize">{{ $activeTicket->category }}</strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        @if(!in_array($activeTicket->status, ['closed', 'resolved']))
                            <form action="{{ route('instructor.support-tickets.close', $activeTicket->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to mark this ticket as closed?');">
                                @csrf
                                <button type="submit" class="eduex-reset-btn py-1 px-3" style="font-size: 12px; height: 34px; border-radius: 8px;">
                                    <i class="hgi-stroke hgi-checkmark-circle-02"></i>
                                    <span>Close Ticket</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- Linked Context Card Banner (Course, Payout, or Payment) -->
                @if($activeTicket->course || $activeTicket->withdrawal || $activeTicket->payment)
                    <div class="px-4 py-2 bg-light border-bottom d-flex flex-wrap align-items-center gap-3" style="font-size: 12.5px;">
                        @if($activeTicket->course)
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted"><i class="hgi-stroke hgi-book-open-01 text-primary me-1"></i> Linked Course:</span>
                                <span class="fw-bold text-dark">{{ $activeTicket->course->title }}</span>
                            </div>
                        @endif

                        @if($activeTicket->withdrawal)
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted"><i class="hgi-stroke hgi-wallet-02 text-warning me-1"></i> Linked Payout Request:</span>
                                <span class="fw-bold text-dark">{{ $activeTicket->withdrawal->currency }} {{ number_format($activeTicket->withdrawal->amount, 2) }}</span>
                                <span class="badge bg-white text-secondary border px-2 py-0.5 small">{{ ucfirst($activeTicket->withdrawal->method) }} ({{ ucfirst($activeTicket->withdrawal->status) }})</span>
                            </div>
                        @endif

                        @if($activeTicket->payment)
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted"><i class="hgi-stroke hgi-invoice-01 text-success me-1"></i> Linked Transaction:</span>
                                <span class="fw-bold text-dark">{{ currency_code() }} {{ number_format($activeTicket->payment->amount, 2) }}</span>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Chat Messages Thread -->
                <div class="eduex-messenger-body" id="chat-container">
                    <div class="chat-date-divider">
                        <span>Ticket Created {{ $activeTicket->created_at->format('M d, Y h:i A') }}</span>
                    </div>

                    <div class="ai-chat-messages" id="ticket-messages">
                        @foreach($activeTicket->messages->where('is_internal_note', false) as $msg)
                            @php
                                $isMe = $msg->user_id === $user->id;
                            @endphp
                            <div class="ai-chat-message {{ $isMe ? 'message-user' : 'message-ai' }} mb-3" style="{{ $isMe ? 'align-self: flex-end;' : 'align-self: flex-start;' }}">
                                <div class="d-flex gap-2 {{ $isMe ? 'flex-row-reverse' : 'flex-row' }} align-items-end">
                                    <div class="messenger-avatar-wrap flex-shrink-0" style="width: 32px; height: 32px;">
                                        <div class="messenger-avatar-img" style="font-size: 11px;">
                                            @if($msg->user->profile_photo)
                                                <img src="{{ asset('storage/' . $msg->user->profile_photo) }}" alt="{{ $msg->user->name }}">
                                            @else
                                                {{ strtoupper(substr($msg->user->name, 0, 1)) }}
                                            @endif
                                        </div>
                                    </div>

                                    <div style="max-width: 82%;">
                                        <div class="d-flex align-items-center gap-2 mb-1 {{ $isMe ? 'justify-content-end' : 'justify-content-start' }}">
                                            <span class="fw-bold small text-dark" style="font-size: 12px;">
                                                {{ $isMe ? 'You' : $msg->user->name }}
                                            </span>
                                            @if($msg->is_admin_reply)
                                                <span class="badge bg-primary-subtle text-primary" style="font-size: 9.5px; padding: 1px 6px;">Support Staff</span>
                                            @endif
                                            <span class="text-muted" style="font-size: 10.5px;">{{ $msg->created_at->format('h:i A') }}</span>
                                        </div>

                                        <div class="p-3 rounded-4 {{ $isMe ? 'bg-primary text-white' : 'bg-light text-dark' }}" 
                                             style="font-size: 13.5px; line-height: 1.5; border-radius: 16px; border: {{ $isMe ? 'none' : '1px solid #eef2f6' }};">
                                            {!! nl2br(e($msg->message)) !!}

                                            <!-- Attachments -->
                                            @if($msg->attachments->isNotEmpty())
                                                <div class="mt-2 pt-2 border-top {{ $isMe ? 'border-white-50' : 'border-secondary-subtle' }}">
                                                    <div class="d-flex flex-column gap-1.5">
                                                        @foreach($msg->attachments as $att)
                                                            <a href="{{ $att->url }}" target="_blank" download class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none {{ $isMe ? 'bg-white bg-opacity-10 text-white' : 'bg-white text-dark border' }}" style="font-size: 12px;">
                                                                <i class="hgi-stroke hgi-attachment"></i>
                                                                <span class="text-truncate" style="max-width: 180px;">{{ $att->file_name }}</span>
                                                                <span class="opacity-75 small ms-auto">{{ $att->formatted_size }}</span>
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Ticket Reply Footer Form -->
                <div class="eduex-messenger-footer">
                    @if($activeTicket->isClosed())
                        <div class="mb-2 p-2 px-3 text-center bg-light rounded-3 text-muted" style="font-size: 12px;">
                            <i class="hgi-stroke hgi-lock-password me-1"></i> This ticket is closed. Sending a new reply will automatically reopen it.
                        </div>
                    @endif

                    <form action="{{ route('instructor.support-tickets.reply', $activeTicket->id) }}" method="POST" enctype="multipart/form-data" id="ticketReplyForm" class="m-0">
                        @csrf
                        <!-- File Preview Box -->
                        <div id="reply-file-preview" class="mb-2 d-flex flex-wrap gap-2" style="display: none;"></div>

                        <div class="messenger-input-container">
                            <label for="reply-file-input" class="messenger-attach-btn m-0" title="Attach files">
                                <i class="hgi-stroke hgi-attachment-01"></i>
                            </label>
                            <input type="file" id="reply-file-input" name="attachments[]" multiple style="display: none;" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.zip">

                            <input type="text" 
                                   name="message" 
                                   id="reply-message-input" 
                                   class="messenger-text-input" 
                                   placeholder="Write your reply or provide additional details..." 
                                   required 
                                   autocomplete="off">

                            <button type="submit" class="messenger-send-btn" id="ticket-reply-btn">
                                <i class="hgi-stroke hgi-sent" style="font-size: 15px;"></i>
                                <span class="d-none d-sm-inline">Send Reply</span>
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <!-- Desktop Empty Selection State -->
                <div class="messenger-empty-state">
                    <div class="mb-3 d-inline-flex align-items-center justify-content-center" 
                         style="width: 64px; height: 64px; border-radius: 50%; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff);">
                        <i class="hgi-stroke hgi-headset" style="font-size: 32px;"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2" style="font-size: 17px;">Instructor Support Desk</h5>
                    <p class="text-muted mb-4 mx-auto" style="max-width: 380px; font-size: 13.5px; line-height: 1.5;">
                        Select a support ticket from the list on the left, or create a new inquiry regarding your courses, payouts, or instructor account.
                    </p>
                    <button class="eduex-filter-btn px-4" data-bs-toggle="modal" data-bs-target="#newTicketModal" style="height: 40px; border-radius: 12px; font-size: 13px;">
                        <i class="hgi-stroke hgi-plus-sign"></i>
                        <span>Create Support Ticket</span>
                    </button>
                </div>
            @endif
        </main>
    </div>
</div>

<!-- Create Support Ticket Modal -->
<div class="modal fade" id="newTicketModal" tabindex="-1" aria-labelledby="newTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow" style="overflow: hidden;">
            <div class="modal-header px-4 py-3" style="background: #ffffff; border-bottom: 1px solid #f1f5f9;">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                        <i class="hgi-stroke hgi-headset"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="newTicketModalLabel" style="font-size: 16px;">Create Instructor Support Ticket</h5>
                        <span class="text-muted small">Our administrative staff will assist you promptly</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('instructor.support-tickets.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-secondary">Subject / Inquiry Title <span class="text-danger">*</span></label>
                            <input type="text" name="subject" class="form-control eduex-form-input" placeholder="Brief summary of your inquiry..." required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Category <span class="text-danger">*</span></label>
                            <select name="category" id="instructor-ticket-category-select" class="form-select eduex-form-input" required onchange="handleInstructorCategoryChange(this.value)">
                                <option value="general">General Inquiry</option>
                                <option value="course">Course & Curriculum Support</option>
                                <option value="payout">Payout / Withdrawal Request</option>
                                <option value="payment">Earnings & Commission</option>
                                <option value="technical">Technical / Platform Issue</option>
                                <option value="account">Instructor Profile & Verification</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Priority <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select eduex-form-input" required>
                                <option value="low">Low - Normal Question</option>
                                <option value="medium" selected>Medium - Standard Inquiry</option>
                                <option value="high">High - Important Question</option>
                                <option value="urgent">Urgent - Critical Operational Block</option>
                            </select>
                        </div>

                        <!-- Dynamic Context: Course Selection -->
                        <div class="col-md-12" id="inst-course-context-group" style="display: none;">
                            <label class="form-label small fw-bold text-secondary">Related Course (Optional)</label>
                            <select name="course_id" class="form-select eduex-form-input">
                                <option value="">Select one of your courses...</option>
                                @foreach($eligibleCourses as $course)
                                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Dynamic Context: Payout Selection -->
                        <div class="col-md-12" id="inst-payout-context-group" style="display: none;">
                            <label class="form-label small fw-bold text-secondary">Related Payout Request (Optional)</label>
                            <select name="withdrawal_id" class="form-select eduex-form-input">
                                <option value="">Select a payout request...</option>
                                @foreach($eligibleWithdrawals as $with)
                                    <option value="{{ $with->id }}">
                                        {{ $with->currency }} {{ number_format($with->amount, 2) }} • {{ ucfirst($with->method) }} • Status: {{ ucfirst($with->status) }} ({{ $with->created_at->format('M d, Y') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Dynamic Context: Payment Selection -->
                        <div class="col-md-12" id="inst-payment-context-group" style="display: none;">
                            <label class="form-label small fw-bold text-secondary">Related Earning / Transaction (Optional)</label>
                            <select name="payment_id" class="form-select eduex-form-input">
                                <option value="">Select a payment transaction...</option>
                                @foreach($eligiblePayments as $pay)
                                    <option value="{{ $pay->id }}">
                                        {{ currency_code() }} {{ number_format($pay->amount, 2) }} • {{ ucfirst($pay->payment_method) }} • {{ $pay->created_at->format('M d, Y') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Detailed Message <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control eduex-form-input" rows="4" placeholder="Describe your request in detail..." required style="height: auto;"></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Attachments (Files / Documents)</label>
                            <input type="file" name="attachments[]" multiple class="form-control eduex-form-input" accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.zip,.txt">
                            <div class="form-text small text-muted">Supported: Images, PDF, Word, ZIP (Max 10MB per file)</div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer px-4 py-3" style="border-top: 1px solid #f1f5f9; background: #fafbfc;">
                    <button type="button" class="eduex-reset-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="eduex-filter-btn">
                        <i class="hgi-stroke hgi-sent"></i>
                        <span>Submit Ticket</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Instant filter in tickets sidebar
        $('#ticket-filter-input').on('input', function() {
            const query = $(this).val().toLowerCase().trim();
            $('.messenger-item-card').each(function() {
                const subject = $(this).data('subject') || '';
                const number = $(this).data('number') || '';
                if (subject.indexOf(query) !== -1 || number.indexOf(query) !== -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Auto-scroll chat body
        const container = document.getElementById('chat-container');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }

        // Reply file preview chips
        $('#reply-file-input').on('change', function() {
            const files = Array.from(this.files);
            const preview = $('#reply-file-preview');
            preview.empty();
            if (files.length > 0) {
                preview.show();
                files.forEach(function(file, i) {
                    preview.append(`<div class="file-preview-chip">
                        <i class="hgi-stroke hgi-file-02"></i> <span>${escapeHtml(file.name)}</span>
                        <button type="button" class="btn-close btn-close-sm ms-1 remove-reply-file" data-index="${i}" style="font-size: 9px;"></button>
                    </div>`);
                });
            } else {
                preview.hide();
            }
        });

        $(document).on('click', '.remove-reply-file', function() {
            $('#reply-file-input').val('');
            $('#reply-file-preview').empty().hide();
        });
    });

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function handleInstructorCategoryChange(cat) {
        if (cat === 'course') {
            $('#inst-course-context-group').slideDown();
            $('#inst-payout-context-group').slideUp();
            $('#inst-payment-context-group').slideUp();
        } else if (cat === 'payout') {
            $('#inst-payout-context-group').slideDown();
            $('#inst-course-context-group').slideUp();
            $('#inst-payment-context-group').slideUp();
        } else if (cat === 'payment') {
            $('#inst-payment-context-group').slideDown();
            $('#inst-course-context-group').slideUp();
            $('#inst-payout-context-group').slideUp();
        } else {
            $('#inst-course-context-group').slideUp();
            $('#inst-payout-context-group').slideUp();
            $('#inst-payment-context-group').slideUp();
        }
    }

    function updateFileLabel(input, labelId) {
        if (input.files && input.files.length > 0) {
            document.getElementById(labelId).innerText = input.files.length + ' file(s) selected';
        } else {
            document.getElementById(labelId).innerText = 'Attach Files';
        }
    }
</script>
@endpush
@endsection
