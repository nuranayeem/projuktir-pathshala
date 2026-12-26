@php
    $unreadCount = $currentUser ? $currentUser->unreadNotifications()->count() : 0;
    $headerNotifications = $currentUser ? $currentUser->notifications()->latest()->take(6)->get() : collect();
    $notifRoutePrefix = ($currentUser && $currentUser->role === 'instructor') ? 'instructor' : 'student';
@endphp

<div class="custom-dropdown position-relative" id="notificationWrapper" style="display: inline-block;">
    <!-- Notification Bell Trigger -->
    <a href="javascript:void(0)" class="eduex-circle-btn notif-bell-btn position-relative" id="customNotifToggle" title="Notifications">
        <i class="hgi-stroke hgi-notification-01"></i>
        @if($unreadCount > 0)
            <span class="notif-dot-indicator"></span>
        @endif
    </a>

    <!-- Notification Dropdown Window -->
    <div class="notif-dropdown-window shadow-lg" id="customNotifMenu">
        <!-- Dropdown Top Header -->
        <div class="notif-dropdown-header">
            <h6 class="notif-dropdown-title">{{ __('student.notifications') ?? 'Notifications' }}</h6>
            @if($unreadCount > 0)
                <a href="{{ route($notifRoutePrefix . '.notifications.readAll') }}" class="notif-mark-read-link">
                    {{ __('student.mark_all_as_read') ?? 'Mark all as read' }}
                </a>
            @endif
        </div>

        <!-- Filter Tabs Bar -->
        <div class="notif-tabs-bar">
            <button type="button" class="notif-tab-item active" data-filter="all">
                <span>All</span>
                <span class="notif-count-badge badge-dark">{{ $headerNotifications->count() }}</span>
            </button>
            <button type="button" class="notif-tab-item" data-filter="unread">
                <span>Unread</span>
                <span class="notif-count-badge badge-soft">{{ $unreadCount }}</span>
            </button>
            <a href="{{ route($notifRoutePrefix . '.settings') }}" class="notif-settings-btn" title="Notification Settings">
                <i class="hgi-stroke hgi-settings-01"></i>
            </a>
        </div>

        <!-- Notifications Scroll Area -->
        <div class="notif-items-scroll">
            @if($headerNotifications->count() > 0)
                @foreach($headerNotifications as $notification)
                    @php
                        $isUnread = !$notification->read_at;
                        $notifType = $notification->data['type'] ?? 'general';
                        $title = $notification->data['title'] ?? 'Notification';
                        $message = $notification->data['message'] ?? '';
                        
                        // Preset color styling based on index/type
                        $presets = ['preset-amber', 'preset-purple', 'preset-mint', 'preset-blue'];
                        $presetClass = $presets[$loop->index % 4];
                        
                        // Initial letters for avatar
                        $initials = 'ED';
                        if (!empty($title)) {
                            $words = explode(' ', trim($title));
                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        }
                    @endphp

                    <div class="notif-row-item {{ $isUnread ? 'is-unread notif-unread-item' : 'notif-read-item' }}">
                        <!-- Avatar / Icon Box with status dot -->
                        <div class="notif-avatar-box">
                            <div class="notif-avatar-placeholder {{ $presetClass }}">
                                {{ $initials }}
                            </div>
                            <span class="notif-status-dot {{ $isUnread ? 'dot-orange' : 'dot-green' }}"></span>
                        </div>

                        <!-- Notification Body -->
                        <div class="notif-body-content">
                            <div class="notif-row-title">
                                {!! Str::limit(strip_tags($title), 65) !!}
                            </div>
                            @if(!empty($message))
                                <div class="text-muted small mb-1" style="font-size: 11.5px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; color: #64748b;">
                                    {{ $message }}
                                </div>
                            @endif
                            <div class="notif-row-meta">
                                <span>{{ $notification->created_at->diffForHumans() }}</span>
                                <span>•</span>
                                <span>{{ ucfirst(str_replace('_', ' ', $notifType)) }}</span>
                            </div>

                            <!-- Actions Row -->
                            <div class="notif-actions-group">
                                <a href="{{ route($notifRoutePrefix . '.notifications.read', $notification->id) }}" class="notif-action-btn-primary">
                                    <span>View</span>
                                    <i class="hgi-stroke hgi-arrow-right-01" style="font-size: 12px;"></i>
                                </a>
                                @if($isUnread)
                                    <form action="{{ route($notifRoutePrefix . '.notifications.read', $notification->id) }}" method="POST" class="d-inline m-0">
                                        @csrf
                                        <button type="submit" class="notif-action-btn-secondary">
                                            <span>Dismiss</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="p-4 text-center">
                    <div class="mb-2 d-inline-flex align-items-center justify-content-center"
                         style="width: 44px; height: 44px; border-radius: 50%; background: #f8fafc; color: #94a3b8;">
                        <i class="hgi-stroke hgi-notification-02" style="font-size: 22px;"></i>
                    </div>
                    <p class="text-dark fw-bold mb-1" style="font-size: 13.5px;">No notifications yet</p>
                    <p class="text-muted mb-0 small">You're all caught up on your activities.</p>
                </div>
            @endif
        </div>

        <!-- Dropdown Bottom Footer -->
        <div class="notif-dropdown-footer">
            <a href="{{ route($notifRoutePrefix . '.notifications.index') }}">
                <span>View All Notifications</span>
                <i class="hgi-stroke hgi-arrow-right-01"></i>
            </a>
        </div>
    </div>
</div>

