@php
    $user = $user ?? Auth::user();
    $unreadMessageCount = 0;
    $unreadNotifCount = 0;
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('chat_messages')) {
            $unreadMessageCount = \App\Models\ChatMessage::where('receiver_id', $user->id)
                ->whereNull('read_at')
                ->count();
        }
        $unreadNotifCount = $user->unreadNotifications()->count();
    } catch (\Throwable $e) {}
@endphp

@php
    $favicon = branding_asset(['favicon_path', 'logos.favicon', 'favicon'], null);
@endphp

<!-- Left Sidebar (Modern Instructor Sidebar with all 17 Navigation Items) -->
<aside class="eduex-sidebar" id="instructorSidebar">
    <!-- Floating Edge Minimize / Expand Circular Button -->
    <button type="button" class="eduex-sidebar-edge-toggle d-none d-lg-inline-flex" id="instructorSidebarCollapseBtn" title="Toggle Sidebar">
        <i class="hgi-stroke hgi-arrow-left-01"></i>
    </button>

    <!-- Brand Logo Section -->
    <div class="eduex-sidebar-brand d-flex align-items-center justify-content-between">
        <a href="{{ route('instructor.dashboard') }}" class="eduex-brand-link">
            <div class="eduex-brand-icon">
                @if(!empty($favicon))
                    <img src="{{ $favicon }}" alt="{{ site_name() }}" class="eduex-brand-favicon"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                    <i class="hgi-stroke hgi-mortarboard-01" style="display: none;"></i>
                @else
                    <i class="hgi-stroke hgi-mortarboard-01"></i>
                @endif
            </div>
            <span class="eduex-brand-name">{{ site_name() ?: 'EduEx' }}</span>
        </a>
        <button type="button" class="eduex-sidebar-close-btn d-lg-none" id="instructorSidebarMobileClose" title="Close Sidebar">
            <i class="hgi-stroke hgi-cancel-01"></i>
        </button>
    </div>

    <!-- Navigation Scroll Area -->
    <div class="eduex-sidebar-menu-wrap" id="instructorSidebarNav" style="overflow-y: auto; overflow-x: hidden; flex: 1;">
        <!-- Section: Main Menu -->
        <div class="eduex-menu-label">Menu</div>
        <ul class="eduex-menu-list">
            <!-- 1. Dashboard -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.dashboard') }}" data-title="{{ __('instructor.dashboard') }}"
                    class="eduex-menu-link {{ request()->routeIs('instructor.dashboard') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-dashboard-square-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('instructor.dashboard') }}</span>
                </a>
            </li>

            <!-- 2. My Courses -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.courses') }}" data-title="{{ __('instructor.my_courses') }}"
                    class="eduex-menu-link {{ request()->routeIs('instructor.courses') || request()->routeIs('instructor.courses.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-book-open-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('instructor.my_courses') }}</span>
                </a>
            </li>

            <!-- 3. Bundles -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.bundles.index') }}" data-title="Bundles"
                    class="eduex-menu-link {{ request()->routeIs('instructor.bundles.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-folder-02 eduex-item-icon"></i>
                    <span class="eduex-item-text">Bundles</span>
                </a>
            </li>

            <!-- 4. Assignments -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.assignments.index') }}" data-title="{{ __('instructor.assignments') }}"
                    class="eduex-menu-link {{ request()->routeIs('instructor.assignments*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-task-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('instructor.assignments') }}</span>
                </a>
            </li>

            <!-- 5. Quiz Attempts -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.quizzes.index') }}" data-title="{{ __('instructor.quiz_attempts') }}"
                    class="eduex-menu-link {{ request()->routeIs('instructor.quizzes*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-help-circle eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('instructor.quiz_attempts') }}</span>
                </a>
            </li>

            <!-- 6. Events -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.events.index') }}" data-title="{{ __('instructor.events') }}"
                    class="eduex-menu-link {{ request()->routeIs('instructor.events*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-calendar-03 eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('instructor.events') }}</span>
                </a>
            </li>

            <!-- 7. Live Classes -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.live-classes.index') }}" data-title="Live Classes"
                    class="eduex-menu-link {{ request()->routeIs('instructor.live-classes.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-video-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">Live Classes</span>
                </a>
            </li>

            <!-- 7b. Attendance -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.attendance.index') }}" data-title="Attendance"
                    class="eduex-menu-link {{ request()->routeIs('instructor.attendance.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-user-check-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">Attendance</span>
                </a>
            </li>

            <!-- 8. Students -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.students') }}" data-title="{{ __('instructor.students') }}"
                    class="eduex-menu-link {{ request()->routeIs('instructor.students*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-user-multiple eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('instructor.students') }}</span>
                </a>
            </li>

            <!-- 9. Messages -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.messages.index') }}" data-title="Messages"
                    class="eduex-menu-link {{ request()->routeIs('instructor.messages.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-comment-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">Messages</span>
                    @if($unreadMessageCount > 0)
                        <span class="badge rounded-pill bg-danger ms-auto px-2 py-1 instructor-chat-badge" style="font-size: 10px;">{{ $unreadMessageCount }}</span>
                    @else
                        <span class="badge rounded-pill bg-danger ms-auto px-2 py-1 instructor-chat-badge" style="display: none; font-size: 10px;"></span>
                    @endif
                </a>
            </li>

            <!-- 10. Analytics -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.analytics') }}" data-title="{{ __('instructor.analytics') }}"
                    class="eduex-menu-link {{ request()->routeIs('instructor.analytics') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-chart-line-data-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('instructor.analytics') }}</span>
                </a>
            </li>

            <!-- 11. Reviews -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.reviews') }}" data-title="{{ __('instructor.reviews') }}"
                    class="eduex-menu-link {{ request()->routeIs('instructor.reviews') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-star eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('instructor.reviews') }}</span>
                </a>
            </li>

            <!-- 12. Course Forums -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.discussions.index') }}" data-title="Course Forums"
                    class="eduex-menu-link {{ request()->routeIs('instructor.discussions.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-bubble-chat eduex-item-icon"></i>
                    <span class="eduex-item-text">Course Forums</span>
                </a>
            </li>

            <!-- 13. Earnings -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.earnings') }}" data-title="{{ __('instructor.earnings') }}"
                    class="eduex-menu-link {{ request()->routeIs('instructor.earnings') || request()->routeIs('instructor.withdrawals') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-wallet-02 eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('instructor.earnings') }}</span>
                </a>
            </li>

            <!-- 14. Subscription Sales -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.subscription-sales') }}" data-title="Subscription Sales"
                    class="eduex-menu-link {{ request()->routeIs('instructor.subscription-sales') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-repeat eduex-item-icon"></i>
                    <span class="eduex-item-text">Subscription Sales</span>
                </a>
            </li>

            <!-- 15. Coupons -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.coupons.index') }}" data-title="Coupons"
                    class="eduex-menu-link {{ request()->routeIs('instructor.coupons.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-ticket-02 eduex-item-icon"></i>
                    <span class="eduex-item-text">Coupons</span>
                </a>
            </li>

            <!-- 16. Support Tickets -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.support-tickets.index') }}" data-title="Support Tickets"
                    class="eduex-menu-link {{ request()->routeIs('instructor.support-tickets.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-headset eduex-item-icon"></i>
                    <span class="eduex-item-text">Support Tickets</span>
                </a>
            </li>

            <!-- 17. Settings -->
            <li class="eduex-menu-item">
                <a href="{{ route('instructor.settings') }}" data-title="{{ __('instructor.settings') }}"
                    class="eduex-menu-link {{ request()->routeIs('instructor.settings') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-settings-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('instructor.settings') }}</span>
                </a>
            </li>

            <!-- 17. Logout -->
            <li class="eduex-menu-item">
                <a href="{{ route('logout') }}" data-title="{{ __('instructor.logout') }}"
                    onclick="event.preventDefault(); document.getElementById('instructor-sidebar-logout').submit();"
                    class="eduex-menu-link text-danger">
                    <i class="hgi-stroke hgi-logout-01 eduex-item-icon text-danger"></i>
                    <span class="eduex-item-text">{{ __('instructor.logout') }}</span>
                </a>
                <form id="instructor-sidebar-logout" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
        </ul>
    </div>

    <!-- User Profile Card Footer in Sidebar -->
    <div class="eduex-user-card-footer mt-auto pt-2 border-top d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2 overflow-hidden">
            <div class="eduex-footer-avatar flex-shrink-0">
                @if($user->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover;">
                @else
                    <img src="{{ asset('assets/front/img/home-1/courses/client-01.png') }}" alt="{{ $user->name }}" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover;">
                @endif
            </div>
            <div class="eduex-footer-userinfo overflow-hidden">
                <div class="eduex-footer-username text-truncate" style="font-size: 13px; font-weight: 700; color: #1e1b4b;">{{ $user->name }}</div>
                <span class="eduex-footer-useremail text-truncate text-muted d-block" style="font-size: 11px;">{{ __('instructor.verified') }}</span>
            </div>
        </div>
        <a href="{{ route('logout') }}" class="eduex-footer-logout-btn flex-shrink-0" title="Logout"
            onclick="event.preventDefault(); document.getElementById('instructor-sidebar-logout').submit();">
            <i class="hgi-stroke hgi-logout-01"></i>
        </a>
    </div>
</aside>
