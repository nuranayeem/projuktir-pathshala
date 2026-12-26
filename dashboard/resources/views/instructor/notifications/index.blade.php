@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    @php
        $unreadCount = $notifications->whereNull('read_at')->count();
        $totalCount = $notifications->total();
        $presets = ['preset-amber', 'preset-purple', 'preset-mint', 'preset-blue'];
    @endphp

    <!-- Top Greeting / Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">Notifications</h2>
                @if($unreadCount > 0)
                    <span class="eduex-badge-count-pill">{{ $unreadCount }} Unread</span>
                @else
                    <span class="eduex-status-badge status-completed" style="font-size: 11px;">
                        <i class="hgi-stroke hgi-checkmark-circle-02"></i> All Caught Up
                    </span>
                @endif
            </div>
            <p class="eduex-greeting-subtitle mb-0">Stay updated on course enrollments, student inquiries, reviews, and platform updates.</p>
        </div>

        @if($unreadCount > 0)
            <div>
                <a href="{{ route('instructor.notifications.readAll') }}" class="eduex-browse-btn" style="background: #ffffff; color: var(--eduex-primary); border-color: var(--eduex-primary-border);">
                    <i class="hgi-stroke hgi-checkmark-circle-02 me-1"></i> Mark All as Read
                </a>
            </div>
        @endif
    </div>

    <!-- Unified Notifications Card Container -->
    <div class="eduex-modern-table-card mb-4">
        <!-- Top Tabs Bar within the Card -->
        <div class="notif-tabs-bar px-4 pt-2">
            <button type="button" class="notif-tab-item active" data-filter="all">
                <span>All</span>
                <span class="notif-count-badge badge-dark">{{ $totalCount }}</span>
            </button>
            <button type="button" class="notif-tab-item" data-filter="unread">
                <span>Unread</span>
                <span class="notif-count-badge badge-soft">{{ $unreadCount }}</span>
            </button>
            <a href="{{ route('instructor.settings') }}" class="notif-settings-btn" title="Notification Preferences">
                <i class="hgi-stroke hgi-settings-01"></i>
            </a>
        </div>

        <!-- Notification Rows List -->
        <div class="notif-full-list">
            @forelse($notifications as $notification)
                @php
                    $isUnread = !$notification->read_at;
                    $notifType = $notification->data['type'] ?? 'general';
                    $title = $notification->data['title'] ?? 'Notification';
                    $message = $notification->data['message'] ?? '';
                    $presetClass = $presets[$loop->index % 4];

                    // Compute initials for avatar
                    $initials = 'ED';
                    if (!empty($title)) {
                        $words = explode(' ', trim($title));
                        $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                    }
                @endphp

                <div class="notif-row-item p-3 px-4 {{ $isUnread ? 'is-unread notif-unread-item' : 'notif-read-item' }}" style="border-bottom: 1px solid #f1f5f9;">
                    <!-- Avatar Box with status dot -->
                    <div class="notif-avatar-box">
                        <div class="notif-avatar-placeholder {{ $presetClass }}">
                            {{ $initials }}
                        </div>
                        <span class="notif-status-dot {{ $isUnread ? 'dot-orange' : 'dot-green' }}"></span>
                    </div>

                    <!-- Notification Body -->
                    <div class="notif-body-content">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="notif-row-title mb-1" style="font-size: 14px;">
                                {!! strip_tags($title) !!}
                            </div>
                            @if($isUnread)
                                <span class="badge bg-primary-subtle text-primary fw-bold rounded-pill font-inter" style="font-size: 10px; padding: 2px 8px;">
                                    NEW
                                </span>
                            @endif
                        </div>

                        @if(!empty($message))
                            <p class="text-muted mb-2" style="font-size: 13px; line-height: 1.45; color: #475569;">
                                {{ $message }}
                            </p>
                        @endif

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2">
                            <div class="notif-row-meta">
                                <i class="hgi-stroke hgi-time-02" style="font-size: 13px;"></i>
                                <span>{{ $notification->created_at->diffForHumans() }}</span>
                                <span>•</span>
                                <span>{{ ucfirst(str_replace('_', ' ', $notifType)) }}</span>
                            </div>

                            <div class="notif-actions-group mt-0">
                                <a href="{{ route('instructor.notifications.read', $notification->id) }}" class="notif-action-btn-primary">
                                    <span>View Details</span>
                                    <i class="hgi-stroke hgi-arrow-right-01" style="font-size: 12px;"></i>
                                </a>
                                @if($isUnread)
                                    <form action="{{ route('instructor.notifications.read', $notification->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="notif-action-btn-secondary">
                                            <span>Dismiss</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 px-4">
                    <div class="mb-3 d-inline-flex align-items-center justify-content-center" 
                         style="width: 60px; height: 60px; border-radius: 50%; background: var(--eduex-primary-light, #eff6ff); color: var(--eduex-primary, #2563eb);">
                        <i class="hgi-stroke hgi-notification-02" style="font-size: 28px;"></i>
                    </div>
                    <h4 class="fw-bold mb-1 text-dark" style="font-size: 17px;">All Caught Up!</h4>
                    <p class="text-muted mb-0 mx-auto" style="max-width: 380px; font-size: 13.5px; line-height: 1.5;">
                        You have no new notifications at this time.
                    </p>
                </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="p-3 border-top d-flex justify-content-center" style="background: #fafbfc;">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