<style>
    .notif-bell-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #475569;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .notif-bell-btn:hover {
        background: #f8fafc;
        color: #0f172a;
        border-color: #cbd5e1;
    }
    .notif-dot-indicator {
        position: absolute;
        top: 6px;
        right: 8px;
        width: 9px;
        height: 9px;
        background: #f97316;
        border: 2px solid #ffffff;
        border-radius: 50%;
        pointer-events: none;
    }
    .notif-dropdown-window {
        display: none;
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        width: 380px;
        max-width: 90vw;
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 16px 48px -6px rgba(15, 23, 42, 0.16), 0 0 0 1px rgba(15, 23, 42, 0.04);
        z-index: 99999;
        overflow: hidden;
        text-align: left;
    }
    .notif-dropdown-window.show {
        display: block !important;
    }
    .notif-dropdown-header {
        padding: 16px 20px 12px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
        border-bottom: 1px solid #f8fafc;
    }
    .notif-dropdown-title {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }
    .notif-mark-read-link {
        font-size: 12px;
        font-weight: 700;
        color: #0f172a;
        text-decoration: underline;
    }
    .notif-tabs-bar {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 0 16px;
        border-bottom: 1px solid #f1f5f9;
        background: #ffffff;
    }
    .notif-tab-item {
        background: none;
        border: none;
        padding: 10px 12px;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        border-bottom: 2px solid transparent;
    }
    .notif-tab-item.active {
        color: #0f172a;
        font-weight: 700;
        border-bottom-color: #0f172a;
    }
    .notif-count-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        border-radius: 10px;
        font-size: 10.5px;
        font-weight: 700;
    }
    .notif-count-badge.badge-dark {
        background: #0f172a;
        color: #ffffff;
    }
    .notif-count-badge.badge-soft {
        background: #f1f5f9;
        color: #64748b;
    }
    .notif-settings-btn {
        margin-left: auto;
        color: #94a3b8;
        padding: 6px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }
    .notif-items-scroll {
        max-height: 380px;
        overflow-y: auto;
    }
    .notif-row-item {
        padding: 14px 18px;
        border-bottom: 1px solid #f8fafc;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        text-decoration: none;
        color: inherit;
        background: #ffffff;
    }
    .notif-row-item:hover {
        background-color: #f8fafc;
    }
    .notif-row-item.is-unread {
        background-color: #fffaf5;
    }
    .notif-avatar-box {
        position: relative;
        width: 38px;
        height: 38px;
        border-radius: 12px;
        flex-shrink: 0;
    }
    .notif-avatar-placeholder {
        width: 100%;
        height: 100%;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 13px;
    }
    .notif-avatar-placeholder.preset-amber { background: #fef3c7; color: #d97706; }
    .notif-avatar-placeholder.preset-purple { background: #ede9fe; color: #7c3aed; }
    .notif-avatar-placeholder.preset-mint { background: #dcfce7; color: #16a34a; }
    .notif-avatar-placeholder.preset-blue { background: #e0f2fe; color: #0284c7; }
    .notif-status-dot {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        border: 2px solid #ffffff;
    }
    .notif-status-dot.dot-orange { background: #f97316; }
    .notif-status-dot.dot-green { background: #22c55e; }
    .notif-body-content {
        flex-grow: 1;
        overflow: hidden;
    }
    .notif-row-title {
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
        line-height: 1.4;
        margin-bottom: 2px;
    }
    .notif-row-meta {
        font-size: 11.5px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .notif-actions-group {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 8px;
    }
    .notif-action-btn-primary {
        background: #0f172a;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 7px;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .notif-action-btn-secondary {
        background: #ffffff;
        color: #0f172a;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 7px;
        border: 1px solid #e2e8f0;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .notif-dropdown-footer {
        padding: 12px 18px;
        text-align: center;
        border-top: 1px solid #f1f5f9;
        background: #ffffff;
    }
    .notif-dropdown-footer a {
        font-size: 12.5px;
        font-weight: 700;
        color: #635bff;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    @media (max-width: 576px) {
        .notif-dropdown-window {
            position: fixed !important;
            top: 62px !important;
            left: 12px !important;
            right: 12px !important;
            width: calc(100vw - 24px) !important;
            max-width: calc(100vw - 24px) !important;
        }
    }
</style>

<script>
    (function() {
        function setupUniversalNotif() {
            var toggle = document.getElementById('customNotifToggle');
            var menu = document.getElementById('customNotifMenu');
            if (!toggle || !menu) return;

            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                menu.classList.toggle('show');
            });

            document.addEventListener('click', function(e) {
                if (!toggle.contains(e.target) && !menu.contains(e.target)) {
                    menu.classList.remove('show');
                }
            });

            // Tabs filter in dropdown
            var tabBtns = menu.querySelectorAll('.notif-tab-item');
            var items = menu.querySelectorAll('.notif-row-item');

            tabBtns.forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    tabBtns.forEach(function(b) { b.classList.remove('active'); });
                    btn.classList.add('active');

                    var filter = btn.getAttribute('data-filter');
                    items.forEach(function(item) {
                        if (filter === 'all') {
                            item.style.display = 'flex';
                        } else if (filter === 'unread') {
                            if (item.classList.contains('is-unread') || item.classList.contains('notif-unread-item')) {
                                item.style.display = 'flex';
                            } else {
                                item.style.display = 'none';
                            }
                        }
                    });
                });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', setupUniversalNotif);
        } else {
            setupUniversalNotif();
        }
    })();
</script>