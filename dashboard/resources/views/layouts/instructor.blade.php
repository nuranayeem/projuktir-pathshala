@php
    $isBuilderPage = request()->routeIs('instructor.courses.create') ||
                     request()->routeIs('instructor.courses.edit') ||
                     request()->routeIs('instructor.register') ||
                     request()->routeIs('instructor.pending');
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="mhquickdev">
    <meta name="description" content="{{ $metaDescription ?? site_name() . ' - ' . site_tagline() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- ======== Page title ============ -->
    <title>{{ (!empty($pageTitle) && $pageTitle !== site_name()) ? $pageTitle . ' | ' . site_name() : site_name() . ' - ' . site_tagline() }}</title>

    <!-- ========== Social Media Open Graph (OG) & Twitter Cards ========== -->
    @hasSection('meta_og')
        @yield('meta_og')
    @else
        <meta property="og:type" content="{{ $ogType ?? 'website' }}">
        <meta property="og:site_name" content="{{ site_name() }}">
        <meta property="og:url" content="{{ $ogUrl ?? url()->current() }}">
        <meta property="og:title" content="{{ $ogTitle ?? ((!empty($pageTitle) && $pageTitle !== site_name()) ? $pageTitle . ' | ' . site_name() : site_name() . ' - ' . site_tagline()) }}">
        <meta property="og:description" content="{{ $ogDescription ?? ($metaDescription ?? site_name() . ' - ' . site_tagline()) }}">
        <meta property="og:image" content="{{ $ogImage ?? default_og_image() }}">
        <meta property="og:image:alt" content="{{ $ogTitle ?? ((!empty($pageTitle) && $pageTitle !== site_name()) ? $pageTitle : site_name()) }}">

        <!-- Twitter Card -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:url" content="{{ $ogUrl ?? url()->current() }}">
        <meta name="twitter:title" content="{{ $ogTitle ?? ((!empty($pageTitle) && $pageTitle !== site_name()) ? $pageTitle . ' | ' . site_name() : site_name() . ' - ' . site_tagline()) }}">
        <meta name="twitter:description" content="{{ $ogDescription ?? ($metaDescription ?? site_name() . ' - ' . site_tagline()) }}">
        <meta name="twitter:image" content="{{ $ogImage ?? default_og_image() }}">
    @endif

    @stack('meta')

    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!--<< Favicon >>-->
    @php($favicon = branding_asset(['favicon_path', 'logos.favicon', 'favicon'], 'assets/front/img/favicon.svg'))
    <link rel="icon" type="image/png" href="{{ $favicon }}">
    <link rel="shortcut icon" href="{{ $favicon }}">

    <!--<< CSS Styles >>-->
    <link rel="stylesheet" href="{{ asset('assets/front/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/hugeicons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/instructor/style.css') }}">

    {!! ToastMagic::styles() !!}

    @stack('styles')
    @include('partials.dynamic-styles')
    @include('partials.onesignal-web')

    @if($customCss = custom_scripts('custom_css'))
        <style>{!! $customCss !!}</style>
    @endif

    @if($headerScript = custom_scripts('header_script'))
        {!! $headerScript !!}
    @endif

    <script>
        (function() {
            try {
                if (localStorage.getItem('eduex_instructor_sidebar_collapsed') === '1') {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            } catch (e) {}
        })();
    </script>
</head>

<body class="{{ ($isBuilderPage ?? false) ? 'instructor-builder-body' : 'instructor-app-body' }}">
    <!-- Impersonation Banner If Active -->
    @include('partials.impersonation-banner')

    @if($isBuilderPage ?? false)
        <!-- Standalone Course / Event Builder Viewport -->
        <main class="instructor-builder-viewport">
            @yield('content')
        </main>
    @else
        <!-- Mobile Sidebar Backdrop Overlay -->
        <div class="eduex-sidebar-backdrop" id="eduexInstructorSidebarBackdrop"></div>

        <div class="instructor-app-layout" id="instructorAppLayout">
            <!-- Sidebar Partial -->
            @include('instructor.partials.sidebar')

            <!-- Main Body Wrapper (Header + Content) -->
            <div class="instructor-app-main-wrapper">
                <!-- Header Partial -->
                @include('instructor.partials.header')

                <!-- Main Page Content -->
                <main class="instructor-app-content">
                    @yield('content')
                </main>
            </div>
        </div>
    @endif

    @include('cookie-consent::index')

    <!--<< All JS Plugins >>-->
    <script src="{{ asset('assets/front/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/viewport.jquery.js') }}"></script>
    <script src="{{ asset('assets/front/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/chart.js') }}"></script>
    <script src="{{ asset('assets/front/js/sweetalert2@11.js') }}"></script>
    <script src="{{ asset('assets/front/js/instructor/script.js') }}"></script>

    {!! ToastMagic::scripts() !!}

    @if($customJs = custom_scripts('custom_js'))
        <script>{!! $customJs !!}</script>
    @endif

    @if($footerScript = custom_scripts('footer_script'))
        {!! $footerScript !!}
    @endif

    @stack('scripts')
</body>

</html>
