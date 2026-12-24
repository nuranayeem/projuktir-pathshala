@php
    $currentUser = Auth::user();
    $firstName = \Illuminate\Support\Str::of($currentUser->name)->before(' ');
    $unreadNotifCount = $currentUser ? $currentUser->unreadNotifications()->count() : 0;
    $unreadMessageCount = 0;
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('chat_messages')) {
            $unreadMessageCount = \App\Models\ChatMessage::where('receiver_id', $currentUser->id)
                ->whereNull('read_at')
                ->count();
        }
    } catch (\Throwable $e) {
        $unreadMessageCount = 0;
    }
@endphp

<!-- Top Header Navbar (Matching EduEx Top Bar) -->
<header class="eduex-header">
    <div class="eduex-header-inner">
        <!-- Mobile Sidebar Toggle -->
        <button class="eduex-mobile-toggle d-lg-none" type="button" id="studentSidebarMobileToggle" aria-label="Toggle Menu">
            <i class="hgi-stroke hgi-menu-01"></i>
        </button>

        <!-- Search Bar with Sliders Filter Icon -->
        <div class="eduex-search-container">
            {{-- <form action="{{ route('courses') }}" method="GET" class="eduex-search-form">
                <i class="hgi-stroke hgi-search-01 eduex-search-icon"></i>
                <input type="text" name="q" placeholder="Search" class="eduex-search-input" autocomplete="off">
                <button type="submit" class="eduex-search-shortcut border-0 bg-transparent" aria-label="Search Filter">
                    <i class="hgi-stroke hgi-preference-horizontal"></i>
                </button>
            </form> --}}
        </div>

        <!-- Right Action Icons & Avatar -->
        <div class="eduex-header-actions">

                 <!-- Open Website Button (Same Tab) -->
        <a href="http://127.0.0.1:8000" class="eduex-circle-btn" title="Go to Website">
                <i class="hgi-stroke hgi-globe-02"></i>
            </a>

            
            <!-- Notification Dropdown Toggle Circle -->
            <div class="eduex-notif-wrap position-relative">
                @include('partials.notification-dropdown', ['currentUser' => $currentUser])
            </div>

            <!-- Messages / Chat Circle Button -->
            <a href="{{ route('student.messages.index') }}" class="eduex-circle-btn position-relative" title="Chat & Messages">
                <i class="hgi-stroke hgi-comment-01"></i>
                @if($unreadMessageCount > 0)
                    <span class="eduex-badge-count">{{ $unreadMessageCount }}</span>
                @endif
            </a>

            <!-- Settings Gear Button -->
            <a href="{{ route('student.settings') }}" class="eduex-circle-btn" title="Settings">
                <i class="hgi-stroke hgi-settings-01"></i>
            </a>

            <!-- Vertical Divider -->
            <div class="eduex-header-divider"></div>

            <!-- Profile Avatar & Dropdown -->
            <div class="dropdown eduex-user-dropdown position-relative">
                <button class="eduex-avatar-btn" type="button" id="eduexUserBtn" aria-expanded="false">
                    <div class="eduex-avatar-img-wrap">
                        @if($currentUser->profile_photo)
                            <img src="{{ asset('storage/' . $currentUser->profile_photo) }}" alt="{{ $currentUser->name }}" class="eduex-avatar-img">
                        @else
                            <img src="{{ asset('assets/front/img/home-1/courses/client-01.png') }}" alt="{{ $currentUser->name }}" class="eduex-avatar-img">
                        @endif
                    </div>
                    <i class="hgi-stroke hgi-arrow-down-01 eduex-avatar-arrow"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end eduex-profile-menu shadow-lg border-0" aria-labelledby="eduexUserBtn">
                    <li class="p-3 border-bottom">
                        <div class="fw-bold text-dark">{{ $currentUser->name }}</div>
                        <div class="text-muted small text-truncate" style="max-width: 180px;">{{ $currentUser->email }}</div>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('student.dashboard') }}">
                            <i class="hgi-stroke hgi-dashboard-square-01 me-2 text-primary"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('student.my-courses') }}">
                            <i class="hgi-stroke hgi-book-open-01 me-2 text-info"></i> My Courses
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('student.certificates') }}">
                            <i class="hgi-stroke hgi-award-01 me-2 text-warning"></i> Certificates
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('student.settings') }}">
                            <i class="hgi-stroke hgi-settings-01 me-2 text-secondary"></i> Settings
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('eduex-header-logout').submit();">
                            <i class="hgi-stroke hgi-logout-01 me-2"></i> Logout
                        </a>
                        <form id="eduex-header-logout" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>

