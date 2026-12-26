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

<!-- Top Header Navbar (Matching Modern App Layout) -->
<header class="eduex-header">
    <div class="eduex-header-inner">
        <!-- Mobile Sidebar Toggle -->
        <button class="eduex-mobile-toggle d-lg-none" type="button" id="instructorSidebarMobileToggle" aria-label="Toggle Menu">
            <i class="hgi-stroke hgi-menu-01"></i>
        </button>

        <!-- Search Bar / Space Holder -->
        <div class="eduex-search-container">
            {{-- Search container if needed --}}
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
            <a href="{{ route('instructor.messages.index') }}" class="eduex-circle-btn position-relative" title="Chat & Messages">
                <i class="hgi-stroke hgi-comment-01"></i>
                @if($unreadMessageCount > 0)
                    <span class="eduex-badge-count">{{ $unreadMessageCount }}</span>
                @endif
            </a>

            <!-- Settings Gear Button -->
            <a href="{{ route('instructor.settings') }}" class="eduex-circle-btn" title="Settings">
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
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold text-dark">{{ $currentUser->name }}</span>
                            <span class="badge bg-success-subtle text-success rounded-pill px-2 py-0" style="font-size: 10px;">Instructor</span>
                        </div>
                        <div class="text-muted small text-truncate" style="max-width: 180px;">{{ $currentUser->email }}</div>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('instructor.dashboard') }}">
                            <i class="hgi-stroke hgi-dashboard-square-01 me-2 text-primary"></i> {{ __('instructor.dashboard') }}
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('instructor.courses') }}">
                            <i class="hgi-stroke hgi-book-open-01 me-2 text-info"></i> {{ __('instructor.my_courses') }}
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('instructor.earnings') }}">
                            <i class="hgi-stroke hgi-wallet-02 me-2 text-success"></i> {{ __('instructor.earnings') }}
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('instructor.settings') }}">
                            <i class="hgi-stroke hgi-settings-01 me-2 text-secondary"></i> {{ __('instructor.settings') }}
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('eduex-header-logout').submit();">
                            <i class="hgi-stroke hgi-logout-01 me-2"></i> {{ __('instructor.logout') }}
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

