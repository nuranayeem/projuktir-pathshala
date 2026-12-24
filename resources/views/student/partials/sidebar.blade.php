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

<!-- Left Sidebar (Matching EduEx Sidebar with all original navigation items) -->
<aside class="eduex-sidebar" id="eduexSidebar">
    <!-- Floating Edge Minimize / Expand Circular Button -->
    <button type="button" class="eduex-sidebar-edge-toggle d-none d-lg-inline-flex" id="sidebarCollapseBtn" title="Toggle Sidebar">
        <i class="hgi-stroke hgi-arrow-left-01"></i>
    </button>

    <!-- Brand Logo Section -->
    <div class="eduex-sidebar-brand d-flex align-items-center justify-content-between">
        <a href="{{ route('student.dashboard') }}" class="eduex-brand-link">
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
        <button type="button" class="eduex-sidebar-close-btn d-lg-none" id="studentSidebarMobileClose" title="Close Sidebar">
            <i class="hgi-stroke hgi-cancel-01"></i>
        </button>
    </div>

    <!-- Navigation Scroll Area -->
    <div class="eduex-sidebar-menu-wrap" id="studentSidebarNav">
        <!-- Section: Menu -->
        <div class="eduex-menu-label">Menu</div>
        <ul class="eduex-menu-list">
            <li class="eduex-menu-item">
                <a href="{{ route('student.dashboard') }}" data-title="{{ __('student.dashboard') }}"
                    class="eduex-menu-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-dashboard-square-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('student.dashboard') }}</span>
                    <i class="hgi-stroke hgi-arrow-down-01 eduex-item-arrow"></i>
                </a>
            </li>
            <li class="eduex-menu-item">
                <a href="{{ route('student.my-courses') }}" data-title="{{ __('student.my_courses') }}"
                    class="eduex-menu-link {{ request()->routeIs('student.my-courses') || request()->routeIs('student.courses.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-book-open-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('student.my_courses') }}</span>
                </a>
            </li>
            <li class="eduex-menu-item">
                <a href="{{ route('student.assignments') }}" data-title="{{ __('student.my_assignments') }}"
                    class="eduex-menu-link {{ request()->routeIs('student.assignments*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-task-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('student.my_assignments') }}</span>
                </a>
            </li>
            <li class="eduex-menu-item">
                <a href="{{ route('student.quiz-attempts') }}" data-title="{{ __('student.my_quiz_attempts') }}"
                    class="eduex-menu-link {{ request()->routeIs('student.quiz-attempts*') || request()->routeIs('student.quizzes.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-help-circle eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('student.my_quiz_attempts') }}</span>
                </a>
            </li>
            <li class="eduex-menu-item">
                <a href="{{ route('student.live-classes.index') }}" data-title="Live Classes"
                    class="eduex-menu-link {{ request()->routeIs('student.live-classes.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-video-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">Live Classes</span>
                </a>
            </li>
            <li class="eduex-menu-item">
                <a href="{{ route('student.community.index') }}" data-title="{{ __('student.community') }}"
                    class="eduex-menu-link {{ request()->routeIs('student.community.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-user-multiple eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('student.community') }}</span>
                </a>
            </li>
            <li class="eduex-menu-item">
                <a href="{{ route('student.ai-chat.index') }}" data-title="{{ __('student.ai_assistant') }}"
                    class="eduex-menu-link {{ request()->routeIs('student.ai-chat.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-magic-wand-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('student.ai_assistant') }}</span>
                    <span class="badge rounded-pill text-white ms-auto" style="font-size: 10px; background: var(--eduex-primary); padding: 3px 8px;">AI</span>
                </a>
            </li>
            <li class="eduex-menu-item">
                <a href="{{ route('student.messages.index') }}" data-title="Chat"
                    class="eduex-menu-link {{ request()->routeIs('student.messages.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-comment-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">Chat</span>
                    @if($unreadMessageCount > 0)
                        <span class="badge bg-danger rounded-pill ms-auto" style="font-size: 10px;">{{ $unreadMessageCount }}</span>
                    @endif
                </a>
            </li>
            <li class="eduex-menu-item">
                <a href="{{ route('student.events.bookings') }}" data-title="{{ __('student.my_event_bookings') }}"
                    class="eduex-menu-link {{ request()->routeIs('student.events.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-calendar-03 eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('student.my_event_bookings') }}</span>
                </a>
            </li>
            <li class="eduex-menu-item">
                <a href="{{ route('student.certificates') }}" data-title="{{ __('student.certificates') }}"
                    class="eduex-menu-link {{ request()->routeIs('student.certificates*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-award-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('student.certificates') }}</span>
                </a>
            </li>
            <li class="eduex-menu-item">
                <a href="{{ route('student.payments') }}" data-title="Transaction"
                    class="eduex-menu-link {{ request()->routeIs('student.payments*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-invoice-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">Transaction</span>
                </a>
            </li>
            <li class="eduex-menu-item">
                <a href="{{ route('student.subscription') }}" data-title="{{ __('student.my_subscription') }}"
                    class="eduex-menu-link {{ request()->routeIs('student.subscription*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-identity-card eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('student.my_subscription') }}</span>
                </a>
            </li>
            <li class="eduex-menu-item">
                <a href="{{ route('student.support-tickets.index') }}" data-title="Support Tickets"
                    class="eduex-menu-link {{ request()->routeIs('student.support-tickets.*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-headset eduex-item-icon"></i>
                    <span class="eduex-item-text">Support Tickets</span>
                </a>
            </li>
        </ul>

        <!-- Section: Help -->
        <div class="eduex-menu-label">Help</div>
        <ul class="eduex-menu-list">
            <li class="eduex-menu-item">
                <a href="{{ route('student.notifications.index') }}" data-title="{{ __('student.notifications') }}"
                    class="eduex-menu-link {{ request()->routeIs('student.notifications*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-notification-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">{{ __('student.notifications') }}</span>
                    @if($unreadNotifCount > 0)
                        <span class="badge bg-warning text-dark rounded-pill ms-auto" style="font-size: 10px;">{{ $unreadNotifCount }}</span>
                    @endif
                </a>
            </li>
            <li class="eduex-menu-item">
                <a href="{{ route('student.settings') }}" data-title="Setting"
                    class="eduex-menu-link {{ request()->routeIs('student.settings*') ? 'active' : '' }}">
                    <i class="hgi-stroke hgi-settings-01 eduex-item-icon"></i>
                    <span class="eduex-item-text">Setting</span>
                </a>
            </li>
            <li class="eduex-menu-item">
                <a href="{{ route('courses') }}" data-title="Support" class="eduex-menu-link">
                    <i class="hgi-stroke hgi-customer-service eduex-item-icon"></i>
                    <span class="eduex-item-text">Support</span>
                </a>
            </li>
        </ul>

        <!-- Promo Banner Box (Matching Reference Screenshot) -->
        <div class="eduex-promo-box" id="eduexPromoBox">
            <button type="button" class="eduex-promo-close" onclick="document.getElementById('eduexPromoBox').style.display='none';" aria-label="Close">
                <i class="hgi-stroke hgi-cancel-01"></i>
            </button>
            <div class="eduex-promo-header">
                <h6>New Course</h6>
                <p>Check out the new dashboard view. Pages now load faster.</p>
            </div>
            <div class="eduex-promo-banner-art">
                <div class="promo-art-badge">
                    <span class="promo-play-btn"><i class="hgi-stroke hgi-play"></i></span>
                    <span class="promo-art-text">HOW TO <strong>Revise</strong> FOR EXAMS QUICKLY</span>
                </div>
            </div>
            <div class="eduex-promo-footer">
                <button type="button" class="promo-btn-dismiss" onclick="document.getElementById('eduexPromoBox').style.display='none';">Dismiss</button>
                <a href="{{ route('courses') }}" class="promo-btn-whatsnew">What's new?</a>
            </div>
        </div>

        <!-- User Profile Bar (Matching Screenshot Bottom Left) -->
        <div class="eduex-user-card-footer">
            <div class="eduex-footer-avatar">
                @if ($user->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}">
                @else
                    <img src="{{ asset('assets/front/img/home-1/courses/client-01.png') }}" alt="{{ $user->name }}">
                @endif
            </div>
            <div class="eduex-footer-userinfo">
                <h6 class="eduex-footer-username" title="{{ $user->name }}">{{ $user->name }}</h6>
                <span class="eduex-footer-useremail" title="{{ $user->email }}">{{ $user->email }}</span>
            </div>
            <a href="{{ route('logout') }}" class="eduex-footer-logout-btn" title="{{ __('student.logout') }}"
               onclick="event.preventDefault(); document.getElementById('eduex-sidebar-logout-form').submit();">
                <i class="hgi-stroke hgi-logout-01"></i>
            </a>
            <form id="eduex-sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>
</aside>