<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<!--<< Header Area >>-->

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="mhquickdev">
    <meta name="description" content="{{ $metaDescription ?? site_name() . ' - ' . site_tagline() }}">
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

    <!--<< Favcion >>-->
    @php($favicon = branding_asset(['favicon_path', 'logos.favicon', 'favicon'], 'assets/front/img/favicon.svg'))
    <link rel="icon" type="image/png" href="{{ $favicon }}">
    <link rel="shortcut icon" href="{{ $favicon }}">

    <!--<< CSS Styles >>-->
    {!! theme_styles() !!}
    <link rel="stylesheet" href="{{ asset('assets/front/css/hugeicons.css') }}">
    {!! ToastMagic::styles() !!}

    @stack('theme-styles')
    @stack('styles')
    @include(theme_view_name('partials.dynamic-styles'))

    @if($customCss = custom_scripts('custom_css'))
        <style>{!! $customCss !!}</style>
    @endif

    @if($headerScript = custom_scripts('header_script'))
        {!! $headerScript !!}
    @endif

    @include(theme_view_name('partials.onesignal-web'))
</head>

<body>
    <!-- GT Back To Top Start -->
    <button id="back-top" class="back-to-top show">
        <i class="fa-regular fa-arrow-up"></i>
    </button>

    <!-- GT MouseCursor Start -->
    <div class="mouseCursor cursor-outer"></div>
    <div class="mouseCursor cursor-inner"></div>

    @include(theme_view_name('partials.mobile-nav'))
    @if(view()->exists(theme_view_name('partials.header-top')))
        @include(theme_view_name('partials.header-top'))
    @endif
    @include(theme_view_name('partials.header'))

    @yield('breadcrumb')

    <main>
        @yield('content')
    </main>

    @include(theme_view_name('partials.footer'))

    @include('cookie-consent::index')

    <!--<< All JS Plugins >>-->
    {!! theme_scripts() !!}
    <script src="{{ asset('assets/front/js/sweetalert2@11.js') }}"></script>
    {!! ToastMagic::scripts() !!}

    @if($customJs = custom_scripts('custom_js'))
        <script>{!! $customJs !!}</script>
    @endif

    @if($footerScript = custom_scripts('footer_script'))
        {!! $footerScript !!}
    @endif

    @stack('theme-scripts')
    @stack('scripts')
</body>

</html>
