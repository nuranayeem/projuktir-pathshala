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

    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!--<< Favcion >>-->
    @php($favicon = branding_asset(['favicon_path', 'logos.favicon', 'favicon'], 'assets/front/img/favicon.svg'))
    <link rel="icon" type="image/png" href="{{ $favicon }}">
    <link rel="shortcut icon" href="{{ $favicon }}">

    <!--<< CSS Styles >>-->
    <link rel="stylesheet" href="{{ asset('assets/front/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/hugeicons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/student/style.css') }}">

    {!! ToastMagic::styles() !!}

    @stack('styles')
    @include('partials.dynamic-styles')
    @include('partials.onesignal-web')
    <script>
        (function() {
            try {
                if (localStorage.getItem('eduex_sidebar_collapsed') === '1') {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            } catch (e) {}
        })();
    </script>
</head>

<body class="student-app-body">
    <!-- Impersonation Banner If Active -->
    @include('partials.impersonation-banner')

    <!-- Mobile Sidebar Backdrop Overlay -->
    <div class="eduex-sidebar-backdrop" id="eduexSidebarBackdrop"></div>

    <div class="student-app-layout" id="studentAppLayout">
        <!-- Sidebar Partial -->
        @include('student.partials.sidebar')

        <!-- Main Body Wrapper (Header + Content) -->
        <div class="student-app-main-wrapper">
            <!-- Header Partial -->
            @include('student.partials.header')

            <!-- Main Page Content -->
            <main class="student-app-content">
                @yield('content')
            </main>
        </div>
    </div>

    @include('cookie-consent::index')

    <!--<< All JS Plugins >>-->
    <script src="{{ asset('assets/front/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/student/script.js') }}"></script>
    <script src="{{ asset('assets/front/js/sweetalert2@11.js') }}"></script>

    {!! ToastMagic::scripts() !!}

    @stack('scripts')
</body>

</html>
