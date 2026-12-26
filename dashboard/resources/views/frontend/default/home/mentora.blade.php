@php 
    use Illuminate\Support\Str; 
@endphp
@extends(theme_view_name('layouts.app'))

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/front/css/mentora.css') }}">
@endpush

@section('content')
<div class="mentora-body">

    <!-- ==========================================
         1. HERO SECTION (With Glowing Ambient Mesh)
         ========================================== -->
    <section class="mentora-hero-section mentora-glow-wrapper">
        <!-- Ambient Glowing Orbs with Pulse Glow -->
        <div class="mentora-glow-orb mentora-glow-mint mentora-pulse-glow" style="width: 520px; height: 520px; top: -160px; left: -100px;"></div>
        <div class="mentora-glow-orb mentora-glow-purple mentora-pulse-glow" style="width: 480px; height: 480px; bottom: -120px; right: -80px; animation-delay: -3.5s;"></div>
        <div class="mentora-glow-orb mentora-glow-yellow mentora-pulse-glow" style="width: 280px; height: 280px; top: 35%; left: 45%; opacity: 0.35;"></div>

        <!-- Floating 3D Shapes -->
        <div class="mentora-shape-torus gsap-float-1" style="top: 15%; left: 8%;"></div>
        <div class="mentora-dot-grid" style="top: 28%; left: 6%;">
            <span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span>
        </div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 gsap-hero-text">
                    @php
                        $heroHeading = $hero['heading'] ?? 'Best Online Platform to Learn Everything';
                        if (stripos($heroHeading, 'Online') !== false) {
                            $headingDisplay = preg_replace('/(Online)/i', '<span class="mentora-highlight-badge">$1</span>', e($heroHeading), 1);
                        } else {
                            $words = explode(' ', e($heroHeading));
                            if (count($words) > 1) {
                                $words[1] = '<span class="mentora-highlight-badge">' . $words[1] . '</span>';
                            }
                            $headingDisplay = implode(' ', $words);
                        }
                    @endphp
                    <h1 class="mentora-hero-title">
                        {!! $headingDisplay !!}
                    </h1>
                    <p class="mentora-hero-desc">
                        {{ $hero['description'] ?? 'Discover world-class video courses, hands-on masterclasses, and certified programs designed to elevate your future career today.' }}
                    </p>
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <a href="{{ $hero['cta_url'] ?? route('courses') }}" class="mentora-btn-primary">
                            <span>{{ $hero['cta_label'] ?? __('frontend.explore_courses') }}</span>
                            <span class="mentora-btn-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-link text-decoration-none fw-bold" style="color: var(--mentora-text-body); font-size: 15px;">
                            {{ __('frontend.join_for_free') }} <i class="fa-solid fa-angle-right ms-1"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="mentora-hero-visual gsap-hero-visual">
                        <!-- Circular backdrop halo -->
                        <div class="mentora-hero-circle-backdrop"></div>
                        
                        <!-- Student Image -->
                        <img src="{{ $hero['image_1'] ?? asset('assets/front/img/mentora/hero-student.jpg') }}" 
                             alt="Student" 
                             class="mentora-hero-student-img"
                             onerror="this.onerror=null;this.src='{{ asset('assets/front/img/mentora/hero-student.jpg') }}';">

                        <!-- Floating Stat Badge (Enrolled Students) -->
                        <div class="mentora-floating-stat gsap-float-2" style="bottom: 30px; left: 10px;">
                            <div class="mentora-stat-icon-circle mint">
                                <i class="fa-solid fa-user-graduate"></i>
                            </div>
                            <div>
                                <p class="mentora-stat-number">{{ number_format($stats['students'] ?? 0) }}+</p>
                                <p class="mentora-stat-label">{{ __('frontend.enrolled_students') }}</p>
                            </div>
                        </div>

                        <!-- Torus Loop Shape on Right -->
                        <div class="mentora-shape-torus gsap-float-3" style="top: 18%; right: -20px; width: 50px; height: 50px; border-width: 10px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         2. ABOUT / DIGITAL ONLINE ACADEMY (100% Dynamic)
         ========================================== -->
    <section class="mentora-about-section">
        <div class="mentora-dot-grid muted" style="top: 15%; right: 5%;">
            <span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span>
        </div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="mentora-about-visual-wrap gsap-about-visual">
                        <div class="mentora-about-img-box">
                            <img src="{{ $about['image_1'] ?? asset('assets/front/img/mentora/about-student.jpg') }}" 
                                 alt="About"
                                 onerror="this.onerror=null;this.src='{{ asset('assets/front/img/mentora/about-student.jpg') }}';">
                        </div>

                        <!-- Floating Stat Badge (Premium Courses) -->
                        <div class="mentora-floating-stat gsap-float-1" style="bottom: 25px; left: -10px;">
                            <div class="mentora-stat-icon-circle coral">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                            <div>
                                <p class="mentora-stat-number">{{ number_format($stats['courses'] ?? 0) }}+</p>
                                <p class="mentora-stat-label">{{ __('frontend.premium_courses') }}</p>
                            </div>
                        </div>

                        <!-- Dot grid on visual -->
                        <div class="mentora-dot-grid" style="top: -15px; left: -15px;">
                            <span></span><span></span><span></span><span></span>
                            <span></span><span></span><span></span><span></span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 gsap-about-content">
                    <span class="mentora-subtitle-pill">
                        {{ $aboutSettings['subheading'] ?? $about['subheading'] ?? __('frontend.about_us') }}
                    </span>
                    <h2 class="mentora-title-dark mb-3" style="font-size: 38px;">
                        {{ $aboutSettings['heading'] ?? $about['heading'] ?? 'Digital Online Academy: Your Path to Creative Excellence' }}
                    </h2>
                    <p style="font-size: 15px; line-height: 1.7; color: var(--mentora-text-body); margin-bottom: 24px;">
                        {{ $aboutSettings['description'] ?? $about['description'] ?? 'Unlock industry-tested curricula built with real-world case studies. Learn hands-on skills from vetted instructors committed to your career acceleration.' }}
                    </p>

                    <!-- Features Checklist -->
                    <ul class="mentora-checklist">
                        <li>
                            <span class="mentora-check-circle"><i class="fa-solid fa-check"></i></span>
                            <span>{{ __('frontend.expert_tutors') }}</span>
                        </li>
                        <li>
                            <span class="mentora-check-circle"><i class="fa-solid fa-check"></i></span>
                            <span>{{ __('frontend.lifetime_access') }}</span>
                        </li>
                        <li>
                            <span class="mentora-check-circle"><i class="fa-solid fa-check"></i></span>
                            <span>{{ __('frontend.certificates_awarded') }}</span>
                        </li>
                        <li>
                            <span class="mentora-check-circle"><i class="fa-solid fa-check"></i></span>
                            <span>{{ __('frontend.affordable_prices') }}</span>
                        </li>
                    </ul>

                    <div class="mt-4 pt-2">
                        <a href="{{ $about['cta_url'] ?? route('about') }}" class="mentora-btn-primary">
                            <span>{{ $about['cta_label'] ?? __('frontend.explore_more') }}</span>
                            <span class="mentora-btn-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         3. TOP CATEGORIES (With Ambient Glow)
         ========================================== -->
    <section class="mentora-category-section mentora-glow-wrapper">
        <!-- Ambient Glowing Orbs -->
        <div class="mentora-glow-orb mentora-glow-yellow mentora-pulse-glow" style="width: 380px; height: 380px; top: -80px; right: 5%; opacity: 0.35;"></div>
        <div class="mentora-glow-orb mentora-glow-mint mentora-pulse-glow" style="width: 320px; height: 320px; bottom: -80px; left: 5%; opacity: 0.28; animation-delay: -2s;"></div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="d-flex flex-wrap align-items-end justify-content-between mb-5 gap-3">
                <div class="gsap-cat-header">
                    <span class="mentora-subtitle-pill">{{ __('frontend.top_category') }}</span>
                    <h2 class="mentora-title-dark" style="font-size: 36px;">
                        {{ __('frontend.next_gen_education') }}
                    </h2>
                </div>
                <div>
                    <a href="{{ route('courses') }}" class="mentora-btn-primary">
                        <span>{{ __('frontend.explore_more') }}</span>
                        <span class="mentora-btn-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>

            @php
                $pastelThemes = [
                    'theme-pink', 'theme-teal', 'theme-coral', 'theme-blue',
                    'theme-purple', 'theme-orange', 'theme-magenta', 'theme-cyan'
                ];
            @endphp

            <div class="row g-4">
                @forelse($topCategories->take(8) as $index => $cat)
                    @php $theme = $pastelThemes[$index % count($pastelThemes)]; @endphp
                    <div class="col-lg-3 col-md-6 col-sm-6 gsap-cat-card">
                        <a href="{{ route('courses', ['category' => $cat['slug']]) }}" class="mentora-cat-pill-card {{ $theme }}">
                            <div class="mentora-cat-icon">
                                <i class="{{ $cat['icon_class'] }}"></i>
                            </div>
                            <div>
                                <h4 class="mentora-cat-name">{{ $cat['name'] }}</h4>
                                <span class="mentora-cat-count">{{ $cat['courses_count'] }} {{ __('frontend.courses') }}</span>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center py-4">
                        <p class="text-muted">{{ __('frontend.no_categories_yet') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ==========================================
         4. DARK TRUST BANNER
         ========================================== -->
    <section class="mentora-trust-section">
        <div class="container">
            <div class="mentora-trust-banner gsap-trust-banner">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-4 col-md-6">
                        <div class="mentora-trust-item">
                            <div class="mentora-trust-icon">
                                <i class="fa-solid fa-headset"></i>
                            </div>
                            <div>
                                <h4 class="mentora-trust-title">{{ __('frontend.effective_support') }}</h4>
                                <p class="mentora-trust-sub">Guidance at every step with 24/7 dedicated assistance.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="mentora-trust-item">
                            <div class="mentora-trust-icon">
                                <i class="fa-solid fa-chalkboard-user"></i>
                            </div>
                            <div>
                                <h4 class="mentora-trust-title">{{ __('frontend.top_instructors') }}</h4>
                                <p class="mentora-trust-sub">Learn from verified experts and industry pioneers.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="mentora-trust-item">
                            <div class="mentora-trust-icon">
                                <i class="fa-solid fa-trophy"></i>
                            </div>
                            <div>
                                <h4 class="mentora-trust-title">{{ __('frontend.award_winning') }}</h4>
                                <p class="mentora-trust-sub">Recognized excellence in digital education worldwide.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         5. FEATURED COURSES (With Ambient Glow)
         ========================================== -->
    <section class="mentora-courses-section mentora-glow-wrapper">
        <!-- Ambient Glowing Orbs -->
        <div class="mentora-glow-orb mentora-glow-purple mentora-pulse-glow" style="width: 500px; height: 500px; top: -120px; left: -100px; opacity: 0.35;"></div>
        <div class="mentora-glow-orb mentora-glow-mint mentora-pulse-glow" style="width: 450px; height: 450px; bottom: -100px; right: -80px; opacity: 0.28; animation-delay: -3s;"></div>

        <div class="mentora-shape-torus gsap-float-2" style="top: 8%; left: 3%;"></div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="d-flex flex-wrap align-items-end justify-content-between mb-5 gap-3">
                <div class="gsap-course-header">
                    <span class="mentora-subtitle-pill">{{ __('frontend.popular_courses') }}</span>
                    <h2 class="mentora-title-dark" style="font-size: 38px;">
                        {{ __('frontend.explore_featured') }}
                    </h2>
                </div>
                <div>
                    <a href="{{ route('courses') }}" class="mentora-btn-primary">
                        <span>{{ __('frontend.view_all_courses') }}</span>
                        <span class="mentora-btn-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>

            <div class="row g-4">
                @forelse($featuredCourses->take(6) as $course)
                    <div class="col-lg-4 col-md-6 gsap-course-card">
                        <div class="mentora-course-card">
                            <div class="mentora-course-thumb-wrap">
                                <a href="{{ route('courses.show', $course) }}">
                                    <img src="{{ $course->getAttribute('display_image') }}" 
                                         alt="{{ $course->title }}" 
                                         class="mentora-course-thumb"
                                         onerror="this.onerror=null;this.src='{{ asset('assets/front/img/home-1/courses/courses-01.jpg') }}';">
                                </a>
                                @if($course->is_featured || $course->sale_price)
                                    <span class="mentora-badge-bestseller">
                                        <i class="fa-solid fa-fire me-1"></i> {{ __('frontend.bestseller') }}
                                    </span>
                                @endif
                                @if($course->is_live_course)
                                    <span class="badge bg-danger position-absolute" style="top: 14px; right: 14px; z-index: 2; font-size: 11px; padding: 5px 9px;">
                                        <i class="fas fa-broadcast-tower me-1"></i> {{ __('frontend.live') }}
                                    </span>
                                @endif
                            </div>

                            <div class="mentora-course-body">
                                <div class="mentora-course-meta">
                                    <span class="mentora-course-tag">
                                        {{ $course->getAttribute('display_category') }}
                                    </span>
                                    <span class="mentora-course-lessons">
                                        <i class="fa-regular fa-user me-1"></i> {{ number_format($course->students_count) }} {{ __('frontend.students') }}
                                    </span>
                                </div>

                                <h3 class="mentora-course-title">
                                    <a href="{{ route('courses.show', $course) }}">
                                        {{ Str::limit($course->title, 55) }}
                                    </a>
                                </h3>

                                <!-- 100% Dynamic Review Rating -->
                                @if($course->reviews_count > 0 && $course->getAttribute('average_rating'))
                                    <div class="mentora-course-rating">
                                        <div class="stars text-warning">
                                            @for($s = 1; $s <= 5; $s++)
                                                <i class="fa-solid fa-star {{ $s <= round((float)$course->getAttribute('average_rating')) ? 'text-warning' : 'text-muted' }}"></i>
                                            @endfor
                                        </div>
                                        <strong class="text-dark">{{ $course->getAttribute('average_rating') }}</strong>
                                        <span class="text-muted">({{ number_format($course->reviews_count) }})</span>
                                    </div>
                                @else
                                    <div class="mentora-course-rating text-muted">
                                        <div class="stars text-muted">
                                            @for($s = 1; $s <= 5; $s++)
                                                <i class="fa-regular fa-star text-muted"></i>
                                            @endfor
                                        </div>
                                        <span class="text-muted" style="font-size: 13px;">({{ number_format($course->reviews_count) }})</span>
                                    </div>
                                @endif
                            </div>

                            <div class="mentora-course-footer">
                                <div class="mentora-course-price">
                                    @if($course->getAttribute('is_free'))
                                        <span class="text-success">{{ __('frontend.free') }}</span>
                                    @else
                                        {{ currency_format($course->getAttribute('display_price')) }}
                                    @endif
                                </div>
                                <a href="{{ route('courses.show', $course) }}" class="mentora-course-enroll-link">
                                    <span>{{ __('frontend.enroll_now') }}</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">{{ __('frontend.no_courses_found') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ==========================================
         6. EXCLUSIVE COURSE BUNDLES (If Active)
         ========================================== -->
    @if(isset($featuredBundles) && count($featuredBundles) > 0)
        <section class="mentora-bundles-section mentora-glow-wrapper">
            <!-- Ambient Glowing Orbs -->
            <div class="mentora-glow-orb mentora-glow-purple mentora-pulse-glow" style="width: 440px; height: 440px; top: -100px; left: -80px; opacity: 0.35;"></div>
            <div class="mentora-glow-orb mentora-glow-yellow mentora-pulse-glow" style="width: 360px; height: 360px; bottom: -80px; right: -50px; opacity: 0.3; animation-delay: -3s;"></div>

            <div class="container position-relative" style="z-index: 2;">
                <div class="d-flex flex-wrap align-items-end justify-content-between mb-5 gap-3">
                    <div class="gsap-bundle-header">
                        <span class="mentora-subtitle-pill">{{ __('frontend.exclusive_bundles') }}</span>
                        <h2 class="mentora-title-dark" style="font-size: 38px;">
                            Curated Course Bundles & Career Tracks
                        </h2>
                    </div>
                    @if(\Illuminate\Support\Facades\Route::has('bundles.index'))
                        <div>
                            <a href="{{ route('bundles.index') }}" class="mentora-btn-primary">
                                <span>{{ __('frontend.view_all_bundles') }}</span>
                                <span class="mentora-btn-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </div>
                    @endif
                </div>

                <div class="row g-4">
                    @foreach($featuredBundles as $bundle)
                        <div class="col-lg-4 col-md-6 gsap-bundle-card">
                            <div class="mentora-bundle-card">
                                <div class="mentora-bundle-thumb-wrap">
                                    @php
                                        if (!empty($bundle->featured_image)) {
                                            $bundleImg = \Illuminate\Support\Str::startsWith($bundle->featured_image, ['http://', 'https://'])
                                                ? $bundle->featured_image
                                                : asset('storage/' . $bundle->featured_image);
                                        } elseif (!empty($bundle->thumbnail)) {
                                            $bundleImg = \Illuminate\Support\Str::startsWith($bundle->thumbnail, ['http://', 'https://'])
                                                ? $bundle->thumbnail
                                                : asset($bundle->thumbnail);
                                        } else {
                                            $bundleImg = asset('assets/front/img/home-1/courses/courses-01.jpg');
                                        }
                                        $bundleIsFree = (float)($bundle->price ?? 0) <= 0;
                                    @endphp
                                    <a href="{{ route('bundles.show', $bundle->id) }}">
                                        <img src="{{ $bundleImg }}" 
                                             alt="{{ $bundle->title }}" 
                                             class="mentora-bundle-thumb"
                                             onerror="this.onerror=null;this.src='{{ asset('assets/front/img/home-1/courses/courses-01.jpg') }}';">
                                    </a>
                                    <span class="mentora-bundle-badge">
                                        <i class="fa-solid fa-layer-group me-1"></i> {{ $bundle->courses()->count() }} {{ __('frontend.courses_included') }}
                                    </span>
                                </div>

                                <div class="mentora-bundle-body">
                                    <h3 class="mentora-bundle-title">
                                        <a href="{{ route('bundles.show', $bundle->id) }}">
                                            {{ Str::limit($bundle->title, 55) }}
                                        </a>
                                    </h3>
                                    <p class="mentora-bundle-desc">
                                        {{ Str::limit(strip_tags($bundle->description ?? ''), 95) }}
                                    </p>
                                </div>

                                <div class="mentora-bundle-footer">
                                    <div class="mentora-bundle-price">
                                        @if($bundleIsFree)
                                            <span class="text-success">{{ __('frontend.free') }}</span>
                                        @else
                                            {{ currency_format($bundle->price) }}
                                        @endif
                                    </div>
                                    <a href="{{ route('bundles.show', $bundle->id) }}" class="mentora-btn-primary" style="padding: 9px 18px; font-size: 13px;">
                                        <span>{{ __('frontend.view_bundle') }}</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- ==========================================
         7. UPCOMING EVENTS SECTION (If Active)
         ========================================== -->
    @if(isset($upcomingEvents) && $upcomingEvents->isNotEmpty())
        <section class="mentora-events-section mentora-glow-wrapper">
            <!-- Ambient Glowing Orbs -->
            <div class="mentora-glow-orb mentora-glow-mint mentora-pulse-glow" style="width: 420px; height: 420px; top: -80px; right: -60px; opacity: 0.35;"></div>
            <div class="mentora-glow-orb mentora-glow-purple mentora-pulse-glow" style="width: 380px; height: 380px; bottom: -80px; left: -50px; opacity: 0.28; animation-delay: -2.5s;"></div>

            <div class="container position-relative" style="z-index: 2;">
                <div class="d-flex flex-wrap align-items-end justify-content-between mb-5 gap-3">
                    <div class="gsap-event-header">
                        <span class="mentora-subtitle-pill">{{ __('frontend.events') }}</span>
                        <h2 class="mentora-title-dark" style="font-size: 38px;">
                            {{ __('frontend.upcoming_events') }}
                        </h2>
                    </div>
                    @if(\Illuminate\Support\Facades\Route::has('events.index'))
                        <div>
                            <a href="{{ route('events.index') }}" class="mentora-btn-primary">
                                <span>{{ __('frontend.view_all_events') ?? 'All Events' }}</span>
                                <span class="mentora-btn-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </div>
                    @endif
                </div>

                <div class="row g-4">
                    @foreach($upcomingEvents as $event)
                        <div class="col-lg-4 col-md-6 gsap-event-card">
                            <div class="mentora-event-card">
                                <div class="mentora-event-thumb-wrap">
                                    @php
                                        $fallbackEventImages = [
                                            asset('assets/front/img/inner/event/01.jpg'),
                                            asset('assets/front/img/inner/event/02.jpg'),
                                            asset('assets/front/img/inner/event/03.jpg'),
                                            asset('assets/front/img/inner/event/04.jpg'),
                                            asset('assets/front/img/inner/event/05.jpg'),
                                            asset('assets/front/img/inner/event/06.jpg'),
                                        ];
                                        $defaultFallback = $fallbackEventImages[$loop->index % count($fallbackEventImages)];
                                        if (!empty($event->featured_image)) {
                                            if (\Illuminate\Support\Str::startsWith($event->featured_image, ['http://', 'https://'])) {
                                                $eventImg = $event->featured_image;
                                            } elseif (\Illuminate\Support\Str::startsWith($event->featured_image, 'storage/')) {
                                                $eventImg = asset($event->featured_image);
                                            } else {
                                                $eventImg = asset('storage/' . $event->featured_image);
                                            }
                                        } elseif (!empty($event->thumbnail)) {
                                            $eventImg = \Illuminate\Support\Str::startsWith($event->thumbnail, ['http://', 'https://'])
                                                ? $event->thumbnail
                                                : asset($event->thumbnail);
                                        } else {
                                            $eventImg = $defaultFallback;
                                        }

                                        $isEventFree = !empty($event->is_free) || (float)($event->price ?? 0) <= 0;
                                    @endphp
                                    <a href="{{ route('events.show', $event->slug) }}">
                                        <img src="{{ $eventImg }}" 
                                             alt="{{ $event->title }}" 
                                             class="mentora-event-thumb"
                                             onerror="this.onerror=null;this.src='{{ $defaultFallback }}';">
                                    </a>
                                    <div class="mentora-event-date-badge">
                                       <span class="mentora-event-date-day">{{ optional($event->start_date)->format('d') ?? '15' }}</span>
                                       <span class="mentora-event-date-month">{{ optional($event->start_date)->format('M') ?? 'OCT' }}</span>
                                    </div>
                                </div>

                                <div class="mentora-event-body">
                                    <div class="mentora-event-meta">
                                        <span><i class="fa-solid fa-location-dot me-1 text-danger"></i> {{ $event->location ?? __('frontend.online') }}</span>
                                        <span><i class="fa-regular fa-clock me-1 text-primary"></i> {{ optional($event->start_date)->format('h:i A') ?? '10:00 AM' }}</span>
                                    </div>
                                    <h3 class="mentora-event-title">
                                        <a href="{{ route('events.show', $event->slug) }}">
                                            {{ Str::limit($event->title, 55) }}
                                        </a>
                                    </h3>
                                </div>

                                <div class="mentora-event-footer">
                                    <span class="badge {{ $isEventFree ? 'bg-success' : 'bg-primary' }} text-white px-3 py-2 fw-bold" style="font-size: 13px; border-radius: 6px;">
                                        {{ $isEventFree ? __('frontend.free') : currency_format($event->price) }}
                                    </span>
                                    <a href="{{ route('events.show', $event->slug) }}" class="mentora-course-enroll-link">
                                        <span>{{ __('frontend.view_details') }}</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- ==========================================
         8. ADVANTAGES SECTION (100% Dynamic)
         ========================================== -->
    <section class="mentora-advantages-section">
        <div class="container position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 gsap-adv-content">
                    <span class="mentora-subtitle-pill">{{ $featureSettings['title'] ?? $features['title'] ?? __('frontend.why_choose_us') }}</span>
                    <h2 class="mentora-title-dark mb-3" style="font-size: 38px;">
                        {{ $featureSettings['subtitle'] ?? $features['subtitle'] ?? 'Transform Your Best Practice With Our Online Course' }}
                    </h2>
                    <p style="font-size: 15px; line-height: 1.7; color: var(--mentora-text-body); margin-bottom: 24px;">
                        {{ $featureSettings['description'] ?? $features['description'] ?? 'Unlock your full potential with education tailored to your personal aspirations. Learn, grow, and achieve success.' }}
                    </p>

                    <!-- Benefit 1 -->
                    <div class="mentora-adv-feature-item">
                        <div class="mentora-adv-icon mint">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <div>
                            <h4 class="mentora-adv-feature-title">{{ __('frontend.expert_led_training') }}</h4>
                            <p class="mentora-adv-feature-desc">Learn from certified subject matter veterans who guide your progress every milestone.</p>
                        </div>
                    </div>

                    <!-- Benefit 2 -->
                    <div class="mentora-adv-feature-item">
                        <div class="mentora-adv-icon coral">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <div>
                            <h4 class="mentora-adv-feature-title">{{ __('frontend.access_available_24_7') }}</h4>
                            <p class="mentora-adv-feature-desc">Revisit lectures, quizzes, and downloaded resources anytime on desktop and mobile.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="mentora-adv-visual-wrap gsap-adv-visual">
                        <!-- Soft circle backdrop halo -->
                        <div class="mentora-adv-circle-bg"></div>

                        <!-- Student Image -->
                        <img src="{{ $features['image_1'] ?? asset('assets/front/img/mentora/advantage-student.jpg') }}" 
                             alt="Student Success" 
                             class="mentora-adv-student-img"
                             onerror="this.onerror=null;this.src='{{ asset('assets/front/img/mentora/advantage-student.jpg') }}';">

                        <!-- Floating Stat Badge (Active Learners) -->
                        <div class="mentora-floating-stat gsap-float-1" style="bottom: 25px; left: 10px;">
                            <div class="mentora-stat-icon-circle coral">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <div>
                                <p class="mentora-stat-number">{{ number_format($stats['students'] ?? 0) }}+</p>
                                <p class="mentora-stat-label">{{ __('frontend.active_learners') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         9. TESTIMONIALS SECTION (With Ambient Glow)
         ========================================== -->
    <section class="mentora-testimonials-section mentora-glow-wrapper">
        <!-- Ambient Glowing Orbs -->
        <div class="mentora-glow-orb mentora-glow-purple mentora-pulse-glow" style="width: 440px; height: 440px; top: -100px; left: -80px; opacity: 0.35;"></div>
        <div class="mentora-glow-orb mentora-glow-yellow mentora-pulse-glow" style="width: 360px; height: 360px; bottom: -80px; right: -50px; opacity: 0.28; animation-delay: -3.5s;"></div>

        <div class="mentora-shape-torus gsap-float-3" style="bottom: 10%; right: 4%;"></div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 gsap-testimonial-content">
                    <span class="mentora-subtitle-pill">{{ $testimonialSettings['title'] ?? __('frontend.testimonials') }}</span>
                    <h2 class="mentora-title-dark mb-4" style="font-size: 38px;">
                        {{ $testimonialSettings['subtitle'] ?? 'What Student Say About Our Online Education Course' }}
                    </h2>

                    @if($testimonials->isNotEmpty())
                        <div class="mentora-testimonial-quote-box">
                            <div id="mentoraTestimonialSlider">
                                @foreach($testimonials as $index => $testimonial)
                                    <div class="mentora-testimonial-slide {{ $index === 0 ? '' : 'd-none' }}" data-slide-index="{{ $index }}">
                                        <div class="mentora-testimonial-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fa-solid fa-star {{ $i <= $testimonial['rating'] ? 'text-warning' : 'text-muted' }}"></i>
                                            @endfor
                                        </div>
                                        <p class="mentora-testimonial-text">
                                            "{{ $testimonial['comment'] }}"
                                        </p>
                                        <div class="mentora-testimonial-author">
                                            <div class="mentora-author-info">
                                                <img src="{{ $testimonial['student_avatar'] }}" 
                                                     alt="{{ $testimonial['student_name'] }}" 
                                                     class="mentora-author-avatar"
                                                     onerror="this.onerror=null;this.src='{{ asset('assets/front/img/home-1/testimonial/client-01.png') }}';">
                                                <div>
                                                    <h4 class="mentora-author-name">{{ $testimonial['student_name'] }}</h4>
                                                    <p class="mentora-author-role">{{ $testimonial['course_title'] ?? $testimonial['date'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @if($testimonials->count() > 1)
                                <div class="mentora-testimonial-nav position-absolute" style="bottom: 40px; right: 40px;">
                                    <button type="button" class="mentora-testimonial-nav-btn" id="mentoraTestimonialPrev" aria-label="Previous">
                                        <i class="fa-solid fa-arrow-left"></i>
                                    </button>
                                    <button type="button" class="mentora-testimonial-nav-btn" id="mentoraTestimonialNext" aria-label="Next">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="mentora-testimonial-quote-box text-center py-5">
                            <i class="fa-regular fa-comment-dots text-muted" style="font-size: 32px;"></i>
                            <p class="text-muted mt-3 mb-0">{{ __('frontend.no_reviews_yet') }}</p>
                        </div>
                    @endif
                </div>

                <div class="col-lg-6">
                    <div class="mentora-testimonial-student-wrap gsap-testimonial-visual">
                        <img src="{{ $testimonialSettings['image_1'] ?? $testimonial['image_1'] ?? asset('assets/front/img/mentora/testimonial-student.jpg') }}" 
                             alt="Student Writing" 
                             class="mentora-testimonial-student-img"
                             onerror="this.onerror=null;this.src='{{ asset('assets/front/img/mentora/testimonial-student.jpg') }}';">

                        <!-- Dynamic Review Stat Badge -->
                        <div class="mentora-floating-stat gsap-float-2" style="bottom: 25px; left: -10px;">
                            <div class="mentora-stat-icon-circle coral">
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <div>
                                <p class="mentora-stat-number">
                                    {{ $testimonials->isNotEmpty() && $testimonials->avg('rating') ? number_format($testimonials->avg('rating'), 1) : '5.0' }} / 5
                                </p>
                                <p class="mentora-stat-label">
                                    {{ number_format($testimonials->count()) }} {{ __('frontend.client_reviews') }}
                                </p>
                            </div>
                        </div>

                        <!-- Dot grid on visual -->
                        <div class="mentora-dot-grid" style="bottom: 10px; right: -10px;">
                            <span></span><span></span><span></span><span></span>
                            <span></span><span></span><span></span><span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         10. ARTICLES / BLOG SECTION (100% Dynamic)
         ========================================== -->
    <section class="mentora-blog-section">
        <div class="container">
            <div class="text-center mb-5 gsap-blog-header">
                <span class="mentora-subtitle-pill">{{ $blogSettings['subheading'] ?? __('frontend.our_blog') }}</span>
                <h2 class="mentora-title-dark" style="font-size: 38px;">
                    {{ $blogSettings['heading'] ?? __('frontend.recent_posts') }}
                </h2>
            </div>

            <div class="row g-4">
                @forelse($blogPosts->take(3) as $post)
                    <div class="col-lg-4 col-md-6 gsap-blog-card">
                        <div class="mentora-blog-card">
                            <div class="mentora-blog-thumb-wrap">
                                <a href="{{ route('blog.show', $post['slug']) }}">
                                    <img src="{{ $post['image'] }}" 
                                         alt="{{ $post['title'] }}" 
                                         class="mentora-blog-thumb"
                                         onerror="this.onerror=null;this.src='{{ asset('assets/front/img/inner/news/news-01.jpg') }}';">
                                </a>
                                <span class="mentora-blog-badge">{{ $post['category'] }}</span>
                            </div>
                            <div class="mentora-blog-body">
                                <div class="mentora-blog-meta">
                                    <span><i class="fa-regular fa-calendar me-1"></i> {{ $post['published_at'] }}</span>
                                    <span><i class="fa-regular fa-comment me-1"></i> {{ $post['comments_count'] }} {{ __('frontend.comments') }}</span>
                                </div>
                                <h3 class="mentora-blog-title">
                                    <a href="{{ route('blog.show', $post['slug']) }}">
                                        {{ Str::limit($post['title'], 60) }}
                                    </a>
                                </h3>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4">
                        <p class="text-muted">{{ __('frontend.no_posts_found') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ==========================================
         11. SUBSCRIPTIONS SECTION (With Ambient Glow)
         ========================================== -->
    @if(isset($subscriptionPlans) && $subscriptionPlans->isNotEmpty())
        <section class="mentora-subscription-section mentora-glow-wrapper">
            <!-- Ambient Glowing Orbs -->
            <div class="mentora-glow-orb mentora-glow-purple mentora-pulse-glow" style="width: 450px; height: 450px; top: -120px; left: 5%; opacity: 0.35;"></div>
            <div class="mentora-glow-orb mentora-glow-mint mentora-pulse-glow" style="width: 400px; height: 400px; bottom: -100px; right: 5%; opacity: 0.28; animation-delay: -3s;"></div>

            <div class="container position-relative" style="z-index: 2;">
                <div class="text-center mb-5 gsap-sub-header">
                    <span class="mentora-subtitle-pill">{{ __('frontend.subscription_plans') }}</span>
                    <h2 class="mentora-title-dark" style="font-size: 38px;">
                        {{ __('frontend.choose_best_plan') }}
                    </h2>
                </div>

                <div class="row g-4 justify-content-center">
                    @foreach($subscriptionPlans as $index => $plan)
                        @php
                            $isPopular = $plan->is_featured || $index === 1;
                        @endphp
                        <div class="col-lg-4 col-md-6 gsap-sub-card">
                            <div class="mentora-sub-card {{ $isPopular ? 'popular' : '' }}">
                                @if($isPopular)
                                    <span class="mentora-sub-badge">{{ __('frontend.popular') }}</span>
                                @endif
                                <h3 class="mentora-sub-title">{{ $plan->name }}</h3>
                                <p class="text-muted" style="font-size: 13px;">{{ $plan->description ?? 'Unlimited access to curated learning libraries.' }}</p>

                                <div class="mentora-sub-price">
                                    {{ currency_format($plan->price) }}
                                </div>
                                <div class="mentora-sub-period">/ {{ ucfirst($plan->interval ?? 'monthly') }}</div>

                                <ul class="mentora-sub-features">
                                    <li><i class="fa-solid fa-circle-check"></i> Unlimited Course Access</li>
                                    <li><i class="fa-solid fa-circle-check"></i> Certified Completion Badges</li>
                                    <li><i class="fa-solid fa-circle-check"></i> 24/7 Dedicated Support</li>
                                    <li><i class="fa-solid fa-circle-check"></i> Practice Project Files</li>
                                </ul>

                                <a href="{{ \Illuminate\Support\Facades\Route::has('subscriptions.checkout') ? route('subscriptions.checkout', $plan->id) : route('register') }}" class="{{ $isPopular ? 'mentora-btn-primary' : 'mentora-btn-yellow' }} w-100 justify-content-center">
                                    <span>{{ __('frontend.choose_plan') }}</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- ==========================================
         12. BOTTOM CTA BANNER
         ========================================== -->
    <section class="mentora-cta-section">
        <div class="container">
            <div class="mentora-cta-banner gsap-cta-banner">
                <div class="row align-items-center g-4">
                    <div class="col-lg-3 col-md-4 text-center">
                        <img src="{{ $ctaSettings['image_1'] ?? $discount['image_1'] ?? $discount['bg_image'] ?? asset('assets/front/img/mentora/cta-student.jpg') }}" 
                             alt="Instructor" 
                             class="mentora-cta-student-img"
                             onerror="this.onerror=null;this.src='{{ asset('assets/front/img/mentora/cta-student.jpg') }}';">
                    </div>
                    <div class="col-lg-9 col-md-8 ps-lg-4">
                        <span class="mentora-cta-eyebrow">{{ __('frontend.start_learning_today') }}</span>
                        <h2 class="mentora-cta-title">
                            {{ $discount['heading'] ?? 'Affordable Your Online Courses & Learning Opportunities' }}
                        </h2>
                        <p class="mentora-cta-desc">
                            {{ $discount['description'] ?? 'Empower your personal mastery with affordable, high quality online courses taught by world-class instructors.' }}
                        </p>
                        <a href="{{ $discount['primary_url'] ?? $hero['cta_url'] ?? route('courses') }}" class="mentora-btn-yellow">
                            <span>{{ $discount['primary_label'] ?? __('frontend.start_learning_now') }}</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<!-- GSAP 3 & ScrollTrigger CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof gsap !== 'undefined') {
            if (typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);
            }

            // 1. Continuous Floating Micro-animations
            gsap.to('.gsap-float-1', {
                y: -10,
                duration: 3.2,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut'
            });

            gsap.to('.gsap-float-2', {
                y: -6,
                duration: 2.6,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
                delay: 0.4
            });

            gsap.to('.gsap-float-3', {
                y: -12,
                duration: 3.8,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
                delay: 0.8
            });

            // 2. Hero Entrance Animation
            const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });
            heroTl
                .from('.gsap-hero-text', {
                    y: 35,
                    opacity: 0,
                    duration: 0.85
                })
                .from('.gsap-hero-visual', {
                    scale: 0.96,
                    opacity: 0,
                    duration: 0.85
                }, '-=0.5');

            // 3. Scroll Reveals
            // About Section
            if (document.querySelector('.gsap-about-visual')) {
                gsap.from('.gsap-about-visual', {
                    scrollTrigger: {
                        trigger: '.gsap-about-visual',
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    x: -25,
                    opacity: 0,
                    duration: 0.7,
                    ease: 'power2.out'
                });
            }

            if (document.querySelector('.gsap-about-content')) {
                gsap.from('.gsap-about-content', {
                    scrollTrigger: {
                        trigger: '.gsap-about-content',
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    x: 25,
                    opacity: 0,
                    duration: 0.7,
                    ease: 'power2.out'
                });
            }

            // Categories Staggered Reveal
            if (document.querySelector('.gsap-cat-card')) {
                gsap.from('.gsap-cat-card', {
                    scrollTrigger: {
                        trigger: '.mentora-category-section',
                        start: 'top 80%',
                        toggleActions: 'play none none none'
                    },
                    y: 20,
                    opacity: 0,
                    duration: 0.5,
                    stagger: 0.06,
                    ease: 'power2.out'
                });
            }

            // Trust Banner
            if (document.querySelector('.gsap-trust-banner')) {
                gsap.from('.gsap-trust-banner', {
                    scrollTrigger: {
                        trigger: '.gsap-trust-banner',
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    y: 25,
                    opacity: 0,
                    duration: 0.7,
                    ease: 'power3.out'
                });
            }

            // Courses Staggered Reveal
            if (document.querySelector('.gsap-course-card')) {
                gsap.from('.gsap-course-card', {
                    scrollTrigger: {
                        trigger: '.mentora-courses-section',
                        start: 'top 80%',
                        toggleActions: 'play none none none'
                    },
                    y: 25,
                    opacity: 0,
                    duration: 0.55,
                    stagger: 0.07,
                    ease: 'power2.out'
                });
            }

            // Bundles Staggered Reveal
            if (document.querySelector('.gsap-bundle-card')) {
                gsap.from('.gsap-bundle-card', {
                    scrollTrigger: {
                        trigger: '.mentora-bundles-section',
                        start: 'top 80%',
                        toggleActions: 'play none none none'
                    },
                    y: 25,
                    opacity: 0,
                    duration: 0.55,
                    stagger: 0.08,
                    ease: 'power2.out'
                });
            }

            // Events Staggered Reveal
            if (document.querySelector('.gsap-event-card')) {
                gsap.from('.gsap-event-card', {
                    scrollTrigger: {
                        trigger: '.mentora-events-section',
                        start: 'top 80%',
                        toggleActions: 'play none none none'
                    },
                    y: 25,
                    opacity: 0,
                    duration: 0.55,
                    stagger: 0.08,
                    ease: 'power2.out'
                });
            }

            // Advantages Reveal
            if (document.querySelector('.gsap-adv-content')) {
                gsap.from('.gsap-adv-content', {
                    scrollTrigger: {
                        trigger: '.mentora-advantages-section',
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    x: -25,
                    opacity: 0,
                    duration: 0.7,
                    ease: 'power2.out'
                });

                gsap.from('.gsap-adv-visual', {
                    scrollTrigger: {
                        trigger: '.mentora-advantages-section',
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    x: 25,
                    opacity: 0,
                    duration: 0.7,
                    ease: 'power2.out'
                });
            }

            // Blog Cards Reveal
            if (document.querySelector('.gsap-blog-card')) {
                gsap.from('.gsap-blog-card', {
                    scrollTrigger: {
                        trigger: '.mentora-blog-section',
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    y: 20,
                    opacity: 0,
                    duration: 0.55,
                    stagger: 0.08,
                    ease: 'power2.out'
                });
            }

            // CTA Banner Reveal
            if (document.querySelector('.gsap-cta-banner')) {
                gsap.from('.gsap-cta-banner', {
                    scrollTrigger: {
                        trigger: '.gsap-cta-banner',
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    y: 25,
                    opacity: 0,
                    duration: 0.7,
                    ease: 'power3.out'
                });
            }
        }

        // Testimonial Slider Rotation
        const slides = document.querySelectorAll('.mentora-testimonial-slide');
        if (slides.length > 1) {
            let activeIdx = 0;
            const prevBtn = document.getElementById('mentoraTestimonialPrev');
            const nextBtn = document.getElementById('mentoraTestimonialNext');

            function showSlide(index) {
                slides.forEach((s, idx) => {
                    if (idx === index) {
                        s.classList.remove('d-none');
                        if (typeof gsap !== 'undefined') {
                            gsap.fromTo(s, { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: 0.4 });
                        }
                    } else {
                        s.classList.add('d-none');
                    }
                });
                activeIdx = index;
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', function () {
                    const next = (activeIdx - 1 + slides.length) % slides.length;
                    showSlide(next);
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', function () {
                    const next = (activeIdx + 1) % slides.length;
                    showSlide(next);
                });
            }
        }
    });
</script>
@endpush
