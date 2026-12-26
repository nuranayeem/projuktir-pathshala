@php use Illuminate\Support\Str; @endphp
@extends(theme_view_name('layouts.app'))

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/front/css/edtechx.css') }}">
@endpush

@section('content')
<div class="edtechx-body">

    <!-- ==========================================
         1. HERO BILLBOARD COURSE REVOLUTION SLIDER
         ========================================== -->
    <section class="edtechx-hero-section">
        <!-- Ambient Glowing Orbs -->
        <div class="edtechx-glow-orb edtechx-glow-purple edtechx-pulse-glow" style="width: 500px; height: 500px; top: -140px; left: -100px;"></div>
        <div class="edtechx-glow-orb edtechx-glow-teal edtechx-pulse-glow" style="width: 460px; height: 460px; bottom: -120px; right: -80px; animation-delay: -3.5s;"></div>
        <div class="edtechx-glow-orb edtechx-glow-amber" style="width: 250px; height: 250px; top: 30%; left: 45%; opacity: 0.25;"></div>

        <div class="container edtechx-relative-content">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="edtechx-billboard-card gsap-hero-card" id="heroRevCard">
                        <!-- Revolution Slides Wrapper -->
                        <div class="edtechx-rev-slides">
                            @php
                                $sliderCourses = $featuredCourses->take(4);
                                $courseCount = count($sliderCourses);
                                $totalSlideCount = $courseCount + 1;
                            @endphp

                            <!-- Slides 1 to N: Top Performance Courses (Start with Courses) -->
                            @foreach($sliderCourses as $idx => $sliderCourse)
                                <div class="edtechx-rev-slide {{ $loop->first ? 'active' : '' }}" data-slide-index="{{ $idx }}">
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <span class="edtechx-badge edtechx-badge-bestseller">
                                            <i class="fa-solid fa-fire me-1"></i> {{ __('frontend.bestseller') }}
                                        </span>
                                        <span class="edtechx-badge edtechx-badge-category">
                                            {{ $sliderCourse->getAttribute('display_category') }}
                                        </span>
                                    </div>
                                    <h1 class="edtechx-hero-title">
                                        <a href="{{ route('courses.show', $sliderCourse) }}" style="color: inherit; text-decoration: none;">
                                            {{ $sliderCourse->title }}
                                        </a>
                                    </h1>
                                    <div class="edtechx-rev-meta-row">
                                        <div class="edtechx-rev-instructor">
                                            <img src="{{ $sliderCourse->getAttribute('instructor_avatar') }}" 
                                                 alt="{{ optional($sliderCourse->instructor)->name }}"
                                                 class="edtechx-rev-instructor-avatar"
                                                 onerror="this.onerror=null;this.src='{{ asset('assets/front/img/home-1/courses/client-01.png') }}';">
                                            <span>{{ optional($sliderCourse->instructor)->name ?? __('frontend.instructor') }}</span>
                                        </div>
                                        @if($sliderCourse->reviews_count > 0 && $sliderCourse->getAttribute('average_rating'))
                                            <div class="d-flex align-items-center gap-1">
                                                <i class="fa-solid fa-star text-warning" style="font-size: 12px;"></i>
                                                <strong class="text-dark">{{ $sliderCourse->getAttribute('average_rating') }}</strong>
                                                <span>({{ number_format($sliderCourse->reviews_count) }})</span>
                                            </div>
                                        @else
                                            <div class="d-flex align-items-center gap-1 text-muted">
                                                <i class="fa-regular fa-star" style="font-size: 12px;"></i>
                                                <span>({{ number_format($sliderCourse->reviews_count) }})</span>
                                            </div>
                                        @endif
                                        <div>
                                            <i class="fa-solid fa-user-graduate me-1"></i>
                                            <span>{{ number_format($sliderCourse->students_count) }} {{ __('frontend.students') }}</span>
                                        </div>
                                    </div>
                                    <p class="edtechx-hero-desc">
                                        {{ Str::limit(strip_tags($sliderCourse->description ?? $hero['description']), 115) }}
                                    </p>
                                    <div class="d-flex flex-wrap gap-3 align-items-center">
                                        <div class="d-flex align-items-baseline gap-2 me-1">
                                            <span style="font-size: 24px; font-weight: 800; color: #2d2f31;">
                                                @if($sliderCourse->getAttribute('is_free'))
                                                    <span class="text-success">{{ __('frontend.free') }}</span>
                                                @else
                                                    {{ currency_format($sliderCourse->getAttribute('display_price')) }}
                                                @endif
                                            </span>
                                        </div>
                                        <a href="{{ route('courses.show', $sliderCourse) }}" class="edtechx-btn-primary">
                                            {{ __('frontend.enroll_now') }}
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                        <a href="{{ route('courses.show', $sliderCourse) }}" class="edtechx-btn-outline">
                                            {{ __('frontend.details') }}
                                        </a>
                                    </div>
                                </div>
                            @endforeach

                            <!-- Final Slide: Default Platform Overview -->
                            <div class="edtechx-rev-slide {{ $courseCount === 0 ? 'active' : '' }}" data-slide-index="{{ $courseCount }}">
                                <span class="edtechx-badge edtechx-badge-category mb-3 d-inline-block">
                                    {{ $hero['preheading'] }}
                                </span>
                                <h1 class="edtechx-hero-title">
                                    {{ $hero['heading'] }}
                                </h1>
                                <p class="edtechx-hero-desc">
                                    {{ $hero['description'] }}
                                </p>
                                <div class="d-flex flex-wrap gap-3 align-items-center">
                                    <a href="{{ $hero['cta_url'] }}" class="edtechx-btn-primary">
                                        {{ $hero['cta_label'] }}
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                    <a href="{{ route('register') }}" class="edtechx-btn-outline">
                                        {{ __('frontend.join_for_free') }}
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Revolution Slider Bottom Bar (Timer Progress + Dots + Arrows) -->
                        <div class="edtechx-rev-controls">
                            <div class="edtechx-rev-counter" id="heroRevCounter">
                                <span id="heroRevCurrent">01</span> / <span id="heroRevTotal">{{ str_pad($totalSlideCount, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="edtechx-rev-progress-wrapper">
                                <div class="edtechx-rev-progress-bar" id="heroRevProgressBar"></div>
                            </div>
                            <div class="edtechx-rev-dots" id="heroRevDots">
                                @for($i = 0; $i < $totalSlideCount; $i++)
                                    <button type="button" class="edtechx-rev-dot {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}" aria-label="Slide {{ $i + 1 }}"></button>
                                @endfor
                            </div>
                            <div class="edtechx-rev-nav-group ms-2">
                                <button type="button" class="edtechx-rev-btn" id="heroRevPrev" aria-label="Previous Slide">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </button>
                                <button type="button" class="edtechx-rev-btn" id="heroRevNext" aria-label="Next Slide">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="edtechx-hero-image-wrap gsap-hero-image" id="heroVisualSlides">
                        <!-- Visual Slides 1 to N: Course Thumbnails with Floating Highlight Card (Start with Courses) -->
                        @foreach($sliderCourses as $idx => $sliderCourse)
                            <div class="edtechx-visual-slide {{ $loop->first ? 'active' : '' }}" data-visual-index="{{ $idx }}">
                                <img src="{{ $sliderCourse->getAttribute('display_image') }}" 
                                     alt="{{ $sliderCourse->title }}"
                                     onerror="this.onerror=null;this.src='{{ asset('assets/front/img/home-1/courses/courses-01.jpg') }}';">
                                <div class="edtechx-visual-floating-badge">
                                    <div>
                                        <h5>{{ $sliderCourse->title }}</h5>
                                        <p><i class="fa-solid fa-chalkboard-user me-1 text-primary"></i> {{ optional($sliderCourse->instructor)->name ?? __('frontend.instructor') }}</p>
                                    </div>
                                    <div class="text-end">
                                        @if($sliderCourse->reviews_count > 0 && $sliderCourse->getAttribute('average_rating'))
                                            <span class="edtechx-badge edtechx-badge-bestseller">
                                                ⭐ {{ $sliderCourse->getAttribute('average_rating') }} ({{ number_format($sliderCourse->reviews_count) }})
                                            </span>
                                        @else
                                            <span class="edtechx-badge edtechx-badge-category">
                                                <i class="fa-regular fa-star me-1"></i> ({{ number_format($sliderCourse->reviews_count) }})
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- Final Visual Slide: Main Hero Graphic -->
                        <div class="edtechx-visual-slide {{ $courseCount === 0 ? 'active' : '' }}" data-visual-index="{{ $courseCount }}">
                            <img src="{{ $hero['image_1'] ?: ($hero['bg_image'] ?: asset('assets/front/img/home-1/hero/hero-01.png')) }}" 
                                 alt="{{ site_name() }} Marketplace"
                                 onerror="this.onerror=null;this.src='{{ asset('assets/front/img/home-1/hero/hero-01.png') }}';">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         2. TRUST & STATS STRIP (Clean Flat Metrics)
         ========================================== -->
    <section class="edtechx-trust-bar">
        <div class="container">
            <div class="row g-3 align-items-center">
                <div class="col-xl-3 col-md-6">
                    <div class="edtechx-trust-item">
                        <div class="edtechx-trust-icon">
                            <i class="fa-solid fa-play"></i>
                        </div>
                        <div class="edtechx-trust-text">
                            <h4>{{ number_format($stats['courses']) }}+ {{ __('frontend.courses') }}</h4>
                            <p>{{ __('frontend.learn_in_demand_skills') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="edtechx-trust-item">
                        <div class="edtechx-trust-icon">
                            <i class="fa-solid fa-user-group"></i>
                        </div>
                        <div class="edtechx-trust-text">
                            <h4>{{ number_format($stats['students']) }}+ {{ __('frontend.students') }}</h4>
                            <p>{{ __('frontend.learning_worldwide') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="edtechx-trust-item">
                        <div class="edtechx-trust-icon">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                        <div class="edtechx-trust-text">
                            <h4>{{ number_format($stats['instructors']) }}+ {{ __('frontend.expert_instructors') }}</h4>
                            <p>{{ __('frontend.industry_professionals') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="edtechx-trust-item">
                        <div class="edtechx-trust-icon">
                            <i class="fa-solid fa-infinity"></i>
                        </div>
                        <div class="edtechx-trust-text">
                            <h4>{{ __('frontend.lifetime_access') }}</h4>
                            <p>{{ __('frontend.learn_at_your_pace') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         3. A BROAD SELECTION OF COURSES (With Ambient Glow)
         ========================================== -->
    <section class="py-5 edtechx-glow-wrapper edtechx-courses-glow-section">
        <!-- Glowing Ambient Orbs for Courses Section -->
        <div class="edtechx-glow-orb edtechx-glow-purple edtechx-pulse-glow" style="width: 520px; height: 520px; top: -140px; left: -100px; opacity: 0.35;"></div>
        <div class="edtechx-glow-orb edtechx-glow-teal edtechx-pulse-glow" style="width: 480px; height: 480px; bottom: -100px; right: -80px; opacity: 0.3; animation-delay: -3s;"></div>
        <div class="edtechx-glow-orb edtechx-glow-amber" style="width: 300px; height: 300px; top: 45%; right: 25%; opacity: 0.18;"></div>

        <div class="container edtechx-relative-content">
            <div class="edtechx-section-header">
                <h2>{{ __('frontend.a_broad_selection_of_courses') }}</h2>
                <p>{{ __('frontend.choose_from_popular_topics') }}</p>
            </div>

            <!-- Category Pills Bar -->
            <div class="edtechx-category-pills">
                <a href="{{ route('courses') }}" class="edtechx-pill active">
                    {{ __('frontend.all_courses') }}
                </a>
                @foreach($topCategories as $cat)
                    <a href="{{ route('courses', ['category' => $cat['slug']]) }}" class="edtechx-pill">
                        {{ $cat['name'] }}
                    </a>
                @endforeach
            </div>

            <!-- Course Card Grid -->
            <div class="row g-3">
                @forelse($featuredCourses as $course)
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <a href="{{ route('courses.show', $course) }}" class="edtechx-course-card">
                            <div class="edtechx-course-thumb">
                                <img src="{{ $course->getAttribute('display_image') }}" 
                                     alt="{{ $course->title }}"
                                     onerror="this.onerror=null;this.src='{{ asset('assets/front/img/home-1/courses/courses-01.jpg') }}';">
                                <div style="position: absolute; top: 8px; left: 8px; display: flex; gap: 4px; flex-wrap: wrap;">
                                    <span class="edtechx-badge edtechx-badge-bestseller">
                                        {{ $course->getAttribute('display_category') }}
                                    </span>
                                    @if ($course->is_live_course)
                                        <span class="edtechx-badge edtechx-badge-live">
                                            <i class="fa-solid fa-circle" style="font-size: 7px;"></i> {{ __('frontend.live') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="edtechx-course-body">
                                <h3 class="edtechx-course-title" title="{{ $course->title }}">
                                    {{ $course->title }}
                                </h3>
                                <div class="edtechx-course-instructor">
                                    {{ optional($course->instructor)->name ?? __('frontend.unknown_instructor') }}
                                </div>
                                <div class="edtechx-rating-row">
                                    @if($course->reviews_count > 0 && $course->getAttribute('average_rating'))
                                        <span class="edtechx-rating-score">{{ $course->getAttribute('average_rating') }}</span>
                                        <div class="edtechx-rating-stars">
                                            @php $ratingNum = (float)$course->getAttribute('average_rating'); @endphp
                                            @for($i = 1; $i <= 5; $i++)
                                                 <i class="fa-solid fa-star {{ $i <= round($ratingNum) ? '' : 'text-muted' }}"></i>
                                            @endfor
                                        </div>
                                        <span class="edtechx-rating-count">({{ number_format($course->reviews_count) }})</span>
                                    @else
                                        <span class="edtechx-rating-score text-muted">0.0</span>
                                        <div class="edtechx-rating-stars text-muted">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fa-regular fa-star" style="opacity: 0.4;"></i>
                                            @endfor
                                        </div>
                                        <span class="edtechx-rating-count text-muted">({{ number_format($course->reviews_count) }})</span>
                                    @endif
                                </div>
                                <div class="edtechx-course-meta">
                                    <span><i class="fa-regular fa-user me-1"></i> {{ number_format($course->students_count) }}+</span>
                                    <span><i class="fa-regular fa-clock me-1"></i> {{ $course->difficulty ? Str::headline($course->difficulty) : __('frontend.all_levels') }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <div class="edtechx-course-price">
                                        @if($course->getAttribute('is_free'))
                                            <span class="text-success">{{ __('frontend.free') }}</span>
                                        @else
                                            {{ currency_format($course->getAttribute('display_price')) }}
                                        @endif
                                    </div>
                                    <span class="edtechx-btn-outline" style="padding: 4px 10px; font-size: 12px;">
                                        {{ __('frontend.details') }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="p-4 text-center border rounded">
                            <p class="text-muted mb-0">{{ __('frontend.no_courses_yet') }}</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="text-center" style="margin-top: 4rem;">
                <a href="{{ route('courses') }}" class="edtechx-btn-outline">
                    {{ __('frontend.explore_all_courses') }}
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ==========================================
         4. TOP CATEGORIES GRID (With Ambient Glow)
         ========================================== -->
    <section class="py-5 edtechx-glow-wrapper" style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
        <!-- Glowing Ambient Accent -->
        <div class="edtechx-glow-orb edtechx-glow-amber edtechx-pulse-glow" style="width: 380px; height: 380px; top: -80px; right: 5%; opacity: 0.35;"></div>
        <div class="edtechx-glow-orb edtechx-glow-teal edtechx-pulse-glow" style="width: 320px; height: 320px; bottom: -80px; left: 5%; opacity: 0.25; animation-delay: -2s;"></div>

        <div class="container edtechx-relative-content">
            <div class="edtechx-section-header">
                <h2>{{ __('frontend.top_categories') }}</h2>
                <p>{{ __('frontend.explore_categories_subtitle') }}</p>
            </div>

            <div class="row g-3">
                @forelse($topCategories as $categoryItem)
                    <div class="col-xl-4 col-md-6">
                        <a href="{{ route('courses', ['category' => $categoryItem['slug']]) }}" class="edtechx-cat-box">
                            <div class="edtechx-cat-icon">
                                <i class="{{ $categoryItem['icon_class'] }}"></i>
                            </div>
                            <div class="edtechx-cat-info">
                                <h4>{{ $categoryItem['name'] }}</h4>
                                <p>{{ number_format($categoryItem['courses_count']) }} {{ __('frontend.courses') }}</p>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">{{ __('frontend.no_categories_yet') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ==========================================
         5. LEARNING PATHS & BUNDLES (If Active)
         ========================================== -->
    @if(isset($featuredBundles) && count($featuredBundles) > 0)
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div class="edtechx-section-header mb-0">
                    <h2>{{ __('frontend.exclusive_bundles') }}</h2>
                    <p>{{ __('frontend.bundle_subtitle') }}</p>
                </div>
                <a href="{{ route('bundles.index') }}" class="edtechx-btn-outline d-none d-md-inline-flex">
                    {{ __('frontend.view_all_bundles') }}
                </a>
            </div>

            <div class="row g-3">
                @foreach($featuredBundles as $bundle)
                    <div class="col-xl-4 col-md-6">
                        <div class="edtechx-card h-100 p-3 d-flex flex-column">
                            <div class="edtechx-course-thumb mb-3" style="aspect-ratio: 16/8; border-radius: 3px;">
                                <img src="{{ $bundle->thumbnail ?? asset('assets/front/img/home-1/courses/courses-01.jpg') }}" 
                                     alt="{{ $bundle->title }}"
                                     onerror="this.onerror=null;this.src='{{ asset('assets/front/img/home-1/courses/courses-01.jpg') }}';">
                                <div style="position: absolute; top: 8px; left: 8px;">
                                    <span class="edtechx-badge edtechx-badge-bestseller">
                                        {{ $bundle->courses()->count() }} {{ __('frontend.courses_included') }}
                                    </span>
                                </div>
                            </div>
                            <h3 style="font-size: 16px; font-weight: 700; line-height: 1.35; margin-bottom: 8px;">
                                <a href="{{ route('bundles.show', $bundle->id) }}" style="color: inherit; text-decoration: none;">
                                    {{ $bundle->title }}
                                </a>
                            </h3>
                            <p style="font-size: 13px; color: #6a6f73; line-height: 1.4; margin-bottom: 12px; flex-grow: 1;">
                                {{ Str::limit(strip_tags($bundle->description ?? ''), 95) }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span style="font-size: 18px; font-weight: 800; color: #2d2f31;">
                                    {{ currency_format($bundle->price) }}
                                </span>
                                <a href="{{ route('bundles.show', $bundle->id) }}" class="edtechx-btn-primary" style="padding: 6px 12px; font-size: 13px;">
                                    {{ __('frontend.view_bundle') }}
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
         SUBSCRIPTION PLANS (With Ambient Glowing Mesh)
         ========================================== -->
    @if(isset($subscriptionPlans) && $subscriptionPlans->count() > 0)
    <section class="py-5 edtechx-glow-wrapper" style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
        <!-- Glowing Ambient Orbs for Subscription -->
        <div class="edtechx-glow-orb edtechx-glow-purple edtechx-pulse-glow" style="width: 450px; height: 450px; top: -120px; left: 5%;"></div>
        <div class="edtechx-glow-orb edtechx-glow-teal edtechx-pulse-glow" style="width: 400px; height: 400px; bottom: -100px; right: 5%; animation-delay: -3s;"></div>

        <div class="container edtechx-relative-content">
            <div class="d-flex justify-content-between align-items-end mb-4 gsap-section-header">
                <div class="edtechx-section-header mb-0">
                    <span class="edtechx-badge edtechx-badge-bestseller mb-2">
                        {{ __('frontend.flexible_package_plans') }}
                    </span>
                    <h2>{{ __('frontend.subscription_package_plans') }}</h2>
                    <p>{{ __('frontend.unlock_access_desc') }}</p>
                </div>
                <a href="{{ route('subscriptions.index') }}" class="edtechx-btn-outline d-none d-md-inline-flex">
                    {{ __('frontend.browse_all_plans') }}
                </a>
            </div>

            <div class="row g-4 justify-content-center">
                @foreach($subscriptionPlans as $plan)
                    <div class="col-xl-4 col-lg-4 col-md-6 gsap-plan-card">
                        <div class="edtechx-card h-100 p-4 d-flex flex-column {{ $plan->is_featured ? 'edtechx-subscription-featured' : '' }}" 
                             style="position: relative;">
                            
                            @if($plan->is_featured)
                                <div style="position: absolute; top: -12px; right: 20px;">
                                    <span class="edtechx-badge edtechx-badge-bestseller" style="font-size: 11px; padding: 4px 10px;">
                                        <i class="fa-solid fa-star me-1"></i> {{ __('frontend.featured_plan') }}
                                    </span>
                                </div>
                            @endif

                            <div class="mb-3">
                                <h3 style="font-size: 20px; font-weight: 800; color: #2d2f31; margin-bottom: 6px;">
                                    {{ $plan->name }}
                                </h3>
                                <p style="font-size: 13px; color: #6a6f73; margin: 0; min-height: 38px;">
                                    {{ $plan->description ?? __('frontend.unlock_potential') }}
                                </p>
                            </div>

                            <div class="mb-4 pb-3 border-bottom">
                                <div class="d-flex align-items-baseline gap-2">
                                    <span style="font-size: 32px; font-weight: 800; color: #2d2f31;">
                                        {{ currency_format($plan->effective_price) }}
                                    </span>
                                    @if($plan->has_discount)
                                        <span style="font-size: 16px; color: #6a6f73; text-decoration: line-through;">
                                            {{ currency_format($plan->price) }}
                                        </span>
                                        <span class="edtechx-badge edtechx-badge-live" style="font-size: 10px;">
                                            {{ $plan->discount_percentage }}% {{ __('frontend.save_off') }}
                                        </span>
                                    @endif
                                </div>
                                <span style="font-size: 13px; color: #6a6f73; font-weight: 600;">
                                    / {{ ucfirst($plan->billing_period) }}
                                </span>
                            </div>

                            <div class="mb-4 flex-grow-1">
                                <p style="font-size: 13px; font-weight: 700; color: #2d2f31; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.04em;">
                                    {{ __('frontend.included_access') }}
                                </p>
                                <ul class="list-unstyled mb-0 d-flex flex-column gap-2" style="font-size: 14px; color: #2d2f31;">
                                    <li class="d-flex align-items-start gap-2">
                                        <i class="fa-solid fa-check text-success mt-1" style="font-size: 13px;"></i>
                                        <span>
                                            @if($plan->course_limit > 0)
                                                <strong>{{ $plan->course_limit }}</strong> {{ __('frontend.courses_and_live_classes') }}
                                            @else
                                                <strong>{{ __('frontend.unlimited') }}</strong> {{ __('frontend.courses_and_live_classes') }}
                                            @endif
                                        </span>
                                    </li>
                                    <li class="d-flex align-items-start gap-2">
                                        <i class="fa-solid fa-check text-success mt-1" style="font-size: 13px;"></i>
                                        <span>
                                            @if($plan->is_lifetime)
                                                {{ __('frontend.lifetime_plan') }}
                                            @else
                                                {{ $plan->duration_days }} {{ __('frontend.days') }} {{ __('frontend.access_course') }}
                                            @endif
                                        </span>
                                    </li>
                                    @if(is_array($plan->features))
                                        @foreach($plan->features as $feature)
                                             @if(filled($feature))
                                                <li class="d-flex align-items-start gap-2">
                                                    <i class="fa-solid fa-check text-success mt-1" style="font-size: 13px;"></i>
                                                    <span>{{ $feature }}</span>
                                                </li>
                                            @endif
                                        @endforeach
                                    @endif
                                </ul>
                            </div>

                            <div class="mt-auto pt-2">
                                @if($plan->is_featured)
                                    <a href="{{ route('subscriptions.checkout', $plan->id) }}" class="edtechx-btn-primary w-100 text-center">
                                        {{ __('frontend.choose_subscription_plan') }}
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                @else
                                    <a href="{{ route('subscriptions.checkout', $plan->id) }}" class="edtechx-btn-outline w-100 text-center">
                                        {{ __('frontend.choose_subscription_plan') }}
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- ==========================================
         6. WHY LEARN WITH US (Dynamic Value Proposition)
         ========================================== -->
    <section class="py-5" style="background-color: #f7f9fa; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
        <div class="container">
            <div class="edtechx-section-header text-center mx-auto" style="max-width: 680px;">
                <h2>{{ $featureSettings['title'] ?? __('frontend.why_choose_us') }}</h2>
                <p>{{ $featureSettings['subtitle'] ?? __('frontend.learning_aligns') }}</p>
            </div>

            @php
                $featureItems = collect($featureSettings['items'] ?? []);
                if ($featureItems->isEmpty()) {
                    $featureItems = collect([
                        [
                            'icon' => 'fa-solid fa-clock-rotate-left',
                            'title' => __('frontend.learn_at_own_pace'),
                            'description' => __('frontend.learn_pace_desc'),
                        ],
                        [
                            'icon' => 'fa-solid fa-user-check',
                            'title' => __('frontend.industry_experts'),
                            'description' => __('frontend.experts_desc'),
                        ],
                        [
                            'icon' => 'fa-solid fa-certificate',
                            'title' => __('frontend.certificates'),
                            'description' => __('frontend.certificates_desc'),
                        ],
                        [
                            'icon' => 'fa-solid fa-arrows-rotate',
                            'title' => __('frontend.regular_updates'),
                            'description' => __('frontend.updates_desc'),
                        ],
                    ]);
                }
            @endphp

            <div class="row g-3">
                @foreach($featureItems as $item)
                    <div class="col-xl-3 col-md-6">
                        <div class="edtechx-value-item">
                            <div class="edtechx-value-icon">
                                <i class="{{ $item['icon'] ?? 'fa-solid fa-star' }}"></i>
                            </div>
                            <h3>{{ $item['title'] ?? '' }}</h3>
                            <p>{{ $item['description'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ==========================================
         7. DUAL PROMO SPLIT (Instructor & Special Offer)
         ========================================== -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="edtechx-promo-dark h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="edtechx-badge edtechx-badge-bestseller mb-3">
                                {{ __('frontend.teach_with_us') }}
                            </span>
                            <h3 style="font-size: 24px; font-weight: 800; line-height: 1.25; margin-bottom: 12px; color: #ffffff;">
                                {{ __('frontend.become_an_instructor') }}
                            </h3>
                            <p style="font-size: 15px; color: #d1d7dc; line-height: 1.5; margin-bottom: 24px;">
                                {{ __('frontend.instructor_cta_desc') }}
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('instructor.register') }}" class="edtechx-btn-primary" style="background: #ffffff; color: #1c1d1f !important; border-color: #ffffff;">
                                {{ __('frontend.start_teaching_today') }}
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="edtechx-promo-light h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="edtechx-badge edtechx-badge-category mb-3">
                                {{ __('frontend.special_offer') }}
                            </span>
                            <h3 style="font-size: 24px; font-weight: 800; line-height: 1.25; margin-bottom: 12px; color: #2d2f31;">
                                {{ $discountSettings['heading'] ?? 'Accelerate your learning goals today.' }}
                            </h3>
                            <p style="font-size: 15px; color: #6a6f73; line-height: 1.5; margin-bottom: 24px;">
                                {{ $discountSettings['description'] ?? 'Join our growing community of learners and take the next step toward your career ambitions.' }}
                            </p>
                        </div>
                        <div>
                            <a href="{{ $discountSettings['primary_url'] ?? route('register') }}" class="edtechx-btn-primary">
                                {{ $discountSettings['primary_label'] ?? __('frontend.get_started') }}
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         8. POPULAR INSTRUCTORS
         ========================================== -->
    <section class="py-5" style="background-color: #f7f9fa; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div class="edtechx-section-header mb-0">
                    <h2>{{ __('frontend.popular_instructors') }}</h2>
                    <p>{{ __('frontend.instructors_subtitle') }}</p>
                </div>
                <a href="{{ route('instructors.index') }}" class="edtechx-btn-outline d-none d-md-inline-flex">
                    {{ __('frontend.all_instructors') }}
                </a>
            </div>

            <div class="row g-3">
                @forelse($featuredInstructors as $instructor)
                    <div class="col-xl-3 col-md-6">
                        <div class="edtechx-instructor-card">
                            <img src="{{ $instructor['avatar'] }}" 
                                 alt="{{ $instructor['name'] }}"
                                 class="edtechx-instructor-avatar"
                                 onerror="this.onerror=null;this.src='{{ asset('assets/front/img/home-1/team/team-01.jpg') }}';">
                            <h4 style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">
                                <a href="{{ route('instructors.show', $instructor['id']) }}" style="color: inherit; text-decoration: none;">
                                    {{ $instructor['name'] }}
                                </a>
                            </h4>
                            <p style="font-size: 13px; color: #6a6f73; margin-bottom: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $instructor['headline'] }}
                            </p>
                            <div class="d-flex justify-content-center gap-3 pt-2 border-top" style="font-size: 13px; color: #2d2f31;">
                                <span><strong>{{ $instructor['courses_count'] }}</strong> {{ __('frontend.courses') }}</span>
                                <span><strong>{{ number_format($instructor['students_count']) }}</strong>+ {{ __('frontend.students') }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">{{ __('frontend.no_instructors') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ==========================================
         9. LEARNER REVIEWS & TESTIMONIALS
         ========================================== -->
    <section class="py-5">
        <div class="container">
            <div class="edtechx-section-header">
                <h2>{{ $testimonialSettings['title'] ?? __('frontend.students_reviews') }}</h2>
                <p>{{ $testimonialSettings['subtitle'] ?? __('frontend.what_students_say') }}</p>
            </div>

            <div class="row g-3">
                @forelse($testimonials->take(4) as $review)
                    <div class="col-xl-3 col-md-6">
                        <div class="edtechx-testimonial-card">
                            <div class="d-flex align-items-center gap-1 mb-2" style="color: #e59819; font-size: 12px;">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star {{ $i <= $review['rating'] ? '' : 'text-muted' }}"></i>
                                @endfor
                            </div>
                            <p class="edtechx-testimonial-comment">
                                “{{ $review['comment'] }}”
                            </p>
                            <div class="d-flex align-items-center gap-3 pt-3 border-top mt-auto">
                                <img src="{{ $review['student_avatar'] }}" 
                                     alt="{{ $review['student_name'] }}" 
                                     style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover; border: 1px solid #d1d7dc;"
                                     onerror="this.onerror=null;this.src='{{ asset('assets/front/img/home-1/testimonial/client-01.png') }}';">
                                <div>
                                    <h4 style="font-size: 14px; font-weight: 700; margin: 0; color: #2d2f31;">
                                        {{ $review['student_name'] }}
                                    </h4>
                                    @if(!empty($review['course_title']))
                                        <p style="font-size: 11px; color: #6a6f73; margin: 0; max-width: 170px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            {{ $review['course_title'] }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">{{ __('frontend.no_reviews') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ==========================================
         10. LATEST BLOG / INSIGHTS
         ========================================== -->
    <section class="py-5" style="background-color: #f7f9fa; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div class="edtechx-section-header mb-0">
                    <h2>{{ $blogSettings['title'] ?? __('frontend.blog') }}</h2>
                    <p>{{ $blogSettings['subtitle'] ?? __('frontend.recent_posts') }}</p>
                </div>
                <a href="{{ route('blog.index') }}" class="edtechx-btn-outline d-none d-md-inline-flex">
                    {{ __('frontend.all_articles') }}
                </a>
            </div>

            <div class="row g-3">
                @forelse($blogPosts as $post)
                    <div class="col-xl-3 col-md-6">
                        <a href="{{ route('blog.show', $post['slug']) }}" class="edtechx-card d-flex flex-column h-100 text-decoration-none" style="color: inherit;">
                            <div style="aspect-ratio: 16/9; overflow: hidden; border-bottom: 1px solid #d1d7dc; background: #e2e8f0;">
                                <img src="{{ $post['image'] }}" 
                                     alt="{{ $post['title'] }}" 
                                     style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                     onerror="this.onerror=null;this.src='{{ asset('assets/front/img/home-1/news/news-01.jpg') }}';">
                            </div>
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <span style="font-size: 11px; font-weight: 700; color: #6a6f73; text-transform: uppercase; margin-bottom: 4px;">
                                    {{ $post['category'] }} • {{ $post['published_at'] }}
                                </span>
                                <h3 style="font-size: 15px; font-weight: 700; line-height: 1.35; margin-bottom: 8px; color: #2d2f31;">
                                    {{ $post['title'] }}
                                </h3>
                                <p style="font-size: 13px; color: #6a6f73; line-height: 1.4; margin-bottom: 12px; flex-grow: 1;">
                                    {{ $post['excerpt'] }}
                                </p>
                                <span class="text-primary font-weight-bold" style="font-size: 13px; font-weight: 700;">
                                    {{ __('frontend.read_more') }} →
                                </span>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">{{ __('frontend.no_blog_posts') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ==========================================
         11. NEWSLETTER SUBSCRIPTION (With Ambient Glow)
         ========================================== -->
    <section class="py-5 edtechx-glow-wrapper">
        <div class="container edtechx-relative-content">
            <div class="edtechx-newsletter-box gsap-newsletter-card">
                <div class="edtechx-glow-orb edtechx-glow-purple edtechx-pulse-glow" style="width: 350px; height: 350px; top: -100px; right: -50px; opacity: 0.4;"></div>
                <div class="row align-items-center g-4 position-relative" style="z-index: 1;">
                    <div class="col-lg-6">
                        <h2 style="font-size: 26px; font-weight: 800; color: #ffffff; margin-bottom: 8px;">
                            {{ $ctaSettings['heading'] ?? __('frontend.get_in_touch') }}
                        </h2>
                        <p style="font-size: 15px; color: #cbd5e1; margin: 0;">
                            {{ $ctaSettings['description'] ?? __('frontend.upskilling_desc') }}
                        </p>
                    </div>
                    <div class="col-lg-6">
                        <form action="{{ route('newsletter.subscribe') }}" method="POST" id="newsletterSubscribeForm">
                            @csrf
                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <input type="email" name="email" id="newsletter-email" 
                                       placeholder="{{ $ctaSettings['placeholder'] ?? __('frontend.enter_your_email') }}" 
                                       class="edtechx-input" required>
                                <button type="submit" class="edtechx-btn-primary text-nowrap" id="newsletterSubmitBtn" style="background-color: #ffffff; color: #1e293b !important; border-color: #ffffff;">
                                    {{ $ctaSettings['button_label'] ?? __('frontend.subscribe_now') }}
                                </button>
                            </div>
                            <div id="newsletterFeedback" class="mt-2" style="font-size: 13px;"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<!-- GSAP 3 and ScrollTrigger CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof gsap !== 'undefined') {
            if (typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);
            }

            // 1. Hero Revolution Slider Controller & Entrance Timeline
            const slides = document.querySelectorAll('.edtechx-rev-slide');
            const visualSlides = document.querySelectorAll('.edtechx-visual-slide');
            const dots = document.querySelectorAll('.edtechx-rev-dot');
            const currentCounter = document.getElementById('heroRevCurrent');
            const totalCounter = document.getElementById('heroRevTotal');
            const progressBar = document.getElementById('heroRevProgressBar');
            const prevBtn = document.getElementById('heroRevPrev');
            const nextBtn = document.getElementById('heroRevNext');

            let currentSlideIndex = 0;
            const totalSlides = slides.length;
            const slideDuration = 5000; // 5s auto-rotation
            let slideTimer = null;
            let progressTween = null;
            let isPaused = false;

            function padZero(num) {
                return num < 10 ? '0' + num : num;
            }

            if (totalCounter && totalSlides > 0) {
                totalCounter.textContent = padZero(totalSlides);
            }

            function goToSlide(newIndex, animate = true) {
                if (totalSlides <= 1 || newIndex === currentSlideIndex) return;

                const prevIndex = currentSlideIndex;
                currentSlideIndex = (newIndex + totalSlides) % totalSlides;

                // Update text slides
                slides.forEach((slide, idx) => {
                    if (idx === currentSlideIndex) {
                        slide.classList.add('active');
                        if (animate) {
                            gsap.fromTo(slide.children, 
                                { y: 20, opacity: 0 }, 
                                { y: 0, opacity: 1, duration: 0.5, stagger: 0.07, ease: 'power2.out' }
                            );
                        }
                    } else {
                        slide.classList.remove('active');
                    }
                });

                // Update right-side visual previews
                visualSlides.forEach((vSlide, idx) => {
                    if (idx === currentSlideIndex) {
                        vSlide.classList.add('active');
                    } else {
                        vSlide.classList.remove('active');
                    }
                });

                // Update dots
                dots.forEach((dot, idx) => {
                    if (idx === currentSlideIndex) {
                        dot.classList.add('active');
                    } else {
                        dot.classList.remove('active');
                    }
                });

                // Update counter
                if (currentCounter) {
                    currentCounter.textContent = padZero(currentSlideIndex + 1);
                }

                resetTimer();
            }

            function resetTimer() {
                if (progressTween) progressTween.kill();
                if (slideTimer) clearTimeout(slideTimer);

                if (progressBar) {
                    gsap.set(progressBar, { width: '0%' });
                    if (!isPaused && totalSlides > 1) {
                        progressTween = gsap.to(progressBar, {
                            width: '100%',
                            duration: slideDuration / 1000,
                            ease: 'none'
                        });

                        slideTimer = setTimeout(() => {
                            goToSlide(currentSlideIndex + 1);
                        }, slideDuration);
                    }
                }
            }

            // Button controls
            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    goToSlide(currentSlideIndex - 1);
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    goToSlide(currentSlideIndex + 1);
                });
            }

            dots.forEach((dot, idx) => {
                dot.addEventListener('click', () => {
                    goToSlide(idx);
                });
            });

            // Pause on hover
            const heroCard = document.getElementById('heroRevCard');
            const heroVisualWrap = document.getElementById('heroVisualSlides');

            [heroCard, heroVisualWrap].forEach(el => {
                if (el) {
                    el.addEventListener('mouseenter', () => {
                        isPaused = true;
                        if (progressTween) progressTween.pause();
                        if (slideTimer) clearTimeout(slideTimer);
                    });
                    el.addEventListener('mouseleave', () => {
                        isPaused = false;
                        if (progressTween) progressTween.resume();
                        if (slideTimer) clearTimeout(slideTimer);
                        const currentProgress = progressTween ? progressTween.progress() : 0;
                        const remaining = (1 - currentProgress) * slideDuration;
                        slideTimer = setTimeout(() => {
                            goToSlide(currentSlideIndex + 1);
                        }, Math.max(500, remaining));
                    });
                }
            });

            // Initial Entrance & start timer
            const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });
            heroTl
                .from('#heroRevCard', {
                    y: 35,
                    opacity: 0,
                    duration: 0.85
                })
                .from('#heroVisualSlides', {
                    scale: 0.95,
                    opacity: 0,
                    y: 25,
                    duration: 1
                }, '-=0.6')
                .add(() => {
                    resetTimer();
                });

            // Subtle continuous hero floating micro-animation
            gsap.to('#heroVisualSlides img', {
                y: -6,
                duration: 3.5,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut'
            });

            // 2. Trust Bar Metrics Scroll Reveal
            gsap.from('.edtechx-trust-item', {
                scrollTrigger: {
                    trigger: '.edtechx-trust-bar',
                    start: 'top 85%',
                    toggleActions: 'play none none none'
                },
                y: 25,
                opacity: 0,
                duration: 0.6,
                stagger: 0.1,
                ease: 'power2.out'
            });

            // 3. Section Headers Reveal
            gsap.utils.toArray('.edtechx-section-header').forEach(header => {
                gsap.from(header, {
                    scrollTrigger: {
                        trigger: header,
                        start: 'top 88%',
                        toggleActions: 'play none none none'
                    },
                    y: 25,
                    opacity: 0,
                    duration: 0.65,
                    ease: 'power2.out'
                });
            });

            // 4. Category Boxes Staggered Reveal
            if (document.querySelector('.edtechx-cat-box')) {
                gsap.from('.edtechx-cat-box', {
                    scrollTrigger: {
                        trigger: '.edtechx-cat-box',
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    y: 25,
                    opacity: 0,
                    duration: 0.55,
                    stagger: 0.08,
                    ease: 'power2.out'
                });
            }

            // 5. Course Cards Staggered Reveal
            document.querySelectorAll('.row').forEach(row => {
                const cards = row.querySelectorAll('.edtechx-course-card');
                if (cards.length > 0) {
                    gsap.from(cards, {
                        scrollTrigger: {
                            trigger: row,
                            start: 'top 85%',
                            toggleActions: 'play none none none'
                        },
                        y: 30,
                        opacity: 0,
                        duration: 0.6,
                        stagger: 0.08,
                        ease: 'power2.out'
                    });
                }
            });

            // 6. Subscription Plans Staggered Reveal
            if (document.querySelector('.gsap-plan-card')) {
                gsap.from('.gsap-plan-card', {
                    scrollTrigger: {
                        trigger: '.gsap-plan-card',
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    y: 35,
                    opacity: 0,
                    duration: 0.7,
                    stagger: 0.12,
                    ease: 'power3.out'
                });
            }

            // 7. Value items reveal
            if (document.querySelector('.edtechx-value-item')) {
                gsap.from('.edtechx-value-item', {
                    scrollTrigger: {
                        trigger: '.edtechx-value-item',
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    y: 25,
                    opacity: 0,
                    duration: 0.6,
                    stagger: 0.1,
                    ease: 'power2.out'
                });
            }

            // 8. Instructors and Reviews Staggered Reveal
            if (document.querySelector('.edtechx-instructor-card')) {
                gsap.from('.edtechx-instructor-card', {
                    scrollTrigger: {
                        trigger: '.edtechx-instructor-card',
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    y: 25,
                    opacity: 0,
                    duration: 0.6,
                    stagger: 0.08,
                    ease: 'power2.out'
                });
            }

            if (document.querySelector('.edtechx-testimonial-card')) {
                gsap.from('.edtechx-testimonial-card', {
                    scrollTrigger: {
                        trigger: '.edtechx-testimonial-card',
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    y: 25,
                    opacity: 0,
                    duration: 0.6,
                    stagger: 0.08,
                    ease: 'power2.out'
                });
            }

            // 9. Newsletter Box Reveal
            if (document.querySelector('.gsap-newsletter-card')) {
                gsap.from('.gsap-newsletter-card', {
                    scrollTrigger: {
                        trigger: '.gsap-newsletter-card',
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    scale: 0.96,
                    opacity: 0,
                    y: 25,
                    duration: 0.8,
                    ease: 'power3.out'
                });
            }
        }
    });

    $(function () {
        const form = $('#newsletterSubscribeForm');
        const submitBtn = $('#newsletterSubmitBtn');
        const defaultBtnLabel = submitBtn.text();
        const feedback = $('#newsletterFeedback');

        form.on('submit', function (event) {
            event.preventDefault();
            feedback.removeClass('text-success text-danger').text('');
            submitBtn.prop('disabled', true).text('Subscribing...');

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                success: function (response) {
                    form[0].reset();
                    feedback.addClass('text-success').text(response.message || 'Subscribed successfully!');
                },
                error: function (xhr) {
                    let message = 'Something went wrong. Please try again later.';
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        message = Object.values(errors)[0][0] || message;
                    }
                    feedback.addClass('text-danger').text(message);
                },
                complete: function () {
                    submitBtn.prop('disabled', false).text(defaultBtnLabel);
                }
            });
        });
    });
</script>
@endpush
